<?php 
require 'conexion.php';

function obtenerAsesores($conexion) {
    $result = $conexion->query("SELECT DISTINCT vendedor FROM ventas");
    $asesores = [];
    while ($row = $result->fetch_assoc()) {
        $asesores[] = $row['vendedor'];
    }
    return $asesores;
}

function obtenerVentasDeAsesor($conexion, $vendedor) {
    $stmt = $conexion->prepare("SELECT id, vendedor, cliente, numero, fecha, producto, estado, plan FROM ventas WHERE vendedor = ?");
    $stmt->bind_param("s", $vendedor);
    $stmt->execute();
    return $stmt->get_result();
}

$ventas = null;
$asesorSeleccionado = null;

if (isset($_POST['asesor'])) {
    $asesorSeleccionado = $_POST['asesor'];
    $ventas = obtenerVentasDeAsesor($conexion, $asesorSeleccionado);
}

$asesores = obtenerAsesores($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Elegir Asesor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title mb-4 text-center">Selecciona un asesor para ver sus ventas</h3>
            <form method="post" class="row g-3 justify-content-center">
                <div class="col-md-6">
                    <select name="asesor" class="form-select" required>
                        <option value="">-- Selecciona un asesor --</option>
                        <?php foreach ($asesores as $asesor): ?>
                            <option value="<?= $asesor ?>" <?= ($asesor === $asesorSeleccionado) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($asesor) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Ver ventas</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($ventas): ?>
        <div class="card shadow-sm mt-5">
            <div class="card-body">
                <h5 class="card-title">Ventas de <strong><?= htmlspecialchars($asesorSeleccionado) ?></strong></h5>
                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>ID</th>
                                <th>Vendedor</th>
                                <th>Cliente</th>
                                <th>Número</th>
                                <th>Fecha</th>
                                <th>Producto</th>
                                <th>Estado</th>
                                <th>Plan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($venta = $ventas->fetch_assoc()): ?>
                            <tr>
                                <td><?= $venta['id'] ?></td>
                                <td><?= $venta['vendedor'] ?></td>
                                <td><?= $venta['cliente'] ?></td>
                                <td><?= $venta['numero'] ?></td>
                                <td><?= $venta['fecha'] ?></td>
                                <td><?= $venta['producto'] ?></td>
                                <td><?= $venta['estado'] ?></td>
                                <td><?= $venta['plan'] ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
