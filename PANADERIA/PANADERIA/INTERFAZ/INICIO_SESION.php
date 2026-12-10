<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="styles_is.css">
</head>
<body>
  <!-- Mostrar el mensaje de error si existe -->
  <?php if (!empty($errorMessage)): ?>
        <div class="error-message">
            <strong><?php echo $errorMessage; ?></strong>
        </div>
    <?php endif; ?>
  <div class="background">
    <div class="login-box">
      <div class="left-section">
        <h2>Bienvenido</h2>
        <h3>Inicie sesión</h3>
        <form action="LOGIN.php" method="POST">
          <label for="name">Usuario:</label>
          <input type="text" id="name" name="name"  autocomplete="off" placeholder="  Usuario" required>

          <label for="password">Contraseña:</label>
          <input type="password" id="password" name="password"  autocomplete="off" placeholder="  Contraseña" required>
          
          <button type="submit" class="btn">Iniciar</button>
        </form>
      </div>
      <div class="right-section">
        <img src="RECURSOS/LOGO.png" alt="Logo" class="logo">
        <p class="tagline">"El arte del pan."</p>
      </div>
    </div>
  </div>
  <!--script src="FUNCIONES_B.js"></script>-->
</body>
</html>