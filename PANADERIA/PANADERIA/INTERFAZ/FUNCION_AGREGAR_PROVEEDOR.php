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
    $nombre_proveedor = htmlspecialchars($_POST['nombre_prov']);
    $contacto_proveedor = htmlspecialchars($_POST['contacto_prov']);
    $empresa_proveedor = htmlspecialchars($_POST['empresa']);

    // Verificar si el proveedor ya existe en la base de datos
    $check_sql = "SELECT COUNT(*) FROM PROVEEDOR WHERE NOM_PROV = ?";
    $check_stmt = sqlsrv_query($conn, $check_sql, array($nombre_proveedor));

    if ($check_stmt === false) {
        $_SESSION['message'] = "Error al verificar la existencia del proveedor: " . print_r(sqlsrv_errors(), true);
    } else {
        $row = sqlsrv_fetch_array($check_stmt, SQLSRV_FETCH_ASSOC);
        if ($row['COUNT(*)'] > 0) {
            $_SESSION['message'] = "El proveedor '$nombre_proveedor' ya existe en la base de datos. No se puede agregar nuevamente.";
        } else {
            // Insertar el nuevo proveedor
            $sql = "INSERT INTO PROVEEDOR (NOM_PROV, CONTACTO_PROV, EMPRESA) VALUES (?, ?, ?)";
            $params = array($nombre_proveedor, $contacto_proveedor, $empresa_proveedor);
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt === false) {
                // Si la consulta falla, se agrega un mensaje de error
                $_SESSION['message'] = "Error al agregar proveedor: " . print_r(sqlsrv_errors(), true);
            } else {
                $_SESSION['message'] = "¡Proveedor agregado exitosamente!"; // En el caso de éxito
            }

            // Liberar el recurso de la consulta de inserción
            sqlsrv_free_stmt($stmt);
        }
    }

    // Liberar el recurso de la consulta de verificación
    sqlsrv_free_stmt($check_stmt);

    // Cerrar la conexión
    sqlsrv_close($conn);

    // Redirigir a la misma página
    header("Location: AGREGAR_PROVEEDOR.php");
    exit();  // Asegúrate de llamar a exit() después de la redirección
}
?>
