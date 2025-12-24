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
define( 'DB_NAME', 'wp_blog' );

/** Database username */
define( 'DB_USER', 'wp_blog' );

/** Database password */
define( 'DB_PASSWORD', 'Z3nsCMiJynXxpCGM' );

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
define( 'AUTH_KEY',         'jlZI(2Xb:E@Fq<SM/8p#OmI4va4z)Ree%C94B|tiU6ZoMg er6>$&T24$l;JTY&f' );
define( 'SECURE_AUTH_KEY',  '&dI3>A-![H+3{0OEYlBnYNm3I0fQMFuNhT#Mfc3ca>QR`v:bGJzMQ-(#o.uOvHO?' );
define( 'LOGGED_IN_KEY',    '<.0IDi,(,^YnxrX%W%R,lSqa]G!0NU&>>uU9bh`s HIq#b[q-P534TB7(pULT~&G' );
define( 'NONCE_KEY',        '$df3n*/Xy_kP`&nOPX=rB .1TEvfQR(rA;}<J$F>K{ijf{qo*bqT5^5]OxJa+~G-' );
define( 'AUTH_SALT',        'k a0681U{Qo5ZH{`2BBrlM+0V{aOnCkVsHaXv&CI^grdJ*2rm;KfjJM]EZ[_H,7Z' );
define( 'SECURE_AUTH_SALT', 'Ep;W5]k#B6KN:^@H#Wt<nV5ij,92Lb+8}?A*n&a0<akP&aR%c6$.}el2gLPd(z&/' );
define( 'LOGGED_IN_SALT',   '8=iq>YN6|,6e^F3n_;$`q1>hGLZHa4+?5&y~8o yR5_eNtrginO>Fe#}+l]d)66V' );
define( 'NONCE_SALT',       'x*@YuyoTjp[:|.-Q+[b_[JEljrO3uU,{$&RJ!4AiVYw|~lT|Qq|<{m5[y6DYTs0U' );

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
//define( 'WP_DEBUG', false );
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
