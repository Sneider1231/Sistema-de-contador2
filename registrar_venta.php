<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.html");
    exit();
}

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = $_POST['cliente'];
    $numero = $_POST['numero'];
    $fecha = $_POST['fecha'];
    $producto = $_POST['producto'];
    $estado = $_POST['estado'];
    $plan = $_POST['plan'];
    $vendedor = $_SESSION['usuario'];

    $stmt = $conexion->prepare("INSERT INTO ventas (vendedor, cliente, numero, fecha, producto, estado, plan) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $vendedor, $cliente, $numero, $fecha, $producto, $estado, $plan);

    if ($stmt->execute()) {
        header("Location: ver_ventas.php");
        exit();
    } else {
        echo "❌ Error al registrar la venta: " . $conexion->error;
    }

    $stmt->close();
    $conexion->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venta</title>
</head>
<body>
    <h2>Registrar Nueva Venta</h2>
    <form method="POST">
        Cliente: <input type="text" name="cliente" required><br><br>
        Número: <input type="text" name="numero" required><br><br>
        Fecha: <input type="date" name="fecha" required><br><br>
        Producto: <input type="text" name="producto" required><br><br>
        Estado: <input type="text" name="estado" required><br><br>
        Plan: <input type="text" name="plan" required><br><br>
        <button type="submit">Registrar</button>
    </form>
</body>
</html>
