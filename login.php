<?php
require 'conexion.php';
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario_data = $resultado->fetch_assoc();

        if ($contrasena === $usuario_data['contrasena']) {
            $_SESSION['usuario'] = $usuario_data['usuario'];
            $_SESSION['rol'] = $usuario_data['rol'];

            $fecha_hora = date('Y-m-d H:i:s');
            $stmt_log = $conexion->prepare("INSERT INTO log_accesos (usuario, fecha_hora) VALUES (?, ?)");
            $stmt_log->bind_param("ss", $usuario, $fecha_hora);
            $stmt_log->execute();

            if ($usuario_data['rol'] === 'admin') {
                header("Location: elegir_asesor.php");
            } else {
                header("Location: ventas.html");
            }
            exit();
        } else {
            $error = "❌ Contraseña incorrecta.";
        }
    } else {
        $error = "❌ Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ingreso - Sistema de Ventas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background: linear-gradient(to right, #1f4037, #99f2c8);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .btn-primary {
      background-color: #1f4037;
      border: none;
    }

    .btn-primary:hover {
      background-color: #145c48;
    }

    .form-label {
      font-weight: 600;
    }

    .error-msg {
      color: red;
      font-size: 15px;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4">
        <h2 class="text-center mb-4 text-success">Ingreso al Sistema</h2>
        <form method="POST" action="">
          <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" name="usuario" id="usuario" class="form-control" required placeholder="Ingrese su usuario">
          </div>
          <div class="mb-4">
            <label for="contrasena" class="form-label">Contraseña</label>
            <input type="password" name="contrasena" id="contrasena" class="form-control" required placeholder="Ingrese su contraseña">
          </div>
          <button type="submit" class="btn btn-primary w-100">Ingresar</button>

          <?php if (!empty($error)): ?>
            <div class="error-msg"><?= $error ?></div>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

