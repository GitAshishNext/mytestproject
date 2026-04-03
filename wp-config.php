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
define( 'DB_NAME', 'wp_dev_db' );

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
define( 'AUTH_KEY',         'nl^EEIlF#O1GX >HEq.Rr<Lg15sypL|@h|k5_a2Jt-:3JKFsS#Sar27d2q0h6__x' );
define( 'SECURE_AUTH_KEY',  'xmw(?S~M$IL7uZ:,gh=Q>)Ua1///=W9{y}`nW&yg;S&(}=a7jtAhfFPg[>OA[D{^' );
define( 'LOGGED_IN_KEY',    '[K.?$%h[WMjv;8&a5H2p`,}ucGiSq{8jnI@02P8]:4svNlgpX~=b=FVO`k1h5v2{' );
define( 'NONCE_KEY',        'Dw]Q^x.1%dcuWmAH/[]JWSGRfHWFyRyEwDV!AEtD(`+,3`Nj&l>8VNgtSXgcW>n5' );
define( 'AUTH_SALT',        'dT2.j*TK6X),w4M+13q!;MTnD1|NU!j>dHT5)r062d8CmDAe;w:~#7O-Ar69&-xq' );
define( 'SECURE_AUTH_SALT', 'G2.?WW 627Na`K7@&I(>=`vr8Y9%R^cni#;rQvQ]CRvi 3}/Hz.O@+Kz_koFnO,]' );
define( 'LOGGED_IN_SALT',   '!`rcG9~{weNbD)&;1Z?jbM77$/nXTkTA&5=OEKW2DTEM tX|dVl(Ke|lmN[N`8=P' );
define( 'NONCE_SALT',       '^rzu2T$!lHsd@i6%-vBR_>IM`Qy$A%1D>@RE)4vrDm|I=&KjLB/Pz}F?$$l/hI=A' );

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
