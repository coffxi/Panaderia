<?php
session_start();  // Asegúrate de iniciar la sesión para poder acceder a la variable de sesión

// Verifica si el usuario está logueado
if (!isset($_SESSION['username'])) {
    header("Location: FUNCIONES/LOGIN.php");  // Si no está logueado, redirige al login
    exit;
}

$username = $_SESSION['username'];  // Obtén el nombre de usuario de la sesión
?>

<!DOCTYPE html>
<style>
    body {
        font-family: 'Playfair Display', serif;
        margin: 0;
        padding: 0;
        background-image: url('RECURSOS/FONDO_INI.jpg'); /* Imagen de fondo */
        color: #584646; /* Beige suave */
    }

    .main-content {
        margin-left: 240px;
        padding: 20px;
    }

    .welcome-message {
        position: absolute;  /* Permite posicionar el mensaje en una ubicación específica */
        right: 160px;  /* Lo alinea a la derecha */
        top: 45%;  /* Lo centra verticalmente */
        transform: translateY(-50%);  /* Ajusta la posición para un centrado más preciso */
        text-align: right;  /* Alinea el texto a la derecha */
        font-size: 2.5rem;
        color: #ffffff;
        
       
    }
</style>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BreadEight-N Punto de Venta</title>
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
    <div class="sidebar">
        <ul>
            <li><a href="VENTA_MENU.php" id="RegistroBtn"><i class="fa-solid fa-bell-concierge"></i><span>Menú</span></a></li>
            <li><a href="EMP_HISTORIAL_VENTAS.php"><i class="fa fa-history"></i> Historial</a></li>
            <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i><span>Salir</span></a></li>
        </ul>
    </div>

    <div class="main-content">
        
<div class="welcome-message">
    <h5>Hola, bienvenido al panel de venta, <?php echo htmlspecialchars($username); ?>!</h5>
    <p style="font-size: 20px; font-weight: lighter; text-align: center;">
        Estamos encantados de tenerte con nosotros.
    </p>
        <h5>¿Comenzamos?</h5>
</div>
    </div>
</body>
</html>

