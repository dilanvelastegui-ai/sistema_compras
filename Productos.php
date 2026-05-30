<?php
include_once 'Conexion.php';

class Productos {
    private $conn;
    private $table_name = "productos";

    public function __construct(){
        $database = new Conexion();
        $this->conn = $database->conectar();
    }

    // Método para consultar los artículos disponibles en la tienda
    public function listarParaCompras() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE stock_disponible > 0";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // MÉTODO: Descuenta el stock físico en la BD cuando el pago en la pasarela es exitoso
    public function restarStock($id_producto, $cantidad_comprada) {
        $query = "UPDATE " . $this->table_name . " 
                  SET stock_disponible = stock_disponible - :cantidad 
                  WHERE id = :id AND stock_disponible >= :cantidad";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cantidad', $cantidad_comprada, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id_producto, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // MÉTODO ADMINISTRADOR: Agrega un artículo nuevo al stock desde el panel de control
    public function insertarProducto($nombre, $descripcion, $precio, $stock) {
        $query = "INSERT INTO " . $this->table_name . " (nombre, descripcion, precio, stock_disponible) 
                  VALUES (:nombre, :descripcion, :precio, :stock)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>