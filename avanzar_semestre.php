<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
    } else {
        header('HTTP/1.1 403 Forbidden');
    }
    exit();
}
require("conexion.php");
session_start();
header('Content-Type: application/json');

$con = conectar();

// Verificar conexión
if ($con->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión a la base de datos'
    ]);
    exit();
}

// Mapeo de semestres para el avance
$semestres = [
    '1ero' => '2do',
    '2do' => '3ero',
    '3ero' => '4to',
    '4to' => '5to',
    '5to' => '6to',
    '6to' => '7mo',
    '7mo' => '8vo',
    '8vo' => '8vo'
];

// Mapeo de materias por semestre
$materias_por_semestre = [
    '1ero' => 'Tutorias 1',
    '2do' => 'Tutorias 2',
    '3ero' => 'Tutorias 3',
    '4to' => 'Tutorias 4',
    '5to' => 'Tutorias 5',
    '6to' => 'Tutorias 6',
    '7mo' => 'Tutorias 7',
    '8vo' => 'Tutorias 8'
];

try {
    // Iniciar transacción
    $con->begin_transaction();
    
    // Obtener todos los alumnos con sus datos de carrera y grupo
    $sql = "SELECT ID_Alumno, Semestre_Alumno, Carrera_Alumno, Grupo_Alumno FROM alumno";
    $result = $con->query($sql);
    
    if ($result->num_rows > 0) {
        $actualizados = 0;
        $asignaciones_actualizadas = 0;
        $detalle_errores = [];
        
        while($alumno = $result->fetch_assoc()) {
            $semestre_actual = $alumno['Semestre_Alumno'];
            
            if (isset($semestres[$semestre_actual])) {
                $nuevo_semestre = $semestres[$semestre_actual];
                $nueva_materia = $materias_por_semestre[$nuevo_semestre];
                
                // 1. Actualizar el semestre del alumno
                $update_alumno = $con->prepare("UPDATE alumno SET Semestre_Alumno = ? WHERE ID_Alumno = ?");
                $update_alumno->bind_param("si", $nuevo_semestre, $alumno['ID_Alumno']);
                $update_alumno->execute();
                $update_alumno->close();
                
                // 2. Actualizar el semestre y la materia en la tabla asignar
                // PRIMERO verificamos si existen registros a actualizar
                $check_asignar = $con->prepare("SELECT COUNT(*) as total FROM asignar 
                                              WHERE Carrera = ? AND Grupo = ? AND Semestre = ?");
                $check_asignar->bind_param("sss", 
                                         $alumno['Carrera_Alumno'],
                                         $alumno['Grupo_Alumno'],
                                         $semestre_actual);
                $check_asignar->execute();
                $existen_registros = $check_asignar->get_result()->fetch_assoc()['total'];
                $check_asignar->close();
                
                if ($existen_registros > 0) {
                    $update_asignar = $con->prepare("UPDATE asignar 
                                                    SET Semestre = ?, Materia = ?
                                                    WHERE Carrera = ? AND Grupo = ? AND Semestre = ?");
                    $update_asignar->bind_param("sssss", 
                                              $nuevo_semestre,
                                              $nueva_materia,
                                              $alumno['Carrera_Alumno'],
                                              $alumno['Grupo_Alumno'],
                                              $semestre_actual);
                    $update_asignar->execute();
                    $rows_affected = $update_asignar->affected_rows;
                    $update_asignar->close();
                    
                    if ($rows_affected === 0) {
                        $detalle_errores[] = "No se actualizó asignar para carrera: {$alumno['Carrera_Alumno']}";
                    } else {
                        $asignaciones_actualizadas += $rows_affected;
                    }
                } else {
                    $detalle_errores[] = "No existen registros en asignar para carrera: {$alumno['Carrera_Alumno']}";
                }
                
                $actualizados++;
            }
            // 3. Actualizar el tutor del alumno según el nuevo semestre
            if (isset($semestres[$semestre_actual])) {
                $nuevo_semestre = $semestres[$semestre_actual];
                
                // Consulta para obtener el tutor del nuevo semestre/grupo/carrera
                $sql_tutor = "SELECT Nombre_Tutor FROM alumno 
                             WHERE Carrera_Alumno = ? 
                             AND Semestre_Alumno = ? 
                             AND Grupo_Alumno = ?
                             AND Nombre_Tutor IS NOT NULL
                             LIMIT 1";
                
                $stmt_tutor = $con->prepare($sql_tutor);
                $stmt_tutor->bind_param("sss", 
                                      $alumno['Carrera_Alumno'],
                                      $nuevo_semestre,
                                      $alumno['Grupo_Alumno']);
                $stmt_tutor->execute();
                $result_tutor = $stmt_tutor->get_result();
                
                if ($tutor_nuevo = $result_tutor->fetch_assoc()) {
                    $update_tutor = $con->prepare("UPDATE alumno 
                                                 SET Nombre_Tutor = ? 
                                                 WHERE ID_Alumno = ?");
                    $update_tutor->bind_param("si", $tutor_nuevo['Nombre_Tutor'], $alumno['ID_Alumno']);
                    $update_tutor->execute();
                    $update_tutor->close();
                } else {
                    $detalle_errores[] = "No se encontró tutor para carrera: {$alumno['Carrera_Alumno']}, semestre: $nuevo_semestre";
                }
                $stmt_tutor->close();
            }
        }
        
        // Confirmar transacción
        $con->commit();
        
        $mensaje = "Se avanzó el semestre a $actualizados alumnos.";
        
       
        
        echo json_encode([
            'success' => true,
            'message' => $mensaje,
            'detalle' => $detalle_errores
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No hay alumnos registrados para actualizar.'
        ]);
    }
} catch (Exception $e) {
    // Revertir transacción en caso de error
    $con->rollback();
    
    echo json_encode([
        'success' => false,
        'message' => 'Error al actualizar los semestres: ' . $e->getMessage(),
        'error_details' => $e->getTraceAsString()
    ]);
}

$con->close();
?>