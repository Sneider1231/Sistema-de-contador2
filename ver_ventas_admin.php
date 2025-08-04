<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.html");
    exit;
}

include 'conexion.php';

$asesores = $conexion->query("SELECT DISTINCT vendedor FROM ventas");

$ventas = [];
if (isset($_GET['asesor'])) {
    $asesor = $_GET['asesor'];
    $stmt = $conexion->prepare("SELECT * FROM ventas WHERE vendedor = ?");
    $stmt->bind_param("s", $asesor);
    $stmt->execute();
    $ventas = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Ventas por Asesor</title>
</head>
<body>
    <h2>Ventas por Asesor</h2>
    <form method="GET" action="ver_ventas_admin.php">
        <label>Selecciona un asesor:</label>
        <select name="asesor">
            <?php while ($row = $asesores->fetch_assoc()): ?>
                <option value="<?= $row['vendedor'] ?>"><?= $row['vendedor'] ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Ver ventas</button>
    </form>

    <?php if ($ventas && $ventas->num_rows > 0): ?>
        <table border="1" cellpadding="10" style="margin-top:20px;">
            <tr>
                <th>ID</th>
                <th>Vendedor</th>
                <th>Número</th>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Estado</th>
                <th>Plan</th>
            </tr>
            <?php while ($venta = $ventas->fetch_assoc()): ?>
                <tr>
                    <td><?= $venta['id'] ?></td>
                    <td><?= $venta['vendedor'] ?></td>
                    <td><?= $venta['numero'] ?></td>
                    <td><?= $venta['fecha'] ?></td>
                    <td><?= $venta['producto'] ?></td>
                    <td><?= $venta['estado'] ?></td>
                    <td><?= $venta['plan'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php elseif(isset($_GET['asesor'])): ?>
        <p>No hay ventas registradas para ese asesor.</p>
    <?php endif; ?>
</body>
</html>

	