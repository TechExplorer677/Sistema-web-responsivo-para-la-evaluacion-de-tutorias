<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
    } else {
        header('HTTP/1.1 403 Forbidden');
    }
    exit();
}
// Establece el tipo de contenido como JSON
header('Content-Type: application/json');
// Incluye el archivo de conexión a la base de datos
require("conexion.php");
// Establece la conexión con la base de datos
$con = conectar();

// Obtiene el ID del tutor desde la solicitud POST
$id_tutor = $_POST['id_tutor'];

// Valida que se haya proporcionado el ID del tutor
if(!isset($id_tutor)) {
    echo json_encode(['error' => 'ID de tutor no proporcionado']);
    exit;
}

/**
 * Función para procesar las evaluaciones de un tutor
 * @param mysqli $con Conexión a la base de datos
 * @param int $id_tutor ID del tutor a consultar
 * @return array Datos formateados para los gráficos y comentarios
 */
function procesarEvaluaciones($con, $id_tutor) {
    // Estructura inicial para almacenar resultados
    $resultados = [
        'respuesta1' => [ // Indicador 1: Genera confianza
            'conteo' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0], // Inicializa contadores
            'comentarios' => [] // Array para comentarios específicos
        ],
        'respuesta2' => [ // Indicador 2: Calidad de información
            'conteo' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
            'comentarios' => []
        ],
        'respuesta3' => [ // Indicador 3: Disponibilidad
            'conteo' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
            'comentarios' => []
        ],
        'respuesta4' => [ // Indicador 4: Planeación
            'conteo' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
            'comentarios' => []
        ],
        'comentarios_generales' => [] // Comentarios generales
    ];

    // Prepara la consulta SQL para obtener las evaluaciones
    $sql = $con->prepare("SELECT Respuesta1, Respuesta2, Respuesta3, Respuesta4, Comentarios FROM respuestas WHERE ID_Tutor = ?");
    $sql->bind_param("i", $id_tutor); // Previene inyección SQL
    $sql->execute();
    $result = $sql->get_result();
    
    // Procesa cada registro de evaluación
    while($row = $result->fetch_assoc()) {
        // Procesa cada una de las 4 respuestas (indicadores)
        for($i = 1; $i <= 4; $i++) {
            $campo = "Respuesta".$i;
            $valor = (int)$row[$campo]; // Convierte a entero
            
            // Incrementa el contador si el valor es válido (1-5)
            if($valor >= 1 && $valor <= 5) {
                $resultados['respuesta'.$i]['conteo'][$valor]++;
            }
        }
        
        // Almacena comentarios generales si existen
        if(!empty($row['Comentarios'])) {
            $resultados['comentarios_generales'][] = $row['Comentarios'];
        }
    }
    
    // Formatea los datos para ser usados en los gráficos
    $formatted = [];
    foreach(['respuesta1', 'respuesta2', 'respuesta3', 'respuesta4'] as $resp) {
        $formatted[$resp] = [];
        // Convierte el conteo en formato para gráficos
        foreach($resultados[$resp]['conteo'] as $key => $value) {
            $formatted[$resp][] = [
                "respuesta" => strval($key), // Eje X (1-5)
                "cantidad" => $value // Eje Y (conteo)
            ];
        }
        // Agrega comentarios específicos si existen
        $formatted[$resp.'_comentarios'] = $resultados[$resp]['comentarios'];
    }
    // Agrega comentarios generales
    $formatted['comentarios_generales'] = $resultados['comentarios_generales'];
    
    // Variables para calcular promedios
    $totalEvaluaciones = 0;
    $sumaTotal = 0;
    
    // Prepara la consulta SQL para obtener las evaluaciones
    $sql = $con->prepare("SELECT Respuesta1, Respuesta2, Respuesta3, Respuesta4, Comentarios FROM respuestas WHERE ID_Tutor = ?");
    $sql->bind_param("i", $id_tutor);
    $sql->execute();
    $result = $sql->get_result();
    
    while($row = $result->fetch_assoc()) {
        $totalEvaluaciones++;
        $sumaParcial = 0;
        
        for($i = 1; $i <= 4; $i++) {
            $campo = "Respuesta".$i;
            $valor = (int)$row[$campo];
            
            if($valor >= 1 && $valor <= 5) {
                $resultados['respuesta'.$i]['conteo'][$valor]++;
                $sumaParcial += $valor;
            }
        }
        
        $sumaTotal += ($sumaParcial / 4); // Promedio por evaluación
        
        if(!empty($row['Comentarios'])) {
            $resultados['comentarios_generales'][] = $row['Comentarios'];
        }
    }
    
    // Calcula el promedio general si hay evaluaciones
    $promedioGeneral = $totalEvaluaciones > 0 ? $sumaTotal / $totalEvaluaciones : 0;
    
    // ... (código existente de formateo) ...
    
    // Agrega el promedio general a la respuesta
    $formatted['promedio_general'] = round($promedioGeneral, 2);
    $formatted['total_evaluaciones'] = $totalEvaluaciones;
    
    return $formatted;
}

try {
    // Intenta procesar las evaluaciones y devuelve los resultados
    $response = procesarEvaluaciones($con, $id_tutor);
    echo json_encode($response);
} catch(Exception $e) {
    // Maneja cualquier error que ocurra
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    // Cierra la conexión a la base de datos
    $con->close();
}
?>