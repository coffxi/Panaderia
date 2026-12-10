<?php
    session_start();  // Asegúrate de iniciar la sesión para poder acceder a la variable de sesión

    // Verifica si el usuario está logueado
    if (!isset($_SESSION['username'])) {
        header("Location: LOGIN.php");  // Si no está logueado, redirige al login
        exit;
    }
    $username = $_SESSION['username'];  // Obtén el nombre de usuario de la sesión

    //-----------------------------------------------------
    // Conexión a la base de datos
    $serverName = "LAPTOP-ORVR1764";  // Cambia esto por tu servidor
    $connectionOptions = array(
        "Database" => "BREADEIGHT_N",  // Cambia esto por tu base de datos
        "Uid" => "xime",  // Cambia esto por tu usuario
        "PWD" => "xime123",  // Cambia esto por tu contraseña
        "CharacterSet" => "UTF-8"
    );

    $conn = sqlsrv_connect($serverName, $connectionOptions);

    if ($conn === false) {
        echo json_encode(["error" => "Error en la conexión a la base de datos."]);
        exit;
    }

    //-----------------------------------------------------

    // Consulta para obtener los proveedores
    $sqlProveedores = "SELECT ID_PROV, NOM_PROV FROM PROVEEDOR";
    $stmtProveedores = sqlsrv_query($conn, $sqlProveedores);

    if ($stmtProveedores === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $proveedores = [];
    while ($row = sqlsrv_fetch_array($stmtProveedores, SQLSRV_FETCH_ASSOC)) {
        $proveedores[] = $row;
    }

    // Consulta para obtener los tipos de materia prima
    $sqlTiposMateria = "SELECT DISTINCT TIPO_MP FROM INVENTARIO_MATERIA_PRIMA";
    $stmtTiposMateria = sqlsrv_query($conn, $sqlTiposMateria);

    if ($stmtTiposMateria === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $tiposMateria = [];
    while ($row = sqlsrv_fetch_array($stmtTiposMateria, SQLSRV_FETCH_ASSOC)) {
        $tiposMateria[] = $row;
    }

    // Verificar si se ha seleccionado un tipo y una materia prima para obtener el stock
    $stock = null;
    // Consulta para obtener el stock actual
    if (isset($_GET['TIPO_MP']) && isset($_GET['ID_MAT_PRIM'])) {
        $tipoMP = $_GET['TIPO_MP'];
        $idMateria = $_GET['ID_MAT_PRIM'];

        $sqlStock = "SELECT STOCK_ACTUAL FROM INVENTARIO_MATERIA_PRIMA WHERE TIPO_MP = ? AND ID_MAT_PRIM = ?";
        $params = array($tipoMP, $idMateria);
        $stmtStock = sqlsrv_query($conn, $sqlStock, $params);

        if ($stmtStock === false) {
            die(json_encode(["error" => "Error en la consulta de stock."]));
        }

        if ($row = sqlsrv_fetch_array($stmtStock, SQLSRV_FETCH_ASSOC)) {
            echo json_encode(["stock" => $row['STOCK_ACTUAL']]);
        } else {
            echo json_encode(["stock" => 0]); // Si no hay stock, devolver cero
        }
        exit;
    }

    sqlsrv_free_stmt($stmtProveedores);
    sqlsrv_free_stmt($stmtTiposMateria);

    // Verificar si $stmtStock es válido antes de liberarlo
    if (isset($stmtStock) && $stmtStock !== false) {
        sqlsrv_free_stmt($stmtStock);
    }

    // Si el tipo de materia prima es recibido en la solicitud AJAX, devolver las materias correspondientes
    if (isset($_GET['TIPO_MP'])) {
        $tipoMP = $_GET['TIPO_MP'];
        $sqlMaterias = "SELECT ID_MAT_PRIM, NOM_MAT_PRIMA FROM INVENTARIO_MATERIA_PRIMA WHERE TIPO_MP = ?";
        $params = array($tipoMP);
        $stmtMaterias = sqlsrv_query($conn, $sqlMaterias, $params);
        
        if ($stmtMaterias === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $materias = [];
        while ($row = sqlsrv_fetch_array($stmtMaterias, SQLSRV_FETCH_ASSOC)) {
            $materias[] = $row;
        }

        echo json_encode($materias);  // Enviar las materias en formato JSON
        exit;
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Proveedores BreadEight-N</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <header class="header">
            <div class="logo-container">
                <img src="RECURSOS/LOGO.png" alt="Logo" class="logo">
                <h1 class="site-name"><br>BreadEight-N</h1>
            </div>
        </header>

        <main class="main">
            <div class="sidebar">
                <ul>
                    <li><a href="PROVEEDORES.php" id="inicioBtn"><i class="fa fa-undo"></i><span>Regresar</span></a></li>
                    <li><a href="PANES.php" id="RegistroBtn"><i class="fa fa-bread-slice"></i><span>Panes</span></a></li>
                    <li><a href="MATERIAS_PRIMAS.php" id="RegistroBtn"><i class="fa fa-box"></i><span>Materia Prima</span></a></li>
                    <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i><span>Salir</span></a></li>
                </ul>
            </div>

            <section class="agregar-section">
                <h7> Realizar pedido <i class="fa fa-box"></i></h7>
                <div class="formulario-pan">
                    <h3>RESTABLECIMIENTO DE MATERIAS PRIMAS</h3>
                    <form action="FUNCION_HACER_PEDIDO.php" method="POST">
                            <div class="form-row">
                                <div class="form-column">
                                    <label for="TIPO_MP">Tipo de materia prima:</label>
                                    <select id="TIPO_MP" name="TIPO_MP" required onchange="actualizarMaterias()">
                                        <option value="" disabled selected>Seleccionar</option>
                                        <?php foreach ($tiposMateria as $tipo): ?>
                                            <option value="<?= htmlspecialchars($tipo['TIPO_MP']) ?>">
                                                <?= htmlspecialchars($tipo['TIPO_MP']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <label for="materia">Nombre de la materia prima:</label>
                                    <select id="materia" name="materia" required onchange="actualizarStock()">
                                        <option value="" disabled selected>Selecciona una materia prima</option>
                                        <!-- Opciones dinámicas cargadas por JavaScript -->
                                    </select>

                                    <label for="proveedor">Proveedor:</label>
                                    <select id="proveedor" name="proveedor" required>
                                        <option value="" disabled selected>Seleccionar</option>
                                        <?php foreach ($proveedores as $proveedor): ?>
                                            <option value="<?= htmlspecialchars($proveedor['ID_PROV']) ?>">
                                                <?= htmlspecialchars($proveedor['NOM_PROV']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-column">
                                    <label for="stock_min">Stock Actual</label>
                                    <input type="number" id="stock_min" name="stock_min" value="<?= $stock ?? '' ?>" readonly>
                                    <label for="cantidad">Elegir cantidad:</label>
                                    <input type="number" id="cantidad" name="cantidad" min="1" step="1" max="100" required>
                                </div>
                            </div>
                        <div class="form-row">
                            <div class="form-column">
                                <button type="submit" class="submit-btn-añadir">Agregar</button>
                            </div>
                            <div class="form-column">
                                <button type="reset" class="submit-btn-lim">Limpiar</button>
                            </div>
                        </div>
                    </form>


                </div>
            </section>
        </main>

        <script>
            // Cargar materias según el tipo seleccionado
            function actualizarMaterias() {
                const tipoMP = document.getElementById('TIPO_MP').value;
                if (!tipoMP) {
                    document.getElementById('materia').innerHTML = '<option value="" disabled selected>Selecciona una materia prima</option>';
                    return;
                }

                // Realizar la solicitud para obtener las materias según el tipo seleccionado
                fetch(`?TIPO_MP=${tipoMP}`)
                .then(response => response.json())
                .then(materias => {
                    const selectMateria = document.getElementById('materia');
                    selectMateria.innerHTML = '<option value="" disabled selected>Selecciona una materia prima</option>';

                    materias.forEach(materia => {
                        const option = document.createElement('option');
                        option.value = materia.ID_MAT_PRIM;
                        option.textContent = materia.NOM_MAT_PRIMA;
                        selectMateria.appendChild(option);
                    });
                })
                .catch(error => console.error('Error al cargar las materias:', error));
            }

            // Actualizar el stock cuando se selecciona una materia prima
            function actualizarStock() {
                const tipoMP = document.getElementById('TIPO_MP').value;
                const materiaId = document.getElementById('materia').value;
                if (!tipoMP || !materiaId) {
                    document.getElementById('stock_min').value = ''; // Limpiar el campo de stock
                    return;
                }

                // Realizar la solicitud para obtener el stock
                fetch(`?TIPO_MP=${tipoMP}&ID_MAT_PRIM=${materiaId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.stock !== undefined) {
                            document.getElementById('stock_min').value = data.stock; // Actualizar el stock
                        } else {
                            console.error('Stock no encontrado:', data);
                            document.getElementById('stock_min').value = 'Error'; // Mostrar error si no se encuentra
                        }
                    })
                    .catch(error => {
                        console.error('Error al cargar el stock:', error);
                        document.getElementById('stock_min').value = 'Error'; // Mostrar error en caso de fallo
                    });
            }


        </script>
    </body>
</html>
