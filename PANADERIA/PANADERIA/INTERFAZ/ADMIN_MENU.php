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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BreadEight-N  Administración</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="logo-container">
          <img src="RECURSOS/LOGO.png" alt="Logo" class="logo">
          <h1 class="site-name"><br>BreadEight-N</h1>
        </div> 
    </header>

    <!-- Navegación principal -->
    <br>
    <h5>Hola, bienvenido al panel de administración, <?php echo htmlspecialchars($username); ?>!<br>
        <span style="font-size: 20px; font-weight: lighter;">Estamos encantados de tenerte con nosotros.</span>
    </h5>

    <main class="card-container">
        <a href="PANES.php" class="card">
            <i class="fa fa-bread-slice card-icon"></i>
            <h4>Panes</h4>
        </a>
        <a href="MATERIAS_PRIMAS.php" class="card">
            <i class="fa fa-box card-icon"></i>
            <h4>Materias primas</h4>
        </a>
        <a href="PROVEEDORES.php" class="card">
            <i class="fa fa-truck card-icon"></i>
            <h4>Proveedores</h4>
        </a>
        <a href="LOGOUT.php" class="card">
            <i class="fa fa-sign-out-alt card-icon"></i>
            <h4>Salir</h4>
        </a>
    </main>
    
</body>

</html>
