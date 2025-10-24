<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
// NOTA: Esta es una configuración de ejemplo para demostración
// En producción, usar credenciales reales y seguras

define( 'DB_NAME', 'wordpress_demo' );
define( 'DB_USER', 'demo_user' );
define( 'DB_PASSWORD', 'demo_password' );
define( 'DB_HOST', 'localhost' );
define( 'WP_HOME', 'http://localhost/wordpress' );
define( 'WP_SITEURL', 'http://localhost/wordpress' );


define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 * NOTA: Estas son claves de ejemplo. En producción, generar nuevas claves únicas
 * usando https://api.wordpress.org/secret-key/1.1/salt/
 */
define( 'AUTH_KEY',         'demo-auth-key-replace-in-production' );
define( 'SECURE_AUTH_KEY',  'demo-secure-auth-key-replace-in-production' );
define( 'LOGGED_IN_KEY',    'demo-logged-in-key-replace-in-production' );
define( 'NONCE_KEY',        'demo-nonce-key-replace-in-production' );
define( 'AUTH_SALT',        'demo-auth-salt-replace-in-production' );
define( 'SECURE_AUTH_SALT', 'demo-secure-auth-salt-replace-in-production' );
define( 'LOGGED_IN_SALT',   'demo-logged-in-salt-replace-in-production' );
define( 'NONCE_SALT',       'demo-nonce-salt-replace-in-production' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define('WP_DEBUG', true); // Activa la depuración
define('WP_DEBUG_LOG', true); // Activa el registro de depuración en debug.log
define('WP_DEBUG_DISPLAY', false); // Opcional: evita que los errores se muestren en pantalla


/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
