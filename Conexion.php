<?php
class Conexion {
    private $host = "localhost";
    private $db = "sistema_compras";
    private $user = "root";
    private $pass = "";
    public $conn;

    // Método para conectar orientada a objetos usando la librería PDO
    public function conectar() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db, $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Error de conexion: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>