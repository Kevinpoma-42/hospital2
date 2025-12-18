<?php
// Usar la IP 127.0.0.1 evita usar sockets en algunos entornos (XAMPP/CLI)
define('DB_SERVER','127.0.0.1');
define('DB_USER','root');
define('DB_PASS' ,'');
define('DB_NAME', 'hms');
// Evitar que mysqli lance excepciones no capturadas en entornos CLI/servidor embebido
if (function_exists('mysqli_report')) {
	mysqli_report(MYSQLI_REPORT_OFF);
}
$con = @mysqli_connect(DB_SERVER,DB_USER,DB_PASS,DB_NAME);
// Check connection
if (!$con || mysqli_connect_errno())
{
	// Mostrar un mensaje simple para diagnóstico en desarrollo
	echo "Error: No se pudo conectar a la base de datos (mysqli): " . mysqli_connect_error();
	exit;
}
?>