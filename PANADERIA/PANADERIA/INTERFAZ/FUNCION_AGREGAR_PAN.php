<?php
$serverName = "LAPTOP-ORVR1764";
$connectionOptions = array(
    "Database" => "BREADEIGHT_N",
    "Uid" => "xime",
    "PWD" => "xime123",
    "CharacterSet" => "UTF-8"
);

// Conexión al servidor
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die("Fallo en la conexión: " . print_r(sqlsrv_errors(), true));
}

session_start();  // Iniciar sesión

// Inicializar la variable de mensaje
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $nombre_pan = htmlspecialchars($_POST['nombre_pan']);
    $precio_pan = htmlspecialchars($_POST['precio_pan']);
    $tipo_pan = htmlspecialchars($_POST['tipo_pan']);
    $stock_min = htmlspecialchars($_POST['stock_min']);
    $stock_max = htmlspecialchars($_POST['stock_max']);
    $stock_act = htmlspecialchars($_POST['stock_act']);  

    // Verificar si el pan ya existe en la base de datos
    $check_sql = "SELECT COUNT(*) AS count FROM PAN WHERE NOMBRE_PAN = ?";
    $check_params = array($nombre_pan);
    $check_stmt = sqlsrv_query($conn, $check_sql, $check_params);

    if ($check_stmt === false) {
        $_SESSION['message'] = "Error al verificar la existencia del pan: " . print_r(sqlsrv_errors(), true);
    } else {
        $row = sqlsrv_fetch_array($check_stmt, SQLSRV_FETCH_ASSOC);
        if ($row && $row['count'] > 0) {
            $_SESSION['message'] = "El pan '$nombre_pan' ya existe. No se puede agregar nuevamente.";
        } else {
            // Subida de imagen
            if (isset($_FILES['imagen_pan']) && $_FILES['imagen_pan']['error'] == 0) {
                $imagen_tmp = $_FILES['imagen_pan']['tmp_name'];
                $imagen_name = $_FILES['imagen_pan']['name'];
                $imagen_extension = pathinfo($imagen_name, PATHINFO_EXTENSION);
                $allowed_extensions = ['jpg', 'jpeg', 'png'];
                $imagen_path = "RECURSOS/imagenes/" . uniqid() . '.' . $imagen_extension;

                // Verificar la extensión
                if (in_array(strtolower($imagen_extension), $allowed_extensions)) {
                    // Mover la imagen a la carpeta de destino
                    if (move_uploaded_file($imagen_tmp, $imagen_path)) {
                        // La imagen se subió correctamente
                    } else {
                        $_SESSION['message'] = "Error al subir la imagen.";
                        header("Location: AGREGAR_PAN.php");
                        exit();
                    }
                } else {
                    $_SESSION['message'] = "Solo se permiten imágenes JPG, JPEG y PNG.";
                    header("Location: AGREGAR_PAN.php");
                    exit();
                }
            } else {
                $_SESSION['message'] = "Debe seleccionar una imagen.";
                header("Location: AGREGAR_PAN.php");
                exit();
            }

            // Insertar la nueva materia prima
            $sql = "INSERT INTO PAN (NOMBRE_PAN, PRECIO_PAN, ESTADO, TIPO_PAN, STOCK_MIN, STOCK_MAX, STOCK_ACT_PAN, IMG) 
                    VALUES (?, ?, 'Disponible', ?, ?, ?, ?, ?)";
            $params = array($nombre_pan, $precio_pan, $tipo_pan, $stock_min, $stock_max, $stock_act, $imagen_path);
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt === false) {
                $_SESSION['message'] = "Error al agregar el pan: " . print_r(sqlsrv_errors(), true);
            } else {
                $_SESSION['message'] = "¡Pan agregado exitosamente!";
            }

            // Liberar el recurso de la consulta de inserción
            sqlsrv_free_stmt($stmt);
        }
    }

    // Liberar la consulta de verificación
    sqlsrv_free_stmt($check_stmt);

    // Cerrar la conexión
    sqlsrv_close($conn);

    // Redirigir a la misma página después de guardar el mensaje
    header("Location: AGREGAR_PAN.php");
    exit();
}
?>
