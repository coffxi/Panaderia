<?php
session_start();  // Iniciar sesión para acceder a las variables de sesión

// Verificar que el formulario se haya enviado con los datos necesarios
if (isset($_POST['id_proveedor'], $_POST['nombre_proveedor'], $_POST['contacto'])) {
    // Obtener los valores del formulario
    $id_proveedor = $_POST['id_proveedor'];
    $nombre_proveedor = $_POST['nombre_proveedor'];
    $contacto = $_POST['contacto'];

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
        header("Location: ELIMINAR_PROVEEDOR.php");
        exit();
    }

    // Actualizar solo el nombre y contacto del proveedor, sin cambiar la empresa
    $sql = "UPDATE PROVEEDOR SET NOM_PROV = ?, CONTACTO_PROV = ? WHERE ID_PROV = ?";
    $params = array($nombre_proveedor, $contacto, $id_proveedor);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        $_SESSION['message'] = "Error al actualizar el proveedor: " . print_r(sqlsrv_errors(), true);
    } else {
        $_SESSION['message'] = "Proveedor actualizado exitosamente.";
    }

    // Liberar el recurso de la consulta
    sqlsrv_free_stmt($stmt);

    // Cerrar la conexión
    sqlsrv_close($conn);

    // Redirigir al listado de proveedores
    header("Location: ELIMINAR_PROVEEDOR.php");
    exit();
} else {
    $_SESSION['message'] = "Faltan datos para actualizar el proveedor.";
    header("Location: ELIMINAR_PROVEEDOR.php");
    exit();
}
?>
