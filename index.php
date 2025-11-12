<?php
// Opcional: mostrar recuento de evaluaciones
require 'config.php';
$stmt = $pdo->query("SELECT COUNT(*) FROM evaluaciones");
$total_evaluaciones = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM equipos");
$total_equipos = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Programación II – Proyecto Integrador | UNLAR</title>
  <link rel="stylesheet" href="estilo.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #f5f7fa 0%, #e4edf9 100%);
      color: #2c3e50;
    }
    .hero {
      background: linear-gradient(to right, #1a3a6c, #2c5aa0);
      color: white;
      padding: 60px 20px;
      text-align: center;
    }
    .hero h1 {
      font-size: 2.4rem;
      margin: 0;
    }
    .hero p {
      font-size: 1.2rem;
      opacity: 0.9;
      max-width: 800px;
      margin: 15px auto 0;
    }
    .unlar-logo {
      font-weight: bold;
      color: #ffd700;
      font-size: 1.4rem;
      margin-top: 10px;
    }
    .container-dashboard {
      max-width: 1000px;
      margin: -40px auto 40px;
      padding: 0 20px;
    }
    .stats {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-bottom: 40px;
      flex-wrap: wrap;
    }
    .stat-card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      text-align: center;
      min-width: 140px;
    }
    .stat-number {
      font-size: 2.2rem;
      font-weight: bold;
      color: #2c5aa0;
    }
    .stat-label {
      font-size: 0.95rem;
      color: #666;
    }
    .menu {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 24px;
      margin-top: 20px;
    }
    .menu-item {
      background: white;
      border-radius: 12px;
      padding: 25px 20px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.07);
      transition: transform 0.2s, box-shadow 0.2s;
      text-decoration: none;
      color: #2c3e50;
    }
    .menu-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.12);
      color: #2c5aa0;
    }
    .menu-item h3 {
      margin: 12px 0 8px;
      font-size: 1.25rem;
    }
    .menu-item .icon {
      font-size: 2.2rem;
      color: #2c5aa0;
    }
    .footer {
      text-align: center;
      padding: 25px;
      color: #666;
      font-size: 0.95rem;
      border-top: 1px solid #eee;
      margin-top: 40px;
    }
    @media (max-width: 600px) {
      .hero h1 { font-size: 1.8rem; }
      .hero p { font-size: 1rem; }
    }
  </style>
</head>
<body>

  <div class="hero">
    <h1>Proyecto Integrador – Programación II</h1>
    <p>Aplicación de conceptos avanzados en Python: POO, APIs, Web Scraping y Análisis de Datos</p>
    <div class="unlar-logo">Universidad Nacional de La Rioja (UNLAR)</div>
  </div>

  <div class="container-dashboard">
    <div class="stats">
      <div class="stat-card">
        <div class="stat-number"><?= $total_equipos ?></div>
        <div class="stat-label">Equipos registrados</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $total_evaluaciones ?></div>
        <div class="stat-label">Evaluaciones realizadas</div>
      </div>
    </div>

    <div class="menu">
      <a href="inicio_proceso.php" class="menu-item">
        <div class="icon">🎯</div>
        <h3>Evaluación de Proyectos</h3>
        <p>Evaluar equipos en tiempo real durante la presentación</p>
      </a>

      <a href="crear_equipo.php" class="menu-item">
        <div class="icon">👥</div>
        <h3>Registrar Nuevo Equipo</h3>
        <p>Agregar equipos al sistema antes de la evaluación</p>
      </a>

      <a href="reporte.php" class="menu-item">
        <div class="icon">📊</div>
        <h3>Reporte de Resultados</h3>
        <p>Ver y exportar todas las evaluaciones realizadas</p>
      </a>
    </div>
  </div>

  <div class="footer">
    <p>Sistema desarrollado para la Cátedra de <strong>Programación II</strong> – UNLAR</p>
    <p><em>Realizado por: <strong>Marcelo F. Roldán</strong></em></p>
  </div>

</body>
</html>