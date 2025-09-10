<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
    } else {
        header('HTTP/1.1 403 Forbidden');
    }
    exit();
}
include("conexion.php");
$con = conectar();

if(isset($_POST['tutorID'])) {
    $tutorID = $_POST['tutorID'];
    $sql = $con->prepare("SELECT Carrera FROM tutor WHERE ID_Tutor = ?");
    $sql->bind_param("i", $tutorID);
    $sql->execute();
    $resultado = $sql->get_result()->fetch_assoc();
    
    echo $resultado['Carrera'];
}
?>
