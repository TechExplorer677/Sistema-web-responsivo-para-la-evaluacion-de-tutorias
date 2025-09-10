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
include("../conexion.php");
$con = conectar();

// Verificar campos vacíos
if (
    isset($_POST['identificador']) && !empty($_POST['identificador']) &&
    isset($_POST['nombre']) && !empty($_POST['nombre']) &&
    isset($_POST['rol']) && !empty($_POST['rol']) &&
    isset($_POST['correo']) && !empty($_POST['correo']) &&
    isset($_POST['password']) && !empty($_POST['password'])
) {
    $ident = $_POST['identificador'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $rol = $_POST['rol'];
    $pass = $_POST['password'];
    
    //Verificar si el correo ya existe
    $check_query = "SELECT ID_Usuario FROM usuarios WHERE Correo_Usuario = '$correo'";
    $check_result = mysqli_query($con, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // El correo ya está registrado
        $_SESSION['msj1'] = "El correo ya esta registrado";
        echo "<script> location.href='Admin.php' </script>";
        exit();
    } else {
        // Insertar nuevo usuario
        $query = "INSERT INTO usuarios (Nombre_Usuario, Correo_Usuario, Contrasena_Usuario, Rol, identificador) 
                  VALUES ('$nombre', '$correo', '$pass', '$rol', '$ident')";
    
        $result = mysqli_query($con, $query);
     
        if ($result) {
            $_SESSION['msj'] = "Registro exitoso.";
            echo "<script> location.href='../Admin.php' </script>";
        } else {
            $_SESSION['msj1'] = "Error al registrar: " . mysqli_error($con);
            echo "<script> location.href='../Admin.php' </script>";
        }
    }
} else {
    $_SESSION['msj1'] = "Existen Campos Vacios";
    echo "<script> location.href='../Admin.php' </script>";
}
?>