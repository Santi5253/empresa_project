<?php
class Conexion {
    private $host = "localhost:3306";
    private $usuario = "root";
    private $clave = "";
    private $bd = "empresa_db";
    protected $conexion;

    public function __construct() {
        $this->conexion = new mysqli($this->host, $this->usuario, $this->clave, $this->bd);
        if ($this->conexion->connect_error) {
            die("Error de conexión: " . $this->conexion->connect_error);
        }
    }
}
?>
