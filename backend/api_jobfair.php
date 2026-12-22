<?php
// backend/api_jobfair.php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
session_start();

require_once 'config/db.php';

if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['error'=>true,'message'=>'Unauthorized']);
    exit;
}

if (!isset($pdo) || !($pdo instanceof PDO)) {
    http_response_code(500);
    echo json_encode(['error'=>true,'message'=>'DB connection error']);
    exit;
}

/* --------------------------------------------------
   ACTION
-------------------------------------------------- */

$action = $_REQUEST['action'] ?? 'list';

/* ==================================================
   STATS (CHART DATA)
================================================== */
if ($action === 'stats') {
    $year = trim($_POST['year'] ?? '');
    $month = trim($_POST['month'] ?? '');
    $params = [];
    $whereYear = "";
    if ($year !== '') {
        $whereYear .= " AND YEAR(created_at) = ?";
        $params[] = $year;
    }
    if ($month !== '') {
        $whereYear .= " AND MONTH(created_at) = ?";
        $params[] = $month;
    }

    // 1. Trend (Registrations by Month)
    $trend_sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM jobfair_registrations WHERE 1=1 $whereYear GROUP BY month ORDER BY month ASC";
    $trend_stmt = $pdo->prepare($trend_sql);
    $trend_stmt->execute($params);
    $trend = $trend_stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. Status Distribution
    $status_sql = "SELECT COALESCE(status, 'Pending') as status, COUNT(*) as count FROM jobfair_registrations WHERE 1=1 $whereYear GROUP BY status";
    $status_stmt = $pdo->prepare($status_sql);
    $status_stmt->execute($params);
    $status_dist = $status_stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Center Distribution
    $center_sql = "SELECT center, COUNT(*) as count FROM jobfair_registrations WHERE 1=1 $whereYear AND center != '' GROUP BY center";
    $center_stmt = $pdo->prepare($center_sql);
    $center_stmt->execute($params);
    $center_dist = $center_stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'trend' => $trend,
        'status' => $status_dist,
        'center' => $center_dist
    ]);
    exit;
}

/* ==================================================
   LIST (SEARCH FIXED)
================================================== */
if ($action === 'list') {
    $q        = trim($_POST['q'] ?? '');
    $reg_id   = trim($_POST['reg_id'] ?? '');   // now accepts string reg ID like SB202512001
    $year     = trim($_POST['year'] ?? '');
    $month    = trim($_POST['month'] ?? '');
    $batch    = trim($_POST['batch'] ?? '');    // 'dec2025' | 'today' | ''

    $sql = "
        SELECT 
            jr.*,
            COALESCE(jr.status,'') AS status
        FROM jobfair_registrations jr
        WHERE 1=1
    ";

    $params = [];

    // Batch filter (replaces year/month when set)
    if ($batch === 'dec2025') {
        $sql .= " AND YEAR(jr.created_at) = 2025 AND MONTH(jr.created_at) = 12";
    } elseif ($batch === 'today') {
        $sql .= " AND DATE(jr.created_at) = CURDATE()";
    } else {
        if ($year !== '') {
            $sql .= " AND YEAR(jr.created_at) = ?";
            $params[] = $year;
        }
        if ($month !== '') {
            $sql .= " AND MONTH(jr.created_at) = ?";
            $params[] = $month;
        }
    }

    // Exact Registration ID (highest priority)
    if ($reg_id !== '') {
        $sql .= " AND jr.registration_id = ?";
        $params[] = $reg_id;
    }
    // Universal search (Name / Email / Phone / Aadhaar / etc.)
    elseif ($q !== '') {
        $sql .= "
            AND (
                jr.name LIKE ?
                OR jr.email LIKE ?
                OR jr.phone LIKE ?
                OR jr.aadhar_number LIKE ?
                OR jr.pin_code LIKE ?
                OR jr.center LIKE ?
                OR jr.reference_by LIKE ?
                OR jr.education_stream LIKE ?
                OR jr.job_pref_1 LIKE ?
                OR jr.job_pref_2 LIKE ?
                OR jr.job_pref_3 LIKE ?
                OR COALESCE(jr.status,'') LIKE ?
                OR jr.company LIKE ?
                OR jr.job_category LIKE ?
                OR jr.registration_id LIKE ?
                OR jr.category LIKE ?
                OR jr.state LIKE ?
            )
        ";

        $like = "%{$q}%";
        for ($i = 0; $i < 17; $i++) {
            $params[] = $like;
        }
    }

    $sql .= " ORDER BY jr.created_at DESC LIMIT 1000";

    $stmt = $pdo->prepare($sql);
    if (!$stmt) {
        error_log("LIST prepare failed: \nSQL: ".$sql);
        echo json_encode(['error'=>true,'message'=>'DB prepare failed']);
        exit;
    }

    try {
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("LIST execute failed: ".$e->getMessage());
        echo json_encode(['error'=>true,'message'=>'DB execute failed']);
        exit;
    }

    // 🔹 Ensure defaults
    foreach ($rows as &$r) {
        $r['status']   = $r['status'] ?? '';
        $r['company']  = $r['company'] ?? '';
        $r['comments'] = $r['comments'] ?? '';
        $r['attended'] = intval($r['attended'] ?? 0);
    }

    // 🔹 Stats
    $stats = [
        'total' => (int)$pdo->query("SELECT COUNT(*) FROM jobfair_registrations")->fetchColumn(),
        'attended_count' => (int)$pdo->query("SELECT COUNT(*) FROM jobfair_registrations WHERE attended=1")->fetchColumn(),
        'status_counts' => []
    ];

    $rs = $pdo->query("SELECT COALESCE(status,'') s, COUNT(*) c FROM jobfair_registrations GROUP BY COALESCE(status,'')");
    while ($x = $rs->fetch(PDO::FETCH_ASSOC)) {
        $stats['status_counts'][$x['s']] = (int)$x['c'];
    }

    echo json_encode([
        'error' => false,
        'rows'  => $rows,
        'stats' => $stats
    ]);
    exit;
}

/* ==================================================
   UPDATE (ATTENDANCE SAFE)
================================================== */
if ($action === 'update') {
    $id    = intval($_POST['id'] ?? 0);
    $field = $_POST['field'] ?? '';
    $value = $_POST['value'] ?? '';

    $allowed = ['status','company','comments','job_category','attended'];
    if (!$id || !in_array($field, $allowed)) {
        echo json_encode(['success'=>false,'error'=>'invalid']);
        exit;
    }

    $sql = "UPDATE jobfair_registrations SET {$field}=? WHERE id=?";
    $stmt = $pdo->prepare($sql);

    if ($field === 'attended') {
        $v = ($value == '1' || $value === 1 || $value === 'true' || $value === 'on') ? 1 : 0;
        $success = $stmt->execute([$v, $id]);
    } else {
        $success = $stmt->execute([$value, $id]);
    }

    if ($success) {
        echo json_encode(['success'=>true]);
    } else {
        echo json_encode(['success'=>false,'error'=>'Update failed']);
    }
    exit;
}

// BULK UPDATE
if ($action === 'bulk_update') {
    $ids = $_POST['ids'] ?? '';
    $field = $_POST['field'] ?? '';
    $value = $_POST['value'] ?? '';
    $allowed = ['status','company','comments','job_category','attended'];
    if ($ids === '' || !in_array($field,$allowed)) { echo json_encode(['success'=>false,'error'=>'invalid']); exit; }
    $idArr = array_filter(array_map('intval', explode(',',$ids)));
    if (!$idArr) { echo json_encode(['success'=>false,'error'=>'no ids']); exit; }

    $placeholders = implode(',', array_fill(0, count($idArr), '?'));
    $sql = "UPDATE jobfair_registrations SET {$field} = ? WHERE id IN ({$placeholders})";
    $stmt = $pdo->prepare($sql);

    if ($field === 'attended') {
        $v = ($value == '1' || $value === 1 || $value === 'true' || $value === 'on') ? 1 : 0;
        $bind_params = array_merge([$v], $idArr);
    } else {
        $bind_params = array_merge([$value], $idArr);
    }

    if ($stmt->execute($bind_params)) {
        echo json_encode(['success'=>true]);
    } else {
        echo json_encode(['success'=>false,'error'=>'Bulk update failed']);
    }
    exit;
}
    
// HISTORY LIST
if ($action === 'history_list') {
    $reg_id = intval($_REQUEST['reg_id'] ?? 0);
    if (!$reg_id) {
        echo json_encode(['error'=>true,'message'=>'Missing reg_id']);
        exit;
    }
    $stmt = $pdo->prepare("SELECT id, reg_id, status, company, job_category, comments, changed_by, created_at FROM job_status_history WHERE reg_id = ? ORDER BY created_at DESC");
    $stmt->execute([$reg_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['error'=>false,'rows'=>$rows]);
    exit;
}

// HISTORY ADD
if ($action === 'history_add') {
    $reg_id = intval($_REQUEST['reg_id'] ?? 0);
    $status = trim($_REQUEST['status'] ?? '');
    $company = trim($_REQUEST['company'] ?? '');
    $job_category = trim($_REQUEST['job_category'] ?? '');
    $comments = trim($_REQUEST['comments'] ?? '');
    if (!$reg_id || !$status) {
        echo json_encode(['success'=>false,'error'=>'Missing reg_id or status']);
        exit;
    }
    $changed_by = $_SESSION['admin_username'] ?? 'admin';
    $stmt = $pdo->prepare("INSERT INTO job_status_history (reg_id, status, company, job_category, comments, changed_by, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    if ($stmt->execute([$reg_id, $status, $company, $job_category, $comments, $changed_by])) {
        echo json_encode(['success'=>true,'id'=>$pdo->lastInsertId()]);
    } else {
        echo json_encode(['success'=>false,'error'=>'Failed to add history']);
    }
    exit;
}

// HISTORY DELETE
if ($action === 'history_delete') {
    $hist_id = intval($_REQUEST['hist_id'] ?? 0);
    if (!$hist_id) {
        echo json_encode(['success'=>false,'error'=>'Missing hist_id']);
        exit;
    }
    $stmt = $pdo->prepare("DELETE FROM job_status_history WHERE id = ?");
    $stmt->execute([$hist_id]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success'=>true]);
    } else {
        echo json_encode(['success'=>false,'error'=>'Not found']);
    }
    exit;
}



/* ==================================================
   EXPORT CSV (GET)
================================================== */
if ($action === 'export_csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=registrations_export_'.date('Ymd_His').'.csv');

    $q = trim($_GET['q'] ?? '');
    $center = $_GET['center'] ?? '';
    $status = $_GET['status'] ?? '';
    $stream = trim($_GET['stream'] ?? '');
    $phone = trim($_GET['phone'] ?? '');
    $year = trim($_GET['year'] ?? '');
    $month = trim($_GET['month'] ?? '');

    $sql = "SELECT * FROM jobfair_registrations WHERE 1=1";
    $params = [];
    if ($year !== '') { 
        $sql .= " AND YEAR(created_at) = ?"; 
        $params[] = $year; 
    }
    if ($month !== '') { 
        $sql .= " AND MONTH(created_at) = ?"; 
        $params[] = $month; 
    }
    if ($q !== '') { 
        $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)"; 
        $like="%$q%"; 
        $params[]=$like;$params[]=$like;$params[]=$like; 
    }
    if ($center !== '') { 
        $sql .= " AND center = ?"; 
        $params[]=$center; 
    }
    if ($status !== '') { 
        $sql .= " AND COALESCE(status,'') = ?"; 
        $params[]=$status; 
    }
    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    if ($stmt === false) { 
        http_response_code(500); 
        echo "DB prepare error"; 
        exit; 
    }
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // prepare history statement once
    $hist_stmt = $pdo->prepare("SELECT status, company, job_category, comments FROM job_status_history WHERE reg_id = ? ORDER BY created_at ASC");
    if ($hist_stmt === false) {
        http_response_code(500);
        echo "DB prepare error (history)";
        exit;
    }

    $out = fopen('php://output', 'w');

    // Header only up to amount (first 27 columns)
    $reg_headers = [
        'id','attended','name','email','phone','pin_code','aadhar_number','education_stream','father_name','dob','gender','category','res_address','permanent_address','district','state','center',
        'academic_qualification','education_stream','additional_qualification','experienced','experience_details','job_pref_1','job_pref_2','job_pref_3',
        'other_notes','reference_by','decl_date','decl_place','amount'
    ];
    fputcsv($out, $reg_headers);

    foreach ($rows as $r) {
        // build base columns
        $row = [
            $r['id'],$r['attended'],$r['name'],$r['email'],$r['phone'],$r['pin_code'],$r['aadhar_number'],$r['education_stream'],$r['father_name'],$r['dob'],$r['gender'],$r['category'] ?? 'General',$r['res_address'],$r['permanent_address'] ?? '',$r['district'],$r['state'] ?? '',$r['center'],
            $r['education'],$r['education_stream'] ?? '',$r['additional_qualification'] ?? '',$r['experienced'],$r['experience_details'],$r['job_pref_1'],$r['job_pref_2'],$r['job_pref_3'],
            $r['other_notes'],$r['reference_by'] ?? '',$r['decl_date'],$r['decl_place'],$r['amount']
        ];

        // append current status/company/job_category/comments
        $row[] = $r['status'] ?? '';
        $row[] = $r['company'] ?? '';
        $row[] = $r['job_category'] ?? '';
        $row[] = $r['comments'] ?? '';

        // fetch history entries
        $history = [];
        if ($hist_stmt->execute([$r['id']])) {
            $history = $hist_stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        foreach ($history as $hr) {
            $row[] = $hr['status'] ?? '';
            $row[] = $hr['company'] ?? '';
            $row[] = $hr['job_category'] ?? '';
            $row[] = $hr['comments'] ?? '';
        }

        fputcsv($out, $row);
    }

    // Platform Attribution & Copyright Notice
    fputcsv($out, []);
    fputcsv($out, ['# Attribution & Legal Notice: Developed & Maintained by Prayogbharti Foundation (https://prayogbharti.org/) - A Research, Development & Technology Organization. (c) ' . date('Y') . ' Prayogbharti Foundation. All Rights Reserved. Protected under Indian Copyright Act, 1957 & DPDP Act, 2023.']);

    fclose($out);
    exit;
}

/* ==================================================
   PRINT VIEW
================================================== */
if ($action === 'printview') {
    $q = trim($_GET['q'] ?? '');
    $center = $_GET['center'] ?? '';
    $status = $_GET['status'] ?? '';
    $year = trim($_GET['year'] ?? '');
    $month = trim($_GET['month'] ?? '');

    $sql = "SELECT * FROM jobfair_registrations WHERE 1=1";
    $params = [];
    if ($year !== '') { 
        $sql .= " AND YEAR(created_at) = ?"; 
        $params[] = $year; 
    }
    if ($month !== '') { 
        $sql .= " AND MONTH(created_at) = ?"; 
        $params[] = $month; 
    }
    if ($q !== '') { 
        $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)"; 
        $like="%$q%"; 
        $params[]=$like;$params[]=$like;$params[]=$like; 
    }
    if ($center !== '') { 
        $sql .= " AND center = ?"; 
        $params[]=$center; 
    }
    if ($status !== '') { 
        $sql .= " AND COALESCE(status,'') = ?"; 
        $params[]=$status; 
    }
    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    if ($stmt === false) { 
        http_response_code(500); 
        echo "DB prepare error"; 
        exit; 
    }
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // prepare history statement once
    $hist_stmt = $pdo->prepare("SELECT status, company, job_category, comments, created_at FROM job_status_history WHERE reg_id = ? ORDER BY created_at ASC");
    if ($hist_stmt === false) {
        http_response_code(500);
        echo "DB prepare error (history)";
        exit;
    }

    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Printable Registrations</title>';
    echo '<style>body{font-family:Arial;padding:18px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:6px;font-size:12px}th{background:#f5f5f5;text-align:left}td{vertical-align:top}</style>';
    echo '</head><body><h2>Registrations</h2><table><thead><tr>';

    // Fixed header (27 base columns + current status row + sample history headers)
    $headers = [
        'ID','Attended','Name','Email','Phone','Pin Code','Aadhaar','Edu Stream','Father Name','DOB','Gender','Category','Res Address','Permanent Address','District','State','Center',
        'Academic Qualification','Edu Stream','Additional Qualification','Experienced','Exp Details','Job Pref 1','Job Pref 2','Job Pref 3',
        'Other Notes','Reference By','Decl Date','Decl Place','Amount','Current Status','Current Company','Current Job Cat','Current Comments'
    ];
    foreach ($headers as $h) echo '<th>'.htmlspecialchars($h).'</th>';
    echo '</tr></thead><tbody>';

    foreach ($rows as $r) {
        echo '<tr>';
        echo '<td>'.htmlspecialchars($r['id']).'</td>';
        echo '<td>'.htmlspecialchars($r['attended']).'</td>';
        echo '<td>'.htmlspecialchars($r['name']).'</td>';
        echo '<td>'.htmlspecialchars($r['email']).'</td>';
        echo '<td>'.htmlspecialchars($r['phone']).'</td>';
        echo '<td>'.htmlspecialchars($r['pin_code']).'</td>';
        echo '<td>'.htmlspecialchars($r['aadhar_number']).'</td>';
        echo '<td>'.htmlspecialchars($r['education_stream'] ?? '').'</td>';
        echo '<td>'.htmlspecialchars($r['father_name']).'</td>';
        echo '<td>'.htmlspecialchars($r['dob']).'</td>';
        echo '<td>'.htmlspecialchars($r['gender']).'</td>';
        echo '<td>'.htmlspecialchars($r['category'] ?? 'General').'</td>';
        echo '<td>'.nl2br(htmlspecialchars($r['res_address'])).'</td>';
        echo '<td>'.nl2br(htmlspecialchars($r['permanent_address'] ?? '')).'</td>';
        echo '<td>'.htmlspecialchars($r['district']).'</td>';
        echo '<td>'.htmlspecialchars($r['state'] ?? '').'</td>';
        echo '<td>'.htmlspecialchars($r['center']).'</td>';
        echo '<td>'.htmlspecialchars($r['education']).'</td>';
        echo '<td>'.htmlspecialchars($r['education_stream'] ?? '').'</td>';
        echo '<td>'.htmlspecialchars($r['additional_qualification'] ?? '').'</td>';
        echo '<td>'.htmlspecialchars($r['experienced']).'</td>';
        echo '<td>'.nl2br(htmlspecialchars($r['experience_details'])).'</td>';
        echo '<td>'.htmlspecialchars($r['job_pref_1']).'</td>';
        echo '<td>'.htmlspecialchars($r['job_pref_2']).'</td>';
        echo '<td>'.htmlspecialchars($r['job_pref_3']).'</td>';
        echo '<td>'.nl2br(htmlspecialchars($r['other_notes'])).'</td>';
        echo '<td>'.htmlspecialchars($r['reference_by'] ?? '').'</td>';
        echo '<td>'.htmlspecialchars($r['decl_date']).'</td>';
        echo '<td>'.htmlspecialchars($r['decl_place']).'</td>';
        echo '<td>'.htmlspecialchars($r['amount']).'</td>';

        // current status/company/job_category/comments
        echo '<td>'.htmlspecialchars($r['status'] ?? '').'</td>';
        echo '<td>'.htmlspecialchars($r['company'] ?? '').'</td>';
        echo '<td>'.htmlspecialchars($r['job_category'] ?? '').'</td>';
        echo '<td>'.nl2br(htmlspecialchars($r['comments'] ?? '')).'</td>';

        // fetch and display history (max 5 entries to prevent table overflow)
        if ($hist_stmt->execute([$r['id']])) {
            $history = $hist_stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach (array_slice($history, 0, 5) as $hr) {
                echo '<td>'.htmlspecialchars($hr['status'] ?? '').'</td>';
                echo '<td>'.htmlspecialchars($hr['company'] ?? '').'</td>';
                echo '<td>'.htmlspecialchars($hr['job_category'] ?? '').'</td>';
                echo '<td>'.nl2br(htmlspecialchars($hr['comments'] ?? '')).'</td>';
            }
            // fill remaining columns with empty cells if needed
            for ($i = 0; $i < 20 - (count($history) * 4); $i++) {
                echo '<td></td>';
            }
        }

        echo '</tr>';
    }

    echo '</tbody></table>';
    $curr_year = date('Y');
    echo '<div style="margin-top:25px;padding-top:12px;border-top:1px solid #ccc;font-size:11px;color:#555;display:flex;justify-content:space-between;align-items:center;">';
    echo '<span><strong>Developed &amp; Maintained by Prayogbharti Foundation</strong> &ndash; A Research, Development &amp; Technology Organization (<a href="https://prayogbharti.org/" target="_blank" style="color:#555;text-decoration:none;">https://prayogbharti.org/</a>)</span>';
    echo '<span>&copy; '.$curr_year.' Prayogbharti Foundation. All Rights Reserved.</span>';
    echo '</div>';
    echo '<script>window.onload=function(){window.print();};</script>';
    echo '</body></html>';
    exit;
}

/* ==================================================
   FALLBACK
================================================== */
echo json_encode(['error'=>true,'message'=>'Invalid action']);
exit;
?>
