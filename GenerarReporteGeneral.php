<?php

header('Content-Type: application/json');
require("conexion.php");
$con = conectar();

try {
    // Inicializar estructura de resultados
    $resultados = [
        'respuesta1' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        'respuesta2' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        'respuesta3' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        'respuesta4' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        'total_evaluaciones' => 0
    ];

    // Consulta para contar respuestas y total de evaluaciones
    $sqlCount = $con->query("SELECT COUNT(*) as total FROM respuestas");
    $totalEvaluaciones = $sqlCount->fetch_assoc()['total'];
    $resultados['total_evaluaciones'] = $totalEvaluaciones;

    // Si no hay evaluaciones, retornar directamente
    if($totalEvaluaciones == 0) {
        echo json_encode([
            'total_evaluaciones' => 0
        ]);
        exit;
    }

    // Obtener datos de respuestas
    $sql = $con->query("SELECT Respuesta1, Respuesta2, Respuesta3, Respuesta4 FROM respuestas");
    
    while($row = $sql->fetch_assoc()) {
        for($i = 1; $i <= 4; $i++) {
            $campo = "Respuesta".$i;
            $valor = (int)$row[$campo];
            if($valor >= 1 && $valor <= 5) {
                $resultados['respuesta'.$i][$valor]++;
            }
        }
    }
    
    // Formatear datos para gráficos
    $response = ['total_evaluaciones' => $totalEvaluaciones];
    foreach($resultados as $resp => $conteo) {
        if($resp !== 'total_evaluaciones') {
            $response[$resp] = [];
            foreach($conteo as $key => $value) {
                $response[$resp][] = ["respuesta" => strval($key), "cantidad" => $value];
            }
        }
    }
    
    // Obtener estadísticas generales
    $estadisticas = [
        'total_evaluaciones' => $totalEvaluaciones,
        'total_tutores' => 0,
        'total_carreras' => 0
    ];
    
    // Total tutores evaluados
    $sql = $con->query("SELECT COUNT(DISTINCT ID_Tutor) as total FROM respuestas");
    $estadisticas['total_tutores'] = $sql->fetch_assoc()['total'];
    
    // Total carreras participantes
    $sql = $con->query("SELECT COUNT(DISTINCT Carrera_Alumno) as total FROM alumno WHERE No_Control IN (SELECT DISTINCT No_Control FROM respuestas)");
    $estadisticas['total_carreras'] = $sql->fetch_assoc()['total'];
    
    $response['estadisticas'] = $estadisticas;
    
    echo json_encode($response);
} catch(Exception $e) {
    echo json_encode(['error' => 'Error al generar el reporte: ' . $e->getMessage()]);
} finally {
    $con->close();
}
?>