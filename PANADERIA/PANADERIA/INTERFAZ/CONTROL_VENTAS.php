<?php
    session_start();  // Inicia la sesión
    // Verifica si el usuario está logueado
    if (!isset($_SESSION['username'])) {
        header("Location: LOGIN.php");  // Si no está logueado, redirige al login
        exit;
    }
    $username = $_SESSION['username'];  // Obtén el nombre de usuario de la sesión
    //------------------------------------------------------------------------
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
        header("Location: PANES.php");
        exit();
    }
    /*------------------------------------------------------------------------
        if (isset($_GET['categoria'])) {
            $categoria = $_GET['categoria'];

            // Conexión a la base de datos
            $serverName = "LAPTOP-ORVR1764";  // Cambia esto según tu configuración
            $connectionOptions = array(
                "Database" => "BREADEIGHT_N",
                "Uid" => "xime",  // Usuario de tu base de datos
                "PWD" => "xime123",  // Contraseña de tu base de datos
                "CharacterSet" => "UTF-8"
            );

            $conn = sqlsrv_connect($serverName, $connectionOptions);

            if ($conn === false) {
                die("Error en la conexión: " . print_r(sqlsrv_errors(), true));
            }

            if ($categoria == 'normal') {
                echo '<h3>Historial de ventas Normales</h3>';

                // Consulta de ventas normales
                $sql = "SELECT V.FECHA_VENT, V.PROM_APLI_V, P.NOMBRE_PAN, D.UDS_VENDIDAS
                        FROM VENTA V
                        JOIN DETALLE_VENTA D ON V.ID_VENTA = D.FK_ID_VENTA
                        JOIN PAN P ON D.FK_ID_PAN = P.ID_PAN";
                $stmt = sqlsrv_query($conn, $sql);

                if ($stmt === false) {
                    echo "<p>Error al cargar los datos de ventas normales: " . print_r(sqlsrv_errors(), true) . "</p>";
                } else {
                    echo '<table id="proveedoresTable" class="display">';
                    echo '<thead><tr><th>Fecha</th><th>Promoción</th><th>Nombre del Producto</th><th>Unidades Vendidas</th></tr></thead><tbody>';
                    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['FECHA_VENT']->format('Y-m-d H:i:s')) . "</td>";
                        echo "<td>" . htmlspecialchars($row['PROM_APLI_V']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['NOMBRE_PAN']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['UDS_VENDIDAS']) . "</td>";
                        echo "</tr>";
                    }
                    echo '</tbody></table>';
                }

            } elseif ($categoria == 'especial') {
                echo '<h3>Historial de Pedidos Especiales</h3>';

                // Consulta de pedidos especiales
                $sql = "SELECT PE.F_PEDIDO, PE.F_ENTREGA, PE.PROM_APLI_PE, P.NOMBRE_PAN, DPE.UDS_VENDIDAS_PE
                        FROM PEDIDO_ESPECIAL PE
                        JOIN DETALLE_PEDIDO_ESPECIAL DPE ON PE.ID_PEDIDO_ESP = DPE.FK_ID_PEDIDO_ESP
                        JOIN PAN P ON DPE.FK_ID_PAN_PE = P.ID_PAN";
                $stmt = sqlsrv_query($conn, $sql);

                if ($stmt === false) {
                    echo "<p>Error al cargar los datos de pedidos especiales: " . print_r(sqlsrv_errors(), true) . "</p>";
                } else {
                    echo '<div class="product-section"> <table id="pedidosEspecialesTable" class="display">';
                    echo '<thead><tr><th>Fecha de Pedido</th><th>Fecha de Entrega</th><th>Promoción</th><th>Nombre del Producto</th><th>Unidades Vendidas</th></tr></thead><tbody>';
                    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['F_PEDIDO']->format('Y-m-d')) . "</td>";
                        echo "<td>" . htmlspecialchars($row['F_ENTREGA']->format('Y-m-d')) . "</td>";
                        echo "<td>" . htmlspecialchars($row['PROM_APLI_PE']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['NOMBRE_PAN']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['UDS_VENDIDAS_PE']) . "</td>";
                        echo "</tr>";
                    }
                    echo '</tbody></table>';
                }
            }
            sqlsrv_close($conn);
        } else {
            echo "<p>No se ha seleccionado ninguna categoría.</p>";
        }*/
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <!-- Enlace a DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <title>BreadEight-N Punto de Venta</title>
        <link rel="stylesheet" href="styles.css">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
        <style> 
            /* Añadir estilos para la sección que contiene las tablas */
            .tables-container {
                margin-left: 400px; /* Deja espacio para la sidebar */
                margin-top: 10px;  /* Deja espacio por encima para el encabezado */
                padding: 20px;
                width: calc(100% - 700px); /* El ancho será el 100% menos el ancho de la sidebar */
                box-sizing: border-box;
                overflow-x: auto; /* Desplazamiento horizontal si es necesario */
                max-width: 90%; /* Limitar el ancho máximo */
                margin-right: center;
                margin-left: center; /* Centra el contenedor */
            }

            /* Asegura que las tablas no se desborden */
            .tables-container table {
                width: 100%; /* Hacer que la tabla ocupe todo el ancho disponible */
                table-layout: fixed; /* Asegura que las celdas se ajusten de forma más ordenada */
                border-collapse: collapse; /* Sin espacios entre celdas */
            }

            table th {
                font-size: 1.2rem;
                padding: 8px 10px;
                text-align: left;
                background-color: #9c724c;
                color: white;
            }

            table td {
                color: #584646;
                font-size: 1.2rem;
                padding: 8px 10px;
                text-align: left;
                background-color: #fafafa;
                border-bottom: 1px solid #ddd;
            }

            table td:nth-child(1), /* Ajusta ancho de primera columna */
            table th:nth-child(1) {
                width: 20%;
            }

            table td:nth-child(2), /* Ajusta ancho de segunda columna */
            table th:nth-child(2) {
                width: 30%;
            }

            table td:nth-child(3), /* Ajusta ancho de tercera columna */
            table th:nth-child(3) {
                width: 25%;
            }

            table td button, table td .button-edit {
                background-color: rgb(34, 136, 231);
                color: white;
                padding: 5px 10px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 0.8rem;
                width: auto; /* Se ajusta al contenido */
                margin: 5px 0;
            }

            table td button:hover, table td .button-edit:hover {
                background-color: rgb(20, 68, 139);
            }

            table td .button-edit {
                background-color: rgb(76, 140, 156);
            }

            table td .button-edit:hover {
                background-color: rgb(43, 175, 192);
            }


            #proveedoresTable, #pedidosEspecialesTable {
                table-layout: auto; /* Asegura que las columnas se ajusten */
            }
                            
            body {
                margin: 0;
                font-family: 'Roboto', sans-serif;
                padding-top: 120px;
                display: flex;
                flex-direction: column;
                background-color:rgb(255, 255, 255);
            }
            h1 {
                font-size: 1.8rem;
                font-weight: bold;
                color: #ffffff; /* Blanco cálido */
                margin: 0;
                margin-right: 50px;
            }
            h3 {
                text-align: center;
                margin-bottom: 10px;
                font-size: 1.7em;
                color:rgb(100, 81, 68);    
            }
            .header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                background-color: #3f656d;
                padding: 20px;
                color: white;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                z-index: 100;
            }
            .header h1 {
                font-size: 1.8rem;
                font-weight: bold;
                color: #ffffff; /* Blanco cálido */
                margin: 0;
                margin-right: 50px;
            }
            .sidebar {
                background-color: #3f2a24;
                padding: 20px;
                height: 100vh;
                width: 220px;
                position: fixed;
                top: 120px;
                left: 0;
                display: flex;
                flex-direction: column;
                gap: 15px;
                border-right: 2px solid #e0e0e0;
            }

            .sidebar button {
                width: 100%;
                padding: 10px 15px;
                background-color: #523d34;
                color: white;
                border: none;
                border-radius: 5px;
                text-align: left;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }

            .sidebar button:hover {
                background-color: #70594e;
            }
            .categories {
                margin-top: 50px;  /* Deja espacio por encima para el encabezado */
                display: flex;
                justify-content: center;
                margin-bottom: 1px;
            }

            .category-buttons {
                display: flex;
                align-items: center;
                gap: 15px; /* Espacio entre los botones */
            }

            .categories button {
                font-size: 1.2em;
                padding: 20px 30px;
                background-color: #b35c26;
                color: white;
                border: none;
                border-radius: 15px;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }

            .categories button:hover {
                background-color: rgb(238, 210, 193);
            }

        </style>
    </head>
    <body>
            <!-- Incluye las librerías de jQuery y DataTables -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

        <script>
            $(document).ready(function() {
                // Inicializar DataTable
                $('#proveedoresTable').DataTable();
                $('#pedidosEspecialesTable').DataTable();
            });
        </script>

        <header class="header">
            <div class="logo-container">
                <img src="RECURSOS/LOGO.png" alt="Logo" class="logo">
                <h1 class="site-name">BreadEight-N</h1>
            </div>
            <h1 class="site-name">Administrador: <?php echo htmlspecialchars($username); ?></h1>
        </header>

        <section class="categories">
            <div class="category-buttons">
                <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                    <button type="submit" name="categoria" value="normal">Normales</button>
                </form>
                <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                    <button type="submit" name="categoria" value="especial">Especiales</button>
                </form>
            </div>
        </section>
        <div class="tables-container">
            <?php
                if (isset($_GET['categoria'])) {
                    $categoria = $_GET['categoria'];

                    // Conexión a la base de datos
                    $serverName = "LAPTOP-ORVR1764";  // Cambia esto según tu configuración
                    $connectionOptions = array(
                        "Database" => "BREADEIGHT_N",
                        "Uid" => "xime",  // Usuario de tu base de datos
                        "PWD" => "xime123",  // Contraseña de tu base de datos
                        "CharacterSet" => "UTF-8"
                    );

                    $conn = sqlsrv_connect($serverName, $connectionOptions);

                    if ($conn === false) {
                        die("Error en la conexión: " . print_r(sqlsrv_errors(), true));
                    }

                    if ($categoria == 'normal') {
                        echo '<h3>Historial de ventas Normales</h3>';

                        // Consulta de ventas normales
                        $sql = "SELECT V.FECHA_VENT, V.PROM_APLI_V, P.NOMBRE_PAN, D.UDS_VENDIDAS
                                FROM VENTA V
                                JOIN DETALLE_VENTA D ON V.ID_VENTA = D.FK_ID_VENTA
                                JOIN PAN P ON D.FK_ID_PAN = P.ID_PAN";
                        $stmt = sqlsrv_query($conn, $sql);

                        if ($stmt === false) {
                            echo "<p>Error al cargar los datos de ventas normales: " . print_r(sqlsrv_errors(), true) . "</p>";
                        } else {
                            echo '<table id="proveedoresTable" class="display">';
                            echo '<thead><tr><th>Fecha</th><th>Promoción</th><th>Pan</th><th>Unidades Vendidas</th></tr></thead><tbody>';
                            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['FECHA_VENT']->format('Y-m-d H:i:s')) . "</td>";
                                echo "<td>" . htmlspecialchars($row['PROM_APLI_V']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['NOMBRE_PAN']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['UDS_VENDIDAS']) . "</td>";
                                echo "</tr>";
                            }
                            echo '</tbody></table>';
                        }

                    } elseif ($categoria == 'especial') {
                        echo '<h3>Historial de Pedidos Especiales</h3>';

                        // Consulta de pedidos especiales
                        $sql = "SELECT PE.F_PEDIDO, PE.F_ENTREGA, PE.PROM_APLI_PE, P.NOMBRE_PAN, DPE.UDS_VENDIDAS_PE
                                FROM PEDIDO_ESPECIAL PE
                                JOIN DETALLE_PEDIDO_ESPECIAL DPE ON PE.ID_PEDIDO_ESP = DPE.FK_ID_PEDIDO_ESP
                                JOIN PAN P ON DPE.FK_ID_PAN_PE = P.ID_PAN";
                        $stmt = sqlsrv_query($conn, $sql);

                        if ($stmt === false) {
                            echo "<p>Error al cargar los datos de pedidos especiales: " . print_r(sqlsrv_errors(), true) . "</p>";
                        } else {
                            echo '<div class="product-section"> <table id="pedidosEspecialesTable" class="display">';
                            echo '<thead><tr><th>Fecha de Pedido</th><th>Fecha de Entrega</th><th>Promoción</th><th>Pan</th><th>Unidades Vendidas</th></tr></thead><tbody>';
                            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['F_PEDIDO']->format('Y-m-d')) . "</td>";
                                echo "<td>" . htmlspecialchars($row['F_ENTREGA']->format('Y-m-d')) . "</td>";
                                echo "<td>" . htmlspecialchars($row['PROM_APLI_PE']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['NOMBRE_PAN']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['UDS_VENDIDAS_PE']) . "</td>";
                                echo "</tr>";
                            }
                            echo '</tbody></table>';
                        }
                    }
                    sqlsrv_close($conn);
                } else {
                    echo "<p>No se ha seleccionado ninguna categoría.</p>";
                }
            ?>
        </div>

        <!-- Sidebar y otros elementos -->
        <div class="sidebar">
            <ul>
                <li><a href="EMPLEADO_MENU.php"><i class="fa fa-home"></i> Inicio</a></li>
                <li><a href="VENTA_MENU.php" id="RegistroBtn"><i class="fa-solid fa-bell-concierge"></i><span>Menú</span></a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i> Salir</a></li>
            </ul>
        </div>


        <div class="sidebar">
            <ul>
                <li><a href="PANES.php"><i class="fa fa-undo"></i> Regresar</a></li>
                <li><a href="MATERIAS_PRIMAS.php"><i class="fa fa-box"></i> Materia Prima</a></li>
                <li><a href="PROVEEDORES.php"><i class="fa fa-truck"></i> Proveedores</a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i> Salir</a></li>
            </ul>
        </div>
    </body>

</html>



