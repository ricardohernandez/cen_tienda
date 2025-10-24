jQuery(document).ready(function ($) {

     $('#form-contacto').on('submit', function (e) {
        e.preventDefault(); // Evita el envío tradicional del formulario

        const formData = new FormData(this);
        $('#submit-button').html('<i class="fas fa-circle-notch fa-spin"></i> Enviando...').prop('disabled', true);
        formData.append('action', 'enviar_contacto'); // Asegúrate de incluir la acción para WordPress

        $.ajax({
            url: woocommerce_params.ajax_url, // El URL de admin-ajax.php proporcionado por WordPress
            type: 'POST',
            data: formData,
            processData: false, // Evita que jQuery procese automáticamente los datos
            contentType: false, // Evita que jQuery configure automáticamente el tipo de contenido
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: '',
                        title: '¡Mensaje enviado!',
                        text: response.data.message,
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#007bff',
                        customClass: {
                            popup: 'small-popup', // Aplicamos la clase personalizada
                        },
                    });
                    $('#form-contacto')[0].reset(); // Limpia el formulario después de enviarlo correctamente
                    
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.data.message,
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#dc3545',
                        customClass: {
                            popup: 'small-popup', // Aplicamos la clase personalizada
                        },
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error("Error al enviar el mensaje: ", error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Hubo un error al enviar el mensaje. Inténtalo más tarde.',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#dc3545',
                    customClass: {
                        popup: 'small-popup', // Aplicamos la clase personalizada
                    },
                });
                $('#submit-button').html('<i class="fas fa-envelope"></i> Enviar').prop('disabled', false);
            },
            complete: function () {
                $('#submit-button').html('<i class="fas fa-envelope"></i> Enviar').prop('disabled', false);
            },
        });
    });
});
