<?php
// scripts/seed_settings.php
// Full seeding & update script for all Job Fair settings & message templates

if (file_exists(__DIR__ . '/backend/config/db.php')) {
    require_once __DIR__ . '/backend/config/db.php';
} else {
    require_once __DIR__ . '/../backend/config/db.php';
}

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
    $chk = $pdo->prepare("SELECT COUNT(*) FROM jobfair_settings WHERE setting_key = ?");
    $chk->execute([$k]);
    if ($chk->fetchColumn() == 0) {
        $stmt->execute([$k, $v[0], $v[1]]);
        echo "Inserted setting: $k\n";
    } else {
        echo "Setting exists: $k\n";
    }
}

// ─────────────────────────────────────────────────────────────
// HTML & TEXT BODIES FOR ALL 13 TEMPLATES
// ─────────────────────────────────────────────────────────────

// 1. Candidate Registration Confirmation Email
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

// 2. Candidate WhatsApp Registration Message
$candidate_whatsapp = <<<'TXT'
Hello {name},

This is Saksham Bharti regarding your registration (ID: {registration_id}) for the {event_name} Job Fair scheduled on {event_date} ({event_time}).

Venue: {center}

Thank you for registering! Please carry 3-4 copies of your resume, original Aadhaar card, and your digital QR pass.

Best regards,
Saksham Bharti Team
www.sakshambharti.org
TXT;

// 3. Candidate New Registration Alert (To Admin)
$candidate_admin_alert_html = <<<'HTML'
<div style="max-width:600px;margin:auto;font-family:Arial,sans-serif;color:#333;line-height:1.6;">
  <div style="background:#1a2242;color:#fff;padding:15px 20px;border-radius:8px 8px 0 0;">
    <h3 style="margin:0;font-size:18px;">New Candidate Registration Alert</h3>
    <small style="opacity:0.8;">{event_name}</small>
  </div>
  <div style="padding:20px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 8px 8px;background:#fff;">
    <p>A new candidate has just registered on the Saksham Bharti portal:</p>
    <table cellpadding="6" cellspacing="0" style="width:100%;font-size:14px;border-collapse:collapse;">
      <tr style="background:#f8fafc;"><td style="width:35%;border-bottom:1px solid #eee;"><strong>Reg ID:</strong></td><td style="border-bottom:1px solid #eee;font-weight:bold;">{registration_id}</td></tr>
      <tr><td style="border-bottom:1px solid #eee;"><strong>Name:</strong></td><td style="border-bottom:1px solid #eee;">{name}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #eee;"><strong>Mobile:</strong></td><td style="border-bottom:1px solid #eee;">{phone}</td></tr>
      <tr><td style="border-bottom:1px solid #eee;"><strong>Email:</strong></td><td style="border-bottom:1px solid #eee;">{email}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #eee;"><strong>State / City:</strong></td><td style="border-bottom:1px solid #eee;">{state}, {district} ({pin_code})</td></tr>
      <tr><td style="border-bottom:1px solid #eee;"><strong>Category:</strong></td><td style="border-bottom:1px solid #eee;">{category}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #eee;"><strong>Center:</strong></td><td style="border-bottom:1px solid #eee;font-weight:bold;color:#2d4c9d;">{center}</td></tr>
      <tr><td style="border-bottom:1px solid #eee;"><strong>Job Preferences:</strong></td><td style="border-bottom:1px solid #eee;">{job_preferences}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #eee;"><strong>Time:</strong></td><td style="border-bottom:1px solid #eee;">{submission_date}</td></tr>
    </table>
    <div style="margin-top:20px;text-align:center;">
      <a href="https://www.sakshambharti.org/backend/jobfair.php" style="display:inline-block;padding:8px 18px;background:#1a2242;color:#fff;text-decoration:none;border-radius:6px;font-size:13px;">View in Job Fair Admin</a>
    </div>
  </div>
</div>
HTML;

// 4. Candidate Shortlisted / Selection Notification
$candidate_selected_html = <<<'HTML'
<div style="font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:600px;margin:auto;padding:22px;border:1px solid #e2e8f0;border-radius:10px;background:#ffffff;">
  <div style="text-align:center;border-bottom:2px solid #16a34a;padding-bottom:15px;margin-bottom:20px;">
    <h2 style="color:#16a34a;margin:0;">Congratulations, {name}!</h2>
    <p style="color:#4a5568;margin:4px 0 0;">Update on your interview at {event_name}</p>
  </div>
  <p>Dear <strong>{name}</strong>,</p>
  <p>We are pleased to inform you that your interview status has been updated for Registration ID <strong>{registration_id}</strong>:</p>
  <div style="background:#f0fdf4;border:1px solid #bbf7d0;padding:15px;border-radius:8px;text-align:center;margin:18px 0;">
    <div style="font-size:13px;color:#166534;text-transform:uppercase;font-weight:600;">Current Status</div>
    <div style="font-size:22px;font-weight:bold;color:#15803d;margin-top:4px;">{status}</div>
  </div>
  <p>The interviewing company / recruiter will be in touch with you regarding the subsequent rounds or onboarding requirements.</p>
  <p>Please ensure you keep your contact phone ({phone}) active.</p>
  <p>We wish you great success in your career journey!</p>
  <p style="margin-top:24px;">Warm regards,<br><strong>Team Saksham Bharti</strong><br><a href="https://www.sakshambharti.org" style="color:#2d4c9d;">www.sakshambharti.org</a></p>
</div>
HTML;

// 5. Candidate Reminder Email
$candidate_reminder_html = <<<'HTML'
<div style="font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:600px;margin:auto;padding:22px;border:1px solid #e2e8f0;border-radius:10px;background:#ffffff;">
  <div style="text-align:center;border-bottom:2px solid #2563eb;padding-bottom:15px;margin-bottom:20px;">
    <h2 style="color:#1e40af;margin:0;">Event Reminder: Job Fair</h2>
    <p style="color:#4a5568;margin:4px 0 0;">{event_name}</p>
  </div>
  <p>Dear <strong>{name}</strong>,</p>
  <p>This is a friendly reminder that <strong>{event_name}</strong> is taking place on <strong>{event_date}</strong> ({event_time}).</p>
  <div style="background:#eff6ff;border:1px solid #bfdbfe;padding:15px;border-radius:8px;margin:16px 0;">
    <p style="margin:0 0 6px 0;"><strong>Your Registration ID:</strong> <span style="font-family:monospace;font-weight:bold;font-size:15px;">{registration_id}</span></p>
    <p style="margin:0;"><strong>Your Selected Center:</strong> {center}</p>
  </div>
  <h4 style="color:#1e293b;margin:18px 0 8px 0;">What to bring:</h4>
  <ul style="padding-left:20px;line-height:1.7;">
    <li>Your Registration ID / Digital QR Pass (on phone or printed).</li>
    <li>At least 3-4 copies of your updated Resume / CV.</li>
    <li>Original Aadhaar Card for verification at the entrance.</li>
    <li>2 recent passport-size photographs.</li>
  </ul>
  <p>Please reach the center on time to maximize your interview opportunities with attending employers.</p>
  <p style="margin-top:24px;">Best regards,<br><strong>Team Saksham Bharti</strong></p>
</div>
HTML;

// 6. Candidate Reminder WhatsApp
$candidate_reminder_whatsapp = <<<'TXT'
Reminder from Saksham Bharti:

Dear {name},
The {event_name} Job Fair is on {event_date} ({event_time})!

Center: {center}
Reg ID: {registration_id}

Checklist:
• 3-4 copies of Resume
• Original Aadhaar Card
• Your QR Registration Slip

Reach the venue on time for early interviews. All the best!
TXT;

// 7. Company Registration Confirmation & Invitation
$company_email_html = <<<'HTML'
<div style="font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:650px;margin:auto;padding:22px;border:1px solid #e2e8f0;border-radius:10px;background:#ffffff;">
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

// 8. Company Registration Alert (To Admin)
$company_admin_alert_html = <<<'HTML'
<div style="max-width:600px;margin:auto;font-family:Arial,sans-serif;color:#333;line-height:1.6;">
  <div style="background:#1e3a8a;color:#fff;padding:15px 20px;border-radius:8px 8px 0 0;">
    <h3 style="margin:0;font-size:18px;">New Company Registration Alert</h3>
    <small style="opacity:0.8;">{event_name}</small>
  </div>
  <div style="padding:20px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 8px 8px;background:#fff;">
    <p>A new employer has registered for the job fair:</p>
    <table cellpadding="6" cellspacing="0" style="width:100%;font-size:14px;border-collapse:collapse;">
      <tr style="background:#f8fafc;"><td style="width:35%;border-bottom:1px solid #eee;"><strong>Company Name:</strong></td><td style="border-bottom:1px solid #eee;font-weight:bold;color:#1e3a8a;">{company_name}</td></tr>
      <tr><td style="border-bottom:1px solid #eee;"><strong>Contact Person:</strong></td><td style="border-bottom:1px solid #eee;">{contact_person}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #eee;"><strong>Contact Phone:</strong></td><td style="border-bottom:1px solid #eee;">{phone}</td></tr>
      <tr><td style="border-bottom:1px solid #eee;"><strong>Email:</strong></td><td style="border-bottom:1px solid #eee;">{email}</td></tr>
      <tr style="background:#f8fafc;"><td style="border-bottom:1px solid #eee;"><strong>Location:</strong></td><td style="border-bottom:1px solid #eee;">{location}</td></tr>
    </table>
    <div style="margin-top:20px;text-align:center;">
      <a href="https://www.sakshambharti.org/backend/company_list.php" style="display:inline-block;padding:8px 18px;background:#1e3a8a;color:#fff;text-decoration:none;border-radius:6px;font-size:13px;">View in Company Admin</a>
    </div>
  </div>
</div>
HTML;

// 9. Company Special Invitation Email (Admin "Send Invite")
$company_special_invite_html = <<<'HTML'
<div style="font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:650px;margin:auto;padding:22px;border:1px solid #e2e8f0;border-radius:10px;background:#ffffff;">
  <p>Dear <strong>{contact_person}</strong>,</p>
  <p>Greetings from Saksham Bharti!</p>
  <p>We are pleased to invite you and <strong>{company_name}</strong> to join as an Employer Partner for the upcoming <strong>'{event_name}'</strong>.</p>
  
  <p>'Saksham Bharti' has been carrying out work towards skill development and livelihood generation for youth from underprivileged backgrounds for over 25 years. This year's Job Fair will take place on <strong>{event_date}</strong>, from <strong>{event_time}</strong> across our specialized skill centers:</p>
  
  <div style="background:#f8fafc;padding:16px;border-radius:8px;border:1px solid #e2e8f0;margin:18px 0;">
    <h4 style="margin:0 0 10px;color:#1a2242;">Job Fair Centers & Venues:</h4>
    {venues_list}
  </div>
  
  <p>This event will feature pre-screened, trained candidates across Sales, Customer Support, IT, Accounts, Administration, Fashion & Stitching, and Beauty services.</p>
  
  <div style="text-align:center;margin:25px 0;">
    <a href="{reg_link}" style="display:inline-block;padding:12px 28px;background:#1a2242;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;">Register Your Company Now &rarr;</a>
  </div>
  
  <p>We look forward to your valuable partnership in empowering capable youth.</p>
  <p style="margin-top:24px;">Warm regards,<br>
  <strong>Team Saksham Bharti</strong><br>
  <a href="https://www.sakshambharti.org" style="color:#2d4c9d;">www.sakshambharti.org</a></p>
</div>
HTML;

// 10. Company Participation Approved
$company_approved_html = <<<'HTML'
<div style="font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:650px;margin:auto;padding:22px;border:1px solid #e2e8f0;border-radius:10px;background:#ffffff;">
  <div style="text-align:center;border-bottom:2px solid #16a34a;padding-bottom:15px;margin-bottom:20px;">
    <h2 style="color:#16a34a;margin:0;">Participation Approved!</h2>
    <p style="color:#4a5568;margin:4px 0 0;">{event_name}</p>
  </div>
  <p>Dear <strong>{contact_person}</strong>,</p>
  <p>We are delighted to confirm that your company registration for <strong>{company_name}</strong> has been <strong>Approved</strong> for {event_name}.</p>
  
  <div style="background:#f0fdf4;border:1px solid #bbf7d0;padding:16px;border-radius:8px;margin:18px 0;">
    <h4 style="margin:0 0 8px;color:#166534;">Your Recruiter Dashboard is Ready:</h4>
    <p style="margin:0 0 8px 0;font-size:14px;">Log in to review registered candidate pools and manage interviews on the event day:</p>
    <p style="margin:0;"><strong>Portal URL:</strong> <a href="{dashboard_url}" style="color:#15803d;font-weight:bold;">{dashboard_url}</a></p>
  </div>
  
  <p>Our venue coordinators will reach out shortly with exact booth allotment and schedule details.</p>
  <p>Thank you for partnering with us in this mission.</p>
  
  <p style="margin-top:24px;">Warm regards,<br>
  <strong>Team Saksham Bharti</strong><br>
  <a href="https://www.sakshambharti.org" style="color:#2d4c9d;">www.sakshambharti.org</a></p>
</div>
HTML;

// 11. Company Status: On-Hold / Regret
$company_rejected_html = <<<'HTML'
<div style="font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:650px;margin:auto;padding:22px;border:1px solid #e2e8f0;border-radius:10px;background:#ffffff;">
  <p>Dear <strong>{contact_person}</strong>,</p>
  <p>Thank you for registering <strong>{company_name}</strong> for {event_name}.</p>
  <p>We appreciate your interest in participating as an employer partner. At this moment, based on venue capacity or profile alignment, your registration has been placed on <strong>Waitlist / Pending Review</strong>.</p>
  <p>Our coordinators will get in touch should additional slots become available.</p>
  <p>Thank you for your understanding and ongoing support of Saksham Bharti.</p>
  <p style="margin-top:24px;">Warm regards,<br><strong>Team Saksham Bharti</strong></p>
</div>
HTML;

// 12. Company Pre-Fair Reminder & Logistics
$company_reminder_html = <<<'HTML'
<div style="font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:650px;margin:auto;padding:22px;border:1px solid #e2e8f0;border-radius:10px;background:#ffffff;">
  <div style="text-align:center;border-bottom:2px solid #1a2242;padding-bottom:15px;margin-bottom:20px;">
    <h2 style="color:#1a2242;margin:0;">Employer Briefing &amp; Logistics</h2>
    <p style="color:#4a5568;margin:4px 0 0;">{event_name} — {event_date}</p>
  </div>
  <p>Dear <strong>{contact_person}</strong>,</p>
  <p>This is a quick briefing for <strong>{company_name}</strong> regarding the upcoming Job Fair taking place on <strong>{event_date}</strong> ({event_time}).</p>
  
  <div style="background:#f8fafc;padding:16px;border-radius:8px;border:1px solid #e2e8f0;margin:18px 0;">
    <h4 style="margin:0 0 10px;color:#1a2242;">Key Event Guidelines for Employers:</h4>
    <ul style="margin:0;padding-left:20px;line-height:1.7;">
      <li><strong>Reporting Time:</strong> Please have your interview panel arrive 30 minutes prior to start time for booth setup.</li>
      <li><strong>Facilities Provided:</strong> Dedicated interview table, chairs, candidate flow assistance, and refreshments.</li>
      <li><strong>Recruiter Portal:</strong> Please bring a laptop/tablet to access <a href="{dashboard_url}">{dashboard_url}</a> and mark candidate selections in real-time.</li>
    </ul>
  </div>
  
  <p>Should you need any assistance on the event day, our venue team will be on hand to assist you.</p>
  <p style="margin-top:24px;">Warm regards,<br><strong>Team Saksham Bharti</strong></p>
</div>
HTML;

// 13. General Event Announcement
$general_announcement_html = <<<'HTML'
<div style="font-family:Arial,sans-serif;color:#333;line-height:1.6;max-width:650px;margin:auto;padding:22px;border:1px solid #e2e8f0;border-radius:10px;background:#ffffff;">
  <div style="text-align:center;border-bottom:2px solid #1a2242;padding-bottom:15px;margin-bottom:20px;">
    <h2 style="color:#1a2242;margin:0;">Saksham Bharti Announcement</h2>
    <p style="color:#4a5568;margin:4px 0 0;">{event_name} — {event_date}</p>
  </div>
  <p>Dear <strong>{name}</strong>,</p>
  <p>We are delighted to announce that <strong>{event_name}</strong> will be held on <strong>{event_date}</strong> ({event_time}).</p>
  
  <p>This flagship initiative connects hundreds of skilled candidates with prospective employers across diverse industries.</p>
  
  <div style="background:#f8fafc;padding:16px;border-radius:8px;border:1px solid #e2e8f0;margin:18px 0;">
    <h4 style="margin:0 0 10px;color:#1a2242;">Participating Centers & Venues:</h4>
    {venues_list}
  </div>
  
  <p>We invite all stakeholders, volunteers, and supporters to join hands with us in making this initiative an impactful success.</p>
  <p style="margin-top:24px;">Warm regards,<br>
  <strong>Team Saksham Bharti</strong><br>
  <a href="https://www.sakshambharti.org" style="color:#2d4c9d;">www.sakshambharti.org</a></p>
</div>
HTML;

// ─────────────────────────────────────────────────────────────
// TEMPLATES DEFINITION ARRAY
// ─────────────────────────────────────────────────────────────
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
        'title' => 'Candidate WhatsApp Registration Message',
        'category' => 'Candidate',
        'message_type' => 'whatsapp',
        'subject' => '',
        'from_name' => '',
        'from_email' => '',
        'reply_to' => '',
        'cc_emails' => '',
        'bcc_emails' => '',
        'body_content' => $candidate_whatsapp,
        'available_placeholders' => '{name}, {registration_id}, {event_name}, {event_date}, {event_time}, {center}',
        'is_active' => 1,
        'is_system' => 1
    ],
    [
        'template_key' => 'candidate_admin_alert_email',
        'title' => 'Candidate New Registration Alert (To Admin)',
        'category' => 'Candidate',
        'message_type' => 'email',
        'subject' => 'New Candidate Registration #{registration_id}: {name} ({center})',
        'from_name' => 'Saksham Bharti Portal',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $candidate_admin_alert_html,
        'available_placeholders' => '{name}, {registration_id}, {email}, {phone}, {state}, {district}, {pin_code}, {category}, {center}, {job_preferences}, {submission_date}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'candidate_selected_email',
        'title' => 'Candidate Shortlisted / Selection Notification',
        'category' => 'Candidate',
        'message_type' => 'email',
        'subject' => 'Congratulations {name}! Update on your Job Fair Interview (ID: {registration_id})',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $candidate_selected_html,
        'available_placeholders' => '{name}, {registration_id}, {event_name}, {status}, {company_name}, {contact_person}, {phone}, {email}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'candidate_reminder_email',
        'title' => 'Candidate Pre-Event Reminder Email',
        'category' => 'Candidate',
        'message_type' => 'email',
        'subject' => 'Reminder: Upcoming Saksham Bharti Job Fair on {event_date} (ID: {registration_id})',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => '',
        'body_content' => $candidate_reminder_html,
        'available_placeholders' => '{name}, {registration_id}, {event_name}, {event_date}, {event_time}, {center}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'candidate_reminder_whatsapp',
        'title' => 'Candidate Pre-Event Reminder WhatsApp Message',
        'category' => 'Candidate',
        'message_type' => 'whatsapp',
        'subject' => '',
        'from_name' => '',
        'from_email' => '',
        'reply_to' => '',
        'cc_emails' => '',
        'bcc_emails' => '',
        'body_content' => $candidate_reminder_whatsapp,
        'available_placeholders' => '{name}, {registration_id}, {event_name}, {event_date}, {event_time}, {center}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'company_registration_email',
        'title' => 'Company Registration Confirmation & Invitation',
        'category' => 'Company',
        'message_type' => 'email',
        'subject' => 'Confirmation & Invitation: Saksham Aajivika Job Fair - {company_name}',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $company_email_html,
        'available_placeholders' => '{contact_person}, {company_name}, {email}, {phone}, {location}, {event_name}, {event_date}, {event_time}, {venues_list}, {dashboard_url}',
        'is_active' => 1,
        'is_system' => 1
    ],
    [
        'template_key' => 'company_admin_alert_email',
        'title' => 'Company New Registration Alert (To Admin)',
        'category' => 'Company',
        'message_type' => 'email',
        'subject' => 'New Company Registration: {company_name} (Contact: {contact_person})',
        'from_name' => 'Saksham Bharti Portal',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $company_admin_alert_html,
        'available_placeholders' => '{company_name}, {contact_person}, {email}, {phone}, {location}, {event_name}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'company_special_invite_email',
        'title' => 'Company Corporate Invitation Letter (Admin "Send Invite")',
        'category' => 'Company',
        'message_type' => 'email',
        'subject' => 'Invitation: Join as Employer Partner at {event_name} - Saksham Bharti',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $company_special_invite_html,
        'available_placeholders' => '{contact_person}, {company_name}, {email}, {event_name}, {event_date}, {event_time}, {venues_list}, {reg_link}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'company_status_approved_email',
        'title' => 'Company Participation Approved Notification',
        'category' => 'Company',
        'message_type' => 'email',
        'subject' => 'Participation Approved: Welcome to {event_name} - {company_name}',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $company_approved_html,
        'available_placeholders' => '{contact_person}, {company_name}, {event_name}, {event_date}, {event_time}, {dashboard_url}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'company_status_rejected_email',
        'title' => 'Company Participation Status: On-Hold / Regret',
        'category' => 'Company',
        'message_type' => 'email',
        'subject' => 'Update regarding your participation at {event_name} - {company_name}',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $company_rejected_html,
        'available_placeholders' => '{contact_person}, {company_name}, {event_name}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'company_reminder_email',
        'title' => 'Company Event Logistics & Pre-Fair Reminder',
        'category' => 'Company',
        'message_type' => 'email',
        'subject' => 'Important: Logistics & Event Details for {event_name} - {company_name}',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $company_reminder_html,
        'available_placeholders' => '{contact_person}, {company_name}, {event_name}, {event_date}, {event_time}, {venues_list}, {dashboard_url}',
        'is_active' => 1,
        'is_system' => 0
    ],
    [
        'template_key' => 'general_event_announcement',
        'title' => 'General Event Announcement / Volunteer Broadcast',
        'category' => 'General',
        'message_type' => 'email',
        'subject' => 'Announcement: {event_name} on {event_date} - Saksham Bharti',
        'from_name' => 'Saksham Bharti',
        'from_email' => 'updates@sakshambharti.org',
        'reply_to' => 'info@sakshambharti.org',
        'cc_emails' => '',
        'bcc_emails' => 'sanjay.arora@sakashmbhartifoundation.org',
        'body_content' => $general_announcement_html,
        'available_placeholders' => '{name}, {event_name}, {event_date}, {event_time}, {venues_list}',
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
    subject = VALUES(subject),
    from_name = VALUES(from_name),
    from_email = VALUES(from_email),
    reply_to = VALUES(reply_to),
    cc_emails = VALUES(cc_emails),
    bcc_emails = VALUES(bcc_emails),
    body_content = VALUES(body_content),
    available_placeholders = VALUES(available_placeholders)");

foreach ($templates as $t) {
    $tpl_stmt->execute([
        $t['template_key'], $t['title'], $t['category'], $t['message_type'],
        $t['subject'], $t['from_name'], $t['from_email'], $t['reply_to'],
        $t['cc_emails'], $t['bcc_emails'], $t['body_content'],
        $t['available_placeholders'], $t['is_active'], $t['is_system']
    ]);
    echo "Upserted template: {$t['template_key']} ({$t['title']})\n";
}

echo "All 13 Job Fair message templates updated successfully!\n";
