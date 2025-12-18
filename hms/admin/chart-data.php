<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();
header('Content-Type: application/json');

// Parameters:
// type=days (default) -> counts per day (last 7 days or between start/end)
// type=doctor -> counts per doctor (optionally between start/end)
$type = isset($_GET['type']) ? $_GET['type'] : 'days';
$start = isset($_GET['start']) && $_GET['start'] ? mysqli_real_escape_string($con, $_GET['start']) : null;
$end = isset($_GET['end']) && $_GET['end'] ? mysqli_real_escape_string($con, $_GET['end']) : null;
$doctorFilter = isset($_GET['doctorId']) && $_GET['doctorId'] ? (int)$_GET['doctorId'] : null;
$userFilter = isset($_GET['userId']) && $_GET['userId'] ? (int)$_GET['userId'] : null;

$where = '';
if ($start && $end) {
    $where = " WHERE appointmentDate BETWEEN '$start' AND '$end' ";
}

// Role detection: determine whether current session belongs to admin, doctor or user
$sessionId = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
$isAdmin = false; $isDoctor = false; $isUser = false;
if ($sessionId) {
    $r = mysqli_query($con, "SELECT id FROM admin WHERE id=$sessionId");
    if ($r && mysqli_num_rows($r)>0) {
        $isAdmin = true;
    } else {
        $r2 = mysqli_query($con, "SELECT id FROM doctors WHERE id=$sessionId");
        if ($r2 && mysqli_num_rows($r2)>0) {
            $isDoctor = true;
        } else {
            $r3 = mysqli_query($con, "SELECT id FROM users WHERE id=$sessionId");
            if ($r3 && mysqli_num_rows($r3)>0) {
                $isUser = true;
            }
        }
    }
}

// Enforce permissions: doctors can only request their own data, users only their own; admins can request any
if ($doctorFilter) {
    if ($isAdmin) {
        // keep as requested
    } elseif ($isDoctor) {
        // force to session doctor id
        $doctorFilter = $sessionId;
    } else {
        // not allowed
        $doctorFilter = null;
    }
}
if ($userFilter) {
    if ($isAdmin) {
        // keep as requested
    } elseif ($isUser) {
        $userFilter = $sessionId;
    } else {
        $userFilter = null;
    }
}

$labels = array();
$data = array();

if ($type === 'doctor') {
    // Count appointments per doctor (optionally limited by date range)
    $query = "SELECT doctors.doctorName as label, COUNT(*) as cnt FROM appointment JOIN doctors ON doctors.id=appointment.doctorId " . $where . " GROUP BY appointment.doctorId ORDER BY cnt DESC";
    $res = mysqli_query($con, $query);
    while($r = mysqli_fetch_assoc($res)){
        $labels[] = $r['label'];
        $data[] = (int)$r['cnt'];
    }
} else {
    // Default: counts per day
    if (!$start || !$end) {
        $query = "SELECT appointmentDate, COUNT(*) as cnt FROM appointment WHERE appointmentDate >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)";
        if ($doctorFilter) $query .= " AND appointment.doctorId=$doctorFilter";
        if ($userFilter) $query .= " AND appointment.userId=$userFilter";
        $query .= " GROUP BY appointmentDate ORDER BY appointmentDate ASC";
        $res = mysqli_query($con, $query);
        while($r = mysqli_fetch_assoc($res)){
            $labels[] = $r['appointmentDate'];
            $data[] = (int)$r['cnt'];
        }
    } else {
        $query = "SELECT appointmentDate as label, COUNT(*) as cnt FROM appointment " . $where;
        if ($doctorFilter) $query .= " AND appointment.doctorId=$doctorFilter";
        if ($userFilter) $query .= " AND appointment.userId=$userFilter";
        $query .= " GROUP BY appointmentDate ORDER BY appointmentDate ASC";
        $res = mysqli_query($con, $query);
        while($r = mysqli_fetch_assoc($res)){
            $labels[] = $r['label'];
            $data[] = (int)$r['cnt'];
        }
    }
}

echo json_encode(array('labels'=>$labels,'data'=>$data));
?>