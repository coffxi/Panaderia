<?php
session_start();  // Iniciar sesión para acceder a las variables de sesión

// Verificar que el formulario se haya enviado con los datos necesarios
if (isset($_POST['id_materia_prima'], $_POST['cantidad_ud'], $_POST['stock_min_mp'], $_POST['stock_max_mp'])) {
    // Obtener los valores del formulario
    $id_materia_prima = $_POST['id_materia_prima'];
    $cantidad_ud = $_POST['cantidad_ud'];
    $stock_min_mp = $_POST['stock_min_mp'];
    $stock_max_mp = $_POST['stock_max_mp'];

    // Conexión a la base de datos
    $serverName = "LAPTOP-ORVR1764";
    $connectionOptions = array(
        "Database" => "BREADEIGHT_N",
        "Uid" => "xime",
        "PWD" => "xime123",
        "CharacterSet" => "UTF-8"
    );

    $conn = sqlsrv_connect($serverName, $connectionOptions);

    if ($conn === false) {
        $_SESSION['message'] = "Error en la conexión a la base de datos.";
        header("Location: ELIMINAR_MATERIA_PRIMA.php");
        exit();
    }

    // Actualizar solo la cantidad por unidad, stock mínimo y máximo de la materia prima
    $sql = "UPDATE INVENTARIO_MATERIA_PRIMA SET CANTIDAD_POR_UD = ?, STOCK_MIN_MP = ?, STOCK_MAX_MP = ? WHERE ID_MAT_PRIM = ?";
    $params = array($cantidad_ud, $stock_min_mp, $stock_max_mp, $id_materia_prima);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        $_SESSION['message'] = "Error al actualizar la materia prima: " . print_r(sqlsrv_errors(), true);
    } else {
        $_SESSION['message'] = "Materia prima actualizada exitosamente.";
    }

    // Liberar el recurso de la consulta
    sqlsrv_free_stmt($stmt);

    // Cerrar la conexión
    sqlsrv_close($conn);

    // Redirigir al listado de materia prima
    header("Location: ELIMINAR_MATERIA_PRIMA.php");
    exit();
} else {
    $_SESSION['message'] = "Faltan datos para actualizar la materia prima.";
    header("Location: ELIMINAR_MATERIA_PRIMA.php");
    exit();
}
?>
