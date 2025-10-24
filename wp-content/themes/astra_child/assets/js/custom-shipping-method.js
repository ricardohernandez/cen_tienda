function toggleShippingVisibility() {
    const shippingMethods = document.querySelectorAll('input[name="shipping_method[0]"]');
    const destination = document.querySelector('.woocommerce-shipping-destination');
    const calculator = document.querySelector('.woocommerce-shipping-calculator');
    const store = document.querySelector('.woocommerce-store-address');
  
    if (shippingMethods.length > 0) {
        const selectedMethod = document.querySelector('input[name="shipping_method[0]"]:checked').value;
        if (selectedMethod.includes('flexible_shipping_single')) {
            // Mostrar campos para envío
            if (destination) destination.style.display = 'block';
            if (calculator) calculator.style.display = 'block';
            if (store) store.style.display = 'none';
        } else {
            // Ocultar campos para retiro en tienda
            if (destination) destination.style.display = 'none';
            if (calculator) calculator.style.display = 'none';
            if (store) store.style.display = 'block';
        }
    }
}

// Ejecutar en carga inicial
document.addEventListener("DOMContentLoaded", function () {
     toggleShippingVisibility();

    // Reevaluar después de la actualización de fragmentos de envío
    jQuery(document.body).on('updated_shipping_method', function () {
        toggleShippingVisibility();
    });
});
