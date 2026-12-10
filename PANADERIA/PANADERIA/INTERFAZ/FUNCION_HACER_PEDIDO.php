<?php
session_start();  // Asegúrate de iniciar la sesión para poder acceder a la variable de sesión

// Verifica si el usuario está logueado
if (!isset($_SESSION['username'])) {
    header("Location: LOGIN.php");  // Si no está logueado, redirige al login
    exit;
}
$username = $_SESSION['username'];  // Obtén el nombre de usuario de la sesión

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
    die(print_r(sqlsrv_errors(), true));
}

// Consultar el nombre del gerente con base en el nombre de usuario
$queryGetNombreGerente = "SELECT USERNAME FROM USERS_BREADEIGHT_N WHERE USERNAME = ?";
$params = array($username);
$result = sqlsrv_query($conn, $queryGetNombreGerente, $params);

if ($result === false) {
    die(print_r(sqlsrv_errors(), true));
}

$row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
$nombreGerente = $row['USERNAME'];  // Asumiendo que el nombre de usuario es el que se usará como nombre del gerente

// Obtener la fecha actual en formato adecuado para SQL Server
$fechaOrden = date("Y-m-d");

// Verificar que los parámetros del formulario estén definidos
if (isset($_POST['proveedor'], $_POST['materia'], $_POST['cantidad'], $_POST['TIPO_MP'])) {
    $proveedor = $_POST['proveedor'];
    $materiaPrima = $_POST['materia'];
    $cantidad = $_POST['cantidad'];

    // Verifica que los valores no sean nulos o vacíos
    if (empty($proveedor) || empty($materiaPrima) || empty($cantidad)) {
        die("Error: Todos los campos deben ser completados.");
    }

    // Insertar la nueva orden
    $queryInsertOrden = "
        INSERT INTO ORDEN (F_ORDEN, NOM_GERENTE)
        VALUES (?, ?)
    ";

    $paramsOrden = array($fechaOrden, $nombreGerente);
    $insertOrdenResult = sqlsrv_query($conn, $queryInsertOrden, $paramsOrden);

    if ($insertOrdenResult === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Obtener el ID de la orden recién insertada
    $queryGetIdOrden = "SELECT SCOPE_IDENTITY() AS ID_ORDEN";
    $result = sqlsrv_query($conn, $queryGetIdOrden);

    if ($result === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
    $idOrden = $row['ID_ORDEN'];

    // Establecer un valor predeterminado de 0 para PRECIO_UNITARIO
    $precioUnitario = 0;

    // Insertar en la tabla DETALLE_ORDEN_MAT_PRIMA con PRECIO_UNITARIO como 0
    $queryInsertDetalle = "
        INSERT INTO DETALLE_ORDEN_MAT_PRIMA (FK_ID_PROV, FK_ID_MAT_PRIM, CANTIDAD_COMPRADA, F_COMPRA, PRECIO_UNITARIO)
        VALUES (?, ?, ?, ?, ?)
    ";

    $paramsDetalle = array($proveedor, $materiaPrima, $cantidad, $fechaOrden, $precioUnitario);
    $insertDetalleResult = sqlsrv_query($conn, $queryInsertDetalle, $paramsDetalle);

    if ($insertDetalleResult === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // 1. Obtener el stock actual de la materia prima desde la tabla INVENTARIO_MATERIA_PRIMA
    $queryGetStock = "SELECT STOCK_ACTUAL FROM INVENTARIO_MATERIA_PRIMA WHERE ID_MAT_PRIM = ?";
    $paramsStock = array($materiaPrima);
    $resultStock = sqlsrv_query($conn, $queryGetStock, $paramsStock);

    if ($resultStock === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $rowStock = sqlsrv_fetch_array($resultStock, SQLSRV_FETCH_ASSOC);
    $stockActual = $rowStock['STOCK_ACTUAL'];

    // 2. Calcular el nuevo stock
    $nuevoStock = $stockActual + $cantidad;

    // 3. Actualizar el stock de la materia prima en INVENTARIO_MATERIA_PRIMA
    $queryUpdateStock = "UPDATE INVENTARIO_MATERIA_PRIMA SET STOCK_ACTUAL = ? WHERE ID_MAT_PRIM = ?";
    $paramsUpdateStock = array($nuevoStock, $materiaPrima);
    $updateStockResult = sqlsrv_query($conn, $queryUpdateStock, $paramsUpdateStock);

    if ($updateStockResult === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Redirigir a la página de hacer pedido después de la inserción exitosa
    header("Location: HACER_PEDIDO.php"); // Asegúrate de que la ruta sea la correcta
    exit();
} else {
    die("Error: Los parámetros del formulario no están definidos.");
}
?>
