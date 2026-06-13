<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles2.css">
    <title>REGISTRO DE CLIENTES</title>
</head>
<body>
   <div class="container">
        <center>
            <h1 class="titulo">Formulario de Registro de Clientes</h1>
        </center>
        <form method="post" action="Cliente_form.php">
            <div class="form-labelExterno">
                <label for="cedula" class="form-label">Cédula (PK):</label><br>
                <input type="text" class="textBox" name="cedula" id="cedula" maxlength="4">
            </div>
            <div class="ingresos">
                <label for="nombre" class="form-label">Nombre Completo:</label><br>
                <input type="text" class="textBox" name="nombre" id="nombre">
            </div>
            <div class="ingresos">
                <label for="telefono" class="form-label">Teléfono:</label><br>
                <input type="text" class="textBox" name="telefono" id="telefono" maxlength="9">
            </div>
            <div class="ingresos">
                <label>Categoría:</label><br>
                <input type="radio" class="radio" name="categoria" id="vip" value="1">
                <label for="vip">VIP (1)</label>
                <input type="radio" class="radio" name="categoria" id="regular" value="0">
                <label for="regular">Regular (0)</label>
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
    include 'Cliente.php';
    require_once 'config/insertarDatos.php';
    
    $data = new Data();
    $cliente = new Cliente(); 

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (isset($_POST['guardar'])) {
            if (!empty($_POST['cedula']) && !empty($_POST['nombre']) && isset($_POST['categoria'])) {
                
                $existe = $data->buscarCliente($_POST['cedula']);
                if ($existe->rowCount() > 0) {
                    echo "<div class='datos'>No se puede crear: La cédula ya está registrada.</div>";
                } else {
      
                    $cliente->setCliCedula($_POST['cedula']);
                    $cliente->setCliNom($_POST['nombre']);
                    $cliente->setCliCat($_POST['categoria']); 
                    $cliente->setCliTel($_POST['telefono']);

                    $data->insertCliente(
                        $cliente->getCliCedula(),
                        $cliente->getCliNom(),
                        $cliente->getCliCat(),
                        $cliente->getCliTel()
                    );
                    
                    echo "<div class='datos'>¡Registro COMPLETADO con éxito a la BD!</div>";
                    echo "<div class='datos'><strong>Impresión del objeto (__toString):</strong><br>" . $cliente . "</div>";
                }
            } else {
                echo "<div class='datos'>Error: Cédula, Nombre y Categoría son obligatorios.</div>";
            }
        }
        

        elseif (isset($_POST['listar'])) {
            $stmt = $data->listarClientes();
            ?> 
            <div class="datos">
                <table border="1" >
                    <tr >
                        <th>Cédula (PK)</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Teléfono</th>
                    </tr>
                    <?php 
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['Cli_Cedula_pk']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['Cli_nom']) . '</td>';
                        echo '<td>' . ($row['Cli_cat'] == "1" ? 'VIP (1)' : 'Regular (0)') . '</td>';
                        echo '<td>' . htmlspecialchars($row['Cli_tel'] ?? 'Sin número') . '</td>';
                        echo "</tr>";
                    }
                    ?> 
                </table>
            </div>
            <?php
        }
        

        elseif (isset($_POST['buscar'])) {
            if (!empty($_POST['cedula'])) {
                $cliente->setCliCedula($_POST['cedula']);
                $stmt = $data->buscarCliente($cliente->getCliCedula());
                
                if ($stmt->rowCount() > 0) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);   

                    $cliente->setCliCedula($row['Cli_Cedula_pk']);
                    $cliente->setCliNom($row['Cli_nom']);
                    $cliente->setCliCat($row['Cli_cat']);
                    $cliente->setCliTel($row['Cli_tel']);

                    echo "<div class='datos'>Cliente encontrado:<br>" . $cliente . "</div>";
   
                    echo '<script>
                        document.getElementById("cedula").value = "' . htmlspecialchars($cliente->getCliCedula()) . '";
                        document.getElementById("nombre").value = "' . htmlspecialchars($cliente->getCliNom()) . '";
                        document.getElementById("telefono").value = "' . htmlspecialchars($cliente->getCliTel()) . '";
                        if("' . $cliente->getCliCat() . '" == "1") {
                            document.getElementById("vip").checked = true;
                        } else {
                            document.getElementById("regular").checked = true;
                        }
                    </script>';
                } else {
                    echo "<div class='datos'>No se encontró ningún cliente con esa cédula.</div>";
                }
            } else {
                echo "<div class='datos'>Por favor, ingrese la cédula para buscar.</div>";
            }
        }

        elseif (isset($_POST['modificar'])) {
            if (!empty($_POST['cedula']) && !empty($_POST['nombre']) && isset($_POST['categoria'])) {
                
                $existe = $data->buscarCliente($_POST['cedula']);
                if ($existe->rowCount() == 0) {
                    echo "<div class='datos'>No se puede modificar: La cédula no existe en la BD.</div>";
                } else {
  
                    $cliente->setCliCedula($_POST['cedula']);
                    $cliente->setCliNom($_POST['nombre']);
                    $cliente->setCliCat($_POST['categoria']);
                    $cliente->setCliTel($_POST['telefono']);

                    $data->updateCliente(
                        $cliente->getCliCedula(),
                        $cliente->getCliNom(),
                        $cliente->getCliCat(),
                        $cliente->getCliTel()
                    );
                    echo "<div class='datos'>Registro MODIFICADO con éxito en la BD.</div>";
                }                      
            } else {
                echo "<div class='datos'>Error: Faltan datos para modificar el registro.</div>";
            }
        }
        
   
        elseif (isset($_POST['eliminar'])) {
            if (!empty($_POST['cedula'])) {
                $cliente->setCliCedula($_POST['cedula']);
                $existe = $data->buscarCliente($cliente->getCliCedula());
                
                if ($existe->rowCount() > 0) {
                    $data->deleteCliente($cliente->getCliCedula());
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