<?php
$host = "localhost:3306";
$user = "root";
$pass = "12345678";
$db = "login_db";

$conn = new mysqli($host,$user,$pass,$db);

if( $conn ->connect_error ){
    die("Conexion con error". $conn->connect_error);
}else{
    echo "<h1>Conexion con exito</h1>";
}

?>