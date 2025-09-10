<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
    } else {
        header('HTTP/1.1 403 Forbidden');
    }
    exit();
}
session_name('ADMIN_SESSID');
session_start();
require_once '../conexion.php';

// Establecer el tipo de contenido como JSON
header('Content-Type: application/json');

// Verificar método de solicitud
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
    exit;
}

// Verificar que se hayan enviado todos los parámetros
if (!isset($_POST['carrera']) || !isset($_POST['semestre']) || !isset($_POST['grupo'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Faltan parámetros requeridos'
    ]);
    exit;
}

// Validar y sanitizar los valores recibidos
$carrera = trim($_POST['carrera']);
$semestre = trim($_POST['semestre']);
$grupo = trim($_POST['grupo']);

$carrerasPermitidas = ['ISC', 'IG', 'IM', 'IA', 'IIA', 'IIAS'];
$semestresPermitidos = ['1ero', '2do', '3ero', '4to', '5to', '6to', '7mo', '8vo'];
$gruposPermitidos = ['A', 'B', 'C', 'D', 'E'];

if (!in_array($carrera, $carrerasPermitidas) || 
    !in_array($semestre, $semestresPermitidos) || 
    !in_array($grupo, $gruposPermitidos)) {
    echo json_encode([
        'success' => false,
        'message' => 'Campos Vacios'
    ]);
    exit;
}

try {
    $con = conectar();
    
    // Iniciar transacción
    $con->begin_transaction();
    
    // 1. Contar alumnos a eliminar
    $stmtCount = $con->prepare("SELECT COUNT(*) as total FROM alumno 
                               WHERE Carrera_Alumno = ? 
                               AND Semestre_Alumno = ? 
                               AND Grupo_Alumno = ?");
    $stmtCount->bind_param("sss", $carrera, $semestre, $grupo);
    $stmtCount->execute();
    $resultCount = $stmtCount->get_result();
    $rowCount = $resultCount->fetch_assoc();
    $totalAlumnos = $rowCount['total'];
    $stmtCount->close();
    
    if ($totalAlumnos == 0) {
        $con->commit();
        echo json_encode([
            'success' => false,
            'message' => "No se encontraron alumnos en $carrera - $semestre - Grupo $grupo"
        ]);
        exit;
    }
    
    // 2. Eliminar los alumnos
    $stmtDelete = $con->prepare("DELETE FROM alumno 
                                WHERE Carrera_Alumno = ? 
                                AND Semestre_Alumno = ? 
                                AND Grupo_Alumno = ?");
    $stmtDelete->bind_param("sss", $carrera, $semestre, $grupo);
    $stmtDelete->execute();
    $filasEliminadas = $stmtDelete->affected_rows;
    $stmtDelete->close();
    
    // Confirmar transacción
    $con->commit();
    
    // Registrar la acción (ejemplo básico)
    error_log("Eliminación de grupo: $carrera-$semestre-$grupo - $filasEliminadas alumnos eliminados por {$_SESSION['nombre']}");
    
    echo json_encode([
        'success' => true,
        'message' => "Se eliminaron $filasEliminadas alumnos de $carrera - $semestre - Grupo $grupo",
        'deleted' => $filasEliminadas

    ]);
    
} catch (Exception $e) {
    // Revertir transacción en caso de error
    if (isset($con) && $con instanceof mysqli) {
        $con->rollback();
    }
    
    error_log("Error al eliminar grupo: " . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'message' => 'Error al procesar la solicitud'
        // En producción, no mostrar detalles del error al usuario
    ]);
} finally {
    if (isset($con) && $con instanceof mysqli) {
        $con->close();
    }
}
?>