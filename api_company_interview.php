<?php
// api_company_interview.php
session_start();
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once 'backend/config/db.php';
require_once 'backend/includes/functions.php';
require_once 'includes/candidate_search_helper.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['company_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized. Please login again.']);
    exit;
}

$action = $_REQUEST['action'] ?? '';
$company_id = (int)$_SESSION['company_id'];
$company_name = $_SESSION['company_name'] ?? '';

/**
 * Format candidate row for Company Portal responses.
 */
function format_company_candidate(array $c) {
    return [
        'id'               => (int)$c['id'],
        'registration_id'  => sb_format_candidate_reg_id($c),
        'name'             => $c['name'] ?? '',
        'father_name'      => $c['father_name'] ?? '',
        'email'            => $c['email'] ?? '',
        'phone'            => $c['phone'] ?? '',
        'center'           => $c['center'] ?? '',
        'education'        => $c['education'] ?? '',
        'job_preference_1' => $c['job_pref_1'] ?? ($c['job_preference_1'] ?? ''),
        'job_preference_2' => $c['job_pref_2'] ?? ($c['job_preference_2'] ?? ''),
        'job_preference_3' => $c['job_pref_3'] ?? ($c['job_preference_3'] ?? ''),
    ];
}

if ($action === 'search') {
    $id    = intval($_REQUEST['id'] ?? 0);
    $query = trim($_REQUEST['query'] ?? '');
    $mode  = trim($_REQUEST['mode'] ?? '');

    if ($id <= 0 && $query === '') {
        echo json_encode(['success' => false, 'error' => 'Empty search query.']);
        exit;
    }

    try {
        if ($id > 0) {
            $stmt = $pdo->prepare("SELECT id, registration_id, name, father_name, email, phone, center, education, job_pref_1, job_pref_2, job_pref_3 FROM jobfair_registrations WHERE id = ? LIMIT 1");
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                echo json_encode(['success' => false, 'error' => 'Candidate not found.']);
                exit;
            }

            $istmt = $pdo->prepare("SELECT status, notes FROM company_interviews WHERE company_id = ? AND candidate_id = ?");
            $istmt->execute([$company_id, $row['id']]);
            $interview = $istmt->fetch(PDO::FETCH_ASSOC);

            echo json_encode([
                'success'   => true,
                'candidate' => format_company_candidate($row),
                'interview' => $interview ?: null
            ]);
            exit;
        }

        // Strict ID/phone/Aadhaar first unless in live list mode
        if ($mode === 'list') {
            $matches = sb_search_jobfair_candidates($pdo, $query, 25, true);
        } else {
            $matches = sb_search_jobfair_candidates($pdo, $query, 15, false);
            if (empty($matches)) {
                $matches = sb_search_jobfair_candidates($pdo, $query, 25, true);
            }
        }

        if (empty($matches)) {
            echo json_encode(['success' => false, 'error' => 'Candidate not found. Try searching by Name, 10-digit Phone, Aadhaar, or Registration ID.']);
            exit;
        }

        if ($mode !== 'list' && count($matches) === 1) {
            $c = $matches[0];
            $istmt = $pdo->prepare("SELECT status, notes FROM company_interviews WHERE company_id = ? AND candidate_id = ?");
            $istmt->execute([$company_id, $c['id']]);
            $interview = $istmt->fetch(PDO::FETCH_ASSOC);

            echo json_encode([
                'success'   => true,
                'candidate' => format_company_candidate($c),
                'interview' => $interview ?: null
            ]);
            exit;
        }

        // Fetch existing interview statuses for these candidates at this company
        $ids = array_map(fn($r) => (int)$r['id'], $matches);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $statusMap = [];
        $istmt = $pdo->prepare("SELECT candidate_id, status FROM company_interviews WHERE company_id = ? AND candidate_id IN ({$placeholders})");
        $istmt->execute(array_merge([$company_id], $ids));
        foreach ($istmt->fetchAll(PDO::FETCH_ASSOC) as $ir) {
            $statusMap[(int)$ir['candidate_id']] = $ir['status'];
        }

        $list = array_map(function($r) use ($statusMap) {
            $item = format_company_candidate($r);
            $item['interview_status'] = $statusMap[$item['id']] ?? null;
            return $item;
        }, $matches);

        echo json_encode([
            'success'    => true,
            'multiple'   => true,
            'candidates' => $list
        ]);
    } catch (PDOException $e) {
        error_log("Company Search Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'System error during search.']);
    }
    exit;
}

if ($action === 'update') {
    $candidate_id = intval($_POST['candidate_id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    
    if ($candidate_id <= 0 || empty($status)) {
        echo json_encode(['success' => false, 'error' => 'Invalid parameters.']);
        exit;
    }
    
    try {
        // Upsert interview record
        $stmt = $pdo->prepare("
            INSERT INTO company_interviews (company_id, candidate_id, status, notes) 
            VALUES (?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE status = VALUES(status), notes = VALUES(notes)
        ");
        $stmt->execute([$company_id, $candidate_id, $status, $notes]);
        
        // Fetch candidate details to send email
        $cstmt = $pdo->prepare("SELECT name, email FROM jobfair_registrations WHERE id = ?");
        $cstmt->execute([$candidate_id]);
        $candidate = $cstmt->fetch(PDO::FETCH_ASSOC);
        
        if ($candidate && !empty($candidate['email'])) {
            $subject = "Interview Status Update - " . htmlspecialchars($company_name);
            $color = '#2346a6';
            if ($status === 'Selected') $color = '#198754';
            if ($status === 'Rejected') $color = '#dc3545';
            
            $body_html = "
                <p>Dear <strong>" . htmlspecialchars($candidate['name']) . "</strong>,</p>
                <p>We are writing to inform you that your interview status with <strong>" . htmlspecialchars($company_name) . "</strong> has been updated.</p>
                <div style='background-color:#f8f9fa; padding:20px; border-radius:8px; border-left:5px solid $color; margin:20px 0;'>
                    <h3 style='margin:0; color:$color;'>Status: $status</h3>
                </div>
                <p>If you have any questions, please contact the Saksham Bharti helpdesk or the company representative directly.</p>
                <p>Best Regards,<br><strong>Saksham Bharti Team</strong></p>
            ";
            
            send_user_email($candidate['email'], $candidate['name'], $subject, $body_html);
        }
        
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        error_log("Update Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'System error saving interview status.']);
    }
    exit;
}

if ($action === 'stats') {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total,
                SUM(status = 'Selected') as selected,
                SUM(status = 'Shortlisted') as shortlisted,
                SUM(status = 'Rejected') as rejected
            FROM company_interviews WHERE company_id = ?
        ");
        $stmt->execute([$company_id]);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'stats' => $stats]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'DB error.']);
    }
    exit;
}

if ($action === 'list') {
    try {
        $stmt = $pdo->prepare("
            SELECT ci.status, ci.notes, ci.updated_at,
                   jr.id, jr.name, jr.phone, jr.education, jr.job_pref_1, jr.job_pref_2, jr.job_pref_3,
                   COALESCE(NULLIF(jr.registration_id, ''), LPAD(jr.id, 4, '0')) as registration_id
            FROM company_interviews ci
            JOIN jobfair_registrations jr ON jr.id = ci.candidate_id
            WHERE ci.company_id = ?
            ORDER BY ci.updated_at DESC
        ");
        $stmt->execute([$company_id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'candidates' => $rows]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'DB error.']);
    }
    exit;
}

if ($action === 'report') {
    try {
        $stmt = $pdo->prepare("
            SELECT ci.status, ci.notes, ci.updated_at,
                   jr.name, jr.phone, jr.education, jr.job_pref_1, jr.job_pref_2, jr.job_pref_3,
                   COALESCE(NULLIF(jr.registration_id, ''), CONCAT('SB2026-', jr.id)) as registration_id
            FROM company_interviews ci
            JOIN jobfair_registrations jr ON jr.id = ci.candidate_id
            WHERE ci.company_id = ?
            ORDER BY ci.status, jr.name
        ");
        $stmt->execute([$company_id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Override content type for CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="interview_report_' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Registration ID', 'Name', 'Phone', 'Education', 'Job Pref 1', 'Job Pref 2', 'Job Pref 3', 'Status', 'Notes', 'Updated At']);
        foreach ($rows as $row) {
            fputcsv($out, [
                $row['registration_id'], $row['name'], $row['phone'], $row['education'],
                $row['job_pref_1'], $row['job_pref_2'], $row['job_pref_3'],
                $row['status'], $row['notes'], $row['updated_at']
            ]);
        }
        fclose($out);
    } catch (PDOException $e) {
        echo "Error generating report.";
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action.']);
?>
