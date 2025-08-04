<?php
require 'conexion.php';

// Exportar a Excel
if (isset($_GET['exportar']) && $_GET['exportar'] === 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=ventas_exportadas.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $resultado = $conexion->query("SELECT * FROM ventas");

    echo "<table border='1'>";
    echo "<tr>
            <th>ID</th>
            <th>Vendedor</th>
            <th>Cliente</th>
            <th>Número</th>
            <th>Fecha</th>
            <th>Producto</th>
            <th>Estado</th>
            <th>Plan</th>
          </tr>";

    while ($row = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['vendedor']}</td>
                <td>{$row['cliente']}</td>
                <td>{$row['numero']}</td>
                <td>{$row['fecha']}</td>
                <td>{$row['producto']}</td>
                <td>{$row['estado']}</td>
                <td>{$row['plan']}</td>
              </tr>";
    }

    echo "</table>";
    exit();
}

// Actualizar venta
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_id'])) {
    $stmt = $conexion->prepare("UPDATE ventas SET vendedor=?, cliente=?, numero=?, fecha=?, producto=?, estado=?, plan=? WHERE id=?");
    $stmt->bind_param("sssssssi", $_POST['vendedor'], $_POST['cliente'], $_POST['numero'], $_POST['fecha'], $_POST['producto'], $_POST['estado'], $_POST['plan'], $_POST['editar_id']);
    $stmt->execute();
    header("Location: ver_ventas.php");
    exit();
}

// Eliminar venta
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $conexion->query("DELETE FROM ventas WHERE id = $id");
    header("Location: ver_ventas.php");
    exit();
}

// Mostrar ventas
$resultado = $conexion->query("SELECT * FROM ventas");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Ventas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success">Listado de Ventas</h2>
        <div>
            <a href="ver_ventas.php?exportar=excel" class="btn btn-outline-success me-2">📥 Exportar a Excel</a>
            <a href="ventas.html" class="btn btn-outline-secondary">← Regresar</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
            <thead class="table-success text-center">
                <tr>
                    <th>ID</th>
                    <th>Vendedor</th>
                    <th>Cliente</th>
                    <th>Número</th>
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Estado</th>
                    <th>Plan</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($venta = $resultado->fetch_assoc()): ?>
                <?php if (isset($_GET['editar']) && $_GET['editar'] == $venta['id']): ?>
                    <tr>
                        <form method="post">
                            <td class="text-center"><?= $venta['id'] ?></td>
                            <td><input type="text" name="vendedor" class="form-control" value="<?= $venta['vendedor'] ?>"></td>
                            <td><input type="text" name="cliente" class="form-control" value="<?= $venta['cliente'] ?>"></td>
                            <td><input type="text" name="numero" class="form-control" value="<?= $venta['numero'] ?>"></td>
                            <td><input type="date" name="fecha" class="form-control" value="<?= $venta['fecha'] ?>"></td>
                            <td><input type="text" name="producto" class="form-control" value="<?= $venta['producto'] ?>"></td>
                            <td><input type="text" name="estado" class="form-control" value="<?= $venta['estado'] ?>"></td>
                            <td><input type="text" name="plan" class="form-control" value="<?= $venta['plan'] ?>"></td>
                            <td class="text-center">
                                <input type="hidden" name="editar_id" value="<?= $venta['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success mb-1">Guardar</button><br>
                                <a href="ver_ventas.php" class="btn btn-sm btn-secondary mt-1">Cancelar</a>
                            </td>
                        </form>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td class="text-center"><?= $venta['id'] ?></td>
                        <td><?= $venta['vendedor'] ?></td>
                        <td><?= $venta['cliente'] ?></td>
                        <td><?= $venta['numero'] ?></td>
                        <td><?= $venta['fecha'] ?></td>
                        <td><?= $venta['producto'] ?></td>
                        <td><?= $venta['estado'] ?></td>
                        <td><?= $venta['plan'] ?></td>
                        <td class="text-center">
                            <a href="ver_ventas.php?editar=<?= $venta['id'] ?>" class="btn btn-sm btn-warning mb-1">Editar</a><br>
                            <a href="ver_ventas.php?eliminar=<?= $venta['id'] ?>" class="btn btn-sm btn-danger mt-1" onclick="return confirm('¿Estás seguro de eliminar esta venta?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS (opcional si no usas componentes JS) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
