<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}

try {
    // Obtener nombres reales
    $stmt = $pdo->prepare("SELECT nombre FROM equipos WHERE id_equipo = ?");
    $stmt->execute([$_POST['equipo_id']]);
    $nombre_equipo = $stmt->fetchColumn() ?: 'Equipo desconocido';

    $stmt = $pdo->prepare("SELECT nombre FROM evaluadores WHERE id_evaluador = ?");
    $stmt->execute([$_POST['evaluador_id']]);
    $nombre_evaluador = $stmt->fetchColumn() ?: 'Evaluador desconocido';

    // Calcular puntaje total
    $total = (
        (float)($_POST['problema_valor'] ?? 0) +
        (float)($_POST['integracion_contenidos'] ?? 0) +
        (float)($_POST['funcionalidad'] ?? 0) +
        (float)($_POST['demostracion'] ?? 0) +
        (float)($_POST['trabajo_equipo'] ?? 0) +
        (float)($_POST['documentacion'] ?? 0)
        //(float)($_POST['respuestas_jurado'] ?? 0)
    );

    $puntaje_texto = round($total) . "/100";
    $puntaje_num = round($total, 2);

    // Insertar evaluación
    $stmt = $pdo->prepare("
        INSERT INTO evaluaciones (
            id_equipo, nombre_equipo,
            id_evaluador, nombre_evaluador,
            problema_valor, integracion_contenidos, funcionalidad,
            demostracion, trabajo_equipo, documentacion,
            puntaje_total, puntaje_texto,
            observaciones
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['equipo_id'],
        $nombre_equipo,
        $_POST['evaluador_id'],
        $nombre_evaluador,
        $_POST['problema_valor'],
        $_POST['integracion_contenidos'],
        $_POST['funcionalidad'],
        $_POST['demostracion'],
        $_POST['trabajo_equipo'],
        $_POST['documentacion'],
        //$_POST['respuestas_jurado'],
        $puntaje_num,
        $puntaje_texto,
        $_POST['observaciones'] ?? ''
    ]);

    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Éxito</title></head><body>';
    echo '<div class="container"><h2>✅ Evaluación guardada</h2>';
    echo '<p><strong>Puntaje:</strong> ' . htmlspecialchars($puntaje_texto) . '</p>';
    echo '<p><a href="inicio_proceso.php">Evaluar otro equipo</a> | <a href="crear_equipo.php">Crear nuevo equipo</a></p></div>';
    echo '<style>.container{max-width:600px;margin:50px auto;text-align:center;}</style>';
    echo '</body></html>';

} catch (Exception $e) {
    http_response_code(500);
    echo "<h3>Error al guardar:</h3><pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}
?>