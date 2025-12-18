<?php
// debug_pdf_check.php
// Pequeño diagnóstico para comprobar dompdf/autoload, clase Dompdf, sesión y cabeceras.
error_reporting(E_ALL);
// Evitar headers_sent() fallidos si ya se han enviado cabeceras en includes anteriores.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('include/config.php');

$autoloads = array(
    __DIR__.'/vendor/autoload.php',
    __DIR__.'/../vendor/autoload.php',
    __DIR__.'/../../vendor/autoload.php'
);

$found = array();
foreach ($autoloads as $a) {
    $exists = file_exists($a);
    $found[$a] = $exists;
}

$dompdf_available = class_exists('Dompdf\\Dompdf');

$sessionId = isset($_SESSION['id']) ? $_SESSION['id'] : null;

$headers_sent = headers_sent($file, $line);

?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Diagnóstico PDF (dompdf)</title>
  <style>body{font-family:Arial,Helvetica,sans-serif;font-size:14px;margin:18px} table{border-collapse:collapse;width:100%;max-width:900px} th,td{border:1px solid #ddd;padding:8px;text-align:left} th{background:#f6f6f6}</style>
</head>
<body>
  <h2>Diagnóstico PDF (dompdf)</h2>
  <p>Ruta de este script: <code><?php echo htmlentities(__FILE__); ?></code></p>
  <h3>Composer / Autoload</h3>
  <table>
    <tr><th>Ruta</th><th>Existe</th></tr>
    <?php foreach($found as $path => $exists): ?>
      <tr>
        <td><code><?php echo htmlentities($path); ?></code></td>
        <td><?php echo $exists ? '<strong style="color:green">Sí</strong>' : '<span style="color:#a00">No</span>'; ?></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <h3>Clase Dompdf</h3>
  <p><?php echo $dompdf_available ? '<strong style="color:green">La clase <code>Dompdf\\Dompdf</code> está disponible.</strong>' : '<span style="color:#a00">No se encontró la clase <code>Dompdf\\Dompdf</code>. Intenta instalar dompdf con Composer en la carpeta `hms` (ej. <code>composer require dompdf/dompdf</code>).</span>'; ?></p>

  <h3>Sesión</h3>
  <p>ID de sesión: <code><?php echo $sessionId === null ? 'no definida' : htmlentities($sessionId); ?></code></p>
  <p>Nota: Para que la descarga funcione con permisos, abre este script en el mismo navegador y sesión donde estás logueado como admin/doctor/paciente.</p>

  <h3>Cabeceras</h3>
  <p>¿Se han enviado cabeceras ya? <strong><?php echo $headers_sent ? '<span style="color:#a00">Sí</span> (archivo: '.htmlentities($file).' línea: '.htmlentities($line).')' : '<span style="color:green">No</span>'; ?></strong></p>

  <h3>Prueba generador rápido</h3>
  <p>Puedes intentar generar un PDF de prueba (si Dompdf está disponible) con este botón. Esto llamará a <code>generate-medhistory.php?viewid=&lt;id_paciente_de_prueba&gt;</code> o a <code>generate-report.php</code> según lo necesites.</p>
  <ul>
    <li>Generador historial (requiere `viewid`): <a href="generate-medhistory.php?viewid=1" target="_blank">Abrir generate-medhistory.php?viewid=1</a></li>
    <li>Generador citas: <a href="generate-report.php" target="_blank">Abrir generate-report.php</a></li>
  </ul>

  <h3>Siguiente paso</h3>
  <p>Abre esta URL en tu navegador XAMPP (por ejemplo):</p>
  <pre>http://localhost/hospital2/hms/debug_pdf_check.php</pre>
  <p>Revisa las filas de Autoload y la línea sobre la clase <code>Dompdf\\Dompdf</code>. Si alguna ruta de <code>vendor/autoload.php</code> aparece como "No", necesitamos instalar Composer en `hms` o ajustar la ruta.</p>
</body>
</html>