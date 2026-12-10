<?php
session_start();

// Verificar que se ha enviado el nombre del pan
if (isset($_POST['ID_PAN'])) {
    // Obtener el nombre del pan
    $nombre_pan = $_POST['ID_PAN'];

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
        header("Location: PANES.php");
        exit();
    }

    // Marcar el pan como eliminado en lugar de eliminarlo físicamente
    $sql = "UPDATE PAN SET NOMBRE_PAN = 'pan eliminado' WHERE ID_PAN = ?";
    $stmt = sqlsrv_query($conn, $sql, array($nombre_pan));

    if ($stmt === false) {
        $_SESSION['message'] = "Error al marcar el pan como eliminado: " . print_r(sqlsrv_errors(), true);
    } else {
        $_SESSION['message'] = "Pan marcado como eliminado exitosamente.";
    }

    // Liberar el recurso de la consulta
    sqlsrv_free_stmt($stmt);

    // Cerrar la conexión
    sqlsrv_close($conn);
} else {
    $_SESSION['message'] = "No se ha seleccionado un pan para eliminar.";
}

// Redirigir a la página de panes
header("Location: ELIMINAR_PAN.php");
exit();
?>