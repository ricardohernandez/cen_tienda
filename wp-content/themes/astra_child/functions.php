<?php

add_action('init', function () {
    $current_url = $_SERVER['REQUEST_URI'];
    
    // Redirige si acceden al wp-login
    if (strpos($current_url, 'wp-login.php') !== false && !is_user_logged_in()) {
        wp_redirect(home_url('/mi-cuenta/'));
        exit;
    }
});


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

add_filter('gettext', function ($translated_text, $text, $domain) {
    if ($text == 'Filtered') { // Cambia 'Filters' por el texto exacto en inglés
        return 'Filtrados'; // Traducción en español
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

//TIENDA

add_action('pre_get_posts', 'filtrar_productos_publicados_en_tienda');

function filtrar_productos_publicados_en_tienda($query) {
    if (is_shop() || is_product_category() || is_product_tag()) { // Verifica que sea la página de la tienda o categorías
        if ($query->is_main_query()) {
            $query->set('post_status', 'publish');
        }
    }
}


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

 
    function cargar_js_contacto() {
        wp_enqueue_script(
            'contacto-script',
            get_stylesheet_directory_uri() . '/assets/js/contacto.js', // Ruta correcta del archivo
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
            $template_dir = get_stylesheet_directory() . '/templates'; // Carpeta que contiene las plantillas en el tema hijo.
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
    });  */

    /* add_filter('woocommerce_package_rates', 'custom_adjust_shipping_methods', 10, 2);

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
    } */


    // Añadir la barra de progreso como fragmento del carrito
    add_filter('woocommerce_add_to_cart_fragments', 'actualizar_envio_gratis_barra');

    function actualizar_envio_gratis_barra($fragments) {
        // Obtén la configuración del envío gratuito
        $shipping_settings = get_option('woocommerce_flexible_shipping_single_8_settings');
        $rules = json_decode($shipping_settings['method_rules'], true);
        $free_shipping_threshold = $shipping_settings['method_free_shipping'];

        // Obtén el total del carrito sin incluir envío
        $cart_total_without_shipping = WC()->cart->get_cart_contents_total();

        // Calcula el porcentaje hacia el umbral de envío gratuito
        $max = $rules[0]['conditions'][0]['max']; // Máximo de la regla
        $percentage = ($cart_total_without_shipping / $max) * 100;

        // Limita el porcentaje al 100%
        $percentage = ($percentage > 100) ? 100 : $percentage;

        // Calcula cuánto falta para el envío gratuito
        $amount_remaining = $max - $cart_total_without_shipping;

        // Define el mensaje de progreso
        $message = ($percentage == 100) 
            ? 'Aprovecha tu envío gratis agregando más productos.' 
            : 'Añade ' . wc_price($amount_remaining) . ' más para obtener envío gratuito.';

        // Generar el contenido de la barra
        ob_start();
        ?>
        <div class="envio-gratis-barra">
            <div class="barra-progreso">
                <div class="progreso" style="width: <?php echo $percentage; ?>%; background-color: <?php echo ($percentage == 100) ? '#4CAF50' : '#6E30E8'; ?>;"></div>
            </div>
            <p class="mensaje-envio"><?php echo $message; ?></p>
        </div>
        <?php
        $fragments['.envio-gratis-barra'] = ob_get_clean();

        return $fragments;
    }



    add_filter( 'woocommerce_package_rates', 'check_free_shipping_trigger', 10, 2 );

    function check_free_shipping_trigger( $rates, $package ) {
        foreach ( $rates as $rate_id => $rate ) {
            // Reemplaza 'free_shipping' con el ID o el nombre del método de envío gratuito configurado
            if ( strpos( $rate_id, 'table_rate' ) !== false && $rate->method_id === 'table_rate' ) {
                // Inspecciona las propiedades de $rate para verificar detalles
                $cost = $rate->cost; // Costo actual de este método
                $label = $rate->label; // Etiqueta del método de envío
                $id = $rate->id; // ID del método de envío

                // Si encuentras el método de envío gratuito
                if ( $label === 'Envío gratuito' || $cost == 0 ) {
                    // Aquí puedes guardar o usar el valor activador
                    error_log( "Envío gratuito activado por regla de Table Rate Shipping." );
                }
            }
        }

        return $rates;
    }

    add_action( 'woocommerce_cart_calculate_fees', 'check_free_shipping_threshold' );

    function check_free_shipping_threshold() {
        $cart_subtotal = WC()->cart->get_subtotal();
        $shipping_total = WC()->cart->get_shipping_total();
        
        // Umbral configurado para envío gratuito en el plugin
        $free_shipping_threshold = 40000; // Cambia este valor al que configuraste en el plugin
        error_log($free_shipping_threshold." | ".$cart_subtotal." | ".$shipping_total); 
    }
    
    add_action('woocommerce_after_cart', 'mostrar_productos_similares_carrito');

    function mostrar_productos_similares_carrito() {
        // Obtén los productos en el carrito
        $cart_items = WC()->cart->get_cart();
        $product_ids = array();
    
        foreach ($cart_items as $item) {
            $product_ids[] = $item['product_id'];
        }
    
        if (!empty($product_ids)) {
            // Obtén las categorías de los productos en el carrito
            $categories = array();
            foreach ($product_ids as $product_id) {
                $terms = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'ids'));
                if (!is_wp_error($terms) && !empty($terms)) {
                    $categories = array_merge($categories, $terms);
                }
            }
    
            // Asegúrate de que no haya categorías duplicadas
            $categories = array_unique($categories);
    
            // Configura los argumentos de la consulta
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => 4, // Cambia este valor si quieres mostrar más productos
                'post_status' => 'publish', // Solo productos publicados
                'post__not_in' => $product_ids, // Excluye los productos ya en el carrito
                'tax_query' => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field' => 'term_id',
                        'terms' => $categories,
                    ),
                ),
            );
    
            // Realiza la consulta
            $related_products = new WP_Query($args);
    
            // Muestra los productos relacionados
            if ($related_products->have_posts()) {
                echo '<div class="productos-similares-wrapper">';
                echo '<h2 class="productos-similares-titulo">' . __('Productos similares', 'woocommerce') . '</h2>';
                echo '<ul class="productos-similares products">';
    
                while ($related_products->have_posts()) {
                    $related_products->the_post();
                    wc_get_template_part('content', 'product');
                }
    
                echo '</ul>';
                echo '</div>';
            }
    
            wp_reset_postdata();
        }
    }
    
        

    add_action('wp_enqueue_scripts', 'custom_shipping_method_script');

    /*  remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 ); */


    function custom_shipping_method_script() {
        wp_enqueue_script(
            'custom-shipping-method',
            get_stylesheet_directory_uri() . '/assets/js/custom-shipping-method.js', // Ruta correcta del archivo en el tema hijo
            array('jquery'), // Dependencias
            null, // Versión
            true  // Cargar en el footer
        );
        

        // Pasar la variable `ajaxurl` a JavaScript
        wp_localize_script('custom-shipping-method', 'ajaxurl', array(
            'ajax_url' => admin_url('admin-ajax.php')
        ));
    }

    add_action('wp_enqueue_scripts', 'custom_shipping_method_script');

    add_action('woocommerce_after_shipping_rate', 'add_store_address_after_pickup_radio_button', 10, 2);

    function add_store_address_after_pickup_radio_button($method, $index) {
        // Comprobar si el método de envío es "Retiro en Tienda"
        if ('pickup_location:0' === $method->id) {
            // Obtener la dirección de la tienda desde las configuraciones de WooCommerce
            $store_address = get_option('woocommerce_store_address');
            $store_city = get_option('woocommerce_store_city');
            $store_postcode = get_option('woocommerce_store_postcode');
            $store_country = WC()->countries->countries[get_option('woocommerce_default_country')];

            // Combinar la dirección completa
            $full_store_address = "{$store_address}, {$store_city}, {$store_postcode}, {$store_country}";

            // Mostrar el texto con la dirección justo después del radio button
            echo '<div class="woocommerce-store-address">';
            echo '<p> ' . esc_html($full_store_address) . '</p>';
            echo '</div>';
        }
    }

//CHECKOUT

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
        
        $billing_address = $order->get_billing_address_1() . ' ' . $order->get_billing_address_2() . ', ' .
                   $order->get_billing_city() . ', ' .
                   $order->get_billing_state() . ', ' .
                   $order->get_billing_postcode() . ', ' .
                   $order->get_billing_country();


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
                'direccion' =>$billing_address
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
        /* $template_dir = get_template_directory() . '/templates'; */
        $template_dir = get_stylesheet_directory() . '/templates'; 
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
    


    
//LOGIN Y REGISTRO 
    // Mostrar los campos de nombre, apellido, teléfono, correo y contraseña en el formulario de registro
    /* function custom_woocommerce_registration_fields() {
        ?>
        <p class="form-row form-row-wide">
            <label for="reg_first_name"><?php _e( 'Nombre', 'woocommerce' ); ?> <span class="required">*</span></label>
            <input type="text" class="woocommerce-Input input-text" name="first_name" id="reg_first_name" value="<?php if ( ! empty( $_POST['first_name'] ) ) echo esc_attr( wp_unslash( $_POST['first_name'] ) ); ?>" />
        </p>
        <p class="form-row form-row-wide">
            <label for="reg_last_name"><?php _e( 'Apellido', 'woocommerce' ); ?> <span class="required">*</span></label>
            <input type="text" class="woocommerce-Input input-text" name="last_name" id="reg_last_name" value="<?php if ( ! empty( $_POST['last_name'] ) ) echo esc_attr( wp_unslash( $_POST['last_name'] ) ); ?>" />
        </p>
    
        <p class="form-row form-row-wide">
            <label for="reg_phone"><?php _e( 'Teléfono', 'woocommerce' ); ?> <span class="required">*</span></label>
            <input type="tel" class="woocommerce-Input input-text" name="phone" id="reg_phone" value="<?php if ( ! empty( $_POST['phone'] ) ) echo esc_attr( wp_unslash( $_POST['phone'] ) ); ?>" />
        </p>
        <p class="form-row form-row-wide">
            <label for="reg_password"><?php _e( 'Contraseña', 'woocommerce' ); ?> <span class="required">*</span></label>
            <input type="password" class="woocommerce-Input input-text" name="password" id="reg_password" value="" />
            <small><?php _e( 'La contraseña debe tener al menos 8 caracteres, incluir una letra y un número.', 'woocommerce' ); ?></small>
        </p>
        <p class="form-row form-row-wide">
            <label for="reg_password2"><?php _e( 'Repetir Contraseña', 'woocommerce' ); ?> <span class="required">*</span></label>
            <input type="password" class="woocommerce-Input input-text" name="password2" id="reg_password2" value="" />
            <small><?php _e( 'Por favor, repita la contraseña para confirmar.', 'woocommerce' ); ?></small>
        </p>
        <?php
    } 

    add_action( 'woocommerce_register_form_start', 'custom_woocommerce_registration_fields' );*/

    // Validar los campos de registro incluyendo la contraseña y la repetición de la contraseña
    function custom_woocommerce_registration_errors( $errors, $username, $email ) {
        // Validación de la contraseña (basada en las reglas predeterminadas de WooCommerce)
        if ( isset( $_POST['password'] ) && ! empty( $_POST['password'] ) ) {
            $password = $_POST['password'];
            
            // Validación de longitud mínima
            if ( strlen( $password ) < 8 ) {
                $errors->add( 'password_error', __( 'La contraseña debe tener al menos 8 caracteres.', 'woocommerce' ) );
            }

            // Validación de al menos un número
            if ( ! preg_match( '/[0-9]/', $password ) ) {
                $errors->add( 'password_number', __( 'La contraseña debe contener al menos un número.', 'woocommerce' ) );
            }

            // Validación de al menos una letra
            if ( ! preg_match( '/[a-zA-Z]/', $password ) ) {
                $errors->add( 'password_letter', __( 'La contraseña debe contener al menos una letra.', 'woocommerce' ) );
            }

            // Validación de que la contraseña y la repetición coincidan
            if ( $_POST['password'] !== $_POST['password2'] ) {
                $errors->add( 'password_mismatch', __( 'Las contraseñas no coinciden.', 'woocommerce' ) );
            }
        } else {
            $errors->add( 'password_empty', __( 'Por favor, ingrese una contraseña.', 'woocommerce' ) );
        }

        // Validación del campo "Repetir contraseña"
        if ( isset( $_POST['password2'] ) && empty( $_POST['password2'] ) ) {
            $errors->add( 'password2_empty', __( 'Por favor, repita la contraseña.', 'woocommerce' ) );
        }

        return $errors;
    }

    add_filter( 'woocommerce_registration_errors', 'custom_woocommerce_registration_errors', 10, 3 );

    // Guardar los campos personalizados (nombre, apellido, teléfono)
    function custom_woocommerce_save_registration_fields( $customer_id ) {
        if ( isset( $_POST['first_name'] ) ) {
            update_user_meta( $customer_id, 'first_name', sanitize_text_field( $_POST['first_name'] ) );
        }
        if ( isset( $_POST['last_name'] ) ) {
            update_user_meta( $customer_id, 'last_name', sanitize_text_field( $_POST['last_name'] ) );
        }
        if ( isset( $_POST['phone'] ) ) {
            update_user_meta( $customer_id, 'phone', sanitize_text_field( $_POST['phone'] ) );
        }
    }

    add_action( 'woocommerce_created_customer', 'custom_woocommerce_save_registration_fields' );



    // Redirigir después de un registro exitoso en WooCommerce
    add_action('woocommerce_registration_redirect', 'redirect_after_registration');

    function redirect_after_registration($redirect) {
        // Cambia la redirección a la página de Mi Cuenta
        return wc_get_page_permalink('myaccount');
    }



    function restringir_acceso_registrar() {
        // Verifica si el usuario está logueado y si la página es "registrar"
        if (is_user_logged_in() && is_page('registrar')) {
            wp_redirect(home_url()); // Redirige al inicio o a cualquier otra página
            exit;
        }
    }
    add_action('template_redirect', 'restringir_acceso_registrar');

        
    add_action('wp_footer', 'custom_footer_content');
    function custom_footer_content() {
        ?>
    <footer class="custom-footer">
        <!-- <div class="footer-container">
            <div class="footer-column">
                <h3>Ayuda</h3>
                <ul>
                    <li><a href="#">Centro de ayuda</a></li>
                    <li><a href="#">Seguimiento de mi compra</a></li>
                    <li><a href="#">Formulario de contacto</a></li>
                    <li><a href="#">Bases de concursos</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Nosotros</h3>
                <ul>
                    <li><a href="#">Quiénes somos</a></li>
                    <li><a href="#">Ventas corporativas</a></li>
                    <li><a href="#">SP Labs</a></li>
                    <li><a href="#">Términos y Condiciones</a></li>
                    <li><a href="#">Políticas de privacidad</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Comunidad SP</h3>
                <ul>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">SP Labs</a></li>
                    <li><a href="#">Twitch</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-payment">
            <h4>Medios de pago</h4>
            <div class="payment-logos">
                <img src="path-to-webpay-logo" alt="Webpay">
                <img src="path-to-mercadopago-logo" alt="Mercado Pago">
                <img src="path-to-santander-logo" alt="Santander">
                <img src="path-to-bancoestado-logo" alt="BancoEstado">
                <img src="path-to-transferencia-logo" alt="Transferencia Bancaria">
            </div>
        </div> -->
        <div class="footer-copyright">
            © 2025 Tu Empresa. Todos los derechos reservados.
        </div>
        </footer>

        <?php
    }
