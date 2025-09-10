<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
    } else {
        header('HTTP/1.1 403 Forbidden');
    }
    exit();
}
header('Content-Type: application/json');
require("conexion.php");
$con = conectar();

$carrera = $_POST['carrera'];

if(!isset($carrera)) {
    echo json_encode(['error' => 'Carrera no proporcionada']);
    exit;
}

function contarRespuestasPorCarrera($con, $carrera) {
    $resultados = [
        'respuesta1' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        'respuesta2' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        'respuesta3' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        'respuesta4' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        'total_evaluaciones' => 0 // Agregamos este campo
    ];

    // Primero contamos el total de evaluaciones
    $sqlCount = $con->prepare("SELECT COUNT(*) as total 
                              FROM respuestas e
                              JOIN alumno a ON e.No_Control = a.No_Control
                              WHERE a.Carrera_Alumno = ?");
    $sqlCount->bind_param("s", $carrera);
    $sqlCount->execute();
    $countResult = $sqlCount->get_result();
    $total = $countResult->fetch_assoc()['total'];
    $resultados['total_evaluaciones'] = $total;

    // Si no hay evaluaciones, retornamos directamente
    if($total == 0) {
        return $resultados;
    }

    // Obtenemos las respuestas
    $sql = $con->prepare("SELECT e.Respuesta1, e.Respuesta2, e.Respuesta3, e.Respuesta4
                         FROM respuestas e
                         JOIN alumno a ON e.No_Control = a.No_Control
                         WHERE a.Carrera_Alumno = ?");
    $sql->bind_param("s", $carrera);
    $sql->execute();
    $result = $sql->get_result();
    
    while($row = $result->fetch_assoc()) {
        for($i = 1; $i <= 4; $i++) {
            $campo = "Respuesta".$i;
            $valor = (int)$row[$campo];
            if($valor >= 1 && $valor <= 5) {
                $resultados['respuesta'.$i][$valor]++;
            }
        }
    }
    
    // Formatear datos para gráficos
    $formatted = ['total_evaluaciones' => $total];
    foreach($resultados as $resp => $conteo) {
        if($resp !== 'total_evaluaciones') {
            $formatted[$resp] = [];
            foreach($conteo as $key => $value) {
                $formatted[$resp][] = ["respuesta" => strval($key), "cantidad" => $value];
            }
        }
    }
    
    return $formatted;
}

try {
    $response = contarRespuestasPorCarrera($con, $carrera);
    
    
    
    echo json_encode($response);
} catch(Exception $e) {
    echo json_encode(['error' => 'Error al generar el reporte: ' . $e->getMessage()]);
} finally {
    $con->close();
}
?>