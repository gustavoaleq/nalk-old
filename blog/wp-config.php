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
define( 'DB_NAME', 'u418379697_v9NZP' );

/** Database username */
define( 'DB_USER', 'u418379697_OEtTw' );

/** Database password */
define( 'DB_PASSWORD', 'eBaHEIJNAx' );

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
define( 'AUTH_KEY',          'EfS$#(y>M#]|kc:jTRC%B.O4NsjUfq:r%=jYh!9`Kx/U*l%~c*< %|rh`!O~0ZJX' );
define( 'SECURE_AUTH_KEY',   'z#F^G]|0t769::{.7mICfl3[.qZ4D.a/?[C2`l#&jqS3WVQ/ftQO2`;>q,Cu(]xF' );
define( 'LOGGED_IN_KEY',     'dF:^GN2Ivw`(9sOzEw(?~R{L:i|2;cmdjqu>PokvHE3s%CJ`wyzPhe1T)@0!-V= ' );
define( 'NONCE_KEY',         'Yc~*BUBeIDo?DLn<_rE}S{bz_B#E*)ut]~75_PL9nZlTcvz%=EPy_3?~o.oBCT-Y' );
define( 'AUTH_SALT',         'Y[z?7<j.LS-@Cz3PCl2tLlh+$h(M1ncb#.bGj=f{[Poz5#=5VG$kQCZiw!0d-_j<' );
define( 'SECURE_AUTH_SALT',  '*IbT+@8S^k7!qX?Y~*|8 L4^6(j([.AWEqkPAlMK,XikTLk5LNOW1cfixe@p@Aqq' );
define( 'LOGGED_IN_SALT',    '|y0!-sX7U6CF0)oU#SN[.mJ[)+~@t2^~b> *l]Q9|]do<0)>G5PDlm->$gi5xJ,5' );
define( 'NONCE_SALT',        '|t~}:3eYLrp5J,zC8*2m X#TaeZmbb6.w%JoV&2<+#;wdw9c?AM_gLKRSE El1kR' );
define( 'WP_CACHE_KEY_SALT', 'JCaVl,/<~z.X{n]Hkk!~-Z.3m%e`bE#B^z#z=..^0Ui]s4>Uarh61=ItUx8&Em1k' );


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
define( 'COOKIEHASH', '177f42224e611d6742cdf517d7eabafc' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
