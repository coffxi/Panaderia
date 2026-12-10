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
                background-color: #e7da22;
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
                background-color:rgb(139, 132, 20);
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
                width: 10%;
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
                width: 50%;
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
            h5 {
                text-align: center;
                font-size: 2.5rem;
                color: #9c724c;
                margin-top: 5px;   /* Ajusta el espacio superior */
                margin-bottom: -20px; /* Ajusta el espacio inferior */
            }
            .estilo-mensaje {
                font-size: 18px; /* Tamaño del texto */
                color:rgb(221, 125, 41); /* Color del texto (verde en este caso) */
                font-weight: bold; /* Texto en negrita */
                background-color: #f9f9f9; /* Color de fondo */
                padding: 10px; /* Espaciado interno */
                border: 1px solid #ccc; /* Borde */
                border-radius: 5px; /* Bordes redondeados */
                text-align: center; /* Centrar el texto */
                box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2); /* Sombra */
            }
            /* Estilo para el contenedor de la lista */
            .lista-ingredientes {
                list-style-type: none; /* Elimina los puntos o números predeterminados */
                padding: 0; /* Elimina el espaciado interno del contenedor */
                margin: 0; /* Elimina el margen externo */
            }

            /* Estilo para los elementos de la lista */
            .lista-ingredientes li {
                font-size: 16px; /* Tamaño del texto */
                color: #333; /* Color del texto */
                background-color:rgb(228, 199, 165); /* Color de fondo */
                margin: 5px 0; /* Espaciado entre los elementos */
                padding: 10px; /* Espaciado interno */
                border: 1px solid #ddd; /* Borde para separar los elementos */
                border-radius: 5px; /* Bordes redondeados */
                box-shadow: 1px 1px 3px rgb(228, 199, 165); /* Sombra */
            }

            .lista-ingredientes {
                display: grid;
                grid-template-columns: repeat(3, 1fr); /* Tres columnas */
                gap: 10px; /* Espaciado entre las columnas y filas */
            }

            .lista-ingredientes li {
                font-size: 16px;
                color: #444;
                background-color: #fff;
                padding: 10px;
                border: 1px solid #ddd;
                border-radius: 5px;
                text-align: center;
                box-shadow: 1px 1px 5px rgb(228, 199, 165);
            }
            .lista-ingredientes li {
                opacity: 0; /* Comienza invisible */
                transform: translateY(20px); /* Mueve hacia abajo */
                transition: opacity 0.3s ease, transform 0.3s ease;
            }

            .lista-ingredientes li.show {
                opacity: 1; /* Se hace visible */
                transform: translateY(0); /* Vuelve a su posición original */
            }
            /* Estilo general del formulario */
            #produccionForm {
                display: flex;
                flex-direction: column;
                align-items: flex-start; /* Alinear elementos a la izquierda */
                gap: 10px; /* Espaciado entre los elementos */
                font-family: Arial, sans-serif;
                background-color:rgb(228, 199, 165);
                padding: 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                width: 300px; /* Ancho del formulario */
                box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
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
            <h7>Control de stock <i class="fa-solid fa-bread-slice"></i></h7>
            <br>
            <div class="formulario-pan-2">
                <hr>
                <!-- Tabla de Proveedores -->
                <table id="proveedoresTable" class="display">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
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
                                echo "<td>" . htmlspecialchars($row['STOCK_MIN']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['STOCK_MAX']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['STOCK_ACT_PAN']) . "</td>";
                                echo "<td>
                                        <button class='button' onclick='openModal(" . htmlspecialchars($row['ID_PAN']) . ", 
                                                                                    \"" . htmlspecialchars($row['NOMBRE_PAN']) . "\",
                                                                                    \"" . htmlspecialchars($row['PRECIO_PAN']) . "\", 
                                                                                    \"" . htmlspecialchars($row['STOCK_MIN']) . "\", 
                                                                                    \"" . htmlspecialchars($row['STOCK_MAX']) . "\")'>
                                        <i class='fa-solid fa-kitchen-set'></i> Producir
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
                <h9 id="modalTitle">Producir pan</h9>
                <hr><br>
                <div id="receta">
                    <!-- Aquí se mostrará la receta dinámicamente -->
                    <p id="mensajeProduccion"class="estilo-mensaje"></p>
                    <h5>RECETA</h5><br>
                    <hr>
                    <ul id="ingredientesList"class="lista-ingredientes"></ul>
                </div>
                <form method="POST" >
                    <input type="hidden" id="ID_PAN" name="ID_PAN">
                    <input type="hidden" id="NOMBRE_PAN" name="NOMBRE_PAN">
                    <form method="POST"id="produccionForm" action="FUNCION_PRODUCIR_PAN.php">
                        <br>
                        <label for="cantidad">Cantidad a producir</label>
                        <input type="number" id="cantidad" name="CANTIDAD" required>
                        <button type="submit">
                            Producir <i class="fa-solid fa-floppy-disk"></i>
                        </button>
                    </form>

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
        function openModal(ID_PAN, NOMBRE_PAN, PRECIO_PAN, STOCK_MIN, STOCK_MAX) {
            document.getElementById('ID_PAN').value = ID_PAN;
            document.getElementById('NOMBRE_PAN').value = NOMBRE_PAN;
            document.getElementById('modalTitle').textContent = "Producir" + " " + NOMBRE_PAN;

            // Realizar petición AJAX para obtener la receta
            fetch('OBTENER_RECETA.php?ID_PAN=' + ID_PAN)
                .then(response => response.json())
                .then(data => {
                    const ingredientesList = document.getElementById('ingredientesList');
                    ingredientesList.innerHTML = ""; // Limpiar la lista

                    // Llenar la lista de ingredientes
                    data.forEach(ingrediente => {
                        const li = document.createElement('li');
                        li.textContent = `${ingrediente.NOMBRE} ${ingrediente.CANTIDAD} ${ingrediente.UNIDAD}`;
                        ingredientesList.appendChild(li);
                        setTimeout(() => {
                            li.classList.add('show'); // Añade la clase para animar
                        }, 100); // Retraso para que la animación sea visible
                    });

                    // Mensaje de cantidad producida
                    const mensajeProduccion = document.getElementById('mensajeProduccion');
                    mensajeProduccion.textContent = `Esta receta produce la cantidad de 10 ${NOMBRE_PAN}.`;
                })
                .catch(error => console.error('Error al obtener la receta:', error));

            document.getElementById('myModal').style.display = "block";
        }
        // Función para cerrar el modal
        function closeModal() {
            document.getElementById('myModal').style.display = "none";
        }
        // Función para manejar el envío del formulario y realizar la solicitud AJAX
        document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('produccionForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Evita que el formulario se envíe de forma tradicional
        
        const cantidad = document.getElementById('cantidad').value;
        const ID_PAN = document.getElementById('ID_PAN').value;
        const NOMBRE_PAN = document.getElementById('NOMBRE_PAN').value;

        // Realizamos la petición AJAX para procesar la producción
        fetch('FUNCION_PRODUCIR_PAN.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                ID_PAN: ID_PAN,
                CANTIDAD: cantidad,
                NOMBRE_PAN: NOMBRE_PAN
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert("Producción registrada con éxito.");
                closeModal(); // Cierra el modal después de la producción exitosa
            } else {
                alert("Hubo un error al registrar la producción.");
            }
        })
        .catch(error => {
            console.error('Error al realizar la operación:', error);
            alert("Hubo un error. Intenta nuevamente.");
        });
    });
});

    </script>
</body>

</html>
