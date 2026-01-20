<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'u418379697_Nkpr2' );

/** Database username */
define( 'DB_USER', 'u418379697_zgOq2' );

/** Database password */
define( 'DB_PASSWORD', 'e7:;~KJ;w9' );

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
define( 'AUTH_KEY',          'TY}-FmX7qiPYTBT[2+[BRu t5AyT:1SOq>p+!bTB5E?>=fdBGA=?!x0#)yw7y|2:' );
define( 'SECURE_AUTH_KEY',   'W^&tVk{zCpQ4u|C|_{NC-q3elX$tXU9]La=gLd>yjbJ?*J$<`sp~6Fx8WGi_g2q!' );
define( 'LOGGED_IN_KEY',     'xf$1lxZZ.:%V:u|)KST+RZ/]c@9dU;z-XOI%dq!JvSw<BXSk._s.>duSkpS5g.!G' );
define( 'NONCE_KEY',         'YU{*/[iX;@DgS-TXF.^dxq7c-JZ.>(OR58p0W]ll#-+N[UMyFv<y7q#kM/]ipnV`' );
define( 'AUTH_SALT',         'b?)}-)]yZYR+aCW-|_>7rr%l{WJ?<1XB@47wA5Q6oh{YQk5C~9xh6D8C :N/m/al' );
define( 'SECURE_AUTH_SALT',  'e >?{#o{lYbtqUOM_VNNxk~R=mv7Ax76M`Bp&9Jp)5k^-16F`a9e(ig(hA8~5,D.' );
define( 'LOGGED_IN_SALT',    '~z27=<@wxSqf2G]HWlz.r28TStWf{ZenCV5qnt+p:o5Irg.1OC>AC(zrlM8FX)0N' );
define( 'NONCE_SALT',        'p98/DY&,oh1qMFsnOM?Hln0PfXoWi1gW_c4[ kQg GPS(<1 >?TC:Sbe9V@#,mK]' );
define( 'WP_CACHE_KEY_SALT', ')sQD g7w;IoyH?O}2!f6KP!W{dl]H!7P~K!Dx9`=]8@oT>;K>$P%{R[)BX&l#86p' );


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

define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
