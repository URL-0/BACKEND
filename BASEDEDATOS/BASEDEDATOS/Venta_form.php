<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles2.css"> 
    <title>CAJA DE VENTAS (POS)</title>
</head>
<body>
   <div class="container">
        <center>
            <h1>Caja de Ventas - Peluquería</h1>
        </center>

        <form id="formVenta" method="post" action="procesar_venta.php">
            
            <div class="form-labelExterno">
                <label for="cedula" class="form-label">Cédula del Cliente (4 caracteres):</label><br>
                <input type="text" class="textBox" name="cedula" id="cedula" maxlength="4" required>
            </div>

            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ccc;">

            <div class="form-labelExterno">
                <label class="form-label">Agregar Artículos a la Venta:</label>
            </div>
            
            <div class="ingresos">
                <label for="art_codigo">Código del Artículo:</label><br>
                <input type="text" class="textBox" id="art_codigo" placeholder="Ej: AR001" maxlength="5">
            </div>
            
            <div class="ingresos">
                <label for="art_precio">Precio Unitario (S/.):</label><br>
                <input type="number" step="0.1" class="textBox" id="art_precio" placeholder="0.00">
            </div>
            
            <div class="ingresos">
                <label for="art_cantidad">Cantidad:</label><br>
                <input type="number" class="textBox" id="art_cantidad" value="1" min="1">
            </div>
            
            <div class="ingresos">
                <button type="button" id="btnAgregarItem">+ Agregar al Carrito</button>
            </div>
            
            <div class="datos">
                <table border="1" id="tablaCarrito">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            
            <div>
                Total a Pagar: S/. <span id="txtTotal">0.00</span>
            </div>

            <input type="hidden" name="carrito_json" id="carrito_json">
            <br>
            <button type="submit" name="procesar_cobro"> Procesar Cobro (Registrar Venta)</button>
        </form>
   </div>

   <script>
        let carrito = [];

        const btnAgregar = document.getElementById('btnAgregarItem');
        const tablaBody = document.querySelector('#tablaCarrito tbody');
        const txtTotal = document.getElementById('txtTotal');
        const inputHiddenCarrito = document.getElementById('carrito_json');

        btnAgregar.addEventListener('click', () => {
            const codigo = document.getElementById('art_codigo').value.trim();
            const precio = parseFloat(document.getElementById('art_precio').value);
            const cantidad = parseInt(document.getElementById('art_cantidad').value);

            if(codigo === "" || isNaN(precio) || isNaN(cantidad)) {
                alert("Por favor, rellene los campos del artículo correctamente.");
                return;
            }

            const existe = carrito.find(item => item.codigo === codigo);
            if(existe) {
                existe.cantidad += cantidad;
            } else {
                carrito.push({ codigo, precio, candy: cantidad });
                // Mantenemos la estructura interna de tu objeto carrito para procesar_venta
                carrito[carrito.length - 1].cantidad = cantidad;
            }

            actualizarInterfazCarrito();
            
            document.getElementById('art_codigo').value = "";
            document.getElementById('art_precio').value = "";
            document.getElementById('art_cantidad').value = "1";
        });

        function actualizarInterfazCarrito() {
            tablaBody.innerHTML = "";
            let totalAcumulado = 0;

            carrito.forEach((item, index) => {
                const subtotal = item.precio * item.cantidad;
                totalAcumulado += subtotal;

                const fila = document.createElement('tr');
                fila.innerHTML = `
                    <td>${item.codigo}</td>
                    <td>S/. ${item.precio.toFixed(2)}</td>
                    <td>${item.cantidad}</td>
                    <td>S/. ${subtotal.toFixed(2)}</td>
                    <td><button type="button" onclick="eliminarItem(${index})">Eliminar</button></td>
                `;
                tablaBody.appendChild(fila);
            });

            txtTotal.textContent = totalAcumulado.toFixed(2);
            inputHiddenCarrito.value = JSON.stringify(carrito);
        }

        function eliminarItem(index) {
            carrito.splice(index, 1);
            actualizarInterfazCarrito();
        }

        document.getElementById('formVenta').addEventListener('submit', (e) => {
            if(carrito.length === 0) {
                e.preventDefault();
                alert("El carrito está vacío. Agregue al menos un producto.");
            }
        });
   </script>
</body>
</html>