<?php
session_start();
// Habilitar reporte de errores temporalmente para depuración bajo Apache
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
include('include/config.php');

// función simple de log para errores de depuración
function hms_debug_log($msg){
    $f = __DIR__.'/error_debug.txt';
    @file_put_contents($f, date('c').' - '. $msg ."\n", FILE_APPEND);
}

// Si no hay sesión iniciada, mostrar mensaje claro y enlaces de login
if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>No autenticado</title>';
    echo '<style>body{font-family:Arial,Helvetica,sans-serif;background:#f8f9fb;color:#333;padding:30px} .card{max-width:720px;margin:30px auto;padding:20px;background:#fff;border:1px solid #e6e9ef;border-radius:6px} a{color:#007acc;text-decoration:none}</style>';
    echo '</head><body><div class="card"><h2>No autenticado</h2><p>Para descargar el historial médico debe iniciar sesión con su cuenta.</p>';
    echo '<p>Accede con el rol correspondiente:</p><ul><li><a href="user-login.php">Iniciar sesión como paciente</a></li><li><a href="doctor/index.php">Iniciar sesión como doctor</a></li><li><a href="admin/index.php">Iniciar sesión como administrador</a></li></ul>';
    echo '<p><a href="javascript:window.history.back()">Volver</a></p></div></body></html>';
    exit;
}

$viewid = isset($_GET['viewid']) ? (int)$_GET['viewid'] : 0;
if (!$viewid) {
    echo 'ID de paciente no especificado.';
    exit;
}

// detect role
$sessionId = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
$isAdmin = false; $isDoctor = false; $isUser = false;
if ($sessionId) {
    $r = mysqli_query($con, "SELECT id FROM admin WHERE id=$sessionId");
    if ($r && mysqli_num_rows($r)>0) { $isAdmin = true; }
    else {
        $r2 = mysqli_query($con, "SELECT id FROM doctors WHERE id=$sessionId");
        if ($r2 && mysqli_num_rows($r2)>0) { $isDoctor = true; }
        else {
            $r3 = mysqli_query($con, "SELECT id,email FROM users WHERE id=$sessionId");
            if ($r3 && mysqli_num_rows($r3)>0) {
                $isUser = true; $userRow = mysqli_fetch_assoc($r3); $userEmail = $userRow['email'];
            }
        }
    }
}

// fetch patient and check permission
$pr = mysqli_query($con, "SELECT * FROM tblpatient WHERE ID='$viewid'");
if (!$pr || mysqli_num_rows($pr)==0) { echo 'Paciente no encontrado.'; exit; }
$p = mysqli_fetch_assoc($pr);
$patientEmail = $p['PatientEmail'];

// authorization: admin or doctor or the same patient user
if (!($isAdmin || $isDoctor || ($isUser && isset($userEmail) && $userEmail==$patientEmail))) {
    echo 'No autorizado para descargar este historial.'; exit;
}

// build HTML
$logoTag = '';
$logoPath = __DIR__.'/assets/images/images.jpg';
if (file_exists($logoPath)) {
    $imgData = base64_encode(file_get_contents($logoPath));
    $logoTag = '<img src="data:image/jpeg;base64,'.$imgData.'" style="height:60px;margin-right:10px;"/>';
}

$html = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"/><style>';
$html .= 'body{font-family: DejaVu Sans, Arial, sans-serif; font-size:12px;} .header{display:flex;align-items:center;margin-bottom:10px;} .title{font-size:18px;font-weight:700;} table{width:100%;border-collapse:collapse;} th,td{border:1px solid #ccc;padding:6px;text-align:left;} th{background:#f2f2f2;} </style></head><body>';
$html .= '<div class="header">'.$logoTag.'<div><div class="title">Historial Médico - '.htmlentities($p['PatientName']).'</div><div>Email: '.htmlentities($p['PatientEmail']).' | Tel: '.htmlentities($p['PatientContno']).'</div></div></div>';

$html .= '<h3>Detalles del Paciente</h3>';
$html .= '<table><tr><th>Nombre</th><td>'.htmlentities($p['PatientName']).'</td><th>Genero</th><td>'.htmlentities($p['PatientGender']).'</td></tr>';
$html .= '<tr><th>Edad</th><td>'.htmlentities($p['PatientAge']).'</td><th>Direccion</th><td>'.htmlentities($p['PatientAdd']).'</td></tr>';
$html .= '<tr><th>Registro</th><td>'.htmlentities($p['CreationDate']).'</td><th>Ult. Actualizacion</th><td>'.htmlentities($p['UpdationDate']).'</td></tr></table>';

$html .= '<h3>Historial Médico</h3>';
$html .= '<table><tr><th>#</th><th>Presión Arterial</th><th>Peso</th><th>Azúcar</th><th>Temperatura</th><th>Prescripción</th><th>Fecha</th></tr>';

$mh = mysqli_query($con, "SELECT * FROM tblmedicalhistory WHERE PatientID='$viewid' ORDER BY CreationDate DESC");
$i=1;
while($row = mysqli_fetch_assoc($mh)) {
    $html .= '<tr>';
    $html .= '<td>'.$i.'</td>';
    $html .= '<td>'.htmlentities($row['BloodPressure']).'</td>';
    $html .= '<td>'.htmlentities($row['Weight']).'</td>';
    $html .= '<td>'.htmlentities($row['BloodSugar']).'</td>';
    $html .= '<td>'.htmlentities($row['Temperature']).'</td>';
    $html .= '<td>'.nl2br(htmlentities($row['MedicalPres'])).'</td>';
    $html .= '<td>'.htmlentities($row['CreationDate']).'</td>';
    $html .= '</tr>';
    $i++;
}
$html .= '</table>';

// dompdf
$autoloads = array(__DIR__.'/vendor/autoload.php', __DIR__.'/../vendor/autoload.php', __DIR__.'/../../vendor/autoload.php');
$found=false;
foreach($autoloads as $a){ if(file_exists($a)){ require_once $a; $found=true; break; } }
if(!$found){ echo $html; exit; }

use Dompdf\Dompdf;
use Dompdf\Options;

// Asegurar dirs temporales y de fuentes para dompdf (evita fopen('') errors)
$tmpDir = __DIR__ . '/tmp';
$fontDir = $tmpDir . '/fonts';
if (!is_dir($tmpDir)) { @mkdir($tmpDir, 0777, true); }
if (!is_dir($fontDir)) { @mkdir($fontDir, 0777, true); }

try{
    $options = new Options();
    $options->setTempDir($tmpDir);
    $options->setFontDir($fontDir);
    $options->setFontCache($tmpDir);
    $options->setIsRemoteEnabled(true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait');
    $dompdf->render();
} catch (Throwable $e) {
    hms_debug_log('Dompdf error: '. $e->getMessage());
    // mostrar mensaje amigable y link para volver
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Error PDF</title></head><body>';
    echo '<h2>Error generando PDF</h2><p>Ocurrió un error al generar el PDF. Revisa el log <code>hms/error_debug.txt</code> para más detalles.</p>';
    echo '<p><a href="javascript:window.history.back()">Volver</a></p></body></html>';
    exit;
}
// Guardar una copia en disco para depuración y luego forzar descarga
$pdfOutput = $dompdf->output();
$outDir = __DIR__.'/pdfs';
if (!is_dir($outDir)) {
    @mkdir($outDir, 0755, true);
}
$safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $p['PatientName']);
$fileName = $outDir.'/historial_medico_'.($viewid).'_'.$safeName.'.pdf';
@file_put_contents($fileName, $pdfOutput);

// Enviar al navegador (forzar descarga)
$dompdf->stream(basename($fileName), array('Attachment'=>1));
exit;

?>
