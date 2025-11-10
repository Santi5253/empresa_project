<?php
require_once(__DIR__ . "/../conexion.php");

class Empleado extends Conexion {

    public function listar() {
        return $this->conexion->query("SELECT * FROM empleado");
    }

    public function insertar($documento, $nombre, $sexo, $domicilio, $fechaIngreso, $fechaNacimiento, $sueldoBasico) {
        $stmt = $this->conexion->prepare("INSERT INTO empleado (documento, nombre, sexo, domicilio, fechaingreso, fechanacimiento, sueldobasico) VALUES (?, ?, ?, ?, ?, ?, ?)"); 
        $stmt->bind_param('issssss', $documento, $nombre, $sexo, $domicilio, $fechaIngreso, $fechaNacimiento, $sueldoBasico);
        return $stmt->execute();
    }

    public function eliminar($documento) {
        $stmt = $this->conexion->prepare("DELETE FROM empleado WHERE documento = ?");
        $stmt->bind_param('i', $documento);
        return $stmt->execute();
    }

    public function actualizar($documento, $nombre, $sexo, $domicilio, $fechaIngreso, $fechaNacimiento, $sueldoBasico) {
        $stmt = $this->conexion->prepare("UPDATE empleado SET nombre=?, sexo=?, domicilio=?, fechaingreso=?, fechanacimiento=?, sueldobasico=? WHERE documento=?");
        $stmt->bind_param('ssssssd', $nombre, $sexo, $domicilio, $fechaIngreso, $fechaNacimiento, $sueldoBasico, $documento);
        return $stmt->execute();
    }
}
?>
