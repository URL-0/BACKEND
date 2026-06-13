<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles2.css">
    <title>REGISTRO DETALLE PELUQUERO ARTICULO</title>
</head>
<body>
   <div class="container">
        <center>
            <h1 class="titulo">Formulario Detalle Peluquero Artículo</h1>
        </center>
        
        <form method="post" action="Detalle_Peluquero_Articulo_form.php">
            <div class="form-labelExterno">
                <label for="cedula" class="form-label">Cédula Peluquero (PK):</label><br>
                <input type="text" class="textBox" name="cedula" id="cedula" maxlength="4">
            </div>
            
            <div class="ingresos">
                <label for="articulo" class="form-label">Código Artículo:</label><br>
                <input type="text" class="textBox" name="articulo" id="articulo" maxlength="5">
            </div>
            
            <div class="ingresos">
                <label for="fecha" class="form-label">Fecha:</label><br>
                <input type="date" class="textBox" name="fecha" id="fecha">
            </div>

            <div class="ingresos">
                <label for="hora" class="form-label">Hora:</label><br>
                <input type="time" class="textBox" name="hora" id="hora">
            </div>

            <div class="ingresos">
                <label for="estado" class="form-label">Estado del Artículo:</label><br>
                <input type="text" class="textBox" name="estado" id="estado">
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
    include 'DetallePeluqueroArticulo.php';
    require_once 'config/insertarDatos.php';
    
    $data = new Data();
    $detalle = new DetallePeluqueroArticulo(); 

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {


        if (isset($_POST['guardar'])) {
            if (!empty($_POST['cedula']) && !empty($_POST['articulo'])) {
                
                $detalle->setCedulaPk($_POST['cedula']);
                $detalle->setArtCodPk($_POST['articulo']);
                $detalle->setDetPelArtFecha($_POST['fecha'] ?? '');
                $detalle->setDetPelArtHora($_POST['hora'] ?? '');
                $detalle->setDetPelArtEstado($_POST['estado'] ?? '');

                $data->insertDetallePA(
                    $detalle->getCedulaPk(),
                    $detalle->getArtCodPk(),
                    $detalle->getDetPelArtFecha(),
                    $detalle->getDetPelArtHora(),
                    $detalle->getDetPelArtEstado()
                );
                
                echo "<div class='datos'>¡Registro COMPLETADO con éxito a la BD!</div>";
                echo "<div class='datos'><strong>Impresión del objeto (__toString):</strong><br>" . $detalle . "</div>";
            } else {
                echo "<div class='datos'>Error: Cédula Peluquero y Código Artículo son obligatorios.</div>";
            }
        }
       
        elseif (isset($_POST['listar'])) {
            $stmt = $data->listarDetallesPA();
            ?> 
            <div class="datos">
                <table border="1">
                    <tr>
                        <th>Cédula Peluquero</th>
                        <th>Código Artículo</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                    </tr>
                    <?php 
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['Cedula_pk']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Art_cod_pk']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Det_Pel_Art_Fecha']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Det_Pel_Art_Hora']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Det_Pel_Art_Estado']) . "</td>";
                        echo "</tr>";
                    }
                    ?> 
                </table>
            </div>
            <?php
        }
      
        elseif (isset($_POST['buscar'])) {
            if (!empty($_POST['cedula'])) {
                $detalle->setCedulaPk($_POST['cedula']);
                $stmt = $data->buscarDetallePA($detalle->getCedulaPk());
                
                if ($stmt->rowCount() > 0) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);   

                    $detalle->setCedulaPk($row['Cedula_pk']);
                    $detalle->setArtCodPk($row['Art_cod_pk']);
                    $detalle->setDetPelArtFecha($row['Det_Pel_Art_Fecha']);
                    $detalle->setDetPelArtHora($row['Det_Pel_Art_Hora']);
                    $detalle->setDetPelArtEstado($row['Det_Pel_Art_Estado']);

                    echo "<div class='datos'>Registro encontrado:<br>" . $detalle . "</div>";
       
                    echo '<script>
                        document.getElementById("cedula").value = "' . htmlspecialchars($detalle->getCedulaPk()) . '";
                        document.getElementById("articulo").value = "' . htmlspecialchars($detalle->getArtCodPk()) . '";
                        document.getElementById("fecha").value = "' . htmlspecialchars($detalle->getDetPelArtFecha()) . '";
                        document.getElementById("hora").value = "' . htmlspecialchars($detalle->getDetPelArtHora()) . '";
                        document.getElementById("estado").value = "' . htmlspecialchars($detalle->getDetPelArtEstado()) . '";
                    </script>';
                } else {
                    echo "<div class='datos'>No se encontró ningún registro con esa cédula.</div>";
                }
            } else {
                echo "<div class='datos'>Por favor, ingrese la cédula para buscar.</div>";
            }
        }

     
        elseif (isset($_POST['modificar'])) {
            if (!empty($_POST['cedula']) && !empty($_POST['articulo'])) {
                
                $detalle->setCedulaPk($_POST['cedula']);
                $detalle->setArtCodPk($_POST['articulo']);
                $detalle->setDetPelArtFecha($_POST['fecha'] ?? '');
                $detalle->setDetPelArtHora($_POST['hora'] ?? '');
                $detalle->setDetPelArtEstado($_POST['estado'] ?? '');

                $data->updateDetallePA(
                    $detalle->getCedulaPk(),
                    $detalle->getArtCodPk(),
                    $detalle->getDetPelArtFecha(),
                    $detalle->getDetPelArtHora(),
                    $detalle->getDetPelArtEstado()
                );
                echo "<div class='datos'>Registro MODIFICADO con éxito en la BD.</div>";
            } else {
                echo "<div class='datos'>Error: Faltan datos para modificar el registro.</div>";
            }
        }
        
        
        elseif (isset($_POST['eliminar'])) {
            if (!empty($_POST['cedula'])) {
                $detalle->setCedulaPk($_POST['cedula']);
                $existe = $data->buscarDetallePA($detalle->getCedulaPk());
                
                if ($existe->rowCount() > 0) {
                    $data->deleteDetallePA($detalle->getCedulaPk());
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