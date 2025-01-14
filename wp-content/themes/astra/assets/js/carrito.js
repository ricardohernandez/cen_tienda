/* jQuery(document).ready(function($) {
    function toggleAddressVisibility() {
        // Obtiene el valor del método de envío seleccionado
        var selectedShippingMethod = $('input[name="shipping_method[0]"]:checked').val();
        // Verifica si es envío fijo o retiro en tienda

        //'pickup_location:0' retiro

        if (selectedShippingMethod === 'despacho') {
            $('.woocommerce-shipping-destination').show(); // Muestra la dirección
            $('.shipping-calculator-button').show(); // Muestra la dirección
        } else {
            $('.woocommerce-shipping-destination').hide(); 
            $('.shipping-calculator-button').hide(); 
        }

    }

    // Llama a la función al cargar la página
    toggleAddressVisibility();

    // Escucha cambios en los métodos de envío
    $('body').on('change', 'input[name="shipping_method[0]"]', function() {
        toggleAddressVisibility();
    });

    // También llamar a la función en caso de que WooCommerce haga una actualización dinámica del método de envío (por ejemplo, en la pantalla de pago)
    $(document).ajaxComplete(function() {
        toggleAddressVisibility();
    });
});
 */