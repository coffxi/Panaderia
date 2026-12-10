<?php
session_start();

// Verificar que se ha enviado el ID del proveedor
if (isset($_POST['ID_PROV'])) {
    // Obtener el ID del proveedor
    $id_proveedor = $_POST['ID_PROV'];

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
        header("Location: PROVEEDORES.php");
        exit();
    }

    // Marcar el proveedor como eliminado en lugar de eliminarlo físicamente
    $sql = "UPDATE PROVEEDOR SET NOM_PROV = 'proveedor eliminado' WHERE ID_PROV = ?";
    $stmt = sqlsrv_query($conn, $sql, array($id_proveedor));

    if ($stmt === false) {
        $_SESSION['message'] = "Error al marcar el proveedor como eliminado: " . print_r(sqlsrv_errors(), true);
    } else {
        $_SESSION['message'] = "Proveedor marcado como eliminado exitosamente.";
    }

    // Liberar el recurso de la consulta
    sqlsrv_free_stmt($stmt);

    // Cerrar la conexión
    sqlsrv_close($conn);
} else {
    $_SESSION['message'] = "No se ha seleccionado un proveedor para eliminar.";
}

// Redirigir a la página de proveedores
header("Location: ELIMINAR_PROVEEDOR.php");
exit();
?>
