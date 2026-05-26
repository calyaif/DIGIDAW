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
/** The name of the database for WordPress */
define( 'DB_NAME', 'db_wp' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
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
define( 'AUTH_KEY',         'wDklcWj?24 +k7}f(8$v[&Jf8Mcml}sMvFbJ1</mH{w^s2mGrM?6eC#umg8fEsPM' );
define( 'SECURE_AUTH_KEY',  'WB_32@u&; va83`/Z|vO47<D!LSEF,19v}/GgW [4)dFFHEnKh KN{WmGLO-x/mY' );
define( 'LOGGED_IN_KEY',    '..0 j|KVBhs%K~]L7+5(vCei[,X>9a= g39f$|A`z5x:B:/|7(yI;d:+O.c j5jP' );
define( 'NONCE_KEY',        '%8(nuVRMld*a|J(/_me@8|@?&[Y|`krBKaYUB5ck.|A=<Krvm;qR5X2+>U<=}YJ}' );
define( 'AUTH_SALT',        'WyR,JXm=@s=T:Y}M|^Y;IjWdvgzr;mkJMA=5=JIZ@n?,_C3VTbVv5{W;xn33`nw:' );
define( 'SECURE_AUTH_SALT', '72|3KLlFuUkV]-X6gh*{0pA-7Z<~4r#e89h-@mpjEds!B(}qyy%XV*#aC2#$>O8I' );
define( 'LOGGED_IN_SALT',   'E[VbKe~_c9%bCD[oCMyz05v2>>I]dL;IOmFn$+~(_Tc3(LFD?zAB v(rj|feo6g,' );
define( 'NONCE_SALT',       '9[3^&id Ko{3uvj0/rjxuL7cGCRp4J8vHE%w/W[,HiZaC5=3l/abJDgAW?<458zt' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
