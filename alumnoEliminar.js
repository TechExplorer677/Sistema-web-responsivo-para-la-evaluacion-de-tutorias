/**
 * Muestra una alerta de confirmación antes de eliminar un alumno
 * @param {number} codigo - ID del alumno a eliminar
 * @param {string} nombre - Nombre del alumno para mostrar en el mensaje
 */
function alerta_eliminar(codigo, nombre) {
    // Configura y muestra la alerta de confirmación
    Swal.fire({
        title: "¿Estás seguro?",
        html: "Eliminar los datos de <b><i>" + nombre + "</i></b> es irreversible.",
        icon: "warning", // Icono de advertencia
        showCancelButton: true, // Muestra botón de cancelar
        confirmButtonColor: "Green", // Color verde para confirmar
        cancelButtonColor: "#d33", // Color rojo para cancelar
        confirmButtonText: "Eliminar", // Texto del botón confirmar
        cancelButtonText: "Cancelar" // Texto del botón cancelar
    }).then((result) => {
        // Si el usuario confirma la eliminación
        if (result.isConfirmed) {
            mandar_php(codigo, nombre); // Llama a la función para eliminar
        }
    });
}

/**
 * Envía la solicitud AJAX para eliminar el alumno
 * @param {number} codigo - ID del alumno a eliminar
 * @param {string} nombre - Nombre del alumno para mostrar en el mensaje de éxito
 */
function mandar_php(codigo, nombre) {
    // Prepara los parámetros para la solicitud
    let parametros = { id: codigo };
    
    // Configura y envía la solicitud AJAX
    $.ajax({
        data: parametros, // Datos a enviar
        url: "eliminarAlumno.php", // Archivo PHP que procesará la eliminación
        type: "POST", // Método HTTP
        success: function() {
            // Muestra mensaje de éxito después de eliminar
            Swal.fire({
                title: "Eliminado",
                html: "Los datos de <b><i>" + nombre + "</i></b> se han eliminado correctamente.",
                icon: "success" // Icono de éxito
            }).then((result) => {
                // Recarga la página después de cerrar el mensaje
                window.location.href = "alumno.php";
            });
        },
        // Nota: Se podría agregar manejo de errores aquí
        error: function(xhr, status, error) {
            Swal.fire({
                title: "Error",
                text: "Ocurrió un error al eliminar: " + error,
                icon: "error"
            });
        }
    });
}