<?php
if (!isset($_GET['equipo_id']) || !isset($_GET['evaluador_id'])) {
    header('Location: index.php');
    exit;
}
$equipo_id = (int)$_GET['equipo_id'];
$evaluador_id = (int)$_GET['evaluador_id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Evaluación - Proyecto Integrador</title>
  <link rel="stylesheet" href="estilo.css">
  <style>
    .container {
      max-width: 900px;
      margin: 20px auto;
      padding: 20px;
    }
    .card {
      background: white;
      border-radius: 12px;
      border: outset;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      padding: 20px;
      margin-bottom: 20px;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }
    .card h4 {
      margin-top: 0;
      color: #2c3e50;
      font-weight: bold;
    }
    .rating-stars {
      font-size: 1.8rem;
      cursor: pointer;
      margin: 8px 0;
    }
    .star {
      color: #ddd;
      transition: color 0.2s;
      user-select: none;
      display: inline-block;
    }
    .star:hover,
    .star.active {
      color: #ffc107;
    }
    .rating-stars:hover .star {
      color: #ffc107;
    }
    .rating-stars .star:hover ~ .star {
      color: #ddd !important;
    }
    .rating-feedback {
      margin-top: 4px;
      font-size: 0.95rem;
      color: #555;
    }
    .nivel-text {
      font-weight: bold;
    }
    .puntaje-text {
      font-weight: normal;
    }
    .observaciones {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      resize: vertical;
      margin-top: 15px;
    }
    #panel-puntaje {
      background: #ecf0f1;
      padding: 15px;
      border-radius: 8px;
      text-align: center;
      margin: 25px 0;
    }
    #panel-puntaje h3 {
      margin: 0;
      color: #2c3e50;
    }
    button#guardar {
      background: #3498db;
      color: white;
      font-weight: bold;
      padding: 12px 24px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
      display: block;
      margin: 20px auto;
    }
    button#guardar:disabled {
      background: #bdc3c7;
      cursor: not-allowed;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>📝 Evaluación del Proyecto Integrador</h1>
    <p><strong>Equipo ID:</strong> <?= $equipo_id ?> | <strong>Evaluador ID:</strong> <?= $evaluador_id ?></p>

    <form id="form-eval" method="POST" action="guardar.php">
      <input type="hidden" name="equipo_id" value="<?= $equipo_id ?>">
      <input type="hidden" name="evaluador_id" value="<?= $evaluador_id ?>">

      <!-- Criterio 1 -->
      <div class="card">
        <h4>1. Claridad del problema y valor propuesto (máx. 10 pts)</h4>
        <div class="rating-stars" data-mapping='{"1":0,"2":4,"3":7,"4":10,"5":10}' data-input="problema_valor">
          <span class="star" data-value="1">★</span>
          <span class="star" data-value="2">★</span>
          <span class="star" data-value="3">★</span>
          <span class="star" data-value="4">★</span>
          <span class="star" data-value="5">★</span>
        </div>
        <p class="rating-feedback"><span class="nivel-text">Nivel: No evaluado</span> | <span class="puntaje-text">Puntaje: 0/10</span></p>
        <input type="hidden" name="problema_valor" value="0">
      </div>

      <!-- Criterio 2 -->
      <div class="card">
        <h4>2. Integración de contenidos del módulo (API, Scraping, Análisis/Visualización) (máx. 20 pts)</h4>
        <div class="rating-stars" data-mapping='{"1":0,"2":10,"3":15,"4":20,"5":20}' data-input="integracion_contenidos">
          <span class="star" data-value="1">★</span>
          <span class="star" data-value="2">★</span>
          <span class="star" data-value="3">★</span>
          <span class="star" data-value="4">★</span>
          <span class="star" data-value="5">★</span>
        </div>
        <p class="rating-feedback"><span class="nivel-text">Nivel: No evaluado</span> | <span class="puntaje-text">Puntaje: 0/20</span></p>
        <input type="hidden" name="integracion_contenidos" value="0">
      </div>

      <!-- Criterio 3 -->
      <div class="card">
        <h4>3. Funcionalidad y calidad técnica (POO, manejo de errores, estructura) (máx. 25 pts)</h4>
        <div class="rating-stars" data-mapping='{"1":0,"2":10,"3":18,"4":25,"5":25}' data-input="funcionalidad">
          <span class="star" data-value="1">★</span>
          <span class="star" data-value="2">★</span>
          <span class="star" data-value="3">★</span>
          <span class="star" data-value="4">★</span>
          <span class="star" data-value="5">★</span>
        </div>
        <p class="rating-feedback"><span class="nivel-text">Nivel: No evaluado</span> | <span class="puntaje-text">Puntaje: 0/25</span></p>
        <input type="hidden" name="funcionalidad" value="0">
      </div>

      <!-- Criterio 4 -->
      <div class="card">
        <h4>4. Demostración efectiva y respuestas al jurado (máx. 20 pts)</h4>        
        <div class="rating-stars" data-mapping='{"1":0,"2":10,"3":15,"4":20,"5":20}' data-input="demostracion">
          <span class="star" data-value="1">★</span>
          <span class="star" data-value="2">★</span>
          <span class="star" data-value="3">★</span>
          <span class="star" data-value="4">★</span>
          <span class="star" data-value="5">★</span>
        </div>
        <p class="rating-feedback"><span class="nivel-text">Nivel: No evaluado</span> | <span class="puntaje-text">Puntaje: 0/20</span></p>
        <input type="hidden" name="demostracion" value="0">
      </div>

      <!-- Criterio 5 -->
      <div class="card">
        <h4>5. Trabajo en equipo y distribución de roles (máx. 15 pts)</h4>
        <div class="rating-stars" data-mapping='{"1":0,"2":4,"3":7,"4":10,"5":10}' data-input="trabajo_equipo">
          <span class="star" data-value="1">★</span>
          <span class="star" data-value="2">★</span>
          <span class="star" data-value="3">★</span>
          <span class="star" data-value="4">★</span>
          <span class="star" data-value="5">★</span>
        </div>
        <p class="rating-feedback"><span class="nivel-text">Nivel: No evaluado</span> | <span class="puntaje-text">Puntaje: 0/15</span></p>
        <input type="hidden" name="trabajo_equipo" value="0">
      </div>

      <!-- Criterio 6 -->
      <div class="card">
        <h4>6. Documentación (README, código legible, guía de uso) (máx. 10 pts)</h4>
        <div class="rating-stars" data-mapping='{"1":0,"2":2,"3":3,"4":5,"5":5}' data-input="documentacion">
          <span class="star" data-value="1">★</span>
          <span class="star" data-value="2">★</span>
          <span class="star" data-value="3">★</span>
          <span class="star" data-value="4">★</span>
          <span class="star" data-value="5">★</span>
        </div>
        <p class="rating-feedback"><span class="nivel-text">Nivel: No evaluado</span> | <span class="puntaje-text">Puntaje: 0/10</span></p>
        <input type="hidden" name="documentacion" value="0">
      </div>

      <label for="observaciones">Observaciones (opcional):</label>
      <textarea name="observaciones" id="observaciones" class="observaciones" rows="3"></textarea>

      <div id="panel-puntaje">
        <h3>Puntaje total: <span id="total">0</span> / 100</h3>
      </div>

      <button type="submit" id="guardar" disabled>✅ Guardar evaluación</button>
    </form>
  </div>

  <script>
    // Inicializar todos los contenedores de estrellas
    document.querySelectorAll('.rating-stars').forEach(container => {
      const mapping = JSON.parse(container.dataset.mapping);
      const inputName = container.dataset.input;
      const inputEl = document.querySelector(`input[name="${inputName}"]`);
      const feedbackEl = container.nextElementSibling;
      const nivelSpan = feedbackEl.querySelector('.nivel-text');
      const puntajeSpan = feedbackEl.querySelector('.puntaje-text');
      const maxPuntaje = Math.max(...Object.values(mapping));

      container.querySelectorAll('.star').forEach(star => {
        star.addEventListener('click', function () {
          const starValue = this.dataset.value; // "1" a "5"
          const puntajeReal = mapping[starValue];

          // Guardar en input oculto
          inputEl.value = puntajeReal;

          // Resaltar estrellas (todas hasta la seleccionada)
          container.querySelectorAll('.star').forEach(s => {
            s.classList.toggle('active', parseInt(s.dataset.value) <= parseInt(starValue));
          });

          // Determinar nivel cualitativo
          let nivel = "Insuficiente";
          if (starValue === "1") nivel = "Insuficiente";
          else if (starValue === "2") nivel = "Suficiente";
          else if (starValue === "3") nivel = "Bueno";
          else if (["4", "5"].includes(starValue)) nivel = "Excelente";

          // Actualizar feedback
          nivelSpan.textContent = `Nivel: ${nivel}`;
          puntajeSpan.textContent = `Puntaje: ${puntajeReal}/${maxPuntaje}`;

          // Recalcular total general
          calcularTotalGeneral();
        });
      });
    });

    function calcularTotalGeneral() {
      const campos = [
        'problema_valor',
        'integracion_contenidos',
        'funcionalidad',
        'demostracion',
        'trabajo_equipo',
        'documentacion'
      ];
      let total = 0;
      campos.forEach(name => {
        const el = document.querySelector(`input[name="${name}"]`);
        total += parseFloat(el.value) || 0;
      });
      document.getElementById('total').textContent = total.toFixed(1);
      document.getElementById('guardar').disabled = (total === 0);
    }
  </script>
</body>
</html>