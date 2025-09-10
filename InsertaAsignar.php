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

include 'conexion.php'; // Asegúrate de tener tu conexión a la BD
$conn = conectar();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_asignacion = isset($_POST['id']) ? $_POST['id'] : null; // Si hay un ID, es edición
    $tutor_id = $_POST['tutor']; 
    $materia_id = trim($_POST['materia']);
    $semestre = trim($_POST['semestre']);
    $carrera = trim($_POST['carrera']);
    $grupo = trim($_POST['grupo']);

     echo $id_asignacion; 
         // Verificar si el tutor ya está asignado
    if ($id_asignacion) {
        // Excluir la asignación actual al editar
        $query_verificar_tutor = "SELECT * FROM asignar WHERE ID_Tutor = ? AND ID_Asignar != ?";
        $stmt = $conn->prepare($query_verificar_tutor);
        $stmt->bind_param("ii", $tutor_id, $id_asignacion);
    } else {
        // Para nuevas asignaciones, verificar sin excluir
        $query_verificar_tutor = "SELECT * FROM asignar WHERE ID_Tutor = ?";
        $stmt = $conn->prepare($query_verificar_tutor);
        $stmt->bind_param("i", $tutor_id);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $_SESSION['msj1'] = "Tutor ya asignado a otro grupo o materia.";
        header("location: asignar.php");
        exit();
    }

        // Verificar si ya existe una asignación con la misma Materia, Semestre, Carrera y Grupo
    if ($id_asignacion) {
        // Excluir el mismo ID_Asignar en caso de edición
        $query_verificar_materia = "SELECT * FROM asignar WHERE Materia = ? AND Semestre = ? AND Carrera = ? AND Grupo = ? AND ID_Asignar != ?";
        $stmt = $conn->prepare($query_verificar_materia);
        $stmt->bind_param("ssssi", $materia_id, $semestre, $carrera, $grupo, $id_asignacion);
    } else {
        // Para nueva asignación
        $query_verificar_materia = "SELECT * FROM asignar WHERE Materia = ? AND Semestre = ? AND Carrera = ? AND Grupo = ?";
        $stmt = $conn->prepare($query_verificar_materia);
        $stmt->bind_param("ssss", $materia_id, $semestre, $carrera, $grupo);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $_SESSION['msj1'] = "Datos ya registrados.";
        header("location: asignar.php");
        exit();
    }

    // Obtener el nombre del tutor
    $query_tutor = "SELECT Nombre FROM tutor WHERE ID_Tutor = ?";
    $stmt = $conn->prepare($query_tutor);
    $stmt->bind_param("i", $tutor_id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $row = $resultado->fetch_assoc();
    $nombre_tutor = $row['Nombre'];

    if ($id_asignacion) {
         // Modo edición: Actualizar la asignación existente
    $query_editar = "UPDATE asignar SET ID_Tutor = ?, Nombre_tutor = ?, Materia = ?, Semestre = ?, Carrera = ?, Grupo = ? WHERE ID_Asignar = ?";
    $stmt = $conn->prepare($query_editar);
    $stmt->bind_param("issssss", $tutor_id, $nombre_tutor, $materia_id, $semestre, $carrera, $grupo, $id_asignacion);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        $_SESSION['msj'] = "Modificación exitosa";
        
        // PRIMERO: Limpiar TODOS los alumnos que tenían este tutor anteriormente
        $query_limpiar = "UPDATE alumno SET Nombre_Tutor = NULL WHERE Nombre_Tutor = ?";
        $stmt = $conn->prepare($query_limpiar);
        $stmt->bind_param("s", $nombre_tutor);
        $stmt->execute();
        $stmt->close();
        
        // SEGUNDO: Asignar el tutor a los nuevos alumnos que corresponden
        $grupo = trim($grupo);
        $carrera = trim($carrera);
        $semestre = trim($semestre);
        
        $query_actualizar = "UPDATE alumno SET Nombre_Tutor = ? WHERE Carrera_Alumno = ? AND Grupo_Alumno = ? AND Semestre_Alumno = ?";
        $stmt = $conn->prepare($query_actualizar);
        $stmt->bind_param("ssss", $nombre_tutor, $carrera, $grupo, $semestre);
        $stmt->execute();
        $stmt->close();
        
    } else {
        $_SESSION['msj1'] = "No se realizaron cambios en la asignación";
    }
    
    header("location: asignar.php");
    exit();
        
    } else {
        // Modo inserción: Insertar nueva asignación
        // Verificar si el tutor ya está asignado
        $query_verificar_tutor = "SELECT * FROM asignar WHERE ID_Tutor = ?";
        $stmt = $conn->prepare($query_verificar_tutor);
        $stmt->bind_param("i", $tutor_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows > 0) {
            $_SESSION['msj1'] = "Tutor ya asignado.";
            header("location: asignar.php");
            exit();
        }
        $query_asignar = "INSERT INTO asignar (ID_Tutor, Nombre_tutor, Materia, Semestre, Carrera, Grupo) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query_asignar);
        $stmt->bind_param("isssss", $tutor_id, $nombre_tutor, $materia_id, $semestre, $carrera, $grupo);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            $_SESSION['msj'] = "Registro exitoso";
        } else {
            $_SESSION['msj1'] = "Error al registrar";
        }

        $stmt->close(); 
        $grupo = trim($grupo);
        $carrera = trim($carrera);
        $semestre = trim($semestre);
        $query_verificar = "SELECT * FROM alumno WHERE Grupo_Alumno = ? AND Carrera_Alumno = ? AND Semestre_Alumno = ?";
        $stmt = $conn->prepare($query_verificar);
        $stmt->bind_param("sss", $grupo, $carrera, $semestre);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            // ✏ Actualizar los alumnos asignándoles el nuevo tutor
            $query_actualizar = "UPDATE alumno SET Nombre_Tutor = ? WHERE Carrera_Alumno = ? AND Grupo_Alumno = ? AND Semestre_Alumno = ?";
            $stmt = $conn->prepare($query_actualizar);
            $stmt->bind_param("ssss", $nombre_tutor, $carrera, $grupo, $semestre);
            $stmt->execute();
            header("location: asignar.php");
        }else{
                
           header("location: asignar.php");
       }
    }

    $stmt->execute(); 
}
?>

