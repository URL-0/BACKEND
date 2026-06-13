<?php
require_once 'config/conexion.php';

class Data {
    private $con;

    public function __construct() {
        $database = new Conexion();
        $this->con = $database->getConnection();
    }

    public function insertCliente($cedula, $nombre, $categoria, $telefono) {
        $sql = "INSERT INTO CLIENTE (Cli_Cedula_pk, Cli_nom, Cli_cat, Cli_tel) VALUES (?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);

        $stmt->execute([$cedula, $nombre, $categoria, $telefono]);
        return $stmt;
    }

    public function listarClientes() {
        $sql = "SELECT * FROM CLIENTE";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    public function buscarCliente($cedula) {
        $sql = "SELECT * FROM CLIENTE WHERE Cli_Cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula]);
        return $stmt;
    }

    public function updateCliente($cedula, $nombre, $categoria, $telefono) {
        $sql = "UPDATE CLIENTE SET Cli_nom = ?, Cli_cat = ?, Cli_tel = ? WHERE Cli_Cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$nombre, $categoria, $telefono, $cedula]);
        return $stmt;
    }

    public function deleteCliente($cedula) {
        $sql = "DELETE FROM CLIENTE WHERE Cli_Cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula]);
        return $stmt;
    }

    ///articulo
    public function insertArticulo($codigo, $nombre, $cantidad) {
        $sql = "INSERT INTO ARTICULO (Art_cod_pk, Art_nom, Art_cant) VALUES (?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$codigo, $nombre, $cantidad]);
        return $stmt;
    }

    public function listarArticulos() {
        $sql = "SELECT * FROM ARTICULO";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    public function buscarArticulo($codigo) {
        $sql = "SELECT * FROM ARTICULO WHERE Art_cod_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$codigo]);
        return $stmt;
    }

    public function updateArticulo($codigo, $nombre, $cantidad) {
        $sql = "UPDATE ARTICULO SET Art_nom = ?, Art_cant = ? WHERE Art_cod_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$nombre, $cantidad, $codigo]);
        return $stmt;
    }

    public function deleteArticulo($codigo) {
        $sql = "DELETE FROM ARTICULO WHERE Art_cod_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$codigo]);
        return $stmt;
    }
    /////PELUQUERO
    public function insertPeluquero($cedula, $nombre, $edad, $direccion, $telefono) {
        $sql = "INSERT INTO PELUQUERO (cedula_pk, pel_nom, pel_edad, pel_direc, pel_tel) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula, $nombre, $edad, $direccion, $telefono]);
        return $stmt;
    }

    public function listarPeluqueros() {
        $sql = "SELECT * FROM PELUQUERO";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    public function buscarPeluquero($cedula) {
        $sql = "SELECT * FROM PELUQUERO WHERE cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula]);
        return $stmt;
    }

    public function updatePeluquero($cedula, $nombre, $edad, $direccion, $telefono) {
        $sql = "UPDATE PELUQUERO SET pel_nom = ?, pel_edad = ?, pel_direc = ?, pel_tel = ? WHERE cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$nombre, $edad, $direccion, $telefono, $cedula]);
        return $stmt;
    }

    public function deletePeluquero($cedula) {
        $sql = "DELETE FROM PELUQUERO WHERE cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula]);
        return $stmt;
    }

    // SERVICIO
    public function insertServicio($id, $nombre, $precio) {
        $sql = "INSERT INTO SERVICIO (Servicio_pk, Serv_nombre, Serv_precio) VALUES (?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id, $nombre, $precio]);
        return $stmt;
    }

    public function listarServicios() {
        $sql = "SELECT * FROM SERVICIO";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    public function buscarServicio($id) {
        $sql = "SELECT * FROM SERVICIO WHERE Servicio_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        return $stmt;
    }

    public function updateServicio($id, $nombre, $precio) {
        $sql = "UPDATE SERVICIO SET Serv_nombre = ?, Serv_precio = ? WHERE Servicio_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$nombre, $precio, $id]);
        return $stmt;
    }

    public function deleteServicio($id) {
        $sql = "DELETE FROM SERVICIO WHERE Servicio_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        return $stmt;
    }

    ///////////////////////////////////////////////////////////

    public function insertDetallePA($cedula, $art_cod, $fecha, $hora, $estado) {
        $sql = "INSERT INTO Detalle_Peluquero_Articulo VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula, $art_cod, $fecha, $hora, $estado]);
        return $stmt;
    }

  
    public function listarDetallesPA() {
        $sql = "SELECT * FROM Detalle_Peluquero_Articulo";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    public function buscarDetallePA($cedula) {
        $sql = "SELECT * FROM Detalle_Peluquero_Articulo WHERE Cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula]);
        return $stmt;
    }

    public function updateDetallePA($cedula, $art_cod, $fecha, $hora, $estado) {
        $sql = "UPDATE Detalle_Peluquero_Articulo SET Art_cod_pk = ?, Det_Pel_Art_Fecha = ?, Det_Pel_Art_Hora = ?, Det_Pel_Art_Estado = ? WHERE Cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$art_cod, $fecha, $hora, $estado, $cedula]);
        return $stmt;
    }

    public function deleteDetallePA($cedula) {
        $sql = "DELETE FROM Detalle_Peluquero_Articulo WHERE Cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula]);
        return $stmt;
    }

    ////////////////////////////////////////////////////////////////////////////////////////////////
    // PELUQUERO CLIENTE
   
    public function insertDetallePC($cedula, $cli_cedula, $fecha, $hora, $servicio) {
        $sql = "INSERT INTO Detalle_Peluquero_Cliente VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula, $cli_cedula, $fecha, $hora, $servicio]);
        return $stmt;
    }

    public function listarDetallesPC() {
        $sql = "SELECT * FROM Detalle_Peluquero_Cliente";
        $stmt = $this->con->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    public function buscarDetallePC($cedula) {
        $sql = "SELECT * FROM Detalle_Peluquero_Cliente WHERE Cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula]);
        return $stmt;
    }


    public function updateDetallePC($cedula, $cli_cedula, $fecha, $hora, $servicio) {
        $sql = "UPDATE Detalle_Peluquero_Cliente SET Cli_Cedula_pk = ?, Det_Pel_Cli_fecha = ?, Det_Pel_Cli_hora = ?, Servicio_pk = ? WHERE Cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cli_cedula, $fecha, $hora, $servicio, $cedula]);
        return $stmt;
    }

    public function deleteDetallePC($cedula) {
        $sql = "DELETE FROM Detalle_Peluquero_Cliente WHERE Cedula_pk = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$cedula]);
        return $stmt;
    }

    //////////////////////////////////////////////////////////////////////////////
    // NUEVO MÉTODO PARA EL SISTEMA DE VENTAS POS
    public function registrarVentaCompleta($cedulaCliente, $carritoProductos) {
        try {
          
            $this->con->beginTransaction();

            // Calcular el monto total acumulado del carrito
            $totalVenta = 0.0;
            foreach ($carritoProductos as $item) {
                $totalVenta += ($item['precio'] * $item['cantidad']);
            }

       
            $sqlVenta = "INSERT INTO VENTA (Cli_Cedula_fk, Ven_fecha, Ven_total) VALUES (?, NOW(), ?)";
            $stmtVenta = $this->con->prepare($sqlVenta);
            $stmtVenta->execute([$cedulaCliente, $totalVenta]);
            
            // Obtenemos el ID generado automáticamente para esta venta
            $idVenta = $this->con->lastInsertId();

            
            foreach ($carritoProductos as $item) {
                $codigoArticulo = $item['codigo']; // Ej: 'AR001'
                $cantidadAVender = $item['cantidad'];
                $precioUnitario = $item['precio'];

                
                $sqlStock = "SELECT Art_cant FROM ARTICULO WHERE Art_cod_pk = ?";
                $stmtStock = $this->con->prepare($sqlStock);
                $stmtStock->execute([$codigoArticulo]);
                $articulo = $stmtStock->fetch(PDO::FETCH_ASSOC);

              
                if (!$articulo || $articulo['Art_cant'] < $cantidadAVender) {
                    throw new Exception("Stock insuficiente o producto no existente: " . $codigoArticulo);
                }

              
                $sqlDetalle = "INSERT INTO DETALLE_VENTA (Ven_id_fk, Art_cod_fk, Det_cantidad, Det_precio_unitario) VALUES (?, ?, ?, ?)";
                $stmtDetalle = $this->con->prepare($sqlDetalle);
                $stmtDetalle->execute([$idVenta, $codigoArticulo, $cantidadAVender, $precioUnitario]);

              
                $sqlRestarStock = "UPDATE ARTICULO SET Art_cant = Art_cant - ? WHERE Art_cod_pk = ?";
                $stmtRestarStock = $this->con->prepare($sqlRestarStock);
                $stmtRestarStock->execute([$cantidadAVender, $codigoArticulo]);
            }

            // Si todo el bucle se ejecutó sin problemas, confirmamos los cambios en la BD
            $this->con->commit();
            return [
                "status" => "success", 
                "message" => "¡Venta guardada con éxito! Boleta N°: " . $idVenta
            ];

        } catch (Exception $e) {
            // Si ocurrió un error 
            $this->con->rollBack();
            return [
                "status" => "error", 
                "message" => "Operación cancelada: " . $e->getMessage()
            ];
        }
    }
}