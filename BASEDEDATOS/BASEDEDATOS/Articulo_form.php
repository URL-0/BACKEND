<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles2.css">
    <title>REGISTRO DE ARTÍCULOS</title>
</head>
<body>
   <div class="container">
        <center>
            <h1 class="titulo">Formulario de Registro de Artículos</h1>
        </center>
        <form method="post" action="Articulo_form.php">
            <div class="form-labelExterno">
                <label for="codigo" class="form-label">Código de Artículo (PK):</label><br>
                <input type="text" class="textBox" name="codigo" id="codigo" maxlength="5" >
            </div>
            <div class="ingresos">
                <label for="nombre" class="form-label">Nombre del Artículo:</label><br>
                <input type="text" class="textBox" name="nombre" id="nombre">
            </div>
            <div class="ingresos">
                <label for="cantidad" class="form-label">Cantidad / Stock:</label><br>
                <input type="number"  class="textBox" name="cantidad" id="cantidad">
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
    include 'Articulo.php';
    require_once 'config/insertarDatos.php';
    
    $data = new Data();
    $articulo = new Articulo(); 

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        // 1. GUARDAR ARTÍCULO
        if (isset($_POST['guardar'])) {
            if (!empty($_POST['codigo']) && !empty($_POST['nombre']) && isset($_POST['cantidad']) && $_POST['cantidad'] !== '') {
                
                $existe = $data->buscarArticulo($_POST['codigo']);
                if ($existe->rowCount() > 0) {
                    echo "<div class='datos'>No se puede crear: El código de artículo ya está registrado.</div>";
                } else {
      
                    $articulo->setArtCod($_POST['codigo']);
                    $articulo->setArtNom($_POST['nombre']);
                    $articulo->setArtCant($_POST['cantidad']); 

                    $data->insertArticulo(
                        $articulo->getArtCod(),
                        $articulo->getArtNom(),
                        $articulo->getArtCant()
                    );
                    
                    echo "<div class='datos'>¡Artículo COMPLETADO con éxito a la BD!</div>";
                    echo "<div class='datos'><strong>Impresión del objeto (__toString):</strong><br>" . $articulo . "</div>";
                }
            } else {
                echo "<div class='datos'>Error: El Código, Nombre y la Cantidad son campos obligatorios.</div>";
            }
        }
        
        // 2. LISTAR ARTÍCULOS
        elseif (isset($_POST['listar'])) {
            $stmt = $data->listarArticulos();
            ?> 
            <div class="datos">
                <table border="1">
                    <tr>
                        <th>Código (PK)</th>
                        <th>Nombre del Artículo</th>
                        <th>Cantidad / Stock</th>
                    </tr>
                    <?php 
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['Art_cod_pk']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['Art_nom']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['Art_cant']) . '</td>';
                        echo "</tr>";
                    }
                    ?> 
                </table>
            </div>
            <?php
        }
        
        // 3. BUSCAR ARTÍCULO
        elseif (isset($_POST['buscar'])) {
            if (!empty($_POST['codigo'])) {
                $articulo->setArtCod($_POST['codigo']);
                $stmt = $data->buscarArticulo($articulo->getArtCod());
                
                if ($stmt->rowCount() > 0) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);   

                    $articulo->setArtCod($row['Art_cod_pk']);
                    $articulo->setArtNom($row['Art_nom']);
                    $articulo->setArtCant($row['Art_cant']);

                    echo "<div class='datos'>Artículo encontrado:<br>" . $articulo . "</div>";
   
                    echo '<script>
                        document.getElementById("codigo").value = "' . htmlspecialchars($articulo->getArtCod()) . '";
                        document.getElementById("nombre").value = "' . htmlspecialchars($articulo->getArtNom()) . '";
                        document.getElementById("cantidad").value = "' . htmlspecialchars($articulo->getArtCant()) . '";
                    </script>';
                } else {
                    echo "<div class='datos'>No se encontró ningún artículo con ese código.</div>";
                }
            } else {
                echo "<div class='datos'>Por favor, ingrese el código para buscar.</div>";
            }
        }

        // 4. MODIFICAR ARTÍCULO
        elseif (isset($_POST['modificar'])) {
            if (!empty($_POST['codigo']) && !empty($_POST['nombre']) && isset($_POST['cantidad']) && $_POST['cantidad'] !== '') {
                
                $existe = $data->buscarArticulo($_POST['codigo']);
                if ($existe->rowCount() == 0) {
                    echo "<div class='datos'>No se puede modificar: El código no existe en la BD.</div>";
                } else {
  
                    $articulo->setArtCod($_POST['codigo']);
                    $articulo->setArtNom($_POST['nombre']);
                    $articulo->setArtCant($_POST['cantidad']);

                    $data->updateArticulo(
                        $articulo->getArtCod(),
                        $articulo->getArtNom(),
                        $articulo->getArtCant()
                    );
                    echo "<div class='datos'>Artículo MODIFICADO con éxito en la BD.</div>";
                }                      
            } else {
                echo "<div class='datos'>Error: Faltan datos para modificar el registro del artículo.</div>";
            }
        }
        
        // 5. ELIMINAR ARTÍCULO
        elseif (isset($_POST['eliminar'])) {
            if (!empty($_POST['codigo'])) {
                $articulo->setArtCod($_POST['codigo']);
                $existe = $data->buscarArticulo($articulo->getArtCod());
                
                if ($existe->rowCount() > 0) {
                    $data->deleteArticulo($articulo->getArtCod());
                    echo "<div class='datos'>Artículo ELIMINADO con éxito de la BD.</div>";
                } else {
                    echo "<div class='datos'>Error: El código ingresado no existe.</div>";
                }
            } else {
                echo "<div class='datos'>Por favor, ingrese el código para eliminar.</div>";
            }
        }
    }  
    ?>
</body>
</html>