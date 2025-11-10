<?php
require_once(__DIR__ . "/../controladores/EmpleadoController.php");
$controller = new EmpleadoController();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Indicadores - N&oacute;minas</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body style="background-image: url('../img/fondo4.png');">
    <div class="navbar">
        <div class="logo">S.A</div>
        <div class="menu">
            <a href="../index.php">Inicio</a>
            <a href="nosotros.php">Nosotros</a>
            <a href="empleados.php">Empleados</a>
            <a href="indicadores.php" class="activo">Nóminas</a>
        </div>
    </div>

    <div class="panel tabla indicadores">
        <h2>Cumpleaños en mayo</h2>
        <table class="tabla-lista">
            <tr><th>Sexo</th><th>Cantidad</th></tr>
            <?php
            $res = $controller->cumpleañosMayo();
            while($r = $res->fetch_assoc()){
                echo "<tr><td>{$r['sexo']}</td><td>{$r['cantidad']}</td></tr>";
            }
            ?>
        </table>

        <h2>Empleados por Sexo</h2>
        <table class="tabla-lista">
            <tr><th>Sexo</th><th>Cantidad</th></tr>
            <?php
            $res = $controller->empleadosPorSexo();
            while($r = $res->fetch_assoc()){
                echo "<tr><td>{$r['sexo']}</td><td>{$r['cantidad']}</td></tr>";
            }
            ?>
        </table>

        <h2>Sueldo con aumento del 10%</h2>
        <table class="tabla-lista">
            <tr><th>Nombre</th><th>Sueldo Actual</th><th>Nuevo Sueldo</th></tr>
            <?php
            $res = $controller->aumentoSueldo();
            while($r = $res->fetch_assoc()){
                echo "<tr><td>{$r['nombre']}</td><td>{$r['sueldobasico']}</td><td>{$r['nuevoSueldo']}</td></tr>";
            }
            ?>
        </table>

        <h2>Total Nómina por Sexo</h2>
        <table class="tabla-lista">
            <tr><th>Sexo</th><th>Total Nómina</th></tr>
            <?php
            $res = $controller->totalNominaPorSexo();
            while($r = $res->fetch_assoc()){
                echo "<tr><td>{$r['sexo']}</td><td>{$r['totalNomina']}</td></tr>";
            }
            ?>
        </table>

        <h2>Empleados que ganan más del salario mínimo</h2>
        <table class="tabla-lista">
            <tr><th>Documento</th><th>Nombre</th><th>Sueldo</th></tr>
            <?php
            $res = $controller->gananMasDelMinimo();
            while($r = $res->fetch_assoc()){
                echo "<tr><td>{$r['documento']}</td><td>{$r['nombre']}</td><td>{$r['sueldobasico']}</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
