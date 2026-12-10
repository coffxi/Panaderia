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
        #modalSUB {
            font-size: 1.5rem;
            color: #c0392b;
            font-weight: bold;
            margin-bottom: 20px;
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
                <li><a href="MATERIAS_PRIMAS.php" id="RegistroBtn"><i class="fa fa-carrot "></i><span>Materia Prima</span></a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i><span>Salir</span></a></li>
            </ul>
        </div>
        <section class="agregar-section">
            <br><br><br><br>
            <h7>Datos del pan <i class="fa-solid fa-bread-slice"></i></h7>
            <br>
            <div class="formulario-pan-2">
                <hr>
                <!-- Tabla de Proveedores -->
                <table id="proveedoresTable" class="display">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Precio</th>
                            <th>Stock minimo</th>
                            <th>Stock maximo</th>
                            <th>Stock actual</th>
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

    // Consulta para obtener los panes, excluyendo los que tienen NOMBRE_PAN = 'pan eliminado'
    $sql = "
    SELECT 
        ID_PAN, 
        NOMBRE_PAN, 
        TIPO_PAN, 
        PRECIO_PAN, 
        STOCK_MIN, 
        STOCK_MAX, 
        STOCK_ACT_PAN 
    FROM 
        PAN
    WHERE 
        NOMBRE_PAN != 'pan eliminado'";  // Filtrar panes eliminados

    $stmt = sqlsrv_query($conn, $sql);

    if ($stmt === false) {
        echo "<tr><td colspan='4'>Error al cargar los datos: " . print_r(sqlsrv_errors(), true) . "</td></tr>";
    } else {
        // Mostrar los datos en la tabla
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['ID_PAN']) . "</td>";
            echo "<td>" . htmlspecialchars($row['NOMBRE_PAN']) . "</td>";
            echo "<td>" . htmlspecialchars($row['TIPO_PAN']) . "</td>";
            echo "<td>" . htmlspecialchars($row['PRECIO_PAN']) . "</td>";
            echo "<td>" . htmlspecialchars($row['STOCK_MIN']) . "</td>";
            echo "<td>" . htmlspecialchars($row['STOCK_MAX']) . "</td>";
            echo "<td>" . htmlspecialchars($row['STOCK_ACT_PAN']) . "</td>";
            echo "<td>
                    <form method='POST' action='FUNCION_ELIMINAR_PAN.php' style='display:inline-block;'>
                        <input type='hidden' name='ID_PAN' value='" . htmlspecialchars($row['ID_PAN']) . "'>
                        <button class='button'><i class='fa fa-trash'></i>  Eliminar</button>
                    </form>
                    <button class='button-edit' onclick='openModal(" . htmlspecialchars($row['ID_PAN']) . ", 
                                                                    \"" . htmlspecialchars($row['NOMBRE_PAN']) . "\",
                                                                     \"" . htmlspecialchars($row['PRECIO_PAN']) . "\", 
                                                                     \"" . htmlspecialchars($row['STOCK_MIN']) . "\", 
                                                                     \"" . htmlspecialchars($row['STOCK_MAX']) . "\")'>
                        <i class='fa fa-pencil-alt'></i> Editar
                    </button>
                </td>";
            echo "</tr>";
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
            <h9 id="modalTitle">Editar datos del pan</h9>
            <hr><br>
            <form method="POST" action="FUNCION_EDITAR_PAN.php">
                <input type="hidden" id="ID_PAN" name="ID_PAN">
                <input type="hidden" id="NOMBRE_PAN" name="NOMBRE_PAN">
                <label for="PRECIO_PAN">Precio</label>
                <input type="text" id="PRECIO_PAN" name="PRECIO_PAN" required>
                <label for="STOCK_MIN">Stock minimo</label>
                <input type="text" id="STOCK_MIN" name="STOCK_MIN" required>
                <label for="STOCK_MAX">Stock maximo</label>
                <input type="text" id="STOCK_MAX" name="STOCK_MAX" required>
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
        function openModal(ID_PAN, NOMBRE_PAN, PRECIO_PAN, STOCK_MIN,STOCK_MAX) {
            document.getElementById('NOMBRE_PAN').value = NOMBRE_PAN;

            document.getElementById('ID_PAN').value = ID_PAN;
            document.getElementById('PRECIO_PAN').value = PRECIO_PAN;
            document.getElementById('STOCK_MIN').value = STOCK_MIN;
            document.getElementById('STOCK_MAX').value = STOCK_MAX;
            document.getElementById('modalTitle').textContent = "Editar pan #" + ID_PAN + NOMBRE_PAN;  // Mostrar ID en el título
            document.getElementById('myModal').style.display = "block";
        }

        // Función para cerrar el modal
        function closeModal() {
            document.getElementById('myModal').style.display = "none";
        }
    </script>
</body>
</html>
