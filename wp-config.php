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
 
// Detectar entorno (local o servidor)
if ( $_SERVER['SERVER_NAME'] === 'localhost' || strpos( $_SERVER['SERVER_NAME'], '.local' ) !== false ) {
    // Configuración para entorno local
	define( 'DB_NAME', 'wordpress' );
	define( 'DB_USER', 'root' );
	define( 'DB_PASSWORD', '' );
	define( 'DB_HOST', 'localhost' );
} else {
    // Configuración para el servidor (producción)
    define( 'DB_NAME', 'ceningen_tienda' );
    define( 'DB_USER', 'ceningen_tienda' );
    define( 'DB_PASSWORD', 'fR{qR5.u8{EX' );
    define( 'DB_HOST', 'localhost' ); 
	define( 'WP_HOME', 'https://tienda.cen-ingenieria.cl' );
	define( 'WP_SITEURL', 'https://tienda.cen-ingenieria.cl' );
}


define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '9ThwV{0HpPx8-mMQ4wL[tmi:E]ft}`C%SY9Xz/LMP~C-,v*Zup(l?+)eh0vW!f9 ' );
define( 'SECURE_AUTH_KEY',  ') [y,DxP[IEy}9Bwk.deYwmKwj4%VA[=0bxf<PQG563M5U4cXcaR_WHL72GZ05ew' );
define( 'LOGGED_IN_KEY',    'plf&s*t)&mD!| Z,95^J-rv8i4NC1`5=},{%GRa6!9t6&=NWWh>2:j5n|ilk)h_?' );
define( 'NONCE_KEY',        '3+1UVg|M;;6h@#2X&i~/n@JyEAY,_wFIR}m8/p:zXJn@#m>9s^Rb{oJ&(VCzoQe!' );
define( 'AUTH_SALT',        '*V5_ i|kmj~@F(?Vf.Rt6Jr~=:0O45,9RE(K>Rmv3:{:J@?rf4:UvcMLzMy]gUC>' );
define( 'SECURE_AUTH_SALT', ',Yy+bea[k$q5W(ApcM:YvM#AWA^kVW54Lvbt~0Uh^3y@ a7:7y%_Tyjb3y491fSW' );
define( 'LOGGED_IN_SALT',   '-<ZoV^VX7#*I2[^aAS-tNmllv0w.WCfu{g@0N])aL^`<510m*n-/({)s{oJM:VMI' );
define( 'NONCE_SALT',       '%2HowMV?n:,R2uFg)Jc^c IK%.[-1[>_sP;~m(1O>qIw?/fbhEs%X6*h_%b2.qI*' );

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
