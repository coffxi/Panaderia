<?php
// Iniciar sesión si es necesario
session_start();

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
    $_SESSION['message'] = "Fallo en la conexión: " . print_r(sqlsrv_errors(), true);
    header("Location: tuPagina.php"); // Redirigir a la misma página para mostrar el mensaje
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recuperar los datos del formulario
    $idPan = $_POST['pan'];  // ID del pan
    $tiposMateria = $_POST['TIPO_MP'];  // Tipo de materia prima (opcional, por si es necesario para otras validaciones)

    // Asegúrate de que los datos de materias y cantidades estén siendo recibidos correctamente
    $materias = isset($_POST['materias']) ? json_decode($_POST['materias'], true) : null;
    $cantidades = isset($_POST['cantidades']) ? json_decode($_POST['cantidades'], true) : null;

    // Verificar que los datos no sean null o vacíos
    if ($materias === null || $cantidades === null || count($materias) === 0 || count($cantidades) === 0) {
        $_SESSION['message'] = "Error: No se han recibido los datos de los ingredientes correctamente.";
        header("Location: tuPagina.php"); // Redirigir a la misma página para mostrar el mensaje
        exit();
    }

    // Iniciar la transacción
    sqlsrv_begin_transaction($conn); // Inicia la transacción

    try {
        // Insertar los ingredientes (materias primas) en la tabla PAN_INV_MAT_PRIM
        for ($i = 0; $i < count($materias); $i++) {
            // Obtener el nombre de la materia prima y la cantidad
            $materiaNombre = $materias[$i];
            $cantidadConsumida = (float)$cantidades[$i];  // Convierte la cantidad a float

            // Consultar el ID de la materia prima a partir del nombre
            $sqlMateria = "SELECT ID_MAT_PRIM FROM INVENTARIO_MATERIA_PRIMA WHERE NOM_MAT_PRIMA = ?";
            $stmtMateria = sqlsrv_prepare($conn, $sqlMateria, array(&$materiaNombre));

            if (!sqlsrv_execute($stmtMateria)) {
                throw new Exception("Error al obtener el ID de la materia prima: " . print_r(sqlsrv_errors(), true));
            }

            // Obtener el ID de la materia prima
            $rowMateria = sqlsrv_fetch_array($stmtMateria, SQLSRV_FETCH_ASSOC);
            if ($rowMateria === false) {
                throw new Exception("Materia prima no encontrada.");
            }

            $idMateria = $rowMateria['ID_MAT_PRIM'];

            // Insertar en PAN_INV_MAT_PRIM
            $sqlInsert = "INSERT INTO PAN_INV_MAT_PRIM (FK_ID_PAN_MP, FK_ID_MAT_PRIM, FECHA_PRODUCCION, CANTIDAD_PRODUCIDA, CANTIDAD_CONSUMIDA)
                          VALUES (?, ?, GETDATE(), 10, ?)";
            $paramsInsert = array($idPan, $idMateria, $cantidadConsumida);
            $stmtInsert = sqlsrv_prepare($conn, $sqlInsert, $paramsInsert);

            if (!sqlsrv_execute($stmtInsert)) {
                throw new Exception("Error al insertar ingrediente: " . print_r(sqlsrv_errors(), true));
            }

            // Actualizar el stock en INVENTARIO_MATERIA_PRIMA
            $sqlUpdate = "UPDATE INVENTARIO_MATERIA_PRIMA
                          SET STOCK_ACTUAL = STOCK_ACTUAL - ?
                          WHERE ID_MAT_PRIM = ?";
            $paramsUpdate = array($cantidadConsumida, $idMateria);
            $stmtUpdate = sqlsrv_prepare($conn, $sqlUpdate, $paramsUpdate);

            if (!sqlsrv_execute($stmtUpdate)) {
                throw new Exception("Error al actualizar stock: " . print_r(sqlsrv_errors(), true));
            }
        }

        // Si todo está bien, hacer commit de la transacción
        sqlsrv_commit($conn);

        // Guardar mensaje de éxito en la sesión
        $_SESSION['message'] = "Receta agregada correctamente y stocks actualizados.";
        header("Location: AGREGAR INGREDIENTES.php"); // Redirigir a la página para mostrar el mensaje
        exit();
    } catch (Exception $e) {
        // Si ocurre un error, hacer rollback de la transacción
        sqlsrv_rollback($conn);
        $_SESSION['message'] = "Error: " . $e->getMessage();
        header("Location: AGREGAR_INGREDIENTES.php"); // Redirigir a la misma página para mostrar el mensaje
        exit();
    }
}
?>
