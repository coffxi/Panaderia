<?php
session_start(); // Inicia la sesión

// Verifica si el usuario está logueado
if (!isset($_SESSION['username'])) {
    header("Location: LOGIN.php"); // Redirige al login si no está logueado
    exit;
}

$username = $_SESSION['username']; // Obtiene el nombre de usuario de la sesión
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panes BreadEight-N</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Encabezado -->
    <header class="header">
        <div class="logo-container">
            <img src="RECURSOS/LOGO.png" alt="Logo" class="logo">
            <h1 class="site-name">BreadEight-N</h1>
        </div>
    </header>
    <style>
        /* Contenedor del formulario */
        .formulario-pan {
        margin-top: 60px; /* Margen superior */
        background-color: #ffffff; /* Fondo blanco */
        border-radius: 8px; /* Bordes redondeados */
        width: 100%; /* Cambia el tamaño del formulario (porcentaje o en píxeles) */
        max-width: 600px; /* Ancho máximo para limitar el tamaño en pantallas grandes */
        margin: 20px auto; /* Centrar el formulario horizontalmente */
        padding: 30px; /* Espaciado interno */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Sombra para destacar */
        }

        .formulario-pan-edit {
        margin-top: 60px;
        background-color: #ffffff;
        border-radius: 8px;
        width: 80%; /* Igual que el anterior */
        max-width: 600px;
        margin: 20px auto;
        padding: 30px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
    <!-- Contenido Principal -->
    <main class="main">
        <div class="sidebar">
            <ul>
                <li><a href="PANES.php"><i class="fa fa-undo"></i> Regresar</a></li>
                <li><a href="MATERIAS_PRIMAS.php"><i class="fa fa-box"></i> Materia Prima</a></li>
                <li><a href="PROVEEDORES.php"><i class="fa fa-truck"></i> Proveedores</a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i> Salir</a></li>
            </ul>
        </div>

        <section class="agregar-section">
            <h7>Agregar Pan <i class="fa fa-bread-slice"></i></h7>
            <div class="formulario-pan">
                <h3>Datos del Pan</h3>
                <hr>
                <form id="formulario-pan" method="POST" enctype="multipart/form-data" action="FUNCION_AGREGAR_PAN.php">
                    <div class="form-row">
                        <div class="form-column">
                            <label for="nombre_pan">Nombre del Pan</label>
                            <input type="text" id="nombre_pan" name="nombre_pan" required maxlength="20" onkeypress="soloLetras(event)">
                            <span id="nombre-error" class="error-msg">El nombre del pan es obligatorio.</span>

                            <label for="precio_pan">Precio</label>
                            <input type="number" id="precio_pan" name="precio_pan" required min="2.0" step="0.5" max="70.00">
                            <span id="precio-error" class="error-msg">El precio debe estar entre 2.0 y 70.0.</span>

                            <label for="tipo_pan">Tipo de Pan</label>
                            <select id="tipo_pan" name="tipo_pan" required>
                                <option value="" disabled selected>Seleccionar</option>
                                <option value="Hojaldre">Hojaldre</option>
                                <option value="Tradicional">Tradicional</option>
                                <option value="Dulces">Dulces</option>
                                <option value="Europeos">Europeos</option>
                                <option value="Integrales">Integrales</option>
                            </select>
                        </div>

                        <div class="form-column">
                            <label for="stock_min">Stock Mínimo</label>
                            <input type="number" id="stock_min" name="stock_min" min="10" step="1" required>

                            <label for="stock_max">Stock Máximo</label>
                            <input type="number" id="stock_max" name="stock_max"  step="1" required>

                            <label for="stock_act">Stock Actual</label>
                            <input type="number" id="stock_act" name="stock_act" min="1.00" step="1.00" max="200.00" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <label for="imagen_pan" style="font-weight: bold;">Imagen del Pan</label>
                        <div class="form-row">
                            <input type="file" id="imagen_pan" name="imagen_pan" accept=".jpg, .jpeg, .png" required>
                            <span id="imagen-error" class="error-msg">Debe seleccionar una imagen válida.</span>
                        </div>
                    </div>

                    <div class="form-row">
                        <button type="submit" class="submit-btn">Agregar <i class="fa fa-bread-slice"></i></button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Mensaje de sesión -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message show">
                <?= htmlspecialchars($_SESSION['message']) ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
    </main>

    <script src="FUNCIONES.js"></script>
    <script>
// Validación del formulario
document.getElementById("formulario-pan").addEventListener("submit", function(event) {
            let isValid = true;

            // Validación del nombre
            const nombrePan = document.getElementById("nombre_pan");
            const nombreError = document.getElementById("nombre-error");
            if (nombrePan.value.trim() === "") {
                nombreError.style.display = "block";
                isValid = false;
            } else {
                nombreError.style.display = "none";
            }

            // Validación del precio
            const precioPan = document.getElementById("precio_pan");
            const precioError = document.getElementById("precio-error");
            if (precioPan.value < 2.0 || precioPan.value > 70.0) {
                precioError.style.display = "block";
                isValid = false;
            } else {
                precioError.style.display = "none";
            }

            // Validación de stock
            const stockMin = document.getElementById("stock_min").value;
            const stockMax = document.getElementById("stock_max").value;
            if (parseInt(stockMin) >= parseInt(stockMax)) {
                alert("El stock mínimo debe ser menor que el stock máximo.");
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>