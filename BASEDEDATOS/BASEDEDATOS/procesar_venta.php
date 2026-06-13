<?php
require_once 'config/insertarDatos.php';

if (isset($_POST['procesar_cobro'])) {
    $cedulaCliente = $_POST['cedula'];
    $carritoJSON = $_POST['carrito_json'];

    // Convertimos el JSON que mandó JavaScript en un Array de PHP usable
    $carritoProductos = json_decode($carritoJSON, true);

    if (!empty($cedulaCliente) && !empty($carritoProductos)) {
        $data = new Data();
        
        // Llamamos al método transaccional potente que creamos en la Fase 1
        $resultado = $data->registrarVentaCompleta($cedulaCliente, $carritoProductos);

        // Mostramos el resultado estético en la pantalla
        if ($resultado['status'] === 'success') {
            echo "<div class = container>";
            echo "<h2> " . $resultado['message'] . "</h2>";
            echo "<p>Los artículos se han descontado del inventario correctamente.</p>";
            echo "<a href='Venta_form.php'>Volver a la Caja</a>";
            echo "</div>";
        } else {
            echo "<div class = container>";
            echo "<h2> Error en el Proceso</h2>";
            echo "<p>" . $resultado['message'] . "</p>";
            echo "<a href='Venta_form.php'>Intentar de nuevo</a>";
            echo "</div>";
        }
    } else {
        echo "Faltan datos obligatorios para procesar la venta.";
    }
}
?>