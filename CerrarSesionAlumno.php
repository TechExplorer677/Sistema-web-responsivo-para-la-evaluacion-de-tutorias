<?php
// Cabeceras para evitar caché ANTES de cualquier output
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Configurar nombre de sesión y luego iniciar
session_name('ALUMNO_SESSID');
session_start();

// Eliminar todas las variables de sesión
$_SESSION = [];
 
// Destruir completamente la sesión
session_destroy();

// Eliminar la cookie de sesión de manera más robusta
$params = session_get_cookie_params();
setcookie(
    session_name(),
    '',
    time() - 3600, // Tiempo en el pasado
    $params["path"],
    $params["domain"],
    $params["secure"],
    $params["httponly"]
);

// Redirigir con JavaScript como respaldo
echo '<script>window.location.replace("login.php");</script>';
exit();
?>