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
include("conexion.php");
$con = conectar();

if (
    isset($_POST['numero_control']) && !empty($_POST['numero_control']) &&
    isset($_POST['nombre']) && !empty($_POST['nombre']) &&
    isset($_POST['apellido']) && !empty($_POST['apellido']) &&
    isset($_POST['carrera']) && !empty($_POST['carrera']) &&
    isset($_POST['semestre']) && !empty($_POST['semestre']) &&
    isset($_POST['grupo']) && !empty($_POST['grupo'])
) {
        // Obtener los valores del formulario y asignarlos a variables
        $id = $_POST['id'];
        $numControl = $_POST['numero_control'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $carrera = $_POST['carrera'];
        $semestre = $_POST['semestre'];
        $grupo = $_POST['grupo'];
        $correo = $_POST['correo'];
        $contrasena = $_POST['password'];

        // VALIDACIÓN: Verificar si el nuevo número de control ya existe en otro alumno
        $check_query = "SELECT ID_Alumno FROM alumno WHERE No_Control = ? AND ID_Alumno != ?";
        $stmt = $con->prepare($check_query);
        $stmt->bind_param("ii", $numControl, $id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $_SESSION['msj1'] = "El número de control ya está registrado en otro alumno";
            header("Location: alumno.php");
            exit();
        }

        // obtener los datos actuales del alumno para comparar
        $current_data_query = "SELECT Grupo_Alumno, Semestre_Alumno, Carrera_Alumno, Nombre_Tutor FROM alumno WHERE ID_Alumno = ?";
        $stmt = $con->prepare($current_data_query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $current_data = $stmt->get_result()->fetch_assoc();

        //Verificar si se cambiaron grupo, semestre o carrera
        $group_changed = ($current_data['Grupo_Alumno'] != $grupo);
        $semester_changed = ($current_data['Semestre_Alumno'] != $semestre);
        $career_changed = ($current_data['Carrera_Alumno'] != $carrera);

        $nombre_tutor = $current_data['Nombre_Tutor'];

        //Si se modificó alguno de estos campos, buscar un tutor para el nuevo grupo/semestre/carrera
        if ($group_changed || $semester_changed || $career_changed) {
            $tutor_query = "SELECT Nombre_Tutor FROM alumno 
                            WHERE Grupo_Alumno = ? 
                            AND Semestre_Alumno = ? 
                            AND Carrera_Alumno = ?
                            AND Nombre_Tutor IS NOT NULL
                            AND ID_Alumno != ?
                            LIMIT 1";
            
            $stmt = $con->prepare($tutor_query);
            $stmt->bind_param("sssi", $grupo, $semestre, $carrera, $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $nombre_tutor = $row['Nombre_Tutor'];
            } else {
                // Si no hay tutor asignado para el nuevo grupo/semestre/carrera, dejar como NULL
                $nombre_tutor = null;
            }
        }

        // Consulta SQL para actualizar los datos
        $sql = "UPDATE alumno SET
                No_Control = ?,
                Nombre_Alumno = ?,
                Ap_Alumno = ?,
                Grupo_Alumno = ?,
                Carrera_Alumno = ?,
                Semestre_Alumno = ?,
                Correo = ?,
                contrasena = ?,
                Nombre_Tutor = ?
                WHERE ID_Alumno = ?";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("sssssssssi", $numControl, $nombre, $apellido, $grupo, 
                         $carrera, $semestre, $correo, $contrasena, $nombre_tutor, $id);

        if($stmt->execute()){
            $message = "Modificación exitosa";
            $_SESSION['msj'] = $message;
            header("location:alumno.php");
        } else {
            $_SESSION['msj1'] = "Modificación fallida: " . $con->error;
            header("location:alumno.php");
        }
} else {
    $_SESSION['msj1'] = "Existen Campos Vacios";
    echo "<script> location.href='alumno.php' </script>";
}
?>