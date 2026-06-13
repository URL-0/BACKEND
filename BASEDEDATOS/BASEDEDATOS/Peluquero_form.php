<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles2.css">
    <title>REGISTRO DE PELUQUEROS</title>
</head>

<body>

            <button type="button" class="btn" style="width: 80%; height: 45px;" 
                    onclick="window.location.href='Detalle_Peluquero_Articulo_form.php'">
                    Gestionar Detalle de Artículos
            </button>

            <button type="button" class="btn" style="width: 80%; height: 45px;" 
                    onclick="window.location.href='Detalle_Peluquero_Cliente_form.php'">
                    Gestionar Detalle de Clientes
            </button>

       
   <div class="container">
        <center>
            <h1 class="titulo">Formulario de Registro de Peluqueros</h1>
        </center>
        <form method="post" action="Peluquero_form.php">
            <div class="form-labelExterno">
                <label for="cedula" class="form-label">Cédula (PK):</label><br>
                <input type="text" class="textBox" name="cedula" id="cedula" maxlength="4" ">
            </div>
            <div class="ingresos">
                <label for="nombre" class="form-label">Nombre Completo:</label><br>
                <input type="text" class="textBox" name="nombre" id="nombre">
            </div>
            <div class="ingresos">
                <label for="edad" class="form-label">Edad:</label><br>
                <input type="number" class="textBox" name="edad" id="edad">
            </div>
            <div class="ingresos">
                <label for="direccion" class="form-label">Dirección:</label><br>
                <input type="text" class="textBox" name="direccion" id="direccion">
            </div>
            <div class="ingresos">
                <label for="telefono" class="form-label">Teléfono:</label><br>
                <input type="text" class="textBox" name="telefono" id="telefono" maxlength="9">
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
    include 'Peluquero.php';
    require_once 'config/insertarDatos.php';
    
    $data = new Data();
    $peluquero = new Peluquero(); 

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (isset($_POST['guardar'])) {
            if (!empty($_POST['cedula']) && !empty($_POST['nombre']) && !empty($_POST['edad']) && !empty($_POST['direccion'])) {
                
                $existe = $data->buscarPeluquero($_POST['cedula']);
                if ($existe->rowCount() > 0) {
                    echo "<div class='datos'>No se puede crear: La cédula ya está registrada.</div>";
                } else {
      
                    $peluquero->setCedula($_POST['cedula']);
                    $peluquero->setPelNom($_POST['nombre']);
                    $peluquero->setPelEdad($_POST['edad']); 
                    $peluquero->setPelDirec($_POST['direccion']);
                    $peluquero->setPelTel($_POST['telefono']);

                    $data->insertPeluquero(
                        $peluquero->getCedula(),
                        $peluquero->getPelNom(),
                        $peluquero->getPelEdad(),
                        $peluquero->getPelDirec(),
                        $peluquero->getPelTel()
                    );
                    
                    echo "<div class='datos'>¡Peluquero REGISTRADO con éxito a la BD!</div>";
                    echo "<div class='datos'><strong>Impresión del objeto (__toString):</strong><br>" . $peluquero . "</div>";
                }
            } else {
                echo "<div class='datos'>Error: Cédula, Nombre, Edad y Dirección son campos obligatorios.</div>";
            }
        }
        
        
        elseif (isset($_POST['listar'])) {
            $stmt = $data->listarPeluqueros();
            ?> 
            <div class="datos">
                <table border="1">
                    <tr>
                        <th>Cédula (PK)</th>
                        <th>Nombre Completo</th>
                        <th>Edad</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                    </tr>
                    <?php 
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['cedula_pk']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['pel_nom']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['pel_edad']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['pel_direc']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['pel_tel'] ?? 'Sin número') . '</td>';
                        echo "</tr>";
                    }
                    ?> 
                </table>
            </div>
            <?php
        }
        
        
        elseif (isset($_POST['buscar'])) {
            if (!empty($_POST['cedula'])) {
                $peluquero->setCedula($_POST['cedula']);
                $stmt = $data->buscarPeluquero($peluquero->getCedula());
                
                if ($stmt->rowCount() > 0) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);   

                    $peluquero->setCedula($row['cedula_pk']);
                    $peluquero->setPelNom($row['pel_nom']);
                    $peluquero->setPelEdad($row['pel_edad']);
                    $peluquero->setPelDirec($row['pel_direc']);
                    $peluquero->setPelTel($row['pel_tel']);

                    echo "<div class='datos'>Peluquero encontrado:<br>" . $peluquero . "</div>";
   
                    echo '<script>
                        document.getElementById("cedula").value = "' . htmlspecialchars($peluquero->getCedula()) . '";
                        document.getElementById("nombre").value = "' . htmlspecialchars($peluquero->getPelNom()) . '";
                        document.getElementById("edad").value = "' . htmlspecialchars($peluquero->getPelEdad()) . '";
                        document.getElementById("direccion").value = "' . htmlspecialchars($peluquero->getPelDirec()) . '";
                        document.getElementById("telefono").value = "' . htmlspecialchars($peluquero->getPelTel()) . '";
                    </script>';
                } else {
                    echo "<div class='datos'>No se encontró ningún peluquero con esa cédula.</div>";
                }
            } else {
                echo "<div class='datos'>Por favor, ingrese la cédula para buscar.</div>";
            }
        }

        
        elseif (isset($_POST['modificar'])) {
            if (!empty($_POST['cedula']) && !empty($_POST['nombre']) && !empty($_POST['edad']) && !empty($_POST['direccion'])) {
                
                $existe = $data->buscarPeluquero($_POST['cedula']);
                if ($existe->rowCount() == 0) {
                    echo "<div class='datos'>No se puede modificar: La cédula no existe en la BD.</div>";
                } else {
  
                    $peluquero->setCedula($_POST['cedula']);
                    $peluquero->setPelNom($_POST['nombre']);
                    $peluquero->setPelEdad($_POST['edad']);
                    $peluquero->setPelDirec($_POST['direccion']);
                    $peluquero->setPelTel($_POST['telefono']);

                    $data->updatePeluquero(
                        $peluquero->getCedula(),
                        $peluquero->getPelNom(),
                        $peluquero->getPelEdad(),
                        $peluquero->getPelDirec(),
                        $peluquero->getPelTel()
                    );
                    echo "<div class='datos'>Registro MODIFICADO con éxito en la BD.</div>";
                }                      
            } else {
                echo "<div class='datos'>Error: Faltan datos obligatorios para modificar el registro.</div>";
            }
        }
        
        
        elseif (isset($_POST['eliminar'])) {
            if (!empty($_POST['cedula'])) {
                $peluquero->setCedula($_POST['cedula']);
                $existe = $data->buscarPeluquero($peluquero->getCedula());
                
                if ($existe->rowCount() > 0) {
                    $data->deletePeluquero($peluquero->getCedula());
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