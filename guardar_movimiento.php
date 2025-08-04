<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "sistema_ventas");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Captura de datos del formulario
$fecha = $_POST['fecha'];
$tipo = $_POST['tipo'];
$monto = $_POST['monto'];
$descripcion = $_POST['descripcion'];

// Insertar en la base de datos
$sql = "INSERT INTO movimientos (fecha, tipo, monto, descripcion)
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssds", $fecha, $tipo, $monto, $descripcion);

if ($stmt->execute()) {
    echo "<script>alert('Movimiento guardado correctamente'); window.location.href='registrar_movimiento.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
