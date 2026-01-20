<?php
define( 'WP_CACHE', true );
define( 'WP_CACHE', false /* Modified by NitroPack */ );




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
define( 'DB_NAME', 'u418379697_cHSxu' );

/** Database username */
define( 'DB_USER', 'u418379697_het3e' );

/** Database password */
define( 'DB_PASSWORD', '2925mESXPf' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'C%mpOb[l8>X!@N`7KSUd`O`h3 KK]Rm=5{!h|Aidb[u!RfueUg>fQm)(1I4QPIJO' );
define( 'SECURE_AUTH_KEY',   '(3Im/jD]Bi&nV/WVp:>yb]<&$JhQKP=g6pbGPCl;~ H[9%L~;QdT$oi.6Z!&5!LT' );
define( 'LOGGED_IN_KEY',     'a*:@j1XcOQmeP<D0u<%a|BUUx28L|Vr`X8ZBO8oLEw#0ceFO9%9XPNJ4Bj~oG7[6' );
define( 'NONCE_KEY',         'ZgPVC ja%kM]^Z`*()xdI%L| DEj2^8X.~Hw|%I`n]!KLh?C9n7j%A*<NPjXWlms' );
define( 'AUTH_SALT',         'l>Rh4%i9IuJkzQl!)#V{`r6nfExHzE~{2`%Tq(:LGvWN~_,~<#X_%vE=SyEGd8oF' );
define( 'SECURE_AUTH_SALT',  '>cf#(t:?b>_]]yW7-/3r6HSh4R/.CDW:)Am$e&g2o.QcVlH-#:b+EXwDfZDE.ObO' );
define( 'LOGGED_IN_SALT',    '2Jn*]r4YeyUFR`;myYJ m^l}B ])JdM%Ms-TzoDWEE%+Xqd$%(owDUy|C~-CYz(Z' );
define( 'NONCE_SALT',        'g8qA%Vh=}WU?+5[k%{Xg+)|+XT&gfu(JT]]BaCBhs{_HF?L4`xt4<E6plZx_jOz ' );
define( 'WP_CACHE_KEY_SALT', 'A4u>I`Bos3fAoyE%5I;J|VsI0&o0[Yfkp1n=f)Yb]7C|R^KaU3} m2M;O2V0~>FL' );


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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */



define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
