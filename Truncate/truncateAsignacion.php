<?php
// Conectar a la base de datos
require("../conexion.php");
$con = conectar();

// Realizar el truncado de la tabla
$sql1 = "TRUNCATE TABLE asignar";
$sql2 = "UPDATE alumno SET Nombre_Tutor = NULL"; // Asumiendo que el campo se llama id_tutor

if ($con->query($sql1) === TRUE && $con->query($sql2) === TRUE) {
    session_start();
    $_SESSION['msj'] = "Los registros de asignación se han eliminado exitosamente.";
    header("Location:../asignar.php");
} else {
    session_start();
    $_SESSION['msj1'] = "Error al eliminar los registros: " . $con->error;
    header("Location: ../asignar.php");
}
?>
 