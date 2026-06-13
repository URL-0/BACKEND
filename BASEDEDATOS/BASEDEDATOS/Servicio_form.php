<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles2.css">
    <title>REGISTRO DE SERVICIOS</title>
</head>
<body>
   <div class="container">
        <center>
            <h1 class="titulo">Formulario de Registro de Servicios</h1>
        </center>
        <form method="post" action="Servicio_form.php">
            <div class="form-labelExterno">
                <label for="id" class="form-label">ID Servicio (PK):</label><br>
                <input type="number" class="textBox" name="id" id="id" ">
            </div>
            <div class="ingresos">
                <label for="nombre" class="form-label">Nombre del Servicio:</label><br>
                <input type="text" class="textBox" name="nombre" id="nombre">
            </div>
            <div class="ingresos">
                <label for="precio" class="form-label">Precio (S/.):</label><br>
                <input type="number"  class="textBox" name="precio" id="precio">
            </div>
            <br>
            <input type="submit" class="btn form-labelExterno" value="Guardar" name="guardar">
            <button type="submit" class="btn" name="listar"><span>📨</span> Listar </button>
            <input type="submit" class="btn" name="buscar" value="Buscar">
            <input type="submit" class="btn" name="modificar" value="Modificar">
            <input type="submit" class="btn" name="eliminar" value="Eliminar">
        </form>
    </div><br>
  
    <?php
    include 'Servicio.php';
    require_once 'config/insertarDatos.php';
    
    $data = new Data();
    $servicio = new Servicio(); 

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        // 1. GUARDAR SERVICIO
        if (isset($_POST['guardar'])) {
            if (!empty($_POST['id']) && !empty($_POST['nombre']) && isset($_POST['precio']) && $_POST['precio'] !== '') {
                
                $existe = $data->buscarServicio($_POST['id']);
                if ($existe->rowCount() > 0) {
                    echo "<div class='datos'>No se puede crear: El ID de servicio ya está registrado.</div>";
                } else {
      
                    $servicio->setServicioPk($_POST['id']);
                    $servicio->setServNombre($_POST['nombre']);
                    $servicio->setServPrecio($_POST['precio']); 

                    $data->insertServicio(
                        $servicio->getServicioPk(),
                        $servicio->getServNombre(),
                        $servicio->getServPrecio()
                    );
                    
                    echo "<div class='datos'>¡Servicio REGISTRADO con éxito a la BD!</div>";
                    echo "<div class='datos'><strong>Impresión del objeto (__toString):</strong><br>" . $servicio . "</div>";
                }
            } else {
                echo "<div class='datos'>Error: El ID, Nombre y el Precio son campos obligatorios.</div>";
            }
        }
        
        // 2. LISTAR SERVICIOS
        elseif (isset($_POST['listar'])) {
            $stmt = $data->listarServicios();
            ?> 
            <div class="datos">
                <table border="1">
                    <tr>
                        <th>ID (PK)</th>
                        <th>Nombre del Servicio</th>
                        <th>Precio</th>
                    </tr>
                    <?php 
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['Servicio_pk']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['Serv_nombre']) . '</td>';
                        echo '<td>S/. ' . number_format($row['Serv_precio'], 2) . '</td>';
                        echo "</tr>";
                    }
                    ?> 
                </table>
            </div>
            <?php
        }
        
        // 3. BUSCAR SERVICIO
        elseif (isset($_POST['buscar'])) {
            if (!empty($_POST['id'])) {
                $servicio->setServicioPk($_POST['id']);
                $stmt = $data->buscarServicio($servicio->getServicioPk());
                
                if ($stmt->rowCount() > 0) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);   

                    $servicio->setServicioPk($row['Servicio_pk']);
                    $servicio->setServNombre($row['Serv_nombre']);
                    $servicio->setServPrecio($row['Serv_precio']);

                    echo "<div class='datos'>Servicio encontrado:<br>" . $servicio . "</div>";
   
                    echo '<script>
                        document.getElementById("id").value = "' . htmlspecialchars($servicio->getServicioPk()) . '";
                        document.getElementById("nombre").value = "' . htmlspecialchars($servicio->getServNombre()) . '";
                        document.getElementById("precio").value = "' . htmlspecialchars($servicio->getServPrecio()) . '";
                    </script>';
                } else {
                    echo "<div class='datos'>No se encontró ningún servicio con ese ID.</div>";
                }
            } else {
                echo "<div class='datos'>Por favor, ingrese el ID para buscar.</div>";
            }
        }

        // 4. MODIFICAR SERVICIO
        elseif (isset($_POST['modificar'])) {
            if (!empty($_POST['id']) && !empty($_POST['nombre']) && isset($_POST['precio']) && $_POST['precio'] !== '') {
                
                $existe = $data->buscarServicio($_POST['id']);
                if ($existe->rowCount() == 0) {
                    echo "<div class='datos'>No se puede modificar: El ID no existe en la BD.</div>";
                } else {
  
                    $servicio->setServicioPk($_POST['id']);
                    $servicio->setServNombre($_POST['nombre']);
                    $servicio->setServPrecio($_POST['precio']);

                    $data->updateServicio(
                        $servicio->getServicioPk(),
                        $servicio->getServNombre(),
                        $servicio->getServPrecio()
                    );
                    echo "<div class='datos'>Registro MODIFICADO con éxito en la BD.</div>";
                }                      
            } else {
                echo "<div class='datos'>Error: Faltan datos para modificar el registro del servicio.</div>";
            }
        }
        
        // 5. ELIMINAR SERVICIO
        elseif (isset($_POST['eliminar'])) {
            if (!empty($_POST['id'])) {
                $servicio->setServicioPk($_POST['id']);
                $existe = $data->buscarServicio($servicio->getServicioPk());
                
                if ($existe->rowCount() > 0) {
                    $data->deleteServicio($servicio->getServicioPk());
                    echo "<div class='datos'>Registro ELIMINADO con éxito de la BD.</div>";
                } else {
                    echo "<div class='datos'>Error: El ID ingresado no existe.</div>";
                }
            } else {
                echo "<div class='datos'>Por favor, ingrese el ID para eliminar.</div>";
            }
        }
    }  
    ?>
</body>
</html>