<?php
/**
 * Función para generar una contraseña aleatoria
 * @param int $longitud Longitud de la contraseña (por defecto 8 caracteres)
 * @return void Imprime la contraseña generada
 */
function generarContrasena($longitud = 8) {
    // Cadena con todos los caracteres posibles para la contraseña
    $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
    
    // Mezcla aleatoriamente los caracteres y selecciona los primeros N caracteres
    $contrasena = substr(str_shuffle($caracteres), 0, $longitud);
    
    // Muestra la contraseña generada
    echo $contrasena;
}

// Llamada a la función para generar una contraseña con longitud por defecto (8)
generarContrasena();
?>