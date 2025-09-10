<?php
session_name('ADMIN_SESSID');
session_start();
include("conexion.php");
$con = conectar();

// Función para validar si el tutor ya existe
function tutorExiste($con, $nombre, $idExcluir = null) {
    $sql = "SELECT ID_Tutor FROM tutor WHERE Nombre = ?";
    $params = [$nombre];
    
    if ($idExcluir !== null) {
        $sql .= " AND ID_Tutor != ?";
        $params[] = $idExcluir;
    }
    
    $stmt = $con->prepare($sql);
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $stmt->store_result();
    
    return $stmt->num_rows > 0;
}

if (isset($_POST['editar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $carrera = $_POST['carrera'];
    
    // Validar si el nombre ya existe en otro tutor
    if (tutorExiste($con, $nombre, $id)) {
        $_SESSION['msj1'] = "Error: El tutor '$nombre' ya está registrado";
        header("Location: profesor.php");
        exit();
    }
    
    // Consulta SQL para actualizar
    $sql = "UPDATE tutor SET Nombre = ?, Carrera = ? WHERE ID_Tutor = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssi", $nombre, $carrera, $id);
    
    if($stmt->execute()){
        $_SESSION['msj'] = "Modificación exitosa";
    } else {
        $_SESSION['msj1'] = "Modificación fallida: " . $stmt->error;
    }
    header("Location: profesor.php");
    exit();
    
} else if (isset($_POST['registro'])) {
    // Validar campos vacíos
    if (empty($_POST['nombre']) || empty($_POST['carrera'])) {
        $_SESSION['msj1'] = "Error: Todos los campos son obligatorios";
        header("Location: profesor.php");
        exit();
    }
    
    $nombre = $_POST['nombre'];
    $carrera = $_POST['carrera'];
    
    // Validar si el tutor ya existe
    if (tutorExiste($con, $nombre)) {
        $_SESSION['msj1'] = "Error: El tutor '$nombre' ya está registrado";
        header("Location: profesor.php");
        exit();
    }
    
    // Consulta SQL para insertar
    $query = "INSERT INTO tutor (Nombre, Carrera) VALUES (?, ?)";
    $stmt = $con->prepare($query);
    $stmt->bind_param("ss", $nombre, $carrera);
    
    if ($stmt->execute()) {
        $_SESSION['msj'] = "Registro exitoso.";
    } else {
        $_SESSION['msj1'] = "Error al registrar: " . $stmt->error;
    }
    header("Location: profesor.php");
    exit();
}
?>