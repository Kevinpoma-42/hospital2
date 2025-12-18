<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$start = isset($_GET['start']) ? $_GET['start'] : null;
$end = isset($_GET['end']) ? $_GET['end'] : null;

$where = '';
if($start && $end){
    $s = mysqli_real_escape_string($con, $start);
    $e = mysqli_real_escape_string($con, $end);
    $where = " WHERE appointmentDate BETWEEN '$s' AND '$e' ";
}

// Role detection to restrict report data for doctors/users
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

// If not admin, restrict results to the current doctor or user
if (!$isAdmin) {
    if ($isDoctor) {
        if ($where) $where .= " AND appointment.doctorId=$sessionId";
        else $where .= " WHERE appointment.doctorId=$sessionId";
    } elseif ($isUser) {
        if ($where) $where .= " AND appointment.userId=$sessionId";
        else $where .= " WHERE appointment.userId=$sessionId";
    } else {
        // Not logged as any known role: show nothing
        $where = " WHERE 1=0";
    }
}

$query = "select doctors.doctorName as docname,users.fullName as pname,appointment.*  from appointment join doctors on doctors.id=appointment.doctorId join users on users.id=appointment.userId ".$where;
$res = mysqli_query($con, $query);

$html = '<h2>Reporte de citas</h2>';
$html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%">';
$html .= '<tr><th>#</th><th>Doctor</th><th>Paciente</th><th>Especializacion</th><th>Fecha</th><th>Hora</th></tr>';
$cnt = 1;
while($r = mysqli_fetch_assoc($res)){
    $html .= '<tr>';
    $html .= '<td>'.$cnt.'</td>';
    $html .= '<td>'.htmlentities($r['docname']).'</td>';
    $html .= '<td>'.htmlentities($r['pname']).'</td>';
    $html .= '<td>'.htmlentities($r['doctorSpecialization']).'</td>';
    $html .= '<td>'.htmlentities($r['appointmentDate']).'</td>';
    $html .= '<td>'.htmlentities($r['appointmentTime']).'</td>';
    $html .= '</tr>';
    $cnt++;
}
$html .= '</table>';

// Try to locate composer autoload
$autoloads = array(
    __DIR__.'/vendor/autoload.php',
    __DIR__.'/../vendor/autoload.php',
    __DIR__.'/../../vendor/autoload.php'
);
$found = false;
foreach($autoloads as $a){
    if(file_exists($a)){
        require_once $a;
        $found = true;
        break;
    }
}

if(!$found){
    // Dompdf no instalado, mostrar HTML simple
    echo $html;
    exit;
}

use Dompdf\Dompdf;
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4','landscape');
$dompdf->render();
$dompdf->stream('reporte_citas.pdf', array('Attachment'=>0));
exit;
?>