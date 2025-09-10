<?php
function conectar(){
    $host = "localhost"; //locacion donde esta hubicado el servidor
    $user = "root"; //usuario de la base de datos
    $pass = "";// contraseña del usuario
    $db ="evaluacion";//nombre de la base de datos
    //ejecucion de la conexion a la base de datos
    $conexion = mysqli_connect($host, $user, $pass, $db) or die ("Error al conectar la base de datos".mysql_error());
    return $conexion;
}
conectar();
?> 