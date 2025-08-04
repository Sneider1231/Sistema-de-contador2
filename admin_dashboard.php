<?php
session_start();
include("conexion.php");

// Verificar si el usuario está logueado y es admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.html");
    exit();
}

// Obtener la lista de asesores desde la base de datos
$sql = "SELECT usuario FROM usuarios WHERE rol = 'asesor'";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel del Administrador</title>
</head>
<body>
  <h2>Bienvenido, <?php echo $_SESSION['usuario']; ?> (Administrador)</h2>
  <form action="ver_ventas.php" method="GET">
    <label for="asesor">Seleccione un asesor:</label>
    <select name="asesor" id="asesor" required>
      <option value="">-- Seleccione --</option>
      <?php while($fila = $resultado->fetch_assoc()): ?>
        <option value="<?php echo $fila['usuario']; ?>">
          <?php echo $fila['usuario']; ?>
        </option>
      <?php endwhile; ?>
    </select>
    <br><br>
    <button type="submit">Ver ventas</button>
  </form>
</body>
</html>
