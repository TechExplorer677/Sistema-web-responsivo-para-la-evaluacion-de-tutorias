<?php
// Conectar a la base de datos
require("../conexion.php");
$con = conectar();

// Realizar el truncado de la tabla
$sql = "TRUNCATE TABLE tutor"; // Esto eliminará todos los registros de la tabla 'tutor'
if ($con->query($sql) === TRUE) {
    // Redirigir con un mensaje de éxito
    session_start();
    $_SESSION['msj'] = "Los registros de tutores se han eliminado exitosamente.";
    header("Location:../profesor.php"); // Redirige a la página donde deseas mostrar el mensaje
} else {
    // Mostrar mensaje de error si algo falla
    session_start();
    $_SESSION['msj1'] = "Error al eliminar los registros.";
    header("Location: ../profesor.php");
}
?>
