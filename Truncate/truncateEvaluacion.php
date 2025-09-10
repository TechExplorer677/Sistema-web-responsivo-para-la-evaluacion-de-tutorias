<?php
// Conectar a la base de datos
require("../conexion.php");
$con = conectar();

// Realizar el truncado de la tabla
$sql = "TRUNCATE TABLE respuestas"; // Esto eliminará todos los registros de la tabla 'respuestas'
if ($con->query($sql) === TRUE) {
    // Redirigir con un mensaje de éxito
    session_start();
    $_SESSION['msj'] = "Se han borrado la evaluacion.";
    header("Location:../index.php"); // Redirige a la página donde deseas mostrar el mensaje
} else {
    // Mostrar mensaje de error si algo falla
    session_start();
    $_SESSION['msj1'] = "Error al eliminar los registros.";
    header("Location: ../index.php");
}
?>
