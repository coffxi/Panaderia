<?php
session_start();  // Iniciar sesión para acceder a las variables de sesión

// Verifica si el usuario está logueado
if (!isset($_SESSION['username'])) {
    header("Location: LOGIN.php");  // Redirige al login si no está logueado
    exit;
}

$username = $_SESSION['username'];  // Obtén el nombre de usuario de la sesión
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proveedores BreadEight-N</title>
    <link rel="stylesheet" href="styles.css">
    <!-- Enlace a DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        /* Estilos */
        body {
            font-family: 'Playfair Display', serif;
            color: rgb(0, 0, 0);
        }
        .formulario-pan-2{
            margin-top: 100px;
            background-color: #ffffff;
            border-radius: 8px;
            width: 90%;
            margin: 20px auto;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(252, 252, 252, 0.959);
        }
        .table-container {
            margin: 20px;
            padding: 10px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgb(255, 255, 255);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 50px;
        }
        table th:nth-child(1), /* Selecciona el primer th (cabecera de la columna) */
        table td:nth-child(1) { /* Selecciona las celdas correspondientes */
            width: 50px; /* Ajusta el tamaño a tu preferencia */
        }
        table th:nth-child(3), /* Selecciona el primer th (cabecera de la columna) */
        table td:nth-child(3) { /* Selecciona las celdas correspondientes */
            width: 150px; /* Ajusta el tamaño a tu preferencia */
        }

        table th {
            width: 100%;
            font-size: 1.2rem;
            padding: 12px 15px;
            text-align: left;
        }
        table td {
            color: #584646;
            font-size: 1.3rem;
            padding: 20px 15px;
            text-align: left;
        }

        table th {
            padding: 12px 15px;
            background-color: #9c724c;
            color: white;
        }

        table td {
            background-color: #fafafa;
            border-bottom: 1px solid #ddd;
        }

        table td button, table td .button-edit {
            background-color:rgb(34, 136, 231);
            color: white;
            padding: 10px 19px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 1.3rem;
            width: 100%;
            margin: 10px 0;
            display: block;
            text-align: center;
        }

        table td button:hover, table td .button-edit:hover {
            background-color:rgb(20, 68, 139);
        }

        table td .button-edit {
            background-color: rgb(76, 140, 156);
        }

        table td .button-edit:hover {
            background-color: rgb(43, 175, 192);
        }
        /* Estilos generales del modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 50%;
            height: 100%;
            overflow: auto;
            padding-top: 60px;
            background-color: rgba(0, 0, 0, 0.5); /* Fondo semitransparente */
            transition: all 0.3s ease-in-out;
        }
        /* Contenido del modal */
        .modal-content {
            background-color:rgb(255, 255, 255);
            margin: 5% auto;
            padding: 20px;
            border-radius: 20px;
            width: 80%;  /* Ajustar el ancho */
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(255, 3, 3, 0.2); /* Sombra sutil */
        }
        /* Botón de cierre */
        .close {
            color:rgb(247, 247, 247);
            font-size: 80px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 15px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close:hover,
        .close:focus {
            color:rgb(224, 41, 21);
        }

        /* Título del modal */
        #modalTitle {
            font-size: 2rem;
            color: #333;
            font-weight: bold;
            margin-bottom: 20px;
        }
        /* Estilo de los campos de entrada (inputs) */
        .modal input[type="text"] {
            width: 80%;
            padding: 20px;
            margin: 10px 0;
            border: 2px solid #ccc;
            border-radius: 20px;
            background-color: #f7f7f7;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .modal input[type="text"]:focus {
            border-color: #e4c7a5; /* Color del borde al enfocar */
            outline: none; /* Quitar el contorno */
        }

        /* Estilo de las etiquetas (labels) */
        .modal label {
            font-size: 1.5rem;
            color:rgb(2, 2, 2);
            margin-bottom: 6px;
            display: block;
        }

        /* Botón de enviar */
        .modal button {
            background-color: #849c4c;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 1.3rem;
            width: 62%;
            margin: 0 auto; /* Esto centrará el botón horizontalmente */
            display: block; 
            transition: background-color 0.3s ease;
        }
        .modal button:hover {
            background-color: #e4c7a598;
        }
        /* Ajuste para cuando el modal está a la derecha */
        .modal {
            right: 0;  /* Mover el modal hacia la derecha */
            left: auto;
        }


    </style>
</head>
<body>
    <!-- Encabezado -->
    <header class="header">
        <div class="logo-container">
            <img src="RECURSOS/LOGO.png" alt="Logo" class="logo">
            <h1 class="site-name"><br>BreadEight-N</h1>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="main">
        <div class="sidebar">
            <ul>
                <li><a href="PANES.php" id="inicioBtn"><i class="fa fa-undo"></i><span>Regresar</span></a></li>
                <li><a href="PROVEEDORES.php" id="proveedoresBtn"><i class="fa fa-truck"></i><span>Proveedores</span></a></li>
                <li><a href="MATERIAS_PRIMAS.php" id="RegistroBtn"><i class="fa fa-box"></i><span>Materia Prima</span></a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i><span>Salir</span></a></li>
            </ul>
        </div>
        <section class="agregar-section">
            <br><br><br><br>
            <h7>Historial de pedidos <i class="fa-solid fa-rotate-right"></i></h7>
            <br>
            <div class="formulario-pan-2">
                <hr>
                <!-- Tabla de Proveedores -->
                <table id="proveedoresTable" class="display">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Gerente</th>
                            <th>Fecha</th>
                            <th>Materia Prima</th> <!-- Nueva columna para mostrar la materia prima -->
                            <th>Cantidad</th> <!-- Nueva columna para mostrar la materia prima -->
                        </tr>
                    </thead>
                    <tbody>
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
        die("Error en la conexión: " . print_r(sqlsrv_errors(), true));
    }

    // Consulta para obtener las órdenes, excluyendo los productos marcados como 'producto eliminado'
    $sql = "
    SELECT 
        O.ID_ORDEN, 
        O.F_ORDEN, 
        O.NOM_GERENTE, 
        IMP.NOM_MAT_PRIMA,
        DOMP.CANTIDAD_COMPRADA
    FROM 
        ORDEN O
    JOIN 
        DETALLE_ORDEN_MAT_PRIMA DOMP ON O.ID_ORDEN = DOMP.ID_DET_ORD_MAT_PRIMA  
    JOIN 
        INVENTARIO_MATERIA_PRIMA IMP ON DOMP.FK_ID_MAT_PRIM = IMP.ID_MAT_PRIM
    WHERE 
        IMP.NOM_MAT_PRIMA != 'producto eliminado'";  // Filtrar productos eliminados

    $stmt = sqlsrv_query($conn, $sql);

    // Verifica si la consulta se ejecutó correctamente
    if ($stmt === false) {
        die("Error en la consulta: " . print_r(sqlsrv_errors(), true));
    }

    // Mostrar los datos en la tabla
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['ID_ORDEN']) . "</td>";
        echo "<td>" . htmlspecialchars($row['NOM_GERENTE']) . "</td>";
        
        // Verificar si F_ORDEN es un objeto DateTime y formatearlo
        $fechaOrden = $row['F_ORDEN'];
        if ($fechaOrden instanceof DateTime) {
            $fechaOrden = $fechaOrden->format('Y-m-d');  // Formato de fecha
        }
        echo "<td>" . htmlspecialchars($fechaOrden) . "</td>";
        
        // Mostrar el nombre de la materia prima
        echo "<td>" . htmlspecialchars($row['NOM_MAT_PRIMA']) . "</td>";
        echo "<td>" . htmlspecialchars($row['CANTIDAD_COMPRADA']) . "</td>";
        echo "</tr>";
    }

    sqlsrv_free_stmt($stmt);  // Libera el recurso de la consulta después de usarlo
    sqlsrv_close($conn);  // Cierra la conexión a la base de datos
?>

                    </tbody>
                </table>

            </div>
        </section>
    </main>

    

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#proveedoresTable').DataTable();  // Inicializar DataTable
        });

    </script>
</body>
</html>
