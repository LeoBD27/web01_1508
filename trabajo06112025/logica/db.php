<?php
$host = 'sql103.infinityfree.com';
$user = 'if0_40222528';  // Cambia esto si tu usuario de MySQL es diferente
$password = 'z5NQS2w6D2d1W';  // Deja vacío si no tienes contraseña configurada
$dbname = 'if0_40222528_ICO';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die('Error en la conexión: ' . $conn->connect_error);
}
?>
