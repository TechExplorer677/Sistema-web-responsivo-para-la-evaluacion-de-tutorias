<html>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
    } else {
        header('HTTP/1.1 403 Forbidden');
    }
    exit();
}
include("../conexion.php");
$con= conectar();
$id=$_POST['id'];
$sql = "DELETE FROM usuarios WHERE ID_Usuario='$id'";
$query = mysqli_query($con,$sql);
if($query==true){
    header("location: ../Admin.php");
}
?> 