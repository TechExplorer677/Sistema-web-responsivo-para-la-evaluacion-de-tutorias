<html>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
    } else {
        header('HTTP/1.1 403 Forbidden');
    }
    exit();
}
include("conexion.php");
$con = conectar();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_asignacion = $_POST['id'];

    // Obtener el nombre del tutor antes de eliminar la asignación
    $query_tutor = "SELECT Nombre_tutor, Carrera, Grupo, Semestre FROM asignar WHERE ID_Asignar = ?";
    $stmt = $con->prepare($query_tutor);
    $stmt->bind_param("i", $id_asignacion);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $row = $resultado->fetch_assoc();
    $stmt->close();

    if ($row) {
        $nombre_tutor = $row['Nombre_tutor'];
        $carrera = $row['Carrera'];
        $grupo = $row['Grupo']; 
        $semestre = $row['Semestre'];

        // Primero, eliminar la asignación en la tabla 'asignar'
        $query_eliminar_asignacion = "DELETE FROM asignar WHERE ID_Asignar = ?";
        $stmt = $con->prepare($query_eliminar_asignacion);
        $stmt->bind_param("i", $id_asignacion);
        $stmt->execute();
        $stmt->close();
        $grupo = trim($grupo);
        $carrera = trim($carrera);
        $semestre = trim($semestre);
        // Luego, actualizar la tabla 'alumno' para eliminar el Nombre_Tutor de los alumnos afectados
        $query_actualizar_alumnos = "UPDATE alumno SET Nombre_Tutor = NULL WHERE Grupo_Alumno = ? AND Carrera_Alumno = ? AND Semestre_Alumno = ?";
        $stmt = $con->prepare($query_actualizar_alumnos);
        $stmt->bind_param("sss", $grupo, $carrera, $semestre);
        $stmt->execute();
        $stmt->close();
    }

    // Redirigir después de la eliminación
    header("location: asignar.php");
    exit;
}
?>
