<?php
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
    header("Location: CONTROL_STOCK_PAN.php");
    exit();
}
// Obtener los valores del formulario (supongo que ya los tienes)
$ID_PAN = $_POST['ID_PAN'];
$CANTIDAD = $_POST['CANTIDAD'];
$NOMBRE_PAN = $_POST['NOMBRE_PAN'];

// Primero, obtener las cantidades relacionadas en la tabla PAN_INV_MAT_PRIM
$query = "SELECT CANTIDAD_PRODUCIDA, CANTIDAD_CONSUMIDA FROM PAN_INV_MAT_PRIM WHERE FK_ID_PAN_MP = ?";

// Preparar la consulta
$params = array($ID_PAN);
$stmt = sqlsrv_query($conn, $query, $params);

// Obtener los resultados
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

// Calcular los valores de la producción y consumo
$cantidadTotalProd = $row['CANTIDAD_PRODUCIDA'] * $CANTIDAD; // Multiplicación de CANTIDAD_PRODUCIDA * CANTIDAD
$cantidadTotalCons = $row['CANTIDAD_CONSUMIDA'] * $CANTIDAD; // Multiplicación de CANTIDAD_CONSUMIDA * CANTIDAD

// Ahora, insertamos en la tabla PRODUCCION
$queryInsert = "INSERT INTO PRODUCCION (FK_ID_PAN_MP1, FK_ID_MAT_PRIM1, FECHA_PRODUCCION, CANTIDAD_TOTAL_PROD, CANTIDAD_TOTAL_CONS)
                VALUES (?, ?, GETDATE(), ?, ?)";

// Parametros para el INSERT
$paramsInsert = array($ID_PAN, $row['FK_ID_MAT_PRIM'], $cantidadTotalProd, $cantidadTotalCons);

// Ejecutar la consulta de inserción
$stmtInsert = sqlsrv_query($conn, $queryInsert, $paramsInsert);

if (!$stmtInsert) {
    die(print_r(sqlsrv_errors(), true)); // Mostrar error si la inserción falla
}

// Actualizar el stock en la tabla PAN
$queryUpdatePan = "UPDATE PAN SET STOCK_ACT_PAN = STOCK_ACT_PAN + ? WHERE ID_PAN = ?";
$paramsUpdatePan = array($cantidadTotalProd, $ID_PAN);
$stmtUpdatePan = sqlsrv_query($conn, $queryUpdatePan, $paramsUpdatePan);

if (!$stmtUpdatePan) {
    die(print_r(sqlsrv_errors(), true)); // Mostrar error si la actualización falla
}

// Actualizar el stock en la tabla INVENTARIO_MATERIA_PRIMA
$queryUpdateMatPrima = "UPDATE INVENTARIO_MATERIA_PRIMA SET STOCK_ACTUAL = STOCK_ACTUAL - ? WHERE ID_MAT_PRIM = ?";
$paramsUpdateMatPrima = array($cantidadTotalCons, $row['FK_ID_MAT_PRIM']);
$stmtUpdateMatPrima = sqlsrv_query($conn, $queryUpdateMatPrima, $paramsUpdateMatPrima);

if (!$stmtUpdateMatPrima) {
    die(print_r(sqlsrv_errors(), true)); // Mostrar error si la actualización falla
}

// Respuesta exitosa
echo json_encode(['success' => true]);
?>
