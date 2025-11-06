<?php
include('db.php');

$id = $_GET['id'];
$sql = "SELECT * FROM usuarios WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];

    $sql = "UPDATE usuarios SET nombre='$nombre', email='$email', telefono='$telefono' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header('Location: ../index.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0"/>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    
    <!-- CSS  -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="css/materialize.css" type="text/css" rel="stylesheet" media="screen,projection"/>
    <link href="css/style.css" type="text/css" rel="stylesheet" media="screen,projection"/>
    
</head>
<body>
    
      <!--aqui va mi formulario-->
  <nav class="light-blue lighten-1" role="navigation">
    <div class="nav-wrapper container"><a id="logo-container" href="https://www.unam.mx/" class="brand-logo">UNAM</a>
      <ul class="right hide-on-med-and-down">
        <li><a href="https://www.aragon.unam.mx/fes-aragon/#!/inicio">FES Aragon</a></li>
      </ul>

      <ul id="nav-mobile" class="sidenav">
        <li><a href="https://www.aragon.unam.mx/fes-aragon/#!/inicio">FES Aragon</a></li>
      </ul>
      <a href="https://www.unam.mx/" data-target="nav-mobile" class="sidenav-trigger"><i class="material-icons">UNAM</i></a>
    </div>
  </nav>
  <div class="section no-pad-bot" id="index-banner">
    <div class="container">
      <br><br>
      <h1 class="header center orange-text">Registro de Sistema</h1>
      <div class="row center">
        <h5 class="header col s12 light">Aqui se mostrara el listado de los usuarios registrados dentro del sistema</h5>
      </div>
    </div>
  </div>


  <div class="container">
    <div class="section">

      <!--   Icon Section   -->
      <div class="row">
        <div class="col s12 m17">
            <h2 class="center">Tabla</h2>
    
              <h1>Editar Usuario</h1>
              <form method="POST" action="update.php?id=<?php echo $id; ?>">
                  <label>Nombre:</label>
                  <input type="text" name="nombre" value="<?php echo $row['nombre']; ?>" required><br>
                  <label>Email:</label>
                  <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br>
                  <label>Teléfono:</label>
                  <input type="text" name="telefono" value="<?php echo $row['telefono']; ?>" required><br>
                  <input type="submit" value="Actualizar Usuario">
              </form>
                 <br>
                 <a href="../index.php">Volver a la lista</a>
                      </div>
        </div>
      </div>
    </div>
    <br><br>
  </div>

  <footer class="page-footer orange">
    <div class="container">
      <div class="row">
        <div class="col l6 s12">
          <h5 class="white-text">FES ARAGON</h5>
          <p class="grey-text text-lighten-4">Hecho en México, Universidad Nacional Autónoma de México (UNAM), todos los derechos reservados 2025. Esta página puede ser reproducida con fines no lucrativos, siempre y cuando no se mutile, se cite la fuente completa y su dirección electrónica. De otra forma, requiere permiso previo por escrito de la institución.</p>
        </div>
      </div>
    </div>
    <div class="footer-copyright">
      <div class="container">
      Creditos <a class="orange-text text-lighten-3" href="http://materializecss.com">Materialize</a>
      </div>
    </div>
  </footer>


  <!--  Scripts-->
  <script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
  <script src="js/materialize.js"></script>
  <script src="js/init.js"></script>
            
            
</body>
</html>
