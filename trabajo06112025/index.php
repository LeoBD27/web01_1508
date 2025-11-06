<?php
    include('./logica/db.php');
    $consulta= "SELECT * FROM usuarios";
    $result = $conn->query($consulta);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0"/>
    <title>Mi Pagina Web</title>

    <!-- CSS  -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="css/materialize.css" type="text/css" rel="stylesheet" media="screen,projection"/>
    <link href="css/style.css" type="text/css" rel="stylesheet" media="screen,projection"/>
    
    
    <meta charset="UTF-8">
    <title>Lista de Usiarios</title>
    <head>
      <!--Import Google Icon Font-->
      <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
      <!--Import materialize.css-->
      <link type="text/css" rel="stylesheet" href="css/materialize.min.css"  media="screen,projection"/>

      <!--Let browser know website is optimized for mobile-->
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    </head>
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
              <h5 class="header col s12 lingh">Trabajo hecho por el Anumno: BARAJAS DIAZ LEONARDO Grupo: 1508</h5>
          </div>
        </div>
      </div>


      <div class="container">
        <div class="section">

          <!--   Icon Section   -->
          <div class="row">
            <div class="col s12 m17">
                <h2 class="center">Tabla</h2>
    
                  <h1>Usuarios</h1>
                  <a href="./logica/create.php">Agregar Usuario</a>
                  <table border="1">
                      <tr>
                          <th>ID</th>
                          <th>Nombre</th>
                          <th>Email</th>
                          <th>Teléfono</th>
                          <th>Acciones</th>
                      </tr>
                      <?php while ($row = $result->fetch_assoc()) { ?>
                      <tr>
                          <td><?php echo $row['id']; ?></td>
                          <td><?php echo $row['nombre']; ?></td>
                          <td><?php echo $row['email']; ?></td>
                          <td><?php echo $row['telefono']; ?></td>
                          <td>
                              <a href="./logica/update.php?id=<?php echo $row['id']; ?>">Editar</a>
                              <a href="./logica/delete.php?id=<?php echo $row['id']; ?>">Eliminar</a>
                          </td>
                      </tr>
                      <?php } ?>
                  </table>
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
