<?php
require_once(__DIR__ . "/../clases/Empleado.php");

class EmpleadoController extends Empleado {

    public function cumpleañosMayo() {
        return $this->conexion->query("SELECT sexo, COUNT(*) AS cantidad FROM empleado WHERE MONTH(fechanacimiento) = 5 GROUP BY sexo");
    }

    public function empleadosPorSexo() {
        return $this->conexion->query("SELECT sexo, COUNT(*) AS cantidad FROM empleado GROUP BY sexo");
    }

    public function aumentoSueldo() {
        return $this->conexion->query("SELECT nombre, sueldobasico, (sueldobasico * 1.10) AS nuevoSueldo FROM empleado ORDER BY nombre ASC");
    }

    public function totalNominaPorSexo() {
        return $this->conexion->query("SELECT sexo, SUM(sueldobasico) AS totalNomina FROM empleado GROUP BY sexo");
    }

    public function gananMasDelMinimo($minimo = 1300000) {
        $stmt = $this->conexion->prepare("SELECT documento, nombre, sueldobasico FROM empleado WHERE sueldobasico > ?");
        $stmt->bind_param('d', $minimo);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>
