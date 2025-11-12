<?php
require 'config.php';

// Si se solicita la descarga de CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $stmt = $pdo->query("
        SELECT 
            nombre_equipo,
            nombre_evaluador,
            puntaje_total,
            puntaje_texto,
            observaciones,
            fecha_eval
        FROM evaluaciones
        ORDER BY puntaje_total DESC, fecha_eval DESC
    ");
    $evaluaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($evaluaciones)) {
        die("No hay evaluaciones para exportar.");
    }

    // Encabezados
    $csv = fopen('php://output', 'w');
    fprintf($csv, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM para UTF-8 en Excel

    fputcsv($csv, [
        'Equipo',
        'Evaluador',
        'Puntaje Numérico',
        'Puntaje Texto',
        'Fecha y Hora',
        'Observaciones'
    ], ';'); // Usamos ; para compatibilidad con Excel en sistemas con coma decimal

    foreach ($evaluaciones as $ev) {
        fputcsv($csv, [
            $ev['nombre_equipo'],
            $ev['nombre_evaluador'],
            $ev['puntaje_total'],
            $ev['puntaje_texto'],
            date('d/m/Y H:i', strtotime($ev['fecha_eval'])),
            $ev['observaciones']
        ], ';');
    }

    fclose($csv);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="evaluaciones_proyecto_integrador.csv"');
    exit;
}

// Vista normal del reporte
$stmt = $pdo->query("
    SELECT 
        nombre_equipo,
        nombre_evaluador,
        puntaje_total,
        puntaje_texto,
        observaciones,
        fecha_eval
    FROM evaluaciones
    ORDER BY puntaje_total DESC, fecha_eval DESC
");
$evaluaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>📊 Reporte de Evaluaciones</title>
  <link rel="stylesheet" href="estilo.css">
  <style>
    .observaciones {
      max-width: 300px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      cursor: help;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #f8f9fa;
      font-weight: bold;
    }
    tr:hover {
      background-color: #f5f7fa;
    }
    .puntaje-num {
      font-weight: bold;
      color: #2c3e50;
    }
    .badge {
      display: inline-block;
      padding: 3px 8px;
      border-radius: 4px;
      font-size: 0.85rem;
      background: #e9ecef;
      color: #495057;
    }
    .btn-export {
      background: #28a745;
      color: white;
      padding: 10px 16px;
      text-decoration: none;
      border-radius: 4px;
      font-weight: bold;
      display: inline-block;
      margin-top: 10px;
    }
    .btn-export:hover {
      background: #218838;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>📊 Reporte de Evaluaciones – Proyecto Integrador</h1>

    <?php if (empty($evaluaciones)): ?>
      <p class="alert">No se han registrado evaluaciones aún.</p>
    <?php else: ?>
      <p>Total de evaluaciones: <strong><?= count($evaluaciones) ?></strong></p>

      <a href="?export=csv" class="btn-export">📥 Exportar a CSV</a>

      <table>
        <thead>
          <tr>
            <th>Equipo</th>
            <th>Evaluador</th>
            <th>Puntaje</th>
            <th>Fecha</th>
            <th>Observaciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($evaluaciones as $ev): ?>
            <tr>
              <td><strong><?= htmlspecialchars($ev['nombre_equipo']) ?></strong></td>
              <td><?= htmlspecialchars($ev['nombre_evaluador']) ?></td>
              <td>
                <span class="puntaje-num"><?= $ev['puntaje_total'] ?></span>
                <br>
                <span class="badge"><?= htmlspecialchars($ev['puntaje_texto']) ?></span>
              </td>
              <td><?= date('d/m/Y H:i', strtotime($ev['fecha_eval'])) ?></td>
              <td class="observaciones" title="<?= htmlspecialchars($ev['observaciones'] ?: 'Sin observaciones') ?>">
                <?= htmlspecialchars(substr($ev['observaciones'], 0, 100)) ?>
                <?php if (strlen($ev['observaciones']) > 100): ?>…<?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

    <p style="margin-top: 30px;">
      <a href="index.php" class="btn-link">← Volver al inicio</a>
    </p>
  </div>
</body>
</html>