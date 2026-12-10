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

session_start();  // Asegúrate de iniciar la sesión

// Inicializar la variable de mensaje
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener y limpiar datos del formulario
    $nombre_mat_prima = htmlspecialchars($_POST['nombre_mat_prima']);
    $tipo_mp = htmlspecialchars($_POST['tipo_mp']);
    $stock_min_mp = htmlspecialchars($_POST['stock_min_mp']);
    $stock_max_mp = htmlspecialchars($_POST['stock_max_mp']);
    $stock_act_mp = htmlspecialchars($_POST['stock_act_mp']);
    $ud_med = htmlspecialchars($_POST['ud_med']);  // Unidad de medida
    $cantidad_por_ud = htmlspecialchars($_POST['cantidad_por_ud']);  // Cantidad por unidad
    $otros_input = isset($_POST['otros_input']) ? htmlspecialchars($_POST['otros_input']) : null;

    // Si el tipo de materia prima es "Otros", se asigna el valor del campo adicional
    if ($tipo_mp === 'Otros' && $otros_input) {
        $tipo_mp = $otros_input;
    }

    // Verificar si la materia prima ya existe en la base de datos
    $check_sql = "SELECT COUNT(*) AS count FROM INVENTARIO_MATERIA_PRIMA WHERE NOM_MAT_PRIMA = ?";
    $check_stmt = sqlsrv_query($conn, $check_sql, array($nombre_mat_prima));

    if ($check_stmt === false) {
        $_SESSION['message'] = "Error al verificar la existencia de la materia prima: " . print_r(sqlsrv_errors(), true);
    } else {
        $row = sqlsrv_fetch_array($check_stmt, SQLSRV_FETCH_ASSOC);
        if ($row && $row['count'] > 0) {
            $_SESSION['message'] = "La materia prima '$nombre_mat_prima' ya existe en el inventario. No se puede agregar nuevamente.";
        } else {
            // Realizar la operación de multiplicación para obtener el stock actual
            $stock_calculado = $stock_act_mp * $cantidad_por_ud;

            // Insertar la nueva materia prima con el stock calculado
            $sql = "INSERT INTO INVENTARIO_MATERIA_PRIMA (NOM_MAT_PRIMA, TIPO_MP, UD_MEDIDA, CANTIDAD_POR_UD, STOCK_MIN_MP, STOCK_MAX_MP, STOCK_ACTUAL) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $params = array($nombre_mat_prima, $tipo_mp, $ud_med, $cantidad_por_ud, $stock_min_mp, $stock_max_mp, $stock_calculado);
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt === false) {
                $_SESSION['message'] = "Error al agregar la materia prima: " . print_r(sqlsrv_errors(), true);
            } else {
                $_SESSION['message'] = "¡Materia prima agregada exitosamente!"; // En el caso de éxito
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
    header("Location: AGREGAR_MATERIA_PRIMA.php");
    exit();
}
?>
