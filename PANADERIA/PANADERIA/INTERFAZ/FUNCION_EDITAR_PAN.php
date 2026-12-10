<?php
session_start();  // Iniciar sesión para acceder a las variables de sesión

// Verificar que el formulario se haya enviado con los datos necesarios
if (isset($_POST['ID_PAN'], $_POST['PRECIO_PAN'],$_POST['STOCK_MIN'], $_POST['STOCK_MAX'])) {
    // Obtener los valores del formulario
    $ID_PAN = $_POST['ID_PAN'];
    $PRECIO_PAN = $_POST['PRECIO_PAN'];
    $STOCK_MIN = $_POST['STOCK_MIN'];
    $STOCK_MAX = $_POST['STOCK_MAX'];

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
        header("Location: ELIMINAR_PAN.php");
        exit();
    }

    // Actualizar solo el nombre y contacto del proveedor, sin cambiar la empresa
    $sql = "UPDATE PAN SET PRECIO_PAN = ?, STOCK_MIN = ?, STOCK_MAX = ? WHERE ID_PAN = ?";
    $params = array( $PRECIO_PAN, $STOCK_MIN, $STOCK_MAX,$ID_PAN);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        $_SESSION['message'] = "Error al actualizar el pan: " . print_r(sqlsrv_errors(), true);
    } else {
        $_SESSION['message'] = "Pan actualizado exitosamente.";
    }

    // Liberar el recurso de la consulta
    sqlsrv_free_stmt($stmt);

    // Cerrar la conexión
    sqlsrv_close($conn);

    // Redirigir al listado de proveedores
    header("Location: ELIMINAR_PAN.php");
    exit();
} else {
    $_SESSION['message'] = "Faltan datos para actualizar el proveedor.";
    header("Location: ELIMINAR_PAN.php");
    exit();
}
?>
