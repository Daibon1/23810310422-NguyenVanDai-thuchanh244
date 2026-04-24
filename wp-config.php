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
define( 'DB_NAME', 'thuchanh244' );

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
define( 'AUTH_KEY',         'Z4nqQq/Loz|9N-O:B %.ppHJXT^1@ix:rg#Z=7- ;<EYd??M5N/P{SnF{cZ}r7$w' );
define( 'SECURE_AUTH_KEY',  'R.1$$T: n<LZ wQTh#BclQ$75-@.`pZ Tr>*7/HzKlj&4]vPC5|9)auuJ8+-<hE~' );
define( 'LOGGED_IN_KEY',    'f;l(|eHX+!rHn ]MLTWfe.dX`h][yGG|R8zAxNz1nR-Gi(`r^ydwBxj0On}}S b{' );
define( 'NONCE_KEY',        ')(@fgQsnt|~IlNJQ&n>piYG,&tlQNq1n1+{r$.F2.Zn/>E3BjmOT,rRZ3:e;o+F|' );
define( 'AUTH_SALT',        '(]0&~>:R+xSGZM=mA:)}h2ydo_cjA{^z@z-|o,3#vT[x;UT`n.^WA<hdL~nyAl|T' );
define( 'SECURE_AUTH_SALT', '[5%kB0H;b`d_bavls6)qgzDeoy8pd`0C-i8de{,&j|6HugYt^MxfrdEWG}Q-oB+z' );
define( 'LOGGED_IN_SALT',   'UwJCuT9g!=R{(<om6o?5c,jR.,@t-fr=, w7,q[x5$P&~W;w}C!clB!X;Nxl-mS=' );
define( 'NONCE_SALT',       'K(,R`x()<FD_#26_?MO7/ /})nLcWlKrfV!)3G3Loew5mB7pH/uA;q-D`R~tBinT' );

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
