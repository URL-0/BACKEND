<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles2.css">
    <title>REGISTRO DETALLE PELUQUERO CLIENTE</title>
</head>
<body>
   <div class="container">
        <center>
            <h1 class="titulo">Formulario Detalle Peluquero Cliente</h1>
        </center>
        
        <form method="post" action="Detalle_Peluquero_Cliente_form.php">
            <div class="form-labelExterno">
                <label for="cedula" class="form-label">Cédula Peluquero (PK):</label><br>
                <input type="text" class="textBox" name="cedula" id="cedula" maxlength="4">
            </div>
            
            <div class="ingresos">
                <label for="cli_cedula" class="form-label">Cédula Cliente:</label><br>
                <input type="text" class="textBox" name="cli_cedula" id="cli_cedula" maxlength="5">
            </div>
            
            <div class="ingresos">
                <label for="fecha" class="form-label">Fecha Cita:</label><br>
                <input type="date" class="textBox" name="fecha" id="fecha">
            </div>

            <div class="ingresos">
                <label for="hora" class="form-label">Hora Cita:</label><br>
                <input type="time" class="textBox" name="hora" id="hora">
            </div>

            <div class="ingresos">
                <label for="servicio" class="form-label">ID Servicio:</label><br>
                <input type="text" class="textBox" name="servicio" id="servicio">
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
    include 'DetallePeluqueroCliente.php';
    require_once 'config/insertarDatos.php';
    
    $data = new Data();
    $detallePC = new DetallePeluqueroCliente(); 

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

       
        if (isset($_POST['guardar'])) {
            if (!empty($_POST['cedula']) && !empty($_POST['cli_cedula']) && !empty($_POST['servicio'])) {
                
                $detallePC->setCedulaPk($_POST['cedula']);
                $detallePC->setCliCedulaPk($_POST['cli_cedula']);
                $detallePC->setDetPelCliFecha($_POST['fecha'] ?? '');
                $detallePC->setDetPelCliHora($_POST['hora'] ?? '');
                $detallePC->setServicioPk($_POST['servicio']);

                $data->insertDetallePC(
                    $detallePC->getCedulaPk(),
                    $detallePC->getCliCedulaPk(),
                    $detallePC->getDetPelCliFecha(),
                    $detallePC->getDetPelCliHora(),
                    $detallePC->getServicioPk()
                );
                
                echo "<div class='datos'>¡Registro COMPLETADO con éxito a la BD!</div>";
                echo "<div class='datos'><strong>Impresión del objeto (__toString):</strong><br>" . $detallePC . "</div>";
            } else {
                echo "<div class='datos'>Error: Cédula Peluquero, Cédula Cliente e ID Servicio son obligatorios.</div>";
            }
        }
        
  
        elseif (isset($_POST['listar'])) {
            $stmt = $data->listarDetallesPC();
            ?> 
            <div class="datos">
                <table border="1">
                    <tr>
                        <th>Cédula Peluquero</th>
                        <th>Cédula Cliente</th>
                        <th>Fecha Cita</th>
                        <th>Hora Cita</th>
                        <th>ID Servicio</th>
                    </tr>
                    <?php 
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['Cedula_pk']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Cli_Cedula_pk']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Det_Pel_Cli_fecha']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Det_Pel_Cli_hora']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Servicio_pk']) . "</td>";
                        echo "</tr>";
                    }
                    ?> 
                </table>
            </div>
            <?php
        }
      
        elseif (isset($_POST['buscar'])) {
            if (!empty($_POST['cedula'])) {
                $detallePC->setCedulaPk($_POST['cedula']);
                $stmt = $data->buscarDetallePC($detallePC->getCedulaPk());
                
                if ($stmt->rowCount() > 0) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);   

                    $detallePC->setCedulaPk($row['Cedula_pk']);
                    $detallePC->setCliCedulaPk($row['Cli_Cedula_pk']);
                    $detallePC->setDetPelCliFecha($row['Det_Pel_Cli_fecha']);
                    $detallePC->setDetPelCliHora($row['Det_Pel_Cli_hora']);
                    $detallePC->setServicioPk($row['Servicio_pk']);

                    echo "<div class='datos'>Registro encontrado:<br>" . $detallePC . "</div>";
       
                    echo '<script>
                        document.getElementById("cedula").value = "' . htmlspecialchars($detallePC->getCedulaPk()) . '";
                        document.getElementById("cli_cedula").value = "' . htmlspecialchars($detallePC->getCliCedulaPk()) . '";
                        document.getElementById("fecha").value = "' . htmlspecialchars($detallePC->getDetPelCliFecha()) . '";
                        document.getElementById("hora").value = "' . htmlspecialchars($detallePC->getDetPelCliHora()) . '";
                        document.getElementById("servicio").value = "' . htmlspecialchars($detallePC->getServicioPk()) . '";
                    </script>';
                } else {
                    echo "<div class='datos'>No se encontró ningún registro con esa cédula.</div>";
                }
            } else {
                echo "<div class='datos'>Por favor, ingrese la cédula para buscar.</div>";
            }
        }

       
        elseif (isset($_POST['modificar'])) {
            if (!empty($_POST['cedula']) && !empty($_POST['cli_cedula']) && !empty($_POST['servicio'])) {
                
                $detallePC->setCedulaPk($_POST['cedula']);
                $detallePC->setCliCedulaPk($_POST['cli_cedula']);
                $detallePC->setDetPelCliFecha($_POST['fecha'] ?? '');
                $detallePC->setDetPelCliHora($_POST['hora'] ?? '');
                $detallePC->setServicioPk($_POST['servicio']);

                $data->updateDetallePC(
                    $detallePC->getCedulaPk(),
                    $detallePC->getCliCedulaPk(),
                    $detallePC->getDetPelCliFecha(),
                    $detallePC->getDetPelCliHora(),
                    $detallePC->getServicioPk()
                );
                echo "<div class='datos'>Registro MODIFICADO con éxito en la BD.</div>";
            } else {
                echo "<div class='datos'>Error: Faltan datos para modificar el registro.</div>";
            }
        }
        
  
        elseif (isset($_POST['eliminar'])) {
            if (!empty($_POST['cedula'])) {
                $detallePC->setCedulaPk($_POST['cedula']);
                $existe = $data->buscarDetallePC($detallePC->getCedulaPk());
                
                if ($existe->rowCount() > 0) {
                    $data->deleteDetallePC($detallePC->getCedulaPk());
                    echo "<div class='datos'>Registro ELIMINADO con éxito de la BD.</div>";
                } else {
                    echo "<div class='datos'>Error: La cédula ingresada no existe.</div>";
                }
            } else {
                echo "<div class='datos'>Por favor, ingrese la cédula para eliminar.</div>";
            }
        }
    }  
    ?>
</body>
</html>
