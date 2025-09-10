/**
 * Muestra una alerta de confirmación antes de eliminar una asignación
 */
function alerta_eliminar(codigo, nombre) {
    Swal.fire({
        title: "¿Estás seguro?",
        html: `Eliminar los datos de <b><i>${nombre}</i></b> es irreversible.`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#28a745", // Verde usando código hexadecimal
        cancelButtonColor: "#d33",
        confirmButtonText: "Eliminar",
        cancelButtonText: "Cancelar",
        showLoaderOnConfirm: true, // Muestra loader al confirmar
        allowOutsideClick: () => !Swal.isLoading() // Previene cerrar mientras carga
    }).then((result) => {
        if (result.isConfirmed) {
            mandar_php(codigo, nombre);
        }
    });
}

/**
 * Envía la solicitud AJAX para eliminar la asignación
 */
function mandar_php(codigo, nombre) {
    const parametros = { 
        id: codigo,
        _token: '<?php echo csrf_token(); ?>' // Protección CSRF (opcional)
    };

       $.ajax({
        data: parametros,
        url: "eliminarAsignacion.php",
        type: "POST",
        // ¡Sin dataType: "json"!
        success: function() {
            Swal.fire("¡Eliminado!", "La asignación se eliminó correctamente.", "success")
                .then(() => window.location.reload());
        },
        error: function() {
            mostrarError("Error en la conexión");
        }
    });
}


function mostrarError(mensaje) {
    Swal.fire({
        title: "Error",
        text: mensaje,
        icon: "error",
        confirmButtonColor: "#007bff"
    });
}