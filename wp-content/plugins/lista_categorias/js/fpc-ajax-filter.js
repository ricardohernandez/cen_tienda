jQuery(document).ready(function ($) {
    // Función para cargar productos por categoría y página con AJAX
    function cargar_productos_por_categoria(categoriaId, paged = 1) {
        const productosContenedor = $('.products'); // Contenedor de productos estándar de WooCommerce
        const paginacionContenedor = $('.woocommerce-pagination'); // Contenedor de paginación
        productosContenedor.addClass('cargando'); // Añadir clase para mostrar indicador de carga

        $.ajax({
            url: woocommerce_params.ajax_url,
            type: 'GET',
            data: {
                action: 'filtrar_productos',
                categoria: categoriaId,
                paged: paged, // Página actual
            },
            success: function (response) {
                if (response.success) {
                    productosContenedor.html(response.data.html); // Actualizar productos
                    paginacionContenedor.html(response.data.pagination); // Actualizar paginación
                } else {
                    console.error('No se pudieron cargar los productos.');
                }
            },
            error: function (xhr, status, error) {
                console.error('Error al cargar los productos:', error);
            },
            complete: function () {
                productosContenedor.removeClass('cargando');
            },
        });
    }

    // Al hacer clic en una categoría
    $('.categoria-enlace').on('click', function (e) {
        e.preventDefault();

        const categoriaId = $(this).data('id');

        // Actualizar la URL sin recargar la página
        const url = new URL(window.location.href);
        url.searchParams.set('categoria', categoriaId);
        url.searchParams.delete('paged'); // Reiniciar a la primera página
        window.history.pushState({}, '', url);

        // Resaltar la categoría seleccionada
        $('.categoria-item').removeClass('categoria-seleccionada');
        $(this).closest('.categoria-item').addClass('categoria-seleccionada');

        // Cargar productos de la categoría seleccionada
        cargar_productos_por_categoria(categoriaId);
    });

    // Manejar la paginación
    $(document).on('click', '.woocommerce-pagination a', function (e) {
        e.preventDefault();

        const url = new URL($(this).attr('href'));
        const paged = url.searchParams.get('paged'); // Obtener página de la URL actual
        const categoriaId = new URL(window.location.href).searchParams.get('categoria'); // Obtener categoría seleccionada

        cargar_productos_por_categoria(categoriaId, paged);
    });

    // Marcar la categoría seleccionada al cargar la página
    const categoriaSeleccionada = new URL(window.location.href).searchParams.get('categoria');
    if (categoriaSeleccionada) {
        $(`.categoria-enlace[data-id="${categoriaSeleccionada}"]`)
            .closest('.categoria-item')
            .addClass('categoria-seleccionada');
    }
});
