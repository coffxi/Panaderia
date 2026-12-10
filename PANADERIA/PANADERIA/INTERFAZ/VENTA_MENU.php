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
    //------------------------------------------------------------------------

    //------------------------------------------------------------------------
    // Consulta para obtener los productos
    $sql = "SELECT ID_PAN, NOMBRE_PAN, PRECIO_PAN, TIPO_PAN, IMG FROM PAN";
    $result = sqlsrv_query($conn, $sql);  // Usamos sqlsrv_query para ejecutar la consulta
    // Agregar productos al carrito
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
        $product_id = $_POST['product_id'];
        $quantity = 1;  // Si no especificamos cantidad, asumimos que es 1
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = array(
                'quantity' => $quantity
            );
        }
    }
    //------------------------------------------------------------------------
    // Eliminar producto del carrito
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['remove_from_cart'])) {
        $product_id = $_POST['product_id'];
        if (isset($_SESSION['cart'][$product_id])) {
            // Reducir la cantidad en lugar de eliminar el producto completamente
            if ($_SESSION['cart'][$product_id]['quantity'] > 1) {
                $_SESSION['cart'][$product_id]['quantity']--;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
    }
    //------------------------------------------------------------------------
    // Método de pago
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['payment_method'])) {
        $payment_method = $_POST['payment_method'];
        $_SESSION['payment_method'] = $payment_method;
    }

    // Tipo de venta (Normal / Especial)
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sale_type'])) {
        $sale_type = $_POST['sale_type'];
        $_SESSION['sale_type'] = $sale_type;
    }
    //------------------------------------------------------------------------
    $sale_type = $_POST['sale_type'] ?? 'normal'; // Establecer el tipo de venta por defecto como 'normal'
    $special_date = $_POST['special_date'] ?? ''; // Establecer la fecha especial, si es que existe
    //------------------------------------------------------------------------
    if (isset($_POST['process_sale'])) {
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            date_default_timezone_set('America/Mexico_City');
            $sale_type = $_POST['sale_type'] ?? 'normal'; // Tipo de venta por defecto 'normal'
            $payment_method = $_POST['payment_method'] ?? 'Efectivo'; // Método de pago por defecto 'Efectivo'
            $current_date = date('Y-m-d H:i:s'); // Fecha y hora actual
    
            // Iniciar transacción
            sqlsrv_begin_transaction($conn);
    
            try {
                // Insertar en la tabla VENTA si es una venta normal
                if ($sale_type === 'normal') {
                    $promotion_type = !empty($_POST['promotion_type']) ? $_POST['promotion_type'] : 'Aplica'; // Verificamos si hay promoción aplicada
                    $query_venta = "INSERT INTO VENTA (FECHA_VENT, METODO_PAGO_V, ESTADO_VENTA, PROM_APLI_V) 
                                    OUTPUT INSERTED.ID_VENTA
                                    VALUES (?, ?, ?, ?)";
                    $params_venta = array($current_date, $payment_method, 'Completada', $promotion_type);  // Aquí se guarda el tipo de promoción
                    $stmt_venta = sqlsrv_query($conn, $query_venta, $params_venta);
    
                    // Verificar si el insert fue exitoso y obtener el ID de la venta
                    if ($stmt_venta === false) {
                        throw new Exception("Error al insertar la venta: " . print_r(sqlsrv_errors(), true));
                    }
    
                    // Obtener el ID de la venta desde el resultado del INSERT
                    $venta_id_row = sqlsrv_fetch_array($stmt_venta, SQLSRV_FETCH_ASSOC);
                    
                    if ($venta_id_row === false || empty($venta_id_row['ID_VENTA'])) {
                        throw new Exception("No se pudo obtener el ID de la venta");
                    }
    
                    $venta_id = $venta_id_row['ID_VENTA'];
    
                    // Procesar productos en el carrito
                    foreach ($_SESSION['cart'] as $product_id => $item) {
                        // Validar stock
                        $query_stock_check = "SELECT STOCK_ACT_PAN FROM PAN WHERE ID_PAN = ?";
                        $stmt_stock_check = sqlsrv_query($conn, $query_stock_check, array($product_id));
                        $stock = sqlsrv_fetch_array($stmt_stock_check, SQLSRV_FETCH_ASSOC)['STOCK_ACT_PAN'];
    
                        if ($item['quantity'] > $stock) {
                            $item['quantity'] = $stock;
                            echo "<script>alert('No hay suficiente stock de {$item['name']}. Cantidad ajustada a {$stock}.');</script>";
                        }
    
                        // Insertar en DETALLE_VENTA
                        if (empty($venta_id)) {
                            throw new Exception("ID de venta no válido");
                        }
    
                        $query_detalle = "INSERT INTO DETALLE_VENTA (FK_ID_VENTA, FK_ID_PAN, UDS_VENDIDAS) 
                                          VALUES (?, ?, ?)";
                        $params_detalle = array($venta_id, $product_id, $item['quantity']);
                        $stmt_detalle = sqlsrv_query($conn, $query_detalle, $params_detalle);
    
                        if ($stmt_detalle === false) {
                            throw new Exception("Error al insertar el detalle de venta: " . print_r(sqlsrv_errors(), true));
                        }
    
                        // Actualizar el stock
                        $query_stock_update = "UPDATE PAN SET STOCK_ACT_PAN = STOCK_ACT_PAN - ? WHERE ID_PAN = ?";
                        sqlsrv_query($conn, $query_stock_update, array($item['quantity'], $product_id));
                    }
    
                    echo '<p style="color: green;">¡Venta procesada con éxito!</p>';
                }
    
                // Si es un pedido especial
                elseif ($sale_type === 'especial') {
                    $special_date = $_POST['special_date'] ?? date('Y-m-d'); // Fecha de entrega para pedido especial
                    $promotion_type = !empty($_POST['promotion_type']) ? $_POST['promotion_type'] : 'No aplica'; // Verificamos si hay promoción aplicada
    
                    $query_pedido = "INSERT INTO PEDIDO_ESPECIAL (F_PEDIDO, F_ENTREGA, ESTADO_PEDIDO_ESP, METODO_PAGO_PE, PROM_APLI_PE) 
                                     OUTPUT INSERTED.ID_PEDIDO_ESP
                                     VALUES (?, ?, ?, ?, ?)";
                    $params_pedido = array($current_date, $special_date, 'Pendiente', $payment_method, $promotion_type);
                    $stmt_pedido = sqlsrv_query($conn, $query_pedido, $params_pedido);
    
                    if ($stmt_pedido === false) {
                        throw new Exception("Error al insertar el pedido especial: " . print_r(sqlsrv_errors(), true));
                    }
    
                    // Obtener el ID del pedido especial
                    $pedido_id_row = sqlsrv_fetch_array($stmt_pedido, SQLSRV_FETCH_ASSOC);
                    $pedido_id = $pedido_id_row['ID_PEDIDO_ESP']; // Aquí obtenemos el ID del pedido
    
                    // Insertar productos del carrito en PEDIDO_ESPECIAL
                    foreach ($_SESSION['cart'] as $product_id => $item) {
                        $query_detalle_esp = "INSERT INTO DETALLE_PEDIDO_ESPECIAL (FK_ID_PEDIDO_ESP, FK_ID_PAN_PE, UDS_VENDIDAS_PE) 
                                              VALUES (?, ?, ?)";
                        $params_detalle_esp = array($pedido_id, $product_id, $item['quantity']);
                        $result = sqlsrv_query($conn, $query_detalle_esp, $params_detalle_esp);
    
                        if ($result === false) {
                            throw new Exception("Error al insertar el detalle del pedido especial: " . print_r(sqlsrv_errors(), true));
                        }
                    }
    
                    echo '<p style="color: green;">¡Pedido especial procesado con éxito!</p>';
                }
    
                // Confirmar la transacción
                sqlsrv_commit($conn);
                
                // Limpiar el carrito después de procesar la venta
                unset($_SESSION['cart']);
            } catch (Exception $e) {
                // Si algo falla, revertir cambios
                sqlsrv_rollback($conn);
                die('Error en el proceso: ' . $e->getMessage());
            }
        } else {
            echo '<p style="color: red;">El carrito está vacío. Agrega productos antes de procesar la venta.</p>';
        }
    } 
    
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>BreadEight-N Punto de Venta</title>
        <link rel="stylesheet" href="styles.css">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <style>
            /* Estilos para el label */
            /* Contenedor del selector */
            .date-picker-container {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
                margin-bottom: 16px;
            }

            /* Estilo para el label */
            .modern-label {
                font-size: 16px;
                color: #555;
                font-weight: 600;
            }

            /* Estilo para el input */
            input[type="text"] {
                width: 100%;
                max-width: 320px;
                padding: 10px 14px;
                font-size: 14px;
                color: #333;
                background-color: #f9f9f9;
                border: 1px solid #ccc;
                border-radius: 4px; /* Bordes suaves */
                box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
                transition: border-color 0.3s ease, box-shadow 0.3s ease;
            }

            input[type="text"]:focus {
                border-color: #007BFF; /* Color azul claro */
                box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
                outline: none;
            }

            /* Personalización adicional de Flatpickr */
            .flatpickr-calendar {
                font-family: Arial, sans-serif;
                border-radius: 8px;
                border: 1px solid #ccc;
            }
            body {
                margin: 0;
                font-family: 'Roboto', sans-serif;
                padding-top: 120px;
                display: flex;
                flex-direction: column;
                background-color: #f7f7f7;
            }
            h1 {
                font-size: 1.8rem;
                font-weight: bold;
                color: #ffffff; /* Blanco cálido */
                margin: 0;
                margin-right: 50px;
            }
            .logo-container_2 {
                display: flex;
                align-items: center;
                gap: -2px; /* Ajusta el espacio entre el logo y el nombre */
                
            }

            .logo_2 {
                width: 110px; /* Ajusta el tamaño del logo si es necesario */
                height: auto;
            }
            .logo-container_2 h3 {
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

            .main-content {
                margin-left: 240px;
                margin-right: 320px;
                padding: 20px;
            }

            .categories {
                display: flex;
                gap: 10px;
                justify-content: center;
                margin-bottom: 20px;
            }

            .categories button {
                font-size: 1.2em;
                padding: 30px 40px;
                background-color: #b35c26;
                color: white;
                border: none;
                border-radius: 15px;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }

            .categories button:hover {
                background-color:rgb(238, 210, 193);
            }

            .product-section {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
                justify-content: space-between;
                padding: 10px;
            }

            .product {
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                text-align: center;
                padding: 15px;
                transition: transform 0.2s, box-shadow 0.2s;
            }

            .product img {
                max-width: 180px;
                margin-bottom: 10px;
            }

            .product h3 {
                font-size: 1.2em;
                color: #3f656d;
            }

            .product p {
                font-weight: bold;
                color: #3f656d;
            }

            .product:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
            }

            .cart-sidebar {
                background-color:rgb(255, 255, 255);
                position: fixed;
                top: 120px;
                right: 0;
                padding: 40px;
                width: 310px;
                height: calc(100vh - 120px);
                box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
                overflow-y: auto;
            }

            
            .cart-sidebar h4 {
                text-align: center;
                margin-bottom: 20px;
                font-size: 1.9em;
                color: #b6652f;
            }
            .cart-sidebar h5 {
                text-align: left;
                margin-bottom: 20px;
                font-size: 1.2em;
                color:rgb(156, 150, 146);
            }

            .cart-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px;
                border-bottom: 1px solid #e0e0e0;
            }

            .cart-item span {
                font-size: 0.9em;
            }

            .remove-btn {
                font-size: 1.2em;
                background-color:rgb(238, 98, 88);
                color: white;
                border: none;
                border-radius: 5px;
                padding: 5px 10px;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }

            .remove-btn:hover {
                background-color: #e53935;
            }

            .action-buttons button:hover {
                background-color: #4b7c80;
            }
            .sale-type {
            font-family: Arial, sans-serif; /* Fuente de texto */
            margin-bottom: 20px; /* Espacio abajo */
            }

            .sale-type-header {
                font-size: 1.4em; /* Tamaño de fuente para la cabecera */
                margin-bottom: 10px; /* Espacio abajo */
                color: #333; /* Color del texto */
            }

            .radio-buttons {
                display: flex;
                justify-content: flex-start; /* Alinea los botones de radio a la izquierda */
                gap: 100px; /* Espacio entre los botones */
            }

            .radio-buttons input[type="radio"] {
                display: none; /* Ocultamos el círculo de radio tradicional */
            }

            .radio-buttons label {
                position: relative;
                font-size: 1.1em; /* Tamaño de fuente para las etiquetas */
                color: #333; /* Color de texto */
                cursor: pointer; /* Cambia el cursor al pasar sobre el texto */
            }

            .radio-buttons label::before {
                content: ' ★ '; /* Estrella como símbolo */
                font-size: 1.5em; /* Tamaño de la estrella */
                color: #ccc; /* Color por defecto */
                position: center;
                left: -35px; /* Desplazamos la estrella hacia la izquierda */
                top: 35%;
                transform: translateY(-50%);
                transition: color 0.3s ease; /* Transición suave */
            }

            .radio-buttons input[type="radio"]:checked + label::before {
                color: #b6652f; /* Color de la estrella cuando está seleccionada (oro) */
            }

            .radio-buttons input[type="radio"]:checked + label {
                color: #b6652f; /* Color del texto cuando está seleccionado */
            }

            .radio-buttons label:hover::before {
                color: #da986c; /* Color de la estrella al pasar el ratón (tomate) */
            }

            .radio-buttons label:hover {
                color: #da986c; /* Cambia el color del texto al pasar el ratón */
            }
            .dotted-hr {
                        border: none; /* Elimina el borde por defecto */
                        border-top: 2px dotted #333; /* Línea punteada */
                        margin: 16px 0; /* Espaciado vertical */
                        width: 100%; /* Ancho completo */
                    }
                    .payment-methods {
                margin: 20px 0;
                text-align: center;
            }

            .payment-methods {
                display: flex;
                justify-content: space-between; /* Espaciado entre los botones */
                align-items: center; /* Alinear verticalmente */
                gap: 10px; /* Espacio entre los botones */
            }

            .payment-button {
                width: 48%; /* Cada botón ocupa menos de la mitad del espacio */
                padding: 15px;
                font-size: 16px;
                text-align: center;
                border: 1px solid #ddd;
                border-radius: 5px;
                cursor: pointer;
                transition: transform 0.2s ease-in-out;
            }

            .payment-button i {
                font-size: 24px; /* Tamaño del ícono */
                display: block; /* Mantener el ícono arriba */
                margin-bottom: 5px; /* Separar texto del ícono */
            }

            .payment-button.efectivo {
                background-color: #b7e4c7;
                color: #1b4332;
            }

            .payment-button.tarjeta {
                background-color: #d8e3e7;
                color: #0c5460;
            }
            .payment-button.active {
                background-color: #b6652f; /* Color cuando está seleccionado */
                color: white;
                border-color: #b6652f;
            }
            /* Estilo para los botones de acción */
            .action-buttons {
                display: flex;
                justify-content: space-between;
                margin-top: 20px;
            }

            .action-buttons button {
                padding: 10px 20px;
                font-size: 16px;
                cursor: pointer;
                border: none;
                border-radius: 5px;
                transition: background-color 0.3s;
            }

            /* Estilo para el botón "Cancelar" */
            .action-buttons button[value="cancel"] {
                background-color: #f44336;
                color: white;
            }

            .action-buttons button[value="cancel"]:hover {
                background-color: #e53935;
            }

            /* Estilo para el botón "Procesar Venta" */
            .action-buttons button[value="complete"] {
                background-color: #4CAF50;
                color: white;
            }

            .action-buttons button[value="complete"]:hover {
                background-color: #45a049;
            }
            .add-to-cart-button {
                background-color: #b6652f; /* Color del botón */
                color: white; /* Color del ícono */
                border: none; /* Sin borde */
                border-radius: 10%; /* Bordes redondeados */
                padding: 15px; /* Tamaño del botón */
                font-size: 20px; /* Tamaño base del botón */
                cursor: pointer; /* Cambia el cursor al pasar por encima */
                transition: background-color 0.3s ease; /* Transición suave */
            }

            .add-to-cart-button:hover {
                background-color: #9e5732; /* Color cuando pasa el cursor */
            }

            .add-to-cart-button i {
                font-size: 30px; /* Aumentar el tamaño del ícono */
            }

        </style>
    </head>
    <body>
        <header class="header">
            <div class="logo-container">
                <img src="RECURSOS/LOGO.png" alt="Logo" class="logo">
                <h1 class="site-name">BreadEight-N</h1>
            </div>
            <h1>Empleado: <?php echo htmlspecialchars($username); ?></h1>
        </header>

        <div class="sidebar">
            <ul>
                <li><a href="EMPLEADO_MENU.php"><i class="fa fa-home"></i> Inicio</a></li>
                <li><a href="EMP_HISTORIAL_VENTAS.php"><i class="fa fa-history"></i> Historial</a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i> Salir</a></li>
            </ul>
        </div>

        <div class="main-content">
            <!-- Selección de las categorias -->
            <section class="categories">
                <div class="category-buttons">
                    <br>
                    <a href="?categoria=Hojaldre"><button>Hojaldre</button></a>
                    <a href="?categoria=Tradicional"><button>Tradicional</button></a>
                    <a href="?categoria=Dulces"><button>Dulces</button></a>
                    <a href="?categoria=Europeos"><button>Europeos</button></a>
                    <a href="?categoria=Integrales"><button>Integrales</button></a>
                </div>
            </section>
            <!-- FUNCION DE CATEGORIAS -->
            <?php
                $categoria = isset($_GET['categoria']) ? $_GET['categoria'] : '';

                // Construir la consulta SQL
                $sql = "SELECT * FROM PAN WHERE 1=1"; 
                if (!empty($categoria)) {
                    $sql .= " AND TIPO_PAN = ?";
                }

                $stmt = sqlsrv_prepare($conn, $sql, array(&$categoria));
                if (!$stmt) {
                    die(print_r(sqlsrv_errors(), true)); // Mostrar errores si la preparación falla
                }

                $result = sqlsrv_execute($stmt);
                if ($result === false) {
                    die(print_r(sqlsrv_errors(), true)); // Mostrar errores si la ejecución falla
                }

                echo '<div class="product-section">';
                while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                    echo '<div class="product">';
                    echo '<img src="' . htmlspecialchars($row['IMG']) . '" alt="' . htmlspecialchars($row['NOMBRE_PAN']) . '">';
                    echo '<h3>' . htmlspecialchars($row['NOMBRE_PAN']) . '</h3>';
                    echo '<p>$' . number_format($row['PRECIO_PAN'], 2) . '</p>';
                
                    // Verifica si hay stock disponible
                    if ($row['STOCK_ACT_PAN'] > 0) {
                        echo '<form method="POST" action="">
                                <input type="hidden" name="product_id" value="' . $row['ID_PAN'] . '">
                                <button type="submit" name="add_to_cart" class="add-to-cart-button">
                                    <i class="fa-solid fa-basket-shopping"></i>
                                </button>
                            </form>';
                    } else {
                        echo '<p class="out-of-stock">¡Lo siento! Este producto está agotado.</p>';
                    }
                
                    echo '</div>';
                }
                echo '</div>';
                
            ?>
            <!-- Formulario de carrito -->
            <div class="cart-sidebar">
                <div class="logo-container_2">
                    <img src="RECURSOS/LOGO.png" alt="Logo" class="logo_2">
                    <h3>BreadEight-N</h3>
                </div>
                <hr class="dotted-hr">
                <!-- Selección del tipo de venta -->
                <form method="POST">
                    <div class="sale-type">
                        <label class="sale-type-header">Tipo de Venta:</label>
                        <div class="radio-buttons">
                            <input type="radio" id="normalSale" name="sale_type" value="normal" onchange="this.form.submit(); toggleDateField();" <?php echo ($sale_type == 'normal') ? 'checked' : ''; ?>>
                            <label for="normalSale">Normal</label>

                            <input type="radio" id="especialSale" name="sale_type" value="especial" onchange="this.form.submit(); toggleDateField();" <?php echo ($sale_type == 'especial') ? 'checked' : ''; ?>>
                            <label for="especialSale">Especial</label>
                        </div>

                        <!-- Campo para la fecha especial, se muestra solo si es una venta especial -->
                        <div id="specialDateField" style="display: none;">
                            <label for="specialDate">Fecha de Venta Especial:</label>
                            <!-- Cambié el tipo de input a "text" para que se pueda escribir la fecha -->
                            <input type="text" id="specialDate" name="special_date" value="<?php echo htmlspecialchars($special_date); ?>" placeholder="YYYY-MM-DD">
                        </div>
                    </div>
                </form>
        <script>
            // Función para mostrar u ocultar el campo de la fecha especial
            function toggleDateField() {
                var saleType = document.querySelector('input[name="sale_type"]:checked')?.value;
                var specialDateField = document.getElementById('specialDateField');
                
                // Verifica si el tipo de venta es especial para mostrar u ocultar el campo
                if (saleType === 'especial') {
                    specialDateField.style.display = 'block';
                } else {
                    specialDateField.style.display = 'none';
                }
            }

            // Llama a la función cuando se carga la página para asegurarnos de que el campo de fecha se maneje correctamente
            window.onload = function() {
                toggleDateField(); // Llamamos a la función para asegurarnos de que el campo de fecha se maneje correctamente
            };
        </script>




                <!-- Selección de productos en el carrito y suma total -->
                <!-- Selección de productos en el carrito y suma total -->
                <?php
                    $total = 0;
                    $total_orejitas = 0; // Para contar las orejitas
                    $descuento = 0; // Inicializamos el descuento
                    $promotion = 'Sin promoción'; // Valor predeterminado si no hay promoción

                    // Verifica si hay productos en el carrito
                    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $product_id => $item) {
                            // Realiza la consulta para obtener el nombre y el precio del pan
                            $product_query = "SELECT NOMBRE_PAN, PRECIO_PAN FROM PAN WHERE ID_PAN = ?";
                            $params = array($product_id);
                            $product_result = sqlsrv_query($conn, $product_query, $params);
                            $product = sqlsrv_fetch_array($product_result, SQLSRV_FETCH_ASSOC);
                            $nombre_pan = htmlspecialchars($product['NOMBRE_PAN']);
                            $precio_pan = number_format($product['PRECIO_PAN'], 2);

                            // Si el pan es "orejita" (suponiendo que el nombre contiene la palabra "orejita")
                            if (strpos(strtolower($nombre_pan), "orejita") !== false) {
                                $total_orejitas += $item['quantity']; // Aumentamos la cantidad de orejitas
                            }

                            // Calculamos el total sumando los productos en el carrito
                            $total += $product['PRECIO_PAN'] * $item['quantity'];
                            echo '<div class="cart-item">';
                            echo "<span>$nombre_pan</span>";
                            echo "<span>$precio_pan</span>";
                            echo "<span>Cantidad: {$item['quantity']}</span>";
                            echo '<form method="POST">
                                    <input type="hidden" name="product_id" value="' . $product_id . '">
                                    <input type="hidden" name="sale_type" value="' . $sale_type . '">
                                    <input type="hidden" name="startDate" value="' . htmlspecialchars($startDate ?? '') . '">
                                    <input type="hidden" name="endDate" value="' . htmlspecialchars($endDate ?? '') . '">
                                    <button type="submit" name="remove_from_cart" class="remove-btn"><i class="fa-solid fa-minus"></i></button>
                                </form>';
                            echo '</div>';
                        }

                        // Aplicar el descuento si hay 6 o más orejitas
                        if ($total_orejitas >= 6) {
                            $descuento = $total * 0.10; // 10% de descuento
                            $total -= $descuento; // Aplicamos el descuento al total
                            $promotion = 'Orejitas'; // Aplicar promoción de orejitas
                        }
                    }
                ?>

                <br><br>
                <!-- Descuento -->
                <?php if ($descuento > 0): ?>
                        <p style="color: #9c724c;">
                            Descuento por Orejitas: -$<?php echo number_format($descuento, 2); ?>
                        </p>
                <?php endif; ?> 
                <!-- Subtotal -->
                <h5>Subtotal: $<?php echo number_format($total + $descuento, 2); ?></h5>

                <hr class="dotted-hr">
                <h4>Total: $<?php echo number_format($total, 2); ?></h4>
                <hr class="dotted-hr">
                <!-- Formulario para métodos de pago -->
                <?php
                    // Mantener el método de pago seleccionado
                    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : ''; 
                ?>
                <!-- Selección DE TIPO DE PAGO-->
                <div class="payment-methods">
                    <form method="POST">
                        <label class="sale-type-header">Método de pago:</label>
                        <!-- Valores ocultos para mantener el estado -->
                        <input type="hidden" name="sale_type" value="<?php echo $sale_type; ?>">
                        <input type="hidden" name="special_date" value="<?php echo htmlspecialchars($special_date ?? ''); ?>">
                        <!-- Botones de método de pago -->
                        <button type="submit" name="payment_method" value="efectivo" 
                            class="payment-button efectivo <?php echo (isset($payment_method) && $payment_method === 'efectivo') ? 'active' : ''; ?>">
                            <i class="fa-solid fa-money-bill-1-wave"></i>
                            <span>Efectivo</span>
                        </button>
                        <button type="submit" name="payment_method" value="tarjeta" 
                            class="payment-button tarjeta <?php echo (isset($payment_method) && $payment_method === 'tarjeta') ? 'active' : ''; ?>">
                            <i class="fa-regular fa-credit-card"></i>
                            <span>Tarjeta</span>
                        </button>
                    </form>
                </div>

                <!-- Botones de acción (PROCESAR VENTA O CANCELAR VENTA) -->
                <div class="action-buttons">
                    <form method="POST" action="">
                        <input type="hidden" name="sale_type" value="<?php echo htmlspecialchars($sale_type); ?>">
                        <input type="hidden" name="startDate" value="<?php echo htmlspecialchars($startDate ?? ''); ?>">
                        <input type="hidden" name="endDate" value="<?php echo htmlspecialchars($endDate ?? ''); ?>">
                        <button type="submit" name="process_sale" class="process-sale-btn">
                            <i class="fa-solid fa-cash-register"></i>
                            Procesar Venta
                        </button>
                    </form>
                </div>
            </div>


        </div>

    </body>


</html>

