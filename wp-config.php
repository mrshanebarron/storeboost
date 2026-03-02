<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'storeboost' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'ppAxIffTpKlgDDo6_F6fE-1zL=3OK)zV;-@pDtqxQ7!5Gs!U*$6Zf,SUL~aWzm>2' );
define( 'SECURE_AUTH_KEY',   '2b>8+-4{5q&X?9F[zK+GR#zsA|@d{+7YHeci*[$6,iQW}bd>?ZUW:4nZO0onc]ER' );
define( 'LOGGED_IN_KEY',     '[-iIeAc/TlU?{?PHKVp&~{Y}IVl6u/o?K[_0c0oq-5?<Re1t4/tKul=~p@p<ND1#' );
define( 'NONCE_KEY',         'K+[xUd@ur$BQF$zik5-88>@N0rbQpUrc/|DA;Grr6&^Z$&X6Wr7_AliHvCg$b?kV' );
define( 'AUTH_SALT',         '1Oi{?A}xiJk{!MMe/GE(vw/s[TOIVlUw%:vuzKB)EC0r5yk@Zj/-n[5%o d)RSPS' );
define( 'SECURE_AUTH_SALT',  '=VC.0ZW$Nk`p+4K5b>V<8IZU_F.MV^U;C`(lFEvQkNMekRCS.nf`QTJjFA/p&&!B' );
define( 'LOGGED_IN_SALT',    '4A,s5f+u_X3ng^Xs_ZNb{+)]bm=mt&`e{e;0B9G#qGe5u.7YMmTS_&S1@N|DrVY}' );
define( 'NONCE_SALT',        ' )d^A#OW,[JU6ZYFRdIQG-!+[m!BX?gcGiU^pFBmtyl/d+oS2vm>.T)9sNEQ~5EM' );
define( 'WP_CACHE_KEY_SALT', 'I1>f=|T?3{wx}*KWHw^Y)oa<j4F.I5)FooRz~dW5R Ewy/>e~D{A@mF5o=IL-#ig' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
