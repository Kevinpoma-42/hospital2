<?php
// Generador común de reportes PDF (usable por admin/doctor/usuario)
session_start();
error_reporting(0);
include('include/config.php');

// Detect role by session id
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

$start = isset($_GET['start']) ? $_GET['start'] : null;
$end = isset($_GET['end']) ? $_GET['end'] : null;

$where = '';
if($start && $end){
    $s = mysqli_real_escape_string($con, $start);
    $e = mysqli_real_escape_string($con, $end);
    $where = " WHERE appointmentDate BETWEEN '$s' AND '$e' ";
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

$logoTag = '';
$logoPath = __DIR__.'/assets/images/images.jpg';
if (file_exists($logoPath)) {
    $imgData = base64_encode(file_get_contents($logoPath));
    $logoTag = '<img src="data:image/jpeg;base64,'.$imgData.'" style="height:60px;margin-right:10px;"/>';
}

$rangeText = '';
if ($start && $end) {
    $rangeText = 'Desde: '.htmlentities($start).' - Hasta: '.htmlentities($end);
}

$html = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"/><style>';
$html .= 'body{font-family: DejaVu Sans, Arial, sans-serif; font-size:12px;} .header{display:flex;align-items:center;margin-bottom:10px;} .title{font-size:18px;font-weight:700;} table{width:100%;border-collapse:collapse;} th,td{border:1px solid #ccc;padding:6px;text-align:left;} th{background:#f2f2f2;} </style></head><body>';
$html .= '<div class="header">'.$logoTag.'<div><div class="title">Hospital Medicate</div><div>'.$rangeText.'</div></div></div>';
$html .= '<table cellpadding="5" cellspacing="0">';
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

$html .= '</body></html>';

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
use Dompdf\Options;

// Asegurar dirs temporales para dompdf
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
    $dompdf->setPaper('A4','landscape');
    $dompdf->render();
} catch (Throwable $e) {
    @file_put_contents(__DIR__.'/error_debug.txt', date('c').' - Dompdf error: '. $e->getMessage()."\n", FILE_APPEND);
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
$timeStamp = date('Ymd_His');
$fileName = $outDir.'/reporte_citas_'.$timeStamp.'.pdf';
@file_put_contents($fileName, $pdfOutput);

// Enviar al navegador (forzar descarga)
$dompdf->stream(basename($fileName), array('Attachment'=>1));
exit;
?>
