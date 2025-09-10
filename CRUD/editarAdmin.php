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

// Verificar campos vacíos y que exista el ID del usuario a editar
if (
    isset($_POST['identificador']) && !empty($_POST['identificador']) &&
    isset($_POST['nombre']) && !empty($_POST['nombre']) &&
    isset($_POST['rol']) && !empty($_POST['rol']) &&
    isset($_POST['correo']) && !empty($_POST['correo']) &&
    isset($_POST['password']) && !empty($_POST['password'])
) {
    $id_usuario = $_POST['id'];
    $ident = $_POST['identificador'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $rol = $_POST['rol'];
    $pass = $_POST['password'];
    $pass = isset($_POST['password']) ? $_POST['password'] : null; // Contraseña opcional

    // 1. Verificar si el nuevo correo ya existe en OTRO usuario (no el actual)
    $check_query = "SELECT ID_Usuario FROM usuarios WHERE Correo_Usuario = '$correo' AND ID_Usuario != '$id_usuario'";
    $check_result = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['msj1'] = "El correo ya está registrado por otro usuario.";
        echo "<script> location.href='../Admin.php' </script>";
        exit();
    }
    // 2. Actualizar datos del usuario
    if (!empty($pass)) {
        // Si se proporcionó contraseña, actualizarla también
        $query = "UPDATE usuarios SET 
                  Nombre_Usuario = '$nombre',
                  Correo_Usuario = '$correo',
                  Contrasena_Usuario = '$pass',
                  Rol = '$rol',
                  identificador = '$ident'
                  WHERE ID_Usuario = '$id_usuario'";
    } else {
        // Sin actualizar contraseña
        $query = "UPDATE usuarios SET 
                  Nombre_Usuario = '$nombre',
                  Correo_Usuario = '$correo',
                  Rol = '$rol',
                  identificador = '$ident'
                  WHERE ID_Usuario = '$id_usuario'";
    }

    $result = mysqli_query($con, $query);
     
    if ($result) {
        $_SESSION['msj'] = "Modificación exitosa.";
    } else {
        $_SESSION['msj1'] = "Error al actualizar: " . mysqli_error($con);
    }
} else {
    $_SESSION['msj1'] = "Todos los campos son obligatorios (excepto contraseña).";
}

// Redirección
echo "<script> location.href='../Admin.php' </script>";
?>