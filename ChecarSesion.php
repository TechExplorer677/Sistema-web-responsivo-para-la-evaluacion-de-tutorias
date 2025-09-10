<?php
session_name('ADMIN_SESSID');
session_start();

// Cabeceras anti-caché
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Verificar sesión
if (!isset($_SESSION['tipo']) || ($_SESSION['tipo'] !== 'Admin' && $_SESSION['tipo'] !== 'SuperAdmin')) {
    
    header("Location: login.php");
    exit();
}
?>