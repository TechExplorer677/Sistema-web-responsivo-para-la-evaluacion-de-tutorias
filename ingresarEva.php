<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
    } else {
        header('HTTP/1.1 403 Forbidden');
    }
    exit();
}
// Inicia la sesión para poder usar variables de sesión
session_name('ALUMNO_SESSID');
session_start();

// Incluye el archivo de conexión a la base de datos
include("conexion.php");

// Establece la conexión con la base de datos
$conexion = conectar();

// Array para almacenar posibles errores de validación
$errores_validacion = [];

// Depuración: muestra el contenido de $_POST (útil para desarrollo)
var_dump($_POST);

// Verifica si la solicitud es de tipo POST 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtiene el ID del tutor desde el formulario POST y lo convierte a entero
    $ID_Tutor = isset($_POST['id_tutor']) ? intval($_POST['id_tutor']) : 0;
    
    // Valida que se haya especificado un tutor
    if ($ID_Tutor === 0) {
        $_SESSION['msj1'] = "No se especificó el tutor a evaluar";
        header("Location: instructivo.php");
        exit();
    }

    // Obtiene la carrera del tutor desde la tabla asignar
    $query_carrera = "SELECT Carrera FROM asignar WHERE ID_Tutor = '$ID_Tutor' LIMIT 1";
    $result_carrera = mysqli_query($conexion, $query_carrera);
    $carrera_data = mysqli_fetch_assoc($result_carrera);
    $carrera_tutor = $carrera_data['Carrera'] ?? '';

    // Define los indicadores requeridos con sus descripciones
    $indicadores_requeridos = [
        'indicadorA' => 'Indicador A: Confianza',
        'indicadorB' => 'Indicador B: Responsabilidad',
        'indicadorC' => 'Indicador C: Asesoría',
        'indicadorD' => 'Indicador D: Seguimiento'
    ];
    
    // Valida que todos los indicadores requeridos hayan sido enviados
    foreach ($indicadores_requeridos as $campo => $descripcion) {
        if (empty($_POST[$campo])) {
            $_SESSION['msj1'] = "Falta seleccionar: $descripcion";
            header("Location: instructivo.php?tutor=$ID_Tutor");
            exit();
        }
    }

    // Validación de comentarios
    $comentarios = isset($_POST['comentarios']) ? trim($_POST['comentarios']) : '';
    if (empty($comentarios)) {
        $_SESSION['msj1'] = "Por favor ingrese sus comentarios";
        header("Location: instructivo.php?tutor=$ID_Tutor");
        exit();
    }

    // Si no hay errores de validación, procesa los datos
    if (empty($errores_validacion)) {
        // Convierte las respuestas a valores enteros
        $RespuestaA = intval($_POST['indicadorA']);
        $RespuestaB = intval($_POST['indicadorB']);
        $RespuestaC = intval($_POST['indicadorC']);
        $RespuestaD = intval($_POST['indicadorD']);
        
        // Escapa los caracteres especiales en los comentarios para seguridad SQL
        $comentarios = mysqli_real_escape_string($conexion, $comentarios);
        $carrera_tutor = mysqli_real_escape_string($conexion, $carrera_tutor);

        // Verifica que los valores de los indicadores estén entre 1 y 5
        $indicadores_validos = true;
        foreach ([$RespuestaA, $RespuestaB, $RespuestaC, $RespuestaD] as $valor) {
            if ($valor < 1 || $valor > 5) {
                $indicadores_validos = false;
                break;
            }
        }

        if ($indicadores_validos) {
            // Obtiene el número de control del alumno desde la sesión

            $No_Control = $_SESSION['control'];
            
            // Prepara la consulta SQL para insertar las respuestas (ahora incluyendo la carrera)
            $query = "INSERT INTO respuestas (Respuesta1, Respuesta2, Respuesta3, Respuesta4, Comentarios, ID_Tutor, Carrera, No_Control) 
                      VALUES ($RespuestaA, $RespuestaB, $RespuestaC, $RespuestaD, '$comentarios', '$ID_Tutor', '$carrera_tutor', '$No_Control')";

            // Ejecuta la consulta y redirige según el resultado
            if (mysqli_query($conexion, $query)) {
                // Éxito: redirige al índice del alumno
                header("Location: indexAlumno.php");
                exit();
            } else {
                // Error: muestra mensaje y redirige de vuelta
                $_SESSION['msj1'] = "Error al realizar la evaluación: ";
                header("Location: instructivo.php?tutor=$ID_Tutor");
                exit();
            }
        } else {
            // Los valores no están en el rango permitido
            $_SESSION['msj1'] = "Los valores de evaluación deben estar entre 1 y 5";
            header("Location: instructivo.php?tutor=$ID_Tutor");
            exit();
        }
    }

    // Cierra la conexión a la base de datos
    mysqli_close($conexion);
}
?>