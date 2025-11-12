<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $integrantes = trim($_POST['integrantes'] ?? '');

    if ($nombre) {
        $stmt = $pdo->prepare("INSERT INTO equipos (nombre, integrantes) VALUES (?, ?)");
        $stmt->execute([$nombre, $integrantes]);
        $mensaje = "✅ Equipo '$nombre' creado correctamente.";
    } else {
        $error = "❌ El nombre del equipo es obligatorio.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Crear Equipo</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <div class="container">
    <h1>➕ Crear Nuevo Equipo</h1>

    <?php if (!empty($mensaje)): ?>
      <div class="alert success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
      <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label for="nombre">Nombre del equipo *</label>
      <input type="text" name="nombre" id="nombre" required>

      <label for="integrantes">Integrantes (separados por comas)</label>
      <textarea name="integrantes" id="integrantes" rows="2"></textarea>

      <button type="submit">Crear equipo</button>
      <a href="index.php" class="btn-link">← Volver al inicio</a>
    </form>
  </div>

  <style>
    .alert {
      padding: 10px;
      margin: 15px 0;
      border-radius: 4px;
    }
    .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .btn-link {
      display: inline-block;
      margin-top: 10px;
      color: #3498db;
      text-decoration: none;
    }
  </style>
</body>
</html>