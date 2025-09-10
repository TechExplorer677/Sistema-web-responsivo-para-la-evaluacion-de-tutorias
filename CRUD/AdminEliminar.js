/**
 * FUNCIÓN: alerta_eliminar()
 
 */
function alerta_eliminar(codigo, nombre) {
    // Configuración del diálogo SweetAlert
    Swal.fire({
        title: "¿Estás seguro?",  // Título del diálogo
        html: "Eliminar los datos de <b><i>" + nombre + "</i></b> es irreversible.",  // Mensaje con formato HTML
        icon: "warning",  // Icono de advertencia (triángulo amarillo)
        showCancelButton: true,  // Muestra botón de cancelar
        confirmButtonColor: "Green",  // Color verde para el botón de confirmar
        cancelButtonColor: "#d33",  // Color rojo (#d33) para el botón de cancelar
        confirmButtonText: "Eliminar",  // Texto del botón de acción principal
        cancelButtonText: "Cancelar"  // Texto del botón de cancelar
    }).then((result) => {
        // Cuando el usuario interactúa con el diálogo
        if (result.isConfirmed) {
            // Si el usuario confirma, llama a la función que hace la petición AJAX
            mandar_php(codigo, nombre);
        }
        // Si cancela, no se ejecuta ninguna acción adicional
    });
}

/**
 * FUNCIÓN: mandar_php()
 * Descripción: Envía la solicitud de eliminación al servidor mediante AJAX
*/
function mandar_php(codigo, nombre) {
    // Prepara los parámetros que se enviarán al servidor
    parametros = {id: codigo};  // Objeto con el ID a eliminar
    
    // Configuración de la petición AJAX con jQuery
    $.ajax({
        data: parametros,  // Datos a enviar al servidor
        url: "CRUD/EliminarAdmin.php",  // URL del script PHP que procesará la eliminación
        type: "POST",  // Método HTTP POST para enviar los datos
        beforeSend: function () {
            // Esta función se ejecuta antes de enviar la petición
            // (Actualmente vacía, se podría usar para mostrar un loader)
        },
        success: function() {
            // Función que se ejecuta cuando la petición es exitosa
            Swal.fire({
                title: "Eliminado",  // Título del diálogo de éxito
                html: "Los datos de <b><i>" + nombre + "</i></b> se han eliminado correctamente.",  // Mensaje con formato
                icon: "success"  // Icono de éxito (checkmark verde)
            }).then((result) => {
                // Después de cerrar el diálogo de éxito, redirige a la página principal
                window.location.href = "Admin.php";
            });
        },
        // NOTA: Falta el manejo de errores (error: function() { ... })
        // que sería recomendable implementar para casos de fallo en la petición
    });
}