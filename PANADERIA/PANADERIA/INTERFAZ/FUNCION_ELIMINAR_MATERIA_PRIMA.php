<?php
session_start();

// Verificar que se ha enviado el ID de la materia prima
if (isset($_POST['ID_MAT_PRIM']) && !empty($_POST['ID_MAT_PRIM'])) {
    // Obtener y validar el ID de la materia prima
    $id_materia_prima = $_POST['ID_MAT_PRIM'];

    // Validar que sea un número entero positivo
    if (!is_numeric($id_materia_prima) || $id_materia_prima <= 0) {
        $_SESSION['message'] = "ID inválido. Por favor, intente de nuevo.";
        header("Location: ELIMINAR_MATERIA_PRIMA.php");
        exit();
    }

    // Configuración de la conexión a la base de datos
    $serverName = "LAPTOP-ORVR1764";
    $connectionOptions = array(
        "Database" => "BREADEIGHT_N",
        "Uid" => "xime",
        "PWD" => "xime123",
        "CharacterSet" => "UTF-8"
    );

    // Conexión a la base de datos
    $conn = sqlsrv_connect($serverName, $connectionOptions);

    if ($conn === false) {
        $_SESSION['message'] = "Error en la conexión a la base de datos.";
        header("Location: ELIMINAR_MATERIA_PRIMA.php");
        exit();
    }

    // Preparar y ejecutar la consulta UPDATE para reemplazar con "producto eliminado"
    $sql = "UPDATE INVENTARIO_MATERIA_PRIMA SET NOM_MAT_PRIMA = 'producto eliminado' WHERE ID_MAT_PRIM = ?";
    $params = array($id_materia_prima);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        $_SESSION['message'] = "No se pudo actualizar la materia prima. Por favor, inténtelo más tarde.";
    } else {
        $_SESSION['message'] = "Materia prima actualizada como 'producto eliminado'.";
    }

    // Liberar recursos si la consulta fue exitosa
    if ($stmt !== false) {
        sqlsrv_free_stmt($stmt);
    }

    // Cerrar la conexión
    sqlsrv_close($conn);
} else {
    $_SESSION['message'] = "No se ha seleccionado una materia prima para actualizar.";
}

// Redirigir a la página principal
header("Location: ELIMINAR_MATERIA_PRIMA.php");
exit();
?>
