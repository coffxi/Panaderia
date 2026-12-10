<?php
session_start();  // Asegúrate de iniciar la sesión para poder acceder a la variable de sesión

// Verifica si el usuario está logueado
if (!isset($_SESSION['username'])) {
    header("Location: LOGIN.php");  // Si no está logueado, redirige al login
    exit;
}

$username = $_SESSION['username'];  // Obtén el nombre de usuario de la sesión
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proveedor BreadEight-N</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Encabezado -->
    <header class="header">
        <div class="logo-container">
          <img src="RECURSOS/LOGO.png" alt="Logo" class="logo">
          <h1 class="site-name"><br>BreadEight-N</h1>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="main">
        <div class="sidebar">
            <ul>
                <!-- Botón de Inicio en el historial -->
                <li><a href="ADMIN_MENU.php" id="inicioBtn"><i class="fa fa-home"></i><span>Inicio</span></a></li>
                <li><a href="PANES.php" id="RegistroBtn"><i class="fa fa-bread-slice"></i><span>Panes</span></a></li>
                <li><a href="MATERIAS_PRIMAS.php" id="RegistroBtn"><i class="fa fa-carrot "></i><span>Materia Prima</span></a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i><span>Salir</span></a></li>
            </ul>
        </div>
        <section class="agregar-section">
           <h5>¿Qué desea hacer?</h5>
            <div class="card-container">
                <a href="AGREGAR_PROVEEDOR.php" class="card">
                   <i class="fa-solid fa-user-plus  card-icon"></i>                    
                   <h4>Agregar</h4>
                </a>
                <a href="ELIMINAR_PROVEEDOR.php" class="card">
                    <i class="fa fa-search card-icon"></i>
                    <h4>Consultar</h4>
                </a>
                <a href="HACER_PEDIDO.php" class="card">
                    <i class="fas fa-truck-loading card-icon"></i>                    
                    <h4>Hacer pedido</h4>
                </a>               
                <a href="HISTORIAL_PEDIDOS.php" class="card">
                   <i class="fa-solid fa-clock-rotate-left card-icon"></i>                    
                   <h4>Historial de pedidos</h4>
                </a>
            </div>
        </section>

    </main>


</body>
</html>
