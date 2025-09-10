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
// Verificar sesión y tipo de usuario
if (!isset($_SESSION['tipo']) || ($_SESSION['tipo'] !== 'Admin' && $_SESSION['tipo'] !== 'SuperAdmin')) {
    header('Content-Type: application/json');
    http_response_code(403); // Forbidden
    echo json_encode([
        "success" => false,
        "error" => "Acceso no autorizado"
    ]);
    exit();
}

require("conexion.php");
$con = conectar();

// Cambiar el estado (toggle)
$con->query("UPDATE configuracion_evaluacion SET evaluacion_disponible = NOT evaluacion_disponible WHERE Id_Configuracion = 1");

echo json_encode(["success" => true]);
?>