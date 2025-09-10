<?php
// Conectar a la base de datos
require("../conexion.php");
$con = conectar();

// Realizar el truncado de la tabla
$sql = "TRUNCATE TABLE alumno"; // Esto eliminará todos los registros de la tabla 'alumno'
if ($con->query($sql) === TRUE) {
    // Redirigir con un mensaje de éxito
    session_start();
    $_SESSION['msj'] = "Los registros de alumnos se han eliminado exitosamente.";
    header("Location:../alumno.php"); // Redirige a la página donde deseas mostrar el mensaje
} else {
    // Mostrar mensaje de error si algo falla
    session_start();
    $_SESSION['msj1'] = "Error al eliminar los registros.";
    header("Location: ../alumno.php");
}
?>
