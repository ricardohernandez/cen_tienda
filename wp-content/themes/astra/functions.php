<?php
/**
 * Astra functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Define Constants
 */
define( 'ASTRA_THEME_VERSION', '4.8.5' );
define( 'ASTRA_THEME_SETTINGS', 'astra-settings' );
define( 'ASTRA_THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'ASTRA_THEME_URI', trailingslashit( esc_url( get_template_directory_uri() ) ) );
define( 'ASTRA_THEME_ORG_VERSION', file_exists( ASTRA_THEME_DIR . 'inc/w-org-version.php' ) );

/**
 * Minimum Version requirement of the Astra Pro addon.
 * This constant will be used to display the notice asking user to update the Astra addon to the version defined below.
 */
define( 'ASTRA_EXT_MIN_VER', '4.8.4' );

/**
 * Load in-house compatibility.
 */
if ( ASTRA_THEME_ORG_VERSION ) {
	require_once ASTRA_THEME_DIR . 'inc/w-org-version.php';
}

/**
 * Setup helper functions of Astra.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-theme-options.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-theme-strings.php';
require_once ASTRA_THEME_DIR . 'inc/core/common-functions.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-icons.php';

define( 'ASTRA_PRO_UPGRADE_URL', ASTRA_THEME_ORG_VERSION ? astra_get_pro_url( 'https://wpastra.com/pricing/', 'dashboard', 'free-theme', 'dashboard' ) : 'https://woocommerce.com/products/astra-pro/' );
define( 'ASTRA_PRO_CUSTOMIZER_UPGRADE_URL', ASTRA_THEME_ORG_VERSION ? astra_get_pro_url( 'https://wpastra.com/pricing/', 'customizer', 'free-theme', 'upgrade' ) : 'https://woocommerce.com/products/astra-pro/' );

/**
 * Update theme
 */
require_once ASTRA_THEME_DIR . 'inc/theme-update/astra-update-functions.php';
require_once ASTRA_THEME_DIR . 'inc/theme-update/class-astra-theme-background-updater.php';

/**
 * Fonts Files
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-font-families.php';
if ( is_admin() ) {
	require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts-data.php';
}

require_once ASTRA_THEME_DIR . 'inc/lib/webfont/class-astra-webfont-loader.php';
require_once ASTRA_THEME_DIR . 'inc/lib/docs/class-astra-docs-loader.php';
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts.php';

require_once ASTRA_THEME_DIR . 'inc/dynamic-css/custom-menu-old-header.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/container-layouts.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/astra-icons.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-walker-page.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-enqueue-scripts.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-gutenberg-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-wp-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/block-editor-compatibility.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/inline-on-mobile.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/content-background.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-dynamic-css.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-global-palette.php';

/**
 * Custom template tags for this theme.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-attr.php';
require_once ASTRA_THEME_DIR . 'inc/template-tags.php';

require_once ASTRA_THEME_DIR . 'inc/widgets.php';
require_once ASTRA_THEME_DIR . 'inc/core/theme-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/admin-functions.php';
require_once ASTRA_THEME_DIR . 'inc/core/sidebar-manager.php';

/**
 * Markup Functions
 */
require_once ASTRA_THEME_DIR . 'inc/markup-extras.php';
require_once ASTRA_THEME_DIR . 'inc/extras.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog-config.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog.php';
require_once ASTRA_THEME_DIR . 'inc/blog/single-blog.php';

/**
 * Markup Files
 */
require_once ASTRA_THEME_DIR . 'inc/template-parts.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-loop.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-mobile-header.php';

/**
 * Functions and definitions.
 */
require_once ASTRA_THEME_DIR . 'inc/class-astra-after-setup-theme.php';

// Required files.
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-helper.php';

require_once ASTRA_THEME_DIR . 'inc/schema/class-astra-schema.php';

/* Setup API */
require_once ASTRA_THEME_DIR . 'admin/includes/class-astra-api-init.php';

if ( is_admin() ) {
	/**
	 * Admin Menu Settings
	 */
	require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-settings.php';
	require_once ASTRA_THEME_DIR . 'admin/class-astra-admin-loader.php';
	require_once ASTRA_THEME_DIR . 'inc/lib/astra-notices/class-astra-notices.php';
}

/**
 * Metabox additions.
 */
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-boxes.php';

require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-box-operations.php';

/**
 * Customizer additions.
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-customizer.php';

/**
 * Astra Modules.
 */
require_once ASTRA_THEME_DIR . 'inc/modules/posts-structures/class-astra-post-structures.php';
require_once ASTRA_THEME_DIR . 'inc/modules/related-posts/class-astra-related-posts.php';

/**
 * Compatibility
 */
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gutenberg.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-jetpack.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/woocommerce/class-astra-woocommerce.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/edd/class-astra-edd.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/lifterlms/class-astra-lifterlms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/learndash/class-astra-learndash.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bb-ultimate-addon.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-contact-form-7.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-visual-composer.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-site-origin.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gravity-forms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bne-flyout.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-ubermeu.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-divi-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-amp.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-yoast-seo.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/surecart/class-astra-surecart.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-starter-content.php';
require_once ASTRA_THEME_DIR . 'inc/addons/transparent-header/class-astra-ext-transparent-header.php';
require_once ASTRA_THEME_DIR . 'inc/addons/breadcrumbs/class-astra-breadcrumbs.php';
require_once ASTRA_THEME_DIR . 'inc/addons/scroll-to-top/class-astra-scroll-to-top.php';
require_once ASTRA_THEME_DIR . 'inc/addons/heading-colors/class-astra-heading-colors.php';
require_once ASTRA_THEME_DIR . 'inc/builder/class-astra-builder-loader.php';

// Elementor Compatibility requires PHP 5.4 for namespaces.
if ( version_compare( PHP_VERSION, '5.4', '>=' ) ) {
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor.php';
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor-pro.php';
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-web-stories.php';
}

// Beaver Themer compatibility requires PHP 5.3 for anonymous functions.
if ( version_compare( PHP_VERSION, '5.3', '>=' ) ) {
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-themer.php';
}

require_once ASTRA_THEME_DIR . 'inc/core/markup/class-astra-markup.php';

/**
 * Load deprecated functions
 */
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-filters.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-functions.php';

// Shortcode personalizado para productos no destacados y en stock
function productos_no_destacados_en_stock_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'limit' => '4',
        'columns' => '5',
        'orderby' => 'date',
        'order' => 'DESC',
    ), $atts, 'productos_no_destacados' );

    $args = array(
        'post_type' => 'product',
        'posts_per_page' => $atts['limit'],
        'orderby' => $atts['orderby'],
        'order' => $atts['order'],
        'meta_query' => array(
            array(
                'key' => '_stock_status',
                'value' => 'instock'
            )
        ),
        'tax_query' => array(
            array(
                'taxonomy' => 'product_visibility',
                'field'    => 'name',
                'terms'    => 'featured',
                'operator' => 'NOT IN',
            ),
        ),
    );

    ob_start();
    $products = new WP_Query( $args );

    if ( $products->have_posts() ) {
        echo '<ul class="products columns-' . esc_attr( $atts['columns'] ) . ' productos-no-destacados">';
        while ( $products->have_posts() ) {
            $products->the_post();
            wc_get_template_part( 'content', 'product' );
        }
        echo '</ul>';
    } else {
        echo '<p>No hay productos disponibles.</p>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode( 'productos_no_destacados', 'productos_no_destacados_en_stock_shortcode' );


add_filter( 'woocommerce_product_single_add_to_cart_text', 'cambiar_texto_add_to_cart' ); // Para la página de producto
add_filter( 'woocommerce_product_add_to_cart_text', 'cambiar_texto_add_to_cart' ); // Para los listados de productos



function cambiar_texto_add_to_cart() {
    return __( 'Añadir al carrito', 'woocommerce' );
}
 
add_filter('gettext', function ($translated_text, $text, $domain) {
    if ($text === 'Filters') { // Cambia 'Filters' por el texto exacto en inglés
        return 'Filtros'; // Traducción en español
    }
    return $translated_text;
}, 10, 3);

 
add_filter('gettext', function ($translated_text, $text, $domain) {
    if ($text === 'Reset all') { // Cambia 'Filters' por el texto exacto en inglés
        return 'Resetear'; // Traducción en español
    }
    return $translated_text;
}, 10, 3);

 
add_filter('gettext', function ($translated_text, $text, $domain) {
    if ($text === 'search: ') { // Cambia 'Filters' por el texto exacto en inglés
        return 'Busqueda: '; // Traducción en español
    }
    return $translated_text;
}, 10, 3);

add_filter('gettext', function ($translated_text, $text, $domain) {
    if ($text === 'Clear search') { // Cambia 'Filters' por el texto exacto en inglés
        return 'Borrar busqueda'; // Traducción en español
    }
    return $translated_text;
}, 10, 3);

add_filter('gettext', function ($translated_text, $text, $domain) {
    if ($text === 'Remove') { // Cambia 'Filters' por el texto exacto en inglés
        return 'Borrar'; // Traducción en español
    }
    return $translated_text;
}, 10, 3);


function custom_admin_menu_style() {
    echo '<style>
        /* Ajusta la altura del botón en el menú de personalización del admin */
        .accordion-section-title button.accordion-trigger {
            height: auto !important; /* Fuerza la altura en 0 */
            overflow: hidden !important; /* Asegura que el contenido oculto no se muestre */
        }
    </style>';
}


add_filter('wp_nav_menu_objects', function ($items, $args) {
    foreach ($items as $key => $item) {
        // Verifica si el elemento tiene las clases 'mis_ordenes' o 'detalle_cuenta'
        if (array_intersect(['mis_ordenes', 'detalle_cuenta'], $item->classes)) {
            // Si el usuario NO está logueado, elimina este elemento
            if (!is_user_logged_in()) {
                unset($items[$key]);
            }
        }
    }
    return $items;
}, 10, 2);

add_filter('wp_nav_menu_objects', function ($items, $args) {
    foreach ($items as $key => $item) {
        // Verifica si el elemento tiene la clase 'login'
        if (in_array('login', $item->classes)) {
            // Si el usuario está logueado, elimina este elemento
            if (is_user_logged_in()) {
                unset($items[$key]);
            }
        }
    }
    return $items;
}, 10, 2);


function enqueue_custom_theme_style() {
    wp_enqueue_style('theme-style', get_stylesheet_uri(), array(), time());
}
add_action('wp_enqueue_scripts', 'enqueue_custom_theme_style');


add_action('admin_head', 'custom_admin_menu_style'); // Aplica el estilo en el área de administración
add_action('customize_controls_print_styles', 'custom_admin_menu_style'); // Aplica el estilo en el personalizador


function cambiar_texto_continue_shopping_on_hover() {
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $(".ast-site-header-cart-li").hover(function() {
                $(".ast-continue-shopping").text("Seguir comprando")
            });
        });
    </script>
    <?php
}
add_action('wp_footer', 'cambiar_texto_continue_shopping_on_hover');


 

function procesar_formulario_contacto() {
    // Validar campos
    $nombre = sanitize_text_field($_POST['nombre']);
    $apellido = sanitize_text_field($_POST['apellido']);
    $telefono = sanitize_text_field($_POST['telefono']);
    $correo = sanitize_email($_POST['correo']);
    $mensaje = sanitize_textarea_field($_POST['mensaje']);

    if (!$nombre || !$correo || !$mensaje) {
        wp_send_json_error(['message' => 'Todos los campos son obligatorios.']);
    }

    // Enviar correo
    $to = get_option('admin_email');
    $subject = "Nuevo mensaje de contacto de $nombre $apellido";
    $body = "Nombre: $nombre $apellido\nTeléfono: $telefono\nCorreo: $correo\n\nMensaje:\n$mensaje";
    $headers = array('Content-Type: text/plain; charset=UTF-8');

    if (wp_mail($to, $subject, $body, $headers)) {
        wp_send_json_success(['message' => 'Mensaje enviado con éxito.']);
    } else {
        wp_send_json_error(['message' => 'No se pudo enviar el mensaje. Inténtalo más tarde.']);
    }
}



function mi_funcion_enqueue_scripts() {
    wp_enqueue_script('jquery');
    wp_enqueue_script('mi-ajax-script', get_template_directory_uri() . '/js/mi-ajax-script.js', array('jquery'), null, true);
    
    // Localizar el script y pasar el ajaxurl a JS
    wp_localize_script('mi-ajax-script', 'mi_ajax_obj', array(
        'ajaxurl' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'mi_funcion_enqueue_scripts');


function cargar_js_contacto() {
    wp_enqueue_script(
        'contacto-script',
        get_template_directory_uri() . '/assets/js/contacto.js', // Ruta correcta del archivo
        array('jquery'), // Dependencias
        null, // Versión
        true  // Cargar en el footer
    );

    // Pasar la variable `ajaxurl` a JavaScript
    wp_localize_script('contacto-script', 'ajaxurl', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'cargar_js_contacto');

function enviar_contacto() {
    require_once ABSPATH . 'vendor/autoload.php';

    if (!empty($_POST['nombre']) && !empty($_POST['apellido']) && !empty($_POST['telefono']) && !empty($_POST['email']) && !empty($_POST['mensaje'])) {
        // Procesar los datos enviados.
        $nombre = sanitize_text_field($_POST['nombre']);
        $apellido = sanitize_text_field($_POST['apellido']);
        $telefono = sanitize_text_field($_POST['telefono']);
        $email = sanitize_email($_POST['email']);
        $mensaje = sanitize_textarea_field($_POST['mensaje']);

        // Configurar Twig
        $template_dir = get_template_directory() . '/templates'; // Carpeta que contiene las plantillas.
        $loader = new \Twig\Loader\FilesystemLoader($template_dir);
        $twig = new \Twig\Environment($loader);

        // Datos para la plantilla
        $data = [
            'nombre' => $nombre,
            'apellido' => $apellido,
            'telefono' => $telefono,
            'email' => $email,
            'mensaje' => $mensaje,
        ];

        try {
            // Renderizar plantilla Twig
            $mensaje_html = $twig->render('correo_contacto.html', $data);

            // Configurar correo
            $asunto = 'Nuevo mensaje de contacto desde el formulario';
            $destinatario = 'ricardo.hernandez@splice.cl';
            $headers = [
                'Content-Type: text/html; charset=UTF-8',
                'From: ' . $nombre . ' <' . $email . '>',
            ];

            // Enviar correo
            $enviado = wp_mail($destinatario, $asunto, $mensaje_html, $headers);

            if ($enviado) {
                wp_send_json_success(['message' => '¡Mensaje enviado correctamente!']);
            } else {
                wp_send_json_error(['message' => 'Hubo un error al enviar el mensaje. Inténtalo más tarde.']);
            }
        } catch (\Twig\Error\LoaderError $e) {
            wp_send_json_error(['message' => 'Error al cargar la plantilla: ' . $e->getMessage()]);
        } catch (\Twig\Error\RuntimeError $e) {
            wp_send_json_error(['message' => 'Error al procesar la plantilla: ' . $e->getMessage()]);
        } catch (\Twig\Error\SyntaxError $e) {
            wp_send_json_error(['message' => 'Error de sintaxis en la plantilla: ' . $e->getMessage()]);
        }
    } else {
        wp_send_json_error(['message' => 'Faltan campos por llenar.']);
    }

    wp_die(); // Finaliza correctamente la ejecución de la función AJAX.
}


add_action('wp_ajax_enviar_contacto', 'enviar_contacto');  // Para usuarios registrados
add_action('wp_ajax_nopriv_enviar_contacto', 'enviar_contacto');  // Para usuarios no registrados

 

// Función unificada para envío de correos
function enviar_correo_pedido($order_id, $old_status = null, $new_status = null) {
    require_once ABSPATH . 'vendor/autoload.php';

    // IMPORTANTE: Si hay cambio de estado y es a pendiente, no enviamos correo
    // ya que WooCommerce llamará esta función dos veces:
    // 1. Para el nuevo pedido (old_status y new_status son null)
    // 2. Para el cambio a pendiente (old_status es null o 'new', new_status es 'pending')
    if ($new_status === 'pending') {
        return;
    }

    // Obtener información del pedido
    $order = wc_get_order($order_id);
    $to = 'ricardo.hernandez@splice.cl'; // Email fijo para pruebas
    
    // Determinar si es nuevo pedido o cambio de estado
    $es_nuevo_pedido = ($old_status === null && $new_status === null);
    
    // Si no es nuevo pedido y no hay cambio de estado válido, salimos
    if (!$es_nuevo_pedido && $new_status === null) {
        return;
    }
    
    // Configurar asunto según el caso
    $subject = $es_nuevo_pedido ? 
        'Nuevo pedido #' . $order_id : 
        'Actualización del pedido #' . $order_id;
    
    // Preparar productos
    $productos = array();
    foreach ($order->get_items() as $item) {
        $precio_unitario = $item->get_total() / $item->get_quantity();
        $productos[] = array(
            'nombre' => $item->get_name(),
            'cantidad' => $item->get_quantity(),
            'precio' => formatear_precio_clp($precio_unitario),
            'subtotal' => formatear_precio_clp($item->get_total())
        );
    }
    
    // Datos base comunes
    $data = array(
        'titulo' => 'Detalles de tu Pedido #' . $order_id,
        'numero_pedido' => $order_id,
        'fecha' => $order->get_date_created()->date('d/m/Y H:i'),
        'cliente' => array(
            'nombre' => $order->get_billing_first_name(),
            'apellido' => $order->get_billing_last_name(),
            'telefono' => $order->get_billing_phone(),
            'email' => $order->get_billing_email(),
            'direccion' => $order->get_formatted_billing_address()
        ),
        'productos' => $productos,
        'total' => formatear_precio_clp($order->get_total()),
        'metodo_pago' => $order->get_payment_method_title()
    );
    
    
    // Configurar mensaje según si es nuevo pedido o cambio de estado
    if ($es_nuevo_pedido) {
        $data['titulo'] = "¡Gracias por tu pedido #$order_id!";
        $data['msge'] = "Hemos recibido tu pedido correctamente y te mantendremos informado sobre su estado.";
    } else {
        // Traducir estados a español
        $estados = array(
            'pending' => 'pendiente',
            'processing' => 'procesando',
            'on-hold' => 'en espera',
            'completed' => 'completado',
            'cancelled' => 'cancelado',
            'refunded' => 'reembolsado',
            'failed' => 'fallido'
        );
        
        $nuevo_estado = isset($estados[$new_status]) ? $estados[$new_status] : $new_status;
        $data['titulo'] = "Tu pedido #$order_id ha sido actualizado al estado: $nuevo_estado";
        
        // Mensajes específicos según el estado
        switch($new_status) {
            case 'completed':
                $data['msge'] = "¡Tu pedido ha sido completado con éxito! Gracias por tu compra.";
                break;
            case 'processing':
                $data['msge'] = "Estamos procesando tu pedido. Te notificaremos cuando esté listo.";
                break;
            case 'on-hold':
                $data['msge'] = "Tu pedido está en espera. Nos pondremos en contacto contigo pronto.";
                break;
            default:
                $data['msge'] = "Tu pedido ha sido actualizado. Te mantendremos informado sobre cualquier cambio.";
        }
    }

    // Configurar Twig y renderizar
    $template_dir = get_template_directory() . '/templates';
    $loader = new \Twig\Loader\FilesystemLoader($template_dir);
    $twig = new \Twig\Environment($loader);
    
    try {
        $mensaje_html = $twig->render('correo_creacion_pedido.html', $data);
        
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: Tu Tienda <ventas@tutienda.com>'
        );
        
        // Enviar correo
        $enviado = wp_mail($to, $subject, $mensaje_html, $headers);
        
        // Log del resultado
        error_log($enviado ? 
            "Correo enviado exitosamente para pedido #$order_id" : 
            "Error al enviar correo para pedido #$order_id"
        );
        
    } catch (\Exception $e) {
        error_log("Error al generar correo para pedido #$order_id: " . $e->getMessage());
    }
}

add_action('woocommerce_new_order', 'enviar_correo_pedido');
add_action('woocommerce_order_status_changed', function($order_id, $old_status, $new_status) {
    enviar_correo_pedido($order_id, $old_status, $new_status);
}, 10, 3);
 
function formatear_precio_clp($precio) {
    return '$' . number_format($precio, 0, ',', '.');
}

function mostrar_breadcrumbs_contacto() {
    if ( is_page( 'contacto' ) ) { // Verifica si estamos en la página de contacto usando el slug
        ob_start(); // Inicia el buffer de salida
        if ( function_exists( 'woocommerce_breadcrumb' ) ) {
            woocommerce_breadcrumb(); // Muestra el breadcrumb de WooCommerce
        }
        return ob_get_clean(); // Devuelve el breadcrumb generado
    }
}
add_shortcode( 'breadcrumbs_contacto', 'mostrar_breadcrumbs_contacto' );

function ocultar_breadcrumb_condicional() {
    if (is_shop()) { // || is_product() || is_product_category()
        // Si es la tienda, un producto o una categoría de producto, no mostrar el breadcrumb
        remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
    }
}
add_action('template_redirect', 'ocultar_breadcrumb_condicional');



function agregar_sweetalert2() {
    // SweetAlert2 CSS
    wp_enqueue_style('sweetalert2-css', 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css', [], null);

    // SweetAlert2 JS
    wp_enqueue_script('sweetalert2-js', 'https://cdn.jsdelivr.net/npm/sweetalert2@11', [], null, true);
}
add_action('wp_enqueue_scripts', 'agregar_sweetalert2');