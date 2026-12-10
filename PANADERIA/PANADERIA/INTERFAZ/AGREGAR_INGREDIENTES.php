<?php
  session_start();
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
  $sqlPanes = "SELECT ID_PAN, NOMBRE_PAN FROM PAN WHERE NOMBRE_PAN != 'pan eliminado'";
  $stmtPanes = sqlsrv_query($conn, $sqlPanes);

  if ($stmtPanes === false) {
      die(print_r(sqlsrv_errors(), true));
  }

  $panes = [];
  while ($row = sqlsrv_fetch_array($stmtPanes, SQLSRV_FETCH_ASSOC)) {
      $panes[] = $row;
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
  if (isset($_GET['TIPO_MP']) && isset($_GET['ID_MAT_PRIM'])) {
      $tipoMP = $_GET['TIPO_MP'];
      $idMateria = $_GET['ID_MAT_PRIM'];
      
      $sqlStock = "SELECT STOCK_ACTUAL, UD_MEDIDA FROM INVENTARIO_MATERIA_PRIMA WHERE TIPO_MP = ? AND ID_MAT_PRIM = ? AND NOM_MAT_PRIMA != 'producto eliminado'";
      $params = array($tipoMP, $idMateria);
      $stmtStock = sqlsrv_query($conn, $sqlStock, $params);

      if ($stmtStock === false) {
          die(json_encode(["error" => "Error en la consulta de stock."]));
      }

      if ($row = sqlsrv_fetch_array($stmtStock, SQLSRV_FETCH_ASSOC)) {
          echo json_encode([
              "stock" => $row['STOCK_ACTUAL'],
              "ud_med" => $row['UD_MEDIDA']  // Devolver también la unidad de medida
          ]);
      } else {
          echo json_encode(["stock" => 0, "ud_med" => '']); // Si no hay stock, devolver cero y vacío para la unidad de medida
      }
      exit;
  }

  sqlsrv_free_stmt($stmtTiposMateria);

  // Verificar si $stmtStock es válido antes de liberarlo
  if (isset($stmtStock) && $stmtStock !== false) {
      sqlsrv_free_stmt($stmtStock);
  }

  // Si el tipo de materia prima es recibido en la solicitud AJAX, devolver las materias correspondientes
  if (isset($_GET['TIPO_MP'])) {
      $tipoMP = $_GET['TIPO_MP'];
      $sqlMaterias = "SELECT ID_MAT_PRIM, NOM_MAT_PRIMA FROM INVENTARIO_MATERIA_PRIMA WHERE TIPO_MP = ? AND NOM_MAT_PRIMA != 'producto eliminado'";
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
    //-----------------------------------------------------
    // Verificar que las variables están llegando correctamente



?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panes BreadEight-N</title>

    <!-- Estilos y fuentes -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php
            if (isset($_SESSION['message'])) {
                echo "<div class='message show'>" . $_SESSION['message'] . "</div>";
                unset($_SESSION['message']);  // Eliminar el mensaje después de mostrarlo
            }
        ?>
    <style>
        .message {
        font-size: 1.5rem;
        position: fixed; /* Cambia a fixed para mantenerlo siempre visible en pantalla */
        bottom: -100px; /* Inicialmente fuera de la vista */
        left: 50%;
        transform: translateX(-50%);
        background-color: #99fa7b; /* Fondo claro */
        color: #168500; /* Texto oscuro */
        border-left: 6px solid #55f724; 
        padding: 20px;
        border-radius: 10px;
        opacity: 0; /* Empieza invisible */
        pointer-events: none; /* Impide que se pueda hacer clic en ella */
        transition: opacity 0.5s ease, bottom 0.5s ease; /* Transición suave */
        z-index: 9999; /* Siempre encima de todo */
        }

        .message.show {
            opacity: 1; /* Hacerla visible */
            pointer-events: auto; /* Permitir interacciones cuando esté visible */
            bottom: 50px; /* Posición visible cuando la clase 'show' está activa */
        }
    </style>
    <!-- Encabezado -->
    <header class="header">
        <div class="logo-container">
            <img src="RECURSOS/LOGO.png" alt="Logo" class="logo">
            <h1 class="site-name">BreadEight-N</h1>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="main">
        <div class="sidebar">
            <ul>
                <li><a href="PANES.php"><i class="fa fa-undo"></i> Regresar</a></li>
                <li><a href="MATERIAS_PRIMAS.php"><i class="fa fa-box"></i> Materia Prima</a></li>
                <li><a href="PROVEEDORES.php"><i class="fa fa-truck"></i> Proveedores</a></li>
                <li><a href="LOGOUT.php"><i class="fa fa-sign-out-alt"></i> Salir</a></li>
            </ul>
        </div>
        <section class="agregar-section">
            <h7>Receta<i class="fa fa-egg"></i></h7>
            <div class="formulario-pan">
                <h3>Ingredientes del Pan</h3>
                <form id="formReceta" method="POST" action="AGREGAR_RECETA.php" onsubmit="return enviarFormulario()">                    <!-- Categorías y Materia Prima -->
                    <div class="form-row">
                        <div class="form-column">
                            <label for="pan">Pan:</label>
                            <select id="pan" name="pan" required>
                                <option value="" disabled selected>Seleccionar</option>
                                <?php foreach ($panes as $pan): ?>
                                    <option value="<?= htmlspecialchars($pan['ID_PAN']) ?>">
                                        <?= htmlspecialchars($pan['NOMBRE_PAN']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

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
                            <select id="materia" name="materia" onchange="actualizarStock()">
                                <option value="" disabled selected>Selecciona una materia prima</option>
                                <!-- Opciones dinámicas cargadas por JavaScript -->
                            </select>
                        </div>

                        <!-- Stock y Cantidad -->
                        <div class="form-column">
                            <label for="stock_min">Stock Actual</label>
                            <input type="number" id="stock_min" name="stock_min" value="<?= $stock ?? '' ?>" readonly>
                            <label for="ud_med">Unidad de medida:</label>
                            <input type="text" id="ud_med" readonly />
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="form-row">
                        <div class="form-column">
                            <label for="cantidad">Elegir cantidad:</label>
                            <input type="number" id="cantidad" name="cantidad" min="1.00" step="0.50" max="30.00" >
                        </div>
                        <div class="form-column">
                            <br><br>
                            <button type="button" class="submit-btn-añadir" onclick="agregarIngrediente()">Agregar</button>
                        </div>
                    </div>

                    <!-- Tabla de Ingredientes -->
                    <hr>
                    <input type="hidden" name="materias" id="materias" />
                    <input type="hidden" name="cantidades" id="cantidades" />
                    <table id="tablaIngredientes">
                        <thead>
                            <tr>
                                <th>Materia Prima</th>
                                <th>Categoría</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                    <!-- Botones Finales -->
                    <div class="form-row">
                        <div class="form-column">
                            <button type="button" class="submit-btn-lim" onclick="limpiarTabla()">Limpiar Tabla</button>
                        </div>
                        <div class="form-column">
                            <button type="submit" class="submit-btn-fin">
                                <i class="fa fa-check"></i> Finalizar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <!-- Script para manejar la interactividad -->
    <script src="FUNCIONES.js"></script>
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
            // Actualizar el stock y la unidad de medida cuando se selecciona una materia prima
            function actualizarStock() {
                const tipoMP = document.getElementById('TIPO_MP').value;
                const materiaId = document.getElementById('materia').value;
                if (!tipoMP || !materiaId) {
                    document.getElementById('stock_min').value = ''; // Limpiar el campo de stock
                    document.getElementById('ud_med').value = ''; // Limpiar el campo de unidad de medida
                    return;
                }

                // Realizar la solicitud para obtener el stock y la unidad de medida
                fetch(`?TIPO_MP=${tipoMP}&ID_MAT_PRIM=${materiaId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.stock !== undefined) {
                            document.getElementById('stock_min').value = data.stock; // Actualizar el stock
                        } else {
                            console.error('Stock no encontrado:', data);
                            document.getElementById('stock_min').value = 'Error'; // Mostrar error si no se encuentra
                        }
                        
                        if (data.ud_med !== undefined) {
                            document.getElementById('ud_med').value = data.ud_med; // Actualizar la unidad de medida
                        } else {
                            console.error('Unidad de medida no encontrada:', data);
                            document.getElementById('ud_med').value = 'Error'; // Mostrar error si no se encuentra
                        }
                    })
                    .catch(error => {
                        console.error('Error al cargar el stock y unidad de medida:', error);
                        document.getElementById('stock_min').value = 'Error'; // Mostrar error en caso de fallo
                        document.getElementById('ud_med').value = 'Error'; // Mostrar error en unidad de medida
                    });
            }

            // Función para agregar el ingrediente a la tabla
function agregarIngrediente() {
    const materiaSelect = document.getElementById('materia');
    const cantidadInput = document.getElementById('cantidad');
    const tabla = document.getElementById('tablaIngredientes').getElementsByTagName('tbody')[0];

    const materia = materiaSelect.options[materiaSelect.selectedIndex].text;
    const categoria = document.getElementById('TIPO_MP').value;
    const cantidad = cantidadInput.value.trim();

    // Verificación de campos
    if (!materia || !cantidad || isNaN(cantidad) || cantidad <= 0) {
        alert('Por favor, completa todos los campos correctamente.');
        return;
    }

    // Crear una nueva fila en la tabla
    const nuevaFila = tabla.insertRow();
    
    // Crear celdas para materia prima, categoría y cantidad
    const celdaMateria = nuevaFila.insertCell(0);
    const celdaCategoria = nuevaFila.insertCell(1);
    const celdaCantidad = nuevaFila.insertCell(2);

    // Asignar los valores a las celdas
    celdaMateria.textContent = materia;
    celdaCategoria.textContent = categoria;
    celdaCantidad.textContent = cantidad;

    // Limpiar los campos después de agregar el ingrediente
    materiaSelect.value = '';
    cantidadInput.value = '';
}
             // Función para limpiar la tabla
                function limpiarTabla() {
                    const tabla = document.getElementById('tablaIngredientes').getElementsByTagName('tbody')[0];
                    tabla.innerHTML = ''; // Elimina todas las filas
                }
// Función para enviar los datos al formulario
function enviarFormulario() {
    const materias = [];
    const cantidades = [];

    const tabla = document.getElementById('tablaIngredientes').getElementsByTagName('tbody')[0];
    const filas = tabla.getElementsByTagName('tr');
    
    if (filas.length === 0) {
        alert("No hay ingredientes agregados.");
        return false; // Detener el envío si no hay ingredientes
    }

    for (let i = 0; i < filas.length; i++) {
        const celdas = filas[i].getElementsByTagName('td');
        materias.push(celdas[0].textContent.trim());
        cantidades.push(celdas[2].textContent.trim());
    }

    const form = document.forms[0];
    form.materias.value = JSON.stringify(materias);
    form.cantidades.value = JSON.stringify(cantidades);

    return true; // Permitir el envío si todo es válido
}




    </script>
</body>
</html>
