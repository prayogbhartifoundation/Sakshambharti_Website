<?php
// api_frontdesk.php
session_start();
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once 'backend/config/db.php';
require_once 'includes/candidate_search_helper.php';

header('Content-Type: application/json; charset=utf-8');

$isAdmin = isset($_SESSION['admin_id']);
$isFrontDesk = isset($_SESSION['frontdesk_logged_in']);

if (!$isAdmin && !$isFrontDesk) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized.']);
    exit;
}

$action = $_REQUEST['action'] ?? '';

/**
 * Format a candidate row consistently for frontdesk UI responses.
 */
function format_frontdesk_candidate(array $c) {
    $is_attended = (!empty($c['attended']) && (int)$c['attended'] === 1)
                || (!empty($c['attendance_status']) && (int)$c['attendance_status'] === 1);

    return [
        'id'              => (int)$c['id'],
        'registration_id' => sb_format_candidate_reg_id($c),
        'name'            => $c['name'] ?? '',
        'father_name'     => $c['father_name'] ?? '',
        'email'           => $c['email'] ?? '',
        'phone'           => $c['phone'] ?? '',
        'aadhar_number'   => $c['aadhar_number'] ?? '',
        'center'          => $c['center'] ?? '',
        'education'       => $c['education'] ?? '',
        'category'        => $c['category'] ?? '',
        'job_pref_1'      => $c['job_pref_1'] ?? '',
        'status'          => $c['status'] ?? 'Pending',
        'is_attended'     => $is_attended,
    ];
}

if ($action === 'stats') {
    try {
        $total = (int)$pdo->query("SELECT COUNT(*) FROM jobfair_registrations")->fetchColumn();
        $attended = (int)$pdo->query("SELECT COUNT(*) FROM jobfair_registrations WHERE COALESCE(attended, 0) = 1 OR COALESCE(attendance_status, 0) = 1")->fetchColumn();

        echo json_encode(['success' => true, 'total' => $total, 'attended' => $attended]);
    } catch (PDOException $e) {
        error_log("FrontDesk Stats Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'DB Error']);
    }
    exit;
}

if ($action === 'search') {
    $query = trim($_REQUEST['query'] ?? '');
    if ($query === '') {
        echo json_encode(['success' => true, 'candidates' => []]);
        exit;
    }

    try {
        $rows = sb_search_jobfair_candidates($pdo, $query, 25, true);
        echo json_encode(['success' => true, 'candidates' => array_map('format_frontdesk_candidate', $rows)]);
    } catch (PDOException $e) {
        error_log("FrontDesk Search Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Failed to search candidates.']);
    }
    exit;
}

if ($action === 'mark') {
    $id    = intval($_POST['id'] ?? 0);
    $query = trim($_POST['query'] ?? '');

    if ($id <= 0 && $query === '') {
        echo json_encode(['success' => false, 'error' => 'Search query or candidate ID is empty.']);
        exit;
    }

    try {
        $candidate = null;

        if ($id > 0) {
            $stmt = $pdo->prepare("SELECT id, registration_id, name, father_name, email, phone, aadhar_number, center, education, category, job_pref_1, status, attended, attendance_status FROM jobfair_registrations WHERE id = ? LIMIT 1");
            $stmt->execute([$id]);
            $candidate = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Try strict ID/phone/aadhaar match first; fall back to name/email search if none found
            $matches = sb_search_jobfair_candidates($pdo, $query, 10, false);
            if (empty($matches)) {
                $matches = sb_search_jobfair_candidates($pdo, $query, 10, true);
            }

            if (count($matches) === 1) {
                $candidate = $matches[0];
            } elseif (count($matches) > 1) {
                echo json_encode([
                    'success'    => false,
                    'multiple'   => true,
                    'candidates' => array_map('format_frontdesk_candidate', $matches),
                    'error'      => 'Multiple matching candidates found. Please select the exact candidate from the list.'
                ]);
                exit;
            }
        }

        if (!$candidate) {
            echo json_encode(['success' => false, 'error' => 'Candidate not found. Try searching by Name, 10-digit Phone, Aadhaar, or Registration ID.']);
            exit;
        }

        $formatted = format_frontdesk_candidate($candidate);
        if ($formatted['is_attended']) {
            echo json_encode([
                'success'          => false,
                'already_attended' => true,
                'candidate'        => $formatted,
                'error'            => 'Candidate is already marked as attended.'
            ]);
            exit;
        }

        $ustmt = $pdo->prepare("UPDATE jobfair_registrations SET attended = 1, attendance_status = 1 WHERE id = ?");
        $ustmt->execute([$candidate['id']]);
        $formatted['is_attended'] = true;

        echo json_encode(['success' => true, 'candidate' => $formatted]);
    } catch (PDOException $e) {
        error_log("FrontDesk API Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'System error.']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action.']);
?>
