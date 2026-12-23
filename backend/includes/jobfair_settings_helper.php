<?php
// backend/includes/jobfair_settings_helper.php
// Central helper for dynamic Job Fair settings, notification templates, and messaging

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/mail_config.php';

// Load PHPMailer if present
if (file_exists(__DIR__ . '/../lib/PHPMailer/PHPMailer.php')) {
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
}

/**
 * Fetch all dynamic Job Fair settings as a key-value associative array
 */
function get_jobfair_settings() {
    global $pdo;
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $default_venues = json_encode([
        [
            'name'           => 'Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027 (Okhla)',
            'address'        => 'Jamia Millia Islamia University Centenary Gate, Fountain Park, Gate No. 13, Nearest Metro Station: Jamia Millia Islamia & Sukhdev Vihar, Okhla, New Delhi 110025',
            'contact_person' => 'Shweta / Farhat Ansari',
            'contact_phone'  => '+91 8368924988 / +91 9716505478',
            'map_link'       => 'https://maps.app.goo.gl/eqNcMucQmhQoUctu8'
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $defaults = [
        'event_name' => 'Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027',
        'event_date' => '2027-01-21',
        'event_date_formatted' => '21 January 2027 (Thursday)',
        'event_time' => '10:00 AM – 3:00 PM',
        'default_from_name' => 'Saksham Bharti',
        'default_from_email' => defined('MAIL_FROM_EMAIL') ? MAIL_FROM_EMAIL : 'updates@sakshambharti.org',
        'default_reply_to' => 'info@sakshambharti.org',
        'global_cc_emails' => '',
        'global_bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'enable_candidate_emails' => '1',
        'enable_company_emails' => '1',
        'enable_whatsapp_links' => '1',
        'event_venues' => $default_venues
    ];

    if (!isset($pdo)) {
        $cache = $defaults;
        return $cache;
    }

    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM jobfair_settings");
        $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        $cache = array_merge($defaults, $rows);
    } catch (Exception $e) {
        $cache = $defaults;
    }

    return $cache;
}

/**
 * Fetch a single message template by template_key
 */
function get_jobfair_template($template_key) {
    global $pdo;
    if (!isset($pdo)) return false;

    try {
        $stmt = $pdo->prepare("SELECT * FROM jobfair_message_templates WHERE template_key = ? LIMIT 1");
        $stmt->execute([$template_key]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Replace placeholders in template text:
 * Replaces both {key} and { key } (case-insensitive)
 */
function render_jobfair_template_text($text, $placeholders) {
    if (empty($text) || empty($placeholders)) {
        return $text;
    }

    $search = [];
    $replace = [];
    foreach ($placeholders as $k => $v) {
        $val = is_scalar($v) ? (string)$v : json_encode($v);
        $search[] = '{' . $k . '}';
        $replace[] = $val;
    }

    return str_replace($search, $replace, $text);
}

/**
 * Format venues JSON into clean HTML unordered list for email templates
 */
function format_venues_html($venues_json_or_arr) {
    $venues = is_string($venues_json_or_arr) ? json_decode($venues_json_or_arr, true) : $venues_json_or_arr;
    if (empty($venues) || !is_array($venues)) {
        return '<p>Venue details will be announced shortly.</p>';
    }

    $html = '<ul style="margin:8px 0;padding-left:20px;line-height:1.7;">';
    foreach ($venues as $v) {
        $name = htmlspecialchars($v['name'] ?? 'Centre');
        $addr = htmlspecialchars($v['address'] ?? '');
        $cp = htmlspecialchars($v['contact_person'] ?? '');
        $phone = htmlspecialchars($v['contact_phone'] ?? '');
        $map = !empty($v['map_link']) ? ' <a href="' . htmlspecialchars($v['map_link']) . '" style="color:#2d4c9d;font-weight:600;" target="_blank">[View on Map]</a>' : '';

        $html .= "<li style='margin-bottom:10px;'><strong>{$name}</strong><br>{$addr}";
        if ($cp || $phone) {
            $html .= "<br><span style='font-size:12px;color:#555;'>Contact: {$cp}" . ($phone ? " (M: {$phone})" : "") . "</span>";
        }
        $html .= "{$map}</li>";
    }
    $html .= '</ul>';
    return $html;
}

/**
 * Send an email using dynamic database template
 * Supports PHPMailer SMTP with fallback to mail()
 * Handles CC, BCC, inline CID QR code attachments
 */
function send_jobfair_template_email($template_key, $to_email, $to_name, $placeholders = [], $inline_cid_images = []) {
    $settings = get_jobfair_settings();
    $template = get_jobfair_template($template_key);

    if (!$template) {
        return ['success' => false, 'error' => "Template '{$template_key}' not found in database."];
    }

    // Check if template is active
    if (empty($template['is_active'])) {
        return ['success' => false, 'skipped' => true, 'reason' => "Template '{$template_key}' is currently disabled in Job Fair Settings."];
    }

    // Check master switch by category
    $category = strtolower($template['category'] ?? '');
    if ($category === 'candidate' && empty($settings['enable_candidate_emails'])) {
        return ['success' => false, 'skipped' => true, 'reason' => 'Candidate emails are globally disabled in settings.'];
    }
    if ($category === 'company' && empty($settings['enable_company_emails'])) {
        return ['success' => false, 'skipped' => true, 'reason' => 'Company emails are globally disabled in settings.'];
    }

    $formatted_event_date = $settings['event_date_formatted'] ?: $settings['event_date'];
    if ($formatted_event_date === '21 January 2027' || $formatted_event_date === '21 Jan 2027') {
        $formatted_event_date .= ' (Thursday)';
    }

    // Merge default event placeholders
    $all_placeholders = array_merge([
        'event_name' => $settings['event_name'],
        'event_date' => $formatted_event_date,
        'event_time' => $settings['event_time'],
        'event_venue' => 'Jamia Millia Islamia University Centenary Gate, Fountain Park, Gate No. 13, Okhla, New Delhi 110025',
        'nearest_metro' => 'Jamia Millia Islamia & Sukhdev Vihar',
        'event_collaboration' => 'A collaborative initiative by Saksham Bharti Foundation in association with Jamia National Foundation',
        'contact_coordinators' => 'Shweta: +91 8368924988 | Farhat Ansari: +91 9716505478',
        'default_from_name' => $settings['default_from_name'],
        'dashboard_url' => 'https://www.sakshambharti.org/company_login.php',
        'venues_list' => format_venues_html($settings['event_venues'])
    ], $placeholders);

    // Subject & Body render
    $subject = render_jobfair_template_text($template['subject'], $all_placeholders);
    $body_html = render_jobfair_template_text($template['body_content'], $all_placeholders);

    // Append centralized copyright & partner attribution footer to HTML emails
    if (($template['message_type'] ?? 'email') === 'email' && stripos($body_html, 'Powered by') === false) {
        $curr_year = date('Y');
        $body_html .= '<div style="max-width:650px;margin:12px auto 0;padding:12px 16px;text-align:center;font-family:Arial,sans-serif;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;line-height:1.6;">'
            . '&copy; ' . $curr_year . ' <a href="https://www.sakshambharti.org/index.php" style="color:#334155;text-decoration:none;font-weight:600;">Saksham Bharti</a>. All Rights Reserved.<br>'
            . 'Powered by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" style="color:#1F327F;text-decoration:none;font-weight:600;">Prayogbharti</a> | Research &amp; Development Partner.'
            . '</div>';
    }

    // Sender details
    $from_name  = !empty($template['from_name']) ? $template['from_name'] : $settings['default_from_name'];
    $from_email = !empty($template['from_email']) ? $template['from_email'] : $settings['default_from_email'];
    $reply_to   = !empty($template['reply_to']) ? $template['reply_to'] : $settings['default_reply_to'];

    // Combine CC and BCC (Template level + Global level)
    $cc_list = [];
    if (!empty($template['cc_emails'])) {
        foreach (explode(',', $template['cc_emails']) as $em) {
            $em = trim($em);
            if (filter_var($em, FILTER_VALIDATE_EMAIL)) $cc_list[] = $em;
        }
    }
    if (!empty($settings['global_cc_emails'])) {
        foreach (explode(',', $settings['global_cc_emails']) as $em) {
            $em = trim($em);
            if (filter_var($em, FILTER_VALIDATE_EMAIL)) $cc_list[] = $em;
        }
    }
    $cc_list = array_unique($cc_list);

    $bcc_list = [];
    if (!empty($template['bcc_emails'])) {
        foreach (explode(',', $template['bcc_emails']) as $em) {
            $em = trim($em);
            if (filter_var($em, FILTER_VALIDATE_EMAIL)) $bcc_list[] = $em;
        }
    }
    if (!empty($settings['global_bcc_emails'])) {
        foreach (explode(',', $settings['global_bcc_emails']) as $em) {
            $em = trim($em);
            if (filter_var($em, FILTER_VALIDATE_EMAIL)) $bcc_list[] = $em;
        }
    }
    $bcc_list = array_unique($bcc_list);

    // 1. Try PHPMailer with SMTP
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        try {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = MAIL_HOST;
            $mail->Port       = MAIL_PORT;
            $mail->SMTPAuth   = true;
            $mail->Username   = MAIL_USERNAME;
            $mail->Password   = MAIL_PASSWORD;
            $mail->SMTPSecure = MAIL_ENCRYPTION === 'ssl' ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->setFrom($from_email, $from_name);
            $mail->addAddress($to_email, $to_name);

            if ($reply_to && filter_var($reply_to, FILTER_VALIDATE_EMAIL)) {
                $mail->addReplyTo($reply_to, $from_name);
            }

            foreach ($cc_list as $cc) {
                $mail->addCC($cc);
            }
            foreach ($bcc_list as $bcc) {
                $mail->addBCC($bcc);
            }

            // Inline CID images (e.g. QR code)
            foreach ($inline_cid_images as $cid => $imgPathOrBinary) {
                if (is_file($imgPathOrBinary)) {
                    $mail->addEmbeddedImage($imgPathOrBinary, $cid, basename($imgPathOrBinary));
                } elseif (!empty($imgPathOrBinary['binary'])) {
                    $mail->addStringEmbeddedImage(
                        $imgPathOrBinary['binary'],
                        $cid,
                        $imgPathOrBinary['name'] ?? 'qrcode.png',
                        'base64',
                        $imgPathOrBinary['mime'] ?? 'image/png'
                    );
                }
            }

            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = $subject;
            $mail->Body    = $body_html;
            $mail->AltBody = strip_tags(str_replace(['<br>', '<p>', '</p>'], ["\n", "\n", "\n"], $body_html));

            $mail->send();
            return ['success' => true, 'transport' => 'PHPMailer SMTP'];
        } catch (Exception $e) {
            error_log("PHPMailer error sending template {$template_key} to {$to_email}: " . $e->getMessage());
            // Fall through to native mail()
        }
    }

    // 2. Native mail() fallback
    try {
        $semi_rand = md5(time());
        $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x";

        $headers = "From: {$from_name} <{$from_email}>\r\n";
        if ($reply_to) {
            $headers .= "Reply-To: {$reply_to}\r\n";
        }
        if (!empty($cc_list)) {
            $headers .= "Cc: " . implode(', ', $cc_list) . "\r\n";
        }
        if (!empty($bcc_list)) {
            $headers .= "Bcc: " . implode(', ', $bcc_list) . "\r\n";
        }
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: multipart/related; boundary=\"{$mime_boundary}\"\r\n\r\n";

        $message = "--{$mime_boundary}\r\n";
        $message .= "Content-Type: text/html; charset=\"UTF-8\"\r\n";
        $message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
        $message .= $body_html . "\r\n\r\n";

        foreach ($inline_cid_images as $cid => $imgPathOrBinary) {
            $bin = '';
            $fname = 'attachment.png';
            if (is_file($imgPathOrBinary)) {
                $bin = @file_get_contents($imgPathOrBinary);
                $fname = basename($imgPathOrBinary);
            } elseif (!empty($imgPathOrBinary['binary'])) {
                $bin = $imgPathOrBinary['binary'];
                $fname = $imgPathOrBinary['name'] ?? 'qrcode.png';
            }

            if (!empty($bin)) {
                $encoded = chunk_split(base64_encode($bin));
                $message .= "--{$mime_boundary}\r\n";
                $message .= "Content-Type: image/png; name=\"{$fname}\"\r\n";
                $message .= "Content-Transfer-Encoding: base64\r\n";
                $message .= "Content-ID: <{$cid}>\r\n";
                $message .= "Content-Disposition: inline; filename=\"{$fname}\"\r\n\r\n";
                $message .= $encoded . "\r\n\r\n";
            }
        }

        $message .= "--{$mime_boundary}--\r\n";

        $sent = @mail($to_email, $subject, $message, $headers);
        return ['success' => $sent, 'transport' => 'native mail()'];
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

/**
 * Generate a dynamic WhatsApp Web link using a database template
 */
function get_jobfair_whatsapp_url($phone, $template_key = 'candidate_whatsapp_msg', $placeholders = []) {
    $settings = get_jobfair_settings();
    if (empty($settings['enable_whatsapp_links'])) {
        return '#';
    }

    $template = get_jobfair_template($template_key);
    $body = $template && !empty($template['body_content']) ? $template['body_content'] : "Hello {name},\nRegarding your Job Fair Registration #{registration_id} - Saksham Bharti";

    $all_placeholders = array_merge([
        'event_name' => $settings['event_name'],
        'event_date' => $settings['event_date_formatted'] ?: $settings['event_date'],
        'event_time' => $settings['event_time']
    ], $placeholders);

    $msg = render_jobfair_template_text($body, $all_placeholders);

    // Normalize phone to 91XXXXXXXXXX
    $digits = preg_replace('/\D/', '', (string)$phone);
    if (strlen($digits) === 10) {
        $digits = '91' . $digits;
    }

    if (empty($digits)) return '#';

    return 'https://wa.me/' . $digits . '?text=' . rawurlencode($msg);
}
