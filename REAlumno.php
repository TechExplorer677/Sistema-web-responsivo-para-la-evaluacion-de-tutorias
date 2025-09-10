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

// Verificar campos vacíos
if (
    isset($_POST['numero_control']) && !empty($_POST['numero_control']) &&
    isset($_POST['nombre']) && !empty($_POST['nombre']) &&
    isset($_POST['apellido']) && !empty($_POST['apellido']) &&
    isset($_POST['carrera']) && !empty($_POST['carrera']) &&
    isset($_POST['semestre']) && !empty($_POST['semestre']) &&
    isset($_POST['grupo']) && !empty($_POST['grupo'])
) {
    $numControl = $_POST['numero_control'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $carrera = $_POST['carrera'];
    $semestre = $_POST['semestre'];
    $grupo = $_POST['grupo'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['password'];

    //Verificar si el número de control ya existe
    $check_query = "SELECT ID_Alumno FROM alumno WHERE No_Control = '$numControl'";
    $check_result = mysqli_query($con, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // El alumno ya está registrado
        $_SESSION['msj1'] = "El alumno ya esta registrado";
        echo "<script> location.href='alumno.php' </script>";
        exit();
    }

    // Buscar si hay un tutor asignado para este grupo, semestre y carrera
    $tutor_query = "SELECT Nombre_Tutor FROM alumno 
                    WHERE Grupo_Alumno = '$grupo' 
                    AND Semestre_Alumno = '$semestre' 
                    AND Carrera_Alumno = '$carrera'
                    AND Nombre_Tutor IS NOT NULL
                    LIMIT 1";
    
    $tutor_result = mysqli_query($con, $tutor_query);
    
    $nombre_tutor = null;
    if (mysqli_num_rows($tutor_result) > 0) {
        $row = mysqli_fetch_assoc($tutor_result);
        $nombre_tutor = $row['Nombre_Tutor'];
    }

    // Si no existe, proceder con el registro
    if ($nombre_tutor) {
        // Insertar con tutor asignado
        $query = "INSERT INTO alumno (No_Control, Nombre_Alumno, Ap_Alumno, Grupo_Alumno, 
                  Carrera_Alumno, Semestre_Alumno, Correo, Contrasena, Nombre_Tutor) 
                  VALUES ('$numControl','$nombre', '$apellido', '$grupo','$carrera', 
                  '$semestre', '$correo', '$contrasena', '$nombre_tutor')";
    } else {
        // Insertar sin tutor asignado
        $query = "INSERT INTO alumno (No_Control, Nombre_Alumno, Ap_Alumno, Grupo_Alumno, 
                  Carrera_Alumno, Semestre_Alumno, Correo, Contrasena) 
                  VALUES ('$numControl','$nombre', '$apellido', '$grupo','$carrera', 
                  '$semestre', '$correo', '$contrasena')";
    }
    
    $result = mysqli_query($con, $query);
     
    if ($result) {
        $_SESSION['msj'] = "Registro exitoso.";
        echo "<script> location.href='alumno.php' </script>";
    } else {
        $_SESSION['msj1'] = "Error al registrar: " . mysqli_error($con);
        echo "<script> location.href='alumno.php' </script>";
    }
} else {
    $_SESSION['msj1'] = "Existen Campos Vacios";
    echo "<script> location.href='alumno.php' </script>";
}
?>