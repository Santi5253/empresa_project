<?php
require_once(__DIR__ . "/../clases/Empleado.php");
$empleado = new Empleado();

// Handle form actions
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    // sanitize basic inputs
    $documento = isset($_POST['documento']) ? intval($_POST['documento']) : 0;
    $nombre = $_POST['nombre'] ?? '';
    $sexo = $_POST['sexo'] ?? '';
    $domicilio = $_POST['domicilio'] ?? '';
    $fechaingreso = $_POST['fechaingreso'] ?? null;
    $fechanacimiento = $_POST['fechanacimiento'] ?? null;
    $sueldobasico = isset($_POST['sueldobasico']) ? floatval($_POST['sueldobasico']) : 0;

    if($accion === 'Agregar') {
        $empleado->insertar($documento, $nombre, $sexo, $domicilio, $fechaingreso, $fechanacimiento, $sueldobasico);
    } elseif($accion === 'Actualizar') {
        $empleado->actualizar($documento, $nombre, $sexo, $domicilio, $fechaingreso, $fechanacimiento, $sueldobasico);
    } elseif($accion === 'Eliminar') {
        $empleado->eliminar($documento);
    }
    // redirect to avoid resubmission
    header('Location: empleados.php');
    exit;
}

$resultado = $empleado->listar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Empleados</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body style="background-image: url('../img/fondo2.png');">
    <div class="navbar">
        <div class="logo">S.A</div>
        <div class="menu">
            <a href="../index.php">Inicio</a>
            <a href="nosotros.php">Nosotros</a>
            <a href="empleados.php" class="activo">Empleados</a>
            <a href="indicadores.php">Nóminas</a>
        </div>
    </div>

    <div class="tabla panel">
        <h2>Listado de Empleados</h2>
        <table class="tabla-lista">
            <tr>
                <th>Documento</th><th>Nombre</th><th>Sexo</th><th>Domicilio</th>
                <th>Fecha Ingreso</th><th>Fecha Nacimiento</th><th>Sueldo Básico</th><th>Acciones</th>
            </tr>
            <?php while($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($fila['documento']) ?></td>
                <td><?= htmlspecialchars($fila['nombre']) ?></td>
                <td><?= htmlspecialchars($fila['sexo']) ?></td>
                <td><?= htmlspecialchars($fila['domicilio']) ?></td>
                <td><?= htmlspecialchars($fila['fechaingreso']) ?></td>
                <td><?= htmlspecialchars($fila['fechanacimiento']) ?></td>
                <td><?= htmlspecialchars($fila['sueldobasico']) ?></td>
                <td>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="documento" value="<?= $fila['documento'] ?>">
                        <button class="btn" name="accion" value="Eliminar">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h3>Agregar / Actualizar Empleado</h3>
        <form method="POST" class="formulario">
            <input type="number" name="documento" placeholder="Documento" required>
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="sexo" placeholder="Sexo (m/f)" required>
            <input type="text" name="domicilio" placeholder="Domicilio" required>
            <label>Fecha Ingreso <input type="date" name="fechaingreso" required></label>
            <label>Fecha Nacimiento <input type="date" name="fechanacimiento" required></label>
            <input type="number" step="0.01" name="sueldobasico" placeholder="Sueldo Básico" required>
            <div>
                <button class="btn" name="accion" value="Agregar">Agregar</button>
                <button class="btn" name="accion" value="Actualizar">Actualizar</button>
            </div>
        </form>
    </div>
</body>
</html>
