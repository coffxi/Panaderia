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
    die(json_encode(["error" => "Error en la conexión: " . print_r(sqlsrv_errors(), true)]));
}

// Obtener el ID del pan
$ID_PAN = $_GET['ID_PAN'] ?? 0;

// Consulta para obtener los ingredientes
$sql = "
    SELECT 
        mp.NOM_MAT_PRIMA AS NOMBRE, 
        pm.CANTIDAD_CONSUMIDA AS CANTIDAD, 
        mp.UD_MEDIDA AS UNIDAD
    FROM 
        PAN_INV_MAT_PRIM pm
    JOIN 
        INVENTARIO_MATERIA_PRIMA mp ON pm.FK_ID_MAT_PRIM = mp.ID_MAT_PRIM
    WHERE 
        pm.FK_ID_PAN_MP = ?";

$params = [$ID_PAN];
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    die(json_encode(["error" => "Error en la consulta: " . print_r(sqlsrv_errors(), true)]));
}

// Crear la respuesta JSON
$ingredientes = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $ingredientes[] = [
        "NOMBRE" => $row['NOMBRE'],
        "CANTIDAD" => $row['CANTIDAD'],
        "UNIDAD" => $row['UNIDAD']
    ];
}

echo json_encode($ingredientes);

// Cerrar la conexión
sqlsrv_close($conn);
?>
