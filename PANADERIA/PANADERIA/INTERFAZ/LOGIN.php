<?php
session_start();  // Inicia la sesión

// Inicialización de una variable para el mensaje de error
$errorMessage = "";

// Verifica si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Configuración de la conexión
    $serverName = "LAPTOP-ORVR1764";
    $connectionOptions = array(
        "Database" => "BREADEIGHT_N",
        "Uid" => "xime",
        "PWD" => "xime123",
        "CharacterSet" => "UTF-8"
    );

    $conn = sqlsrv_connect($serverName, $connectionOptions);

    if (!$conn) {
        $errorMessage = "Error en la conexión a la base de datos. Por favor, inténtelo de nuevo más tarde.";
    }

    // Variables recibidas desde el formulario HTML
    $username = $_POST['name'] ?? '';
    $password = $_POST['password'] ?? '';

    // Consulta preparada para evitar SQL Injection
    if (empty($errorMessage)) {
        $sql = "SELECT * FROM USERS_BREADEIGHT_N WHERE USERNAME = ? AND PASSWORD = ?";
        $params = array($username, $password);
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            $errorMessage = "Error al ejecutar la consulta SQL. Por favor, contacte con el administrador.";
        }
    }

    // Verifica si la consulta devolvió algún resultado
    if (empty($errorMessage) && sqlsrv_has_rows($stmt)) {
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        // Guarda el nombre de usuario en la sesión
        $_SESSION['username'] = $username;  // Almacena el nombre del usuario en la sesión

        // Redirige según el rol del usuario
        if ($row['ROLE'] === 'admin') {
            // Redirige a la página del administrador
            header("Location: ADMIN_MENU.php");
            exit;
        } else if ($row['ROLE'] === 'employee') {
            // Redirige a la página del empleado
            header("Location: EMPLEADO_MENU.php");
            exit;
        } else {
            $errorMessage = "Rol desconocido. Por favor, contacte al administrador.";
        }
    } else if (empty($errorMessage)) {
        $errorMessage = "Usuario o contraseña incorrectos. Por favor, intente nuevamente.";
    }

    // Cierra la conexión
    sqlsrv_free_stmt($stmt);
    sqlsrv_close($conn);
}
?>
