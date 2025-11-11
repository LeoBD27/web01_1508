<?php
    session_start();
    include '/Logica/Conexion.php';
    $usuario=$SESSION['username'];

    if(!isset($usuario)){
        header("location: ./index.php");
    }else{


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Mi Pagina de Inicio</h1>

    <button onclick="location.herf='./logica/session_destroy.php'" >Salir</button>
    
</body>
</html>

<?php
}
?>