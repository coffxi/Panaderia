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
    <title>Proveedores BreadEight-N</title>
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
                <li><a href="PROVEEDORES.php" id="inicioBtn"><i class="fa fa-undo"></i><span>Regresar</span></a></li>
                <li><a href="PANES.php" id="RegistroBtn"><i class="fa fa-bread-slice"></i><span>Panes</span></a></li>
                <li><a href="MATERIAS_PRIMAS.php" id="RegistroBtn"><i class="fa fa-box"></i><span>Materia Prima</span></a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i><span>Salir</span></a></li>
            </ul>
        </div>
        <section class="agregar-section">
                <br><br><br><br>
                <h7> Agregar proveedor <i class="fa fa-user"></i></h7>
                <div class="formulario-pan">
                    <h3>DATOS DEL PROVEEDOR</h3>
                    <hr> <!-- Línea divisoria -->
                    <form action="FUNCION_AGREGAR_PROVEEDOR.php" method="POST" enctype="multipart/form-data">
                        <div class="form-row">
                                <div class="form-column">
                                    <label for="nombre_prov">Nombre del proveedor:</label>
                                    <input type="text" id="nombre_prov" name="nombre_prov" required maxlength="20" onkeypress="soloLetras(event)">
                                    <label for="contacto_prov">Contacto (TEL.):</label>
                                    <input type="text" id="contacto_prov" name="contacto_prov" required maxlength="10">
                                    <label for="empresa">Empresa:</label>
                                    <input type="text" id="empresa" name="empresa" required maxlength="20" onkeypress="soloLetras(event)">
                          
                                </div>
                        </div>

                            <div class="form-row">
                                <div class="form-column">
                                   <button type="submit" class="submit-btn-fin"> Agregar <i class="fa fa-user-plus"></i></button>
                                </div>
                            </div>

                    </form>
                </div>
        </section>
        <?php
        if (isset($_SESSION['message'])) {
            echo "<div class='message show'>" . $_SESSION['message'] . "</div>";
            unset($_SESSION['message']);  // Eliminar el mensaje después de mostrarlo
        }
        ?>
    </main>
<script> src="FUNCIONES.js"</script>
</body>
</html>
