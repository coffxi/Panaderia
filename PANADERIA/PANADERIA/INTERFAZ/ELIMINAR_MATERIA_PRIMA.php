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
        table th:nth-child(2), /* Selecciona el primer th (cabecera de la columna) */
        table td:nth-child(2) { /* Selecciona las celdas correspondientes */
            width: 200px; /* Ajusta el tamaño a tu preferencia */
        }
        table th:nth-child(3), /* Selecciona el primer th (cabecera de la columna) */
        table td:nth-child(3) { /* Selecciona las celdas correspondientes */
            width: 100px; /* Ajusta el tamaño a tu preferencia */
        }
        table th:nth-child(4), /* Selecciona el primer th (cabecera de la columna) */
        table td:nth-child(4) { /* Selecciona las celdas correspondientes */
            width: 50px; /* Ajusta el tamaño a tu preferencia */
        }
        table th:nth-child(5), /* Selecciona el primer th (cabecera de la columna) */
        table td:nth-child(5) { /* Selecciona las celdas correspondientes */
            width: 80px; /* Ajusta el tamaño a tu preferencia */
        }
        table th:nth-child(6), /* Selecciona el primer th (cabecera de la columna) */
        table td:nth-child(6) { /* Selecciona las celdas correspondientes */
            width: 80px; /* Ajusta el tamaño a tu preferencia */
        }
        table th:nth-child(7), /* Selecciona el primer th (cabecera de la columna) */
        table td:nth-child(7) { /* Selecciona las celdas correspondientes */
            width: 40px; /* Ajusta el tamaño a tu preferencia */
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
            background-color: rgb(156, 76, 76);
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
            background-color: #c0392b;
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
        #modalTitle2 {
            font-size: 1.5rem;
            color: #c0392b;
            font-weight: bold;
            margin-bottom: 20px;
        }
        #modalTitle3 {
            font-size: 1.5rem;
            color:rgb(43, 108, 192);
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
        .modal input[type="text"], .modal input[type="number"] {
            width: 80%;
            padding: 20px;
            margin: 10px 0;
            border: 2px solid #ccc;
            border-radius: 20px;
            background-color: #f7f7f7;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .modal input[type="text"]:focus, .modal input[type="number"]:focus {
            border-color: #e4c7a5;
            outline: none;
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
                <li><a href="MATERIAS_PRIMAS.php" id="inicioBtn"><i class="fa fa-undo"></i><span>Regresar</span></a></li>
                <li><a href="PANES.php" id="RegistroBtn"><i class="fa fa-bread-slice"></i><span>Panes</span></a></li>
                <li><a href="PROVEEDORES.php" id="proveedoresBtn"><i class="fa fa-truck"></i><span>Proveedores</span></a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i><span>Salir</span></a></li>
            </ul>
        </div>
        <section class="agregar-section">
            <br><br><br><br><br>
            <h7>Datos de la materia prima <i class="fa-solid fa-carrot"></i></h7>
            <br>
            <div class="formulario-pan-2">
                <hr>
                <!-- Tabla de Proveedores -->
                <table id="proveedoresTable" class="display">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Materia prima</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Unidad de medida</th>
                            <th>Stock minimo</th>
                            <th>Stock maximo</th>
                            <th>Funciones</th>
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

// Consulta para obtener los proveedores
$sql = "SELECT ID_MAT_PRIM, NOM_MAT_PRIMA, TIPO_MP,CANTIDAD_POR_UD,UD_MEDIDA,STOCK_MIN_MP,STOCK_MAX_MP
        FROM INVENTARIO_MATERIA_PRIMA";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    echo "<tr><td colspan='4'>Error al cargar los datos: " . print_r(sqlsrv_errors(), true) . "</td></tr>";
} else {
    // Mostrar los datos en la tabla, excluyendo los productos eliminados
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        // Verificar si el producto está marcado como "producto eliminado"
        if ($row['NOM_MAT_PRIMA'] !== 'producto eliminado') {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['ID_MAT_PRIM']) . "</td>";
            echo "<td>" . htmlspecialchars($row['NOM_MAT_PRIMA']) . "</td>";
            echo "<td>" . htmlspecialchars($row['TIPO_MP']) . "</td>";
            echo "<td>" . htmlspecialchars($row['CANTIDAD_POR_UD']) . "</td>";
            echo "<td>" . htmlspecialchars($row['UD_MEDIDA']) . "</td>";
            echo "<td>" . htmlspecialchars($row['STOCK_MIN_MP']) . "</td>";
            echo "<td>" . htmlspecialchars($row['STOCK_MAX_MP']) . "</td>";
            
            echo "<td>
                        <form method='POST' action='FUNCION_ELIMINAR_MATERIA_PRIMA.php' style='display:inline-block;'>
                            <input type='hidden' name='ID_MAT_PRIM' value='" . htmlspecialchars($row['ID_MAT_PRIM']) . "'>
                            <button class='button'><i class='fa fa-trash'></i> Eliminar</button>
                        </form>
                        <button class='button-edit' onclick='openModal(" . htmlspecialchars($row['ID_MAT_PRIM']) . ", 
                                                                        \"" . htmlspecialchars($row['NOM_MAT_PRIMA']) . "\", 
                                                                        \"" . htmlspecialchars($row['TIPO_MP']) . "\", 
                                                                        \"" . htmlspecialchars($row['CANTIDAD_POR_UD']) . "\", 
                                                                        \"" . htmlspecialchars($row['STOCK_MIN_MP']) . "\", 
                                                                        \"" . htmlspecialchars($row['STOCK_MAX_MP']) . "\")'>
                            <i class='fa fa-pencil-alt'></i> Editar
                        </button>
                    </td>";
            echo "</tr>";
        }
    }
}

sqlsrv_close($conn);
?>

                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Modal de Edición -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h9 id="modalTitle">Editar materia prima</h9>
            <br>
            <h9 id="modalTitle2">Nombre:</h9>
            <br>
            <h9 id="modalTitle3">Tipo:</h9>
            <hr><br>
            <form method="POST" action="FUNCION_EDITAR_MATERIA_PRIMA.php">
                <input type="hidden" id="id_materia_prima" name="id_materia_prima">
                <input type="hidden" id="nombre_mat_prima" name="nombre_mat_prima">
                <input type="hidden" id="tipo_mp" name="tipo_mp">
                <label for="cantidad_ud">Cantidad por unidad</label>
                <input type="number" id="cantidad_ud" name="cantidad_ud" min="1.00" step="1.00" max="1000.00" required> 
                <label for="stock_min_mp">Stock minimo</label>
                <input type="number" id="stock_min_mp" name="stock_min_mp" min="50.00" step="10.00" max="100.00" required>
                <label for="stock_max_mp">Stock maximo</label>
                <input type="number" id="stock_max_mp" name="stock_max_mp" min="50.00" step="10.00" max="200.00" required>
                <button type="submit">Guardar cambios <i class="fa-solid fa-floppy-disk"></i></button>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#proveedoresTable').DataTable();  // Inicializar DataTable
        });

        // Función para abrir el modal con datos de proveedor
        function openModal(id, nombre_mat_prim, tipo_mp,cantidad_ud,stock_min_mp,stock_max_mp) {
            document.getElementById('id_materia_prima').value = id;
            document.getElementById('cantidad_ud').value = cantidad_ud;
            document.getElementById('stock_min_mp').value = stock_min_mp;
            document.getElementById('stock_max_mp').value = stock_max_mp;

            document.getElementById('nombre_mat_prima').value = nombre_mat_prim;
            document.getElementById('tipo_mp').value = tipo_mp;
            document.getElementById('modalTitle').textContent = "Editar materia prima #" + id;  // Mostrar ID en el título
            document.getElementById('modalTitle2').textContent = "Nombre de la materia prima:" + nombre_mat_prim;  // Mostrar el nombre de la materia
            document.getElementById('modalTitle3').textContent = "Tipo:" + tipo_mp;  // Mostrar el nombre de la materia
            document.getElementById('myModal').style.display = "block";
        }

        // Función para cerrar el modal
        function closeModal() {
            document.getElementById('myModal').style.display = "none";
        }
    </script>
</body>
</html>
