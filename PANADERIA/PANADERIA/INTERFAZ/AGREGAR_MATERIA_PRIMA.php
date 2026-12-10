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
    <title>Panes BreadEight-N</title>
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
                <li><a href="MATERIAS_PRIMAS.php" id="inicioBtn"><i class="fa fa-undo"></i><span>Regresar</span></a></li>
                <li><a href="PANES.php" id="RegistroBtn"><i class="fa fa-bread-slice"></i><span>Panes</span></a></li>
                <li><a href="PROVEEDORES.php" id="RegistroBtn"><i class="fa fa-truck"></i><span>Proveedores</span></a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i><span>Salir</span></a></li>
            </ul>
        </div>
        <section class="agregar-section">
            <br><br><br><br>
            <h7> Agregar materia prima <i class="fa fa-carrot"></i></h7>
            <div class="formulario-pan">
                <h3>DATOS DE LA MATERIA PRIMA</h3>
                <hr> <!-- Línea divisoria -->
                <form action="FUNCION_AGREGAR_MP.php" method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-column">
                            <label for="nombre_pan">Nombre de la materia prima:</label>
                            <input type="text" id="nombre_pan" name="nombre_mat_prima" required maxlength="20" onkeypress="soloLetras(event)">
                            <label for="tipo_mp">Tipo de materia prima:</label>
                            <select id="tipo_mp" name="tipo_mp" required onchange="actualizarUnidades()">
                                <option value="" disabled selected>Seleccionar</option>
                                <option value="Harinas">Harinas</option>
                                <option value="Endulzantes">Endulzantes</option>
                                <option value="Lacteos">Lácteos</option>
                                <option value="Otros">Otros</option>
                            </select>

                            <div id="otrosBox" class="form-column" style="display:none;">
                                <label for="otros_input">Especifique:</label>
                                <input type="text" id="otros_input" name="otros_input" placeholder="Escriba aquí">
                            </div>
                                                        
                        </div>

                        <div class="form-column">
                        <label for="nombre_pan">Unidad de medida:</label>
                            <select id="ud_med" name="ud_med" required>
                                <option value="" disabled selected>Seleccionar</option>
                            </select>   

                            <label for="nombre_pan">Cantidad por unidad:</label>
                            <input type="number" id="cantidad_por_ud" name="cantidad_por_ud" min="1.00" step="1.00" max="1000.00" required> 
                        </div>
                    </div>

                    <hr> <!-- Línea divisoria -->

                    <div class="form-row">
                        <div class="form-column">
                            <label for="stock_min">Stock Mínimo</label>
                            <input type="number" id="stock_min_mp" name="stock_min_mp" min="1.00" step="1.00" max="100.00" required>
                        </div>

                        <div class="form-column">
                            <label for="stock_max">Stock Máximo</label>
                            <input type="number" id="stock_max_mp" name="stock_max_mp" min="01.00" step="1.00" max="200.00" required>
                        </div>
                        <div class="form-column">
                            <label for="stock_act_mp">Stock Actual</label>
                            <input type="number" id="stock_act_mp" name="stock_act_mp" min="1.00" step="1.00" max="200.00" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-column">
                            <button type="submit" class="submit-btn-fin">Agregar <i class="fa fa-carrot"></i></button>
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

    <script src="FUNCIONES.js" defer></script> <!-- Asegúrate de que este archivo contenga las funciones necesarias -->
</body>
</html>
