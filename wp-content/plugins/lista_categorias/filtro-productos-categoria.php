<?php
/**
 * Plugin Name: Filtro de Productos por Categoría
 * Description: Plugin para filtrar productos por categoría con AJAX en la tienda WooCommerce.
 * Version: 1.0
 * Author: Tu Nombre
 * Author URI: Tu URL
 * License: GPL2
 */

// Encolar los scripts y estilos necesarios para el plugin
function fpc_enqueue_scripts() {
    // Encolar jQuery, necesario para el AJAX
    wp_enqueue_script('jquery');
    
    // Encolar el archivo JavaScript con el código del plugin
    wp_enqueue_script('fpc-ajax-filter', plugin_dir_url(__FILE__) . 'js/fpc-ajax-filter.js', array('jquery'), null, true);

    // Enviar el URL del AJAX a JavaScript
    wp_localize_script('fpc-ajax-filter', 'woocommerce_params', array(
        'ajax_url' => admin_url('admin-ajax.php'),
    ));

    // Encolar el CSS
    wp_enqueue_style('fpc-styles', plugin_dir_url(__FILE__) . 'css/fpc-styles.css');
}
add_action('wp_enqueue_scripts', 'fpc_enqueue_scripts');

// Crear la función para manejar el filtro de productos con AJAX
function fpc_filtrar_productos() {
    // Obtener el ID de la categoría desde la URL
    $categoria_id = isset($_GET['categoria']) ? intval($_GET['categoria']) : 0;

    if (!$categoria_id) {
        wp_send_json_error(array('message' => 'ID de categoría no válido'));
    }

    // Obtener el número de página actual
    $paged = isset($_GET['paged']) ? intval($_GET['paged']) : 1;

    // Argumentos para la consulta de productos
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 9, // Ajusta según tus necesidades
        'paged' => $paged, // Agregar soporte para paginación
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'id',
                'terms'    => $categoria_id,
                'operator' => 'IN',
            ),
        ),
    );

    $query = new WP_Query($args);

    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            wc_get_template_part('content', 'product'); // Plantilla de producto de WooCommerce
        }
    } else {
        echo '<p>No hay productos en esta categoría.</p>';
    }
    wp_reset_postdata();

    // Captura los productos HTML
    $productos_html = ob_get_clean();

    // Generar la paginación de WooCommerce
    ob_start();
    woocommerce_pagination();
    $paginacion_html = ob_get_clean();

    // Retornar los productos y la paginación
    wp_send_json_success(array(
        'html' => $productos_html,
        'pagination' => $paginacion_html,
    ));
}
add_action('wp_ajax_filtrar_productos', 'fpc_filtrar_productos');
add_action('wp_ajax_nopriv_filtrar_productos', 'fpc_filtrar_productos');


// Mostrar la lista de categorías con el número de productos en cada una
function fpc_mostrar_categorias_con_count() {
    // Obtener todas las categorías de productos
    $categorias = get_terms(array(
        'taxonomy' => 'product_cat',
        'orderby'  => 'name',
        'order'    => 'ASC',
        'hide_empty' => false,
    ));

    if (!empty($categorias) && !is_wp_error($categorias)) {
        echo '<ul class="categorias-lista">';

        foreach ($categorias as $categoria) {
            $categoria_id = $categoria->term_id;
            $num_productos = $categoria->count; // Número de productos en la categoría

            echo '<li class="categoria-item">';
            echo '<a href="#" class="categoria-enlace" data-id="' . $categoria_id . '">';
            echo $categoria->name . ' (' . $num_productos . ')';
            echo '</a>';
            echo '</li>';
        }

        echo '</ul>';
    }
}

// Hook para mostrar las categorías en la tienda, antes del listado de productos

// Registrar el shortcode
function fpc_shortcode_mostrar_categorias() {
    // Verificar si estamos en el sidebar
    if (is_active_sidebar('sidebar-1')) {  // Asegúrate de que el ID del sidebar sea correcto
        ob_start(); // Iniciar el almacenamiento en búfer
        fpc_mostrar_categorias_con_count(); // Llamar la función para mostrar las categorías
        return ob_get_clean(); // Retornar el contenido almacenado
    }
    return ''; // No hacer nada si no estamos en el sidebar
}
add_shortcode('fpc_categoria_lista', 'fpc_shortcode_mostrar_categorias');
?>
