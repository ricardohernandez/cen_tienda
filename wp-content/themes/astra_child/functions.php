<?php


function astra_child_enqueue_styles() {
    wp_enqueue_style('astra-parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('astra-child-style', get_stylesheet_directory_uri() . '/style.css', array('astra-parent-style'), wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts', 'astra_child_enqueue_styles');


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


//CONTACTO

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


    function cargar_js_carrito() {
        wp_enqueue_script(
            'carrito-script',
            get_template_directory_uri() . '/assets/js/carrito.js', // Ruta correcta del archivo
            array('jquery'), // Dependencias
            null, // Versión
            true  // Cargar en el footer
        );

        // Pasar la variable `ajaxurl` a JavaScript
        wp_localize_script('carrito-script', 'ajaxurl', array(
            'ajax_url' => admin_url('admin-ajax.php')
        ));
    }
    add_action('wp_enqueue_scripts', 'cargar_js_carrito');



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


  
//CARRITO
/* add_action('woocommerce_before_cart', function() {
    foreach (WC()->cart->get_cart() as $cart_item) {
        $product = wc_get_product($cart_item['product_id']);
        $shipping_class_id = $product->get_shipping_class_id();
        echo 'Clase de envío: ' . $shipping_class_id . '<br>';
    }
});
add_filter('woocommerce_package_rates', 'custom_adjust_shipping_methods', 10, 2); */

add_filter('woocommerce_package_rates', 'custom_adjust_shipping_methods', 10, 2);

 
function custom_adjust_shipping_methods($rates, $package) {
    $all_products_free_shipping = true;
    $free_shipping_slug = 'despacho-gratis';
    $flat_rate_method = 'flat_rate';  // Método de envío "Precio Fijo"

    // Verificar si todos los productos califican para "Envío gratis"
    foreach (WC()->cart->get_cart() as $cart_item) {
        $product = wc_get_product($cart_item['product_id']);
        $shipping_class_slug = $product->get_shipping_class();

        // Si algún producto no tiene la clase "despacho-gratis", no se aplica "Envío gratis"
        if ($shipping_class_slug !== $free_shipping_slug) {
            $all_products_free_shipping = false;
            break;
        }
    }

    // Si todos los productos son "despacho-gratis", eliminar "Precio Fijo" y mostrar "Envío Gratis"
    if ($all_products_free_shipping) {
        foreach ($rates as $rate_id => $rate) {
            // Eliminar todos los métodos que no sean "Envío gratis"
            if ($rate->method_id !== 'free_shipping') {
                unset($rates[$rate_id]);
            } else {
                // Seleccionar "Envío Gratis" por defecto
                $rates[$rate_id]->cost = 0; // Asegura que el costo sea 0
            }
        }
    } else {
        // Si hay productos que no son "despacho-gratis", eliminar "Envío gratis" y dejar los demás métodos
        foreach ($rates as $rate_id => $rate) {
            if ($rate->method_id === 'free_shipping') {
                unset($rates[$rate_id]);
            }
        }
    }

    return $rates;
}



// Función para obtener el costo de envío según la clase de envío
function get_shipping_cost_for_class($class_id) {
    if (!$class_id) {
        return null; // Sin clase de envío asignada
    }

    // Obtener zonas de envío y métodos disponibles
    $zones = WC_Shipping_Zones::get_zones();

    foreach ($zones as $zone) {
        foreach ($zone['shipping_methods'] as $method) {
            // Verificar si el método tiene configuraciones de costos por clase
            if ($method->supports('shipping-zones') && isset($method->instance_id)) {
                $class_costs = $method->get_option('class_cost_' . $class_id); // Obtener el costo de la clase
                if ($class_costs) {
                    // Extraer el valor numérico del costo (eliminar etiquetas como "[qty]")
                    return wc_format_decimal(preg_replace('/\D/', '', $class_costs));
                }
            }
        }
    }

    return null; // No se encontró un costo definido
}

/* add_action('template_redirect', function() {
    // Solo ejecutar si estamos en la página del carrito
    if (is_cart()) {
        // Forzar la recalculación de las tarifas de envío
        WC()->cart->calculate_shipping();
    }
});


add_action('woocommerce_cart_calculate_fees', function($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return; // Evitar que se ejecute en el admin

    // Definir el costo de envío
    $default_shipping_cost = 0;
    $shipping_total = 0;
    $counted_products = array(); // Array para trackear productos ya contados

    // Obtener el costo de envío por defecto
    $shipping_zones = WC_Shipping_Zones::get_zones();
    foreach ($shipping_zones as $zone) {
        $shipping_methods = $zone['shipping_methods'];
        foreach ($shipping_methods as $method) {
            if ($method->id === 'flat_rate' && $method->is_enabled()) {
                $default_shipping_cost = floatval($method->get_option('cost'));
                break 2;
            }
        }
    }

    // Si no se encontró en las zonas, buscar en la zona 0 (resto del mundo)
    if (!$default_shipping_cost) {
        $zone_0 = new WC_Shipping_Zone(0);
        $shipping_methods = $zone_0->get_shipping_methods();
        foreach ($shipping_methods as $method) {
            if ($method->id === 'flat_rate' && $method->is_enabled()) {
                $default_shipping_cost = floatval($method->get_option('cost'));
                break;
            }
        }
    }

    // Calcular el total de envío solo para los productos que no tengan "despacho-gratis"
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $_product = $cart_item['data'];
        $product_id = $_product->get_id();

        // Verificar si el producto ya fue contado
        if (!in_array($product_id, $counted_products)) {
            // Obtener la clase de envío por ID
            $shipping_class_id = $_product->get_shipping_class_id();

            // Verificar si la clase de envío no está asignada
            if ($shipping_class_id) {
                // Si el producto tiene clase de envío, obtener el objeto de la clase
                $shipping_class = get_term($shipping_class_id, 'product_shipping_class');
                // Verificar si el slug de la clase es "despacho-gratis"
                if ($shipping_class && $shipping_class->slug !== 'despacho-gratis') {
                    $shipping_total += $default_shipping_cost; // Establecer el costo de envío para productos que no tienen clase 'despacho-gratis'
                }
            } else {
                // Si no tiene clase de envío, asumir costo de envío estándar
                $shipping_total += $default_shipping_cost;
            }

            // Marcar este producto como contado
            $counted_products[] = $product_id;
        }
    }

    // Guardar el valor de shipping_total en la sesión
    WC()->session->set('calculated_shipping_total', $shipping_total);

    
}, 10, 1);


add_filter('woocommerce_package_rates', function($rates) {
    // Obtener el valor calculado de shipping_total desde la sesión
    $shipping_total = WC()->session->get('calculated_shipping_total', 0);
    error_log("total".$shipping_total);

    // Verificar si se obtuvo un valor válido para el costo de envío calculado
    if ($shipping_total > 0) {
        // Eliminar la tarifa "flat_rate" original
        if (isset($rates['flat_rate'])) {
            unset($rates['flat_rate']);
        }

        // Crear una nueva tarifa "flat_rate" con el valor calculado
        $rates['flat_rate'] = new WC_Shipping_Rate('flat_rate', 'Valor de Envío', $shipping_total, array(), 'flat_rate');
    }else{
        $rates['flat_rate'] = new WC_Shipping_Rate('flat_rate', 'Envío gratuito', 0, array(), 'free_shipping');
    }

    return $rates;
}, 10, 2);


add_filter('woocommerce_shipping_methods', 'remove_free_shipping_option', 10, 1);

function remove_free_shipping_option($methods) {
    if (isset($methods['free_shipping'])) {
        unset($methods['free_shipping']); 
     }

    return $methods;
} 
 */


/* error_log('Product ID: ' . $product_id . ' | Shipping Class Slug: ' . $shipping_class_slug); */

/* $chosen_shipping_methods = WC()->session->get('chosen_shipping_methods');
if (is_array($chosen_shipping_methods) && in_array('local_pickup', $chosen_shipping_methods)) {
    // Restar el costo de envío si se selecciona "retiro"
    $cart->add_fee('Costo de envío', 0, true, '');
} else {
    // De lo contrario, agregar el costo de envío calculado
    $cart->add_fee('Costo de envío', $shipping_total, true, '');
} */




/* add_filter('woocommerce_package_rates', function($rates) {
    // Obtener el método de envío seleccionado
    $chosen_shipping_methods = WC()->session->get('chosen_shipping_methods');
    
    // Si no se ha seleccionado "Retiro en tienda", eliminamos las tarifas de envío predeterminadas
    if (isset($chosen_shipping_methods[0]) && 'local_pickup' !== $chosen_shipping_methods[0]) {
        foreach ($rates as $rate_id => $rate) {
            if ($rate->method_id === 'flat_rate') {
                // Eliminamos las tarifas predeterminadas
                unset($rates[$rate_id]);
            }
        }
    }
    return $rates;
}, 10, 1); */
// Filtro para eliminar el valor predeterminado de las tarifas de envío
/* 
 */

/* add_filter( 'woocommerce_cart_shipping_method_full_label', function( $label, $method ) {
    // Verificar si el método de envío es 'free_shipping'
    if ( 'free_shipping' === $method->id ) {
        $label = str_replace('Envío gratuito', 'Despacho', $label); // Reemplazar el texto
    }

    return $label;
}, 10, 2 ); */

/* add_filter('woocommerce_shipping_methods', 'remove_free_shipping_option', 10, 1);

function remove_free_shipping_option($methods) {
    if (isset($methods['free_shipping'])) {
        unset($methods['free_shipping']); // Eliminar "Envío gratuito"
    }
    return $methods;
} */

/* add_filter('woocommerce_package_rates', 'add_custom_shipping_option', 10, 2);

function add_custom_shipping_option($rates, $package) {
    // Solo agregar el método "Envío especial" si no existe ya en el carrito
    if (!isset($rates['despacho'])) {
        // Crear una nueva opción ficticia llamada "Envío especial"
        $rates['despacho'] = new WC_Shipping_Rate(
            'despacho', // ID del método
            'Despacho', // Nombre del método de envío
            0, // Costo del método (1000 en este caso)
            array(), // No hay zonas ni clases de envío para este caso
            'flat_rate' // Método de envío usado (esto es solo para que sea agregado correctamente)
        );
    }
    return $rates;
}
 */