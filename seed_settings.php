<?php
// scripts/seed_settings.php
require_once __DIR__ . '/../backend/config/db.php';

$default_venues = [
    [
        'name' => 'Saksham Bharti, Raghubir Nagar Centre',
        'address' => 'Basti Vikas Kendra, R-Block, Raghubir Nagar, Shivaji Enclave, Behind Shivaji College, New Delhi, Delhi 110027',
        'contact_person' => 'Renu Pal',
        'contact_phone' => '8587039484',
        'map_link' => 'https://maps.app.goo.gl/nE7KyB99Xt93uZie9?g_st=com.google.maps.preview.copy'
    ],
    [
        'name' => 'Saksham Pratibha Kendra, Dwarka Sector-2',
        'address' => 'Pocket 1, Sector 2 Dwarka, Dwarka, New Delhi, Delhi, 110075',
        'contact_person' => 'Shweta Kaur',
        'contact_phone' => '8368924988',
        'map_link' => 'https://g.co/kgs/TV3vS4c'
    ],
    [
        'name' => 'Saksham Bharti, Vikas Nagar',
        'address' => '62, Vikas Vihar West, Vikas Kunj, Hastsal, Delhi, 110066',
        'contact_person' => 'Rita Singh',
        'contact_phone' => '9319123835',
        'map_link' => 'https://g.co/kgs/2RcUJYL'
    ],
    [
        'name' => 'Saksham Bharti Foundation, Nangloi',
        'address' => '2 A Veena Enclave, Nangloi, New Delhi- 110042',
        'contact_person' => 'Akash',
        'contact_phone' => '7428141468',
        'map_link' => ''
    ]
];

$settings = [
    'event_name' => ['Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027', 'Official Event Name'],
    'event_date' => ['2027-01-21', 'Event Date (YYYY-MM-DD or formatted)'],
    'event_date_formatted' => ['21 January 2027 (Thursday)', 'Human-readable date displayed in notifications'],
    'event_time' => ['10:00 AM – 3:00 PM', 'Event timing'],
    'default_from_name' => ['Saksham Bharti', 'Default Sender Name'],
    'default_from_email' => ['updates@sakshambharti.org', 'Default Sender Email Address'],
    'default_reply_to' => ['info@sakshambharti.org', 'Default Reply-To Email'],
    'global_cc_emails' => ['', 'Global CC email addresses (comma separated)'],
    'global_bcc_emails' => ['sanjay.arora@sakashmbhartifoundation.org', 'Global BCC email addresses (comma separated)'],
    'enable_candidate_emails' => ['1', 'Master switch to send candidate confirmation emails (1=Yes, 0=No)'],
    'enable_company_emails' => ['1', 'Master switch to send company emails (1=Yes, 0=No)'],
    'enable_whatsapp_links' => ['1', 'Enable direct WhatsApp link generation in Admin / Candidate views'],
    'event_venues' => [json_encode($default_venues, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), 'Configured Event Centers and Venues']
];

$stmt = $pdo->prepare("INSERT INTO jobfair_settings (setting_key, setting_value, description) 
    VALUES (?, ?, ?) 
    ON DUPLICATE KEY UPDATE description = VALUES(description)");

foreach ($settings as $k => $v) {
    // Only insert if not already present
    $chk = $pdo->prepare("SELECT COUNT(*) FROM jobfair_settings WHERE setting_key = ?");
    $chk->execute([$k]);
    if ($chk->fetchColumn() == 0) {
        $stmt->execute([$k, $v[0], $v[1]]);
        echo "Inserted setting: $k\n";
    } else {
        echo "Setting exists: $k\n";
    }
}

// Default Templates
$candidate_email_html = <<<'HTML'
<div style="max-width:620px;margin:20px auto;padding:24px;border-radius:12px;border:1px solid #e2e8f0;background:#ffffff;font-family:Arial,sans-serif;color:#333333;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
  <div style="text-align:center;padding-bottom:18px;border-bottom:2px solid #1a2242;">
    <h2 style="color:#1a2242;margin:0 0 6px 0;font-size:24px;">Saksham Bharti</h2>
    <p style="color:#4a5568;margin:0;font-size:14px;font-weight:600;">{event_name} — Registration Slip</p>
  </div>
  
  <div style="padding:20px 0;">
    <h3 style="color:#2d4c9d;margin-top:0;">Thank you, {name}!</h3>
    <p style="font-size:14px;line-height:1.6;color:#4a5568;">Your registration for the upcoming Job Fair has been successfully submitted. Please find your registration details below:</p>
    
    <table cellpadding="8" cellspacing="0" border="0" style="width:100%;font-size:13px;border-collapse:collapse;margin:15px 0;">
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #e2e8f0;width:38%;"><strong>Registration ID:</strong></td><td style="border-bottom:1px solid #e2e8f0;color:#1a2242;font-weight:bold;font-size:15px;">{registration_id}</td></tr>
      <tr><td style="border-bottom:1px solid #e2e8f0;"><strong>Candidate Name:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{name}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #e2e8f0;"><strong>Email Address:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{email}</td></tr>
      <tr><td style="border-bottom:1px solid #e2e8f0;"><strong>Contact Mobile:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{phone}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #e2e8f0;"><strong>State / UT:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{state}</td></tr>
      <tr><td style="border-bottom:1px solid #e2e8f0;"><strong>City / District:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{district}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #e2e8f0;"><strong>PIN Code:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{pin_code}</td></tr>
      <tr><td style="border-bottom:1px solid #e2e8f0;"><strong>Category:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{category}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #e2e8f0;"><strong>Gender / DOB:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{gender} / {dob}</td></tr>
      <tr><td style="border-bottom:1px solid #e2e8f0;"><strong>Aadhaar Number:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{aadhar_number}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #e2e8f0;"><strong>Selected Center:</strong></td><td style="border-bottom:1px solid #e2e8f0;font-weight:600;color:#1a2242;">{center}</td></tr>
      <tr><td style="border-bottom:1px solid #e2e8f0;"><strong>Job Preferences:</strong></td><td style="border-bottom:1px solid #e2e8f0;">{job_preferences}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #e2e8f0;"><strong>Event Date & Time:</strong></td><td style="border-bottom:1px solid #e2e8f0;font-weight:600;color:#2d4c9d;">{event_date} ({event_time})</td></tr>
    </table>
    
    <div style="text-align:center;margin:22px 0;padding:18px;background:#f8fafc;border-radius:10px;border:1px dashed #cbd5e1;">
      <p style="margin:0 0 10px 0;font-size:14px;color:#1e293b;font-weight:bold;">Your Job Fair Digital Pass / QR Code:</p>
      {qr_code}
      <p style="margin:10px 0 0 0;font-size:12px;color:#64748b;">Show this QR Code at the registration desk for instant entry verification</p>
    </div>
    
    <div style="background:#fffbeb;border-left:4px solid #f59e0b;padding:14px;margin:20px 0;font-size:13px;color:#92400e;line-height:1.6;border-radius:0 8px 8px 0;">
      <strong>Important Candidate Instructions:</strong>
      <ul style="margin:6px 0 0 0;padding-left:20px;">
        <li>Keep this confirmation slip / QR code safe on your smartphone or carry a printed copy.</li>
        <li>Carry <strong>3 to 4 copies of your updated resume / CV</strong> and 2 passport-size photographs.</li>
        <li>Carry your <strong>original Aadhaar Card</strong> for identity verification at entry.</li>
      </ul>
    </div>
  </div>
  
  <div style="border-top:1px solid #e2e8f0;padding-top:16px;text-align:center;font-size:12px;color:#718096;">
    <p style="margin:0;">Saksham Bharti Foundation &bull; Empowering Youth Through Livelihood</p>
    <p style="margin:4px 0 0;"><a href="https://www.sakshambharti.org" style="color:#2d4c9d;text-decoration:none;">www.sakshambharti.org</a></p>
  </div>
</div>
HTML;

$company_email_html = <<<'HTML'
<div style="font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:650px;margin:auto;padding:20px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;">
  <p>Dear <strong>{contact_person}</strong>,</p>
  <p>Greetings from Saksham Bharti!</p>
  <p>Thank you for registering <strong>{company_name}</strong> for our upcoming job fair. We are pleased to formally invite you and your organization to participate in the event.</p>
  
  <p>'Saksham Bharti,' with the support of progressive individuals and partner organizations, has been empowering youth through skill development and livelihood generation for over 25 years. We are hosting <strong>'{event_name}'</strong> on <strong>{event_date}</strong>, from <strong>{event_time}</strong> across the following locations:</p>
  
  <div style="background:#f8fafc;padding:16px;border-radius:8px;border:1px solid #e2e8f0;margin:18px 0;">
    <h4 style="margin:0 0 12px;color:#1a2242;border-bottom:1px solid #cbd5e1;padding-bottom:6px;">Job Fair Centers & Venues:</h4>
    {venues_list}
  </div>
  
  <p>This event attracts enthusiastic candidates ready for entry- to mid-level roles across Sales & Marketing, IT, Customer Support, Back Office, Accounting, Retail, Beauty, and Technical sectors.</p>
  
  <div style="background:#eff6ff;padding:18px;border-radius:8px;border:1px solid #bfdbfe;margin:20px 0;">
    <h4 style="margin:0 0 10px;color:#1e40af;">Your Dedicated Company Portal Access:</h4>
    <p style="margin:4px 0 10px 0;font-size:14px;">We have set up an exclusive recruiter portal for {company_name} to review candidates, access resumes, and update hiring statuses directly on the event day:</p>
    <ul style="margin:0;padding-left:20px;font-size:14px;line-height:1.8;">
      <li><strong>Portal URL:</strong> <a href="{dashboard_url}" style="color:#1d4ed8;font-weight:bold;">{dashboard_url}</a></li>
      <li><strong>Login Username / Email:</strong> {email}</li>
      <li><strong>Password:</strong> The password set during registration</li>
    </ul>
  </div>
  
  <p>Your presence and active support will be invaluable in empowering aspiring youth.</p>
  
  <p style="margin-top:24px;">Warm regards,<br>
  <strong>Team Saksham Bharti</strong><br>
  Mission towards Skill Development &amp; Livelihood<br>
  <a href="https://www.sakshambharti.org" style="color:#2d4c9d;">www.sakshambharti.org</a></p>
</div>
HTML;

$whatsapp_body = <<<'TXT'
Hello {name},

This is Saksham Bharti regarding your registration (ID: {registration_id}) for the {event_name} Job Fair scheduled on {event_date} ({event_time}).

Venue: {center}

Thank you for registering! Please carry 3-4 copies of your resume, original Aadhaar card, and your digital QR pass.

Best regards,
Saksham Bharti Team
www.sakshambharti.org
TXT;

$templates = [
    [
        'template_key' => 'candidate_registration_email',
        'title' => 'Candidate Registration Confirmation Email',
        'category' => 'Candidate',
        'message_type' => 'email',
        'subject' => 'Registration Confirmation - Saksham Bharti Job Fair (ID: {registration_id})',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $candidate_email_html,
        'available_placeholders' => '{name}, {registration_id}, {email}, {phone}, {state}, {district}, {pin_code}, {category}, {gender}, {dob}, {aadhar_number}, {center}, {job_preferences}, {event_name}, {event_date}, {event_time}, {submission_date}, {qr_code}',
        'is_active' => 1,
        'is_system' => 1
    ],
    [
        'template_key' => 'candidate_whatsapp_msg',
        'title' => 'Candidate WhatsApp Message / Share',
        'category' => 'Candidate',
        'message_type' => 'whatsapp',
        'subject' => '',
        'from_name' => '',
        'from_email' => '',
        'reply_to' => '',
        'cc_emails' => '',
        'bcc_emails' => '',
        'body_content' => $whatsapp_body,
        'available_placeholders' => '{name}, {registration_id}, {event_name}, {event_date}, {event_time}, {center}',
        'is_active' => 1,
        'is_system' => 1
    ],
    [
        'template_key' => 'company_registration_email',
        'title' => 'Company Invitation & Registration Confirmation',
        'category' => 'Company',
        'message_type' => 'email',
        'subject' => 'Confirmation & Invitation: Saksham Aajivika Job Fair - {company_name}',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $company_email_html,
        'available_placeholders' => '{contact_person}, {company_name}, {email}, {phone}, {event_name}, {event_date}, {event_time}, {venues_list}, {dashboard_url}',
        'is_active' => 1,
        'is_system' => 1
    ],
    [
        'template_key' => 'candidate_reminder_email',
        'title' => 'Candidate Job Fair Reminder Email',
        'category' => 'Candidate',
        'message_type' => 'email',
        'subject' => 'Reminder: Upcoming Saksham Bharti Job Fair on {event_date} (ID: {registration_id})',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => '',
        'body_content' => "<div style='font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:600px;margin:auto;padding:20px;border:1px solid #e2e8f0;border-radius:8px;'><h3>Job Fair Reminder</h3><p>Dear <strong>{name}</strong>,</p><p>This is a quick reminder about the upcoming <strong>{event_name}</strong> taking place on <strong>{event_date}</strong> ({event_time}).</p><p>Your chosen center: <strong>{center}</strong></p><p>Please remember to bring:</p><ul><li>Your Registration ID: <strong>{registration_id}</strong></li><li>3-4 copies of your Resume</li><li>Original Aadhaar Card</li><li>Passport size photographs</li></ul><p>We wish you the very best!</p><p>Team Saksham Bharti</p></div>",
        'available_placeholders' => '{name}, {registration_id}, {event_name}, {event_date}, {event_time}, {center}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'company_status_update',
        'title' => 'Company Participation Approval Notification',
        'category' => 'Company',
        'message_type' => 'email',
        'subject' => 'Registration Status Update: {event_name} - {company_name}',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => "<div style='font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:600px;margin:auto;padding:20px;border:1px solid #e2e8f0;border-radius:8px;'><p>Dear <strong>{contact_person}</strong>,</p><p>Your company registration for <strong>{company_name}</strong> has been updated to: <span style='font-weight:bold;color:#16a34a;'>{status}</span>.</p><p>You can access your recruiter dashboard at <a href='{dashboard_url}'>{dashboard_url}</a> to manage positions and candidate applications.</p><p>Warm regards,<br>Team Saksham Bharti</p></div>",
        'available_placeholders' => '{contact_person}, {company_name}, {status}, {event_name}, {event_date}, {event_time}, {dashboard_url}',
        'is_active' => 1,
        'is_system' => 0
    ]
];

$tpl_stmt = $pdo->prepare("INSERT INTO jobfair_message_templates 
    (template_key, title, category, message_type, subject, from_name, from_email, reply_to, cc_emails, bcc_emails, body_content, available_placeholders, is_active, is_system)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE 
    title = VALUES(title), 
    category = VALUES(category),
    message_type = VALUES(message_type),
    available_placeholders = VALUES(available_placeholders)");

foreach ($templates as $t) {
    $chk = $pdo->prepare("SELECT COUNT(*) FROM jobfair_message_templates WHERE template_key = ?");
    $chk->execute([$t['template_key']]);
    if ($chk->fetchColumn() == 0) {
        $tpl_stmt->execute([
            $t['template_key'], $t['title'], $t['category'], $t['message_type'],
            $t['subject'], $t['from_name'], $t['from_email'], $t['reply_to'],
            $t['cc_emails'], $t['bcc_emails'], $t['body_content'],
            $t['available_placeholders'], $t['is_active'], $t['is_system']
        ]);
        echo "Inserted template: {$t['template_key']}\n";
    } else {
        echo "Template exists: {$t['template_key']}\n";
    }
}

echo "Database seeding finished successfully!\n";
