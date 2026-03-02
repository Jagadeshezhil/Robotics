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
define( 'DB_NAME', 'sample_db' );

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
define( 'AUTH_KEY',         'I uO^=b/@pV7Zr8Q1xg+bpPY{{v;:~H14%v*r4^R[jga1|+:eul)?Zi&AxC^In{J' );
define( 'SECURE_AUTH_KEY',  '*<eY^MXuc.-12a(,lqaIgtJ)#<=YnOg:]RcC7l;uK)d^b o%+&^ydEWOe5J2w,61' );
define( 'LOGGED_IN_KEY',    'qCvXMp@NC,ydWgI%s[[w?qvD[#DemRIR0xB7{kJ%J9.:5fssM{6hF$ mZ}podcxW' );
define( 'NONCE_KEY',        ',T15s:G67WH<`Q:L?p]MEU3afzYWhY~9![a3H`NE`)}m]vp{r_B}[jH/EOlEg+R1' );
define( 'AUTH_SALT',        'dY5CE5R3d8pYrzu2SvZ:rEM)(|v5&!&wG[9(Y5AYyf~vqzP9o`mTMLvm9}[}Hw#_' );
define( 'SECURE_AUTH_SALT', 'XY8jW^E F8QT1e/W[/i:y>~+fg7@E!{`w(`M*DFwdc~S_lKs?Ev?k=?cN4c:!d=o' );
define( 'LOGGED_IN_SALT',   'SeD:iHpO7yT7zTU0|]U7Y{)3ph,<fTz[@p3*0Bq5m/jA7Ga{&o15MU6lR_Iks/<=' );
define( 'NONCE_SALT',       '7~QhiPenyJwJjCD-r9vSvyIz36p0F#uBGA`1i|6y![.Yb%-|pAjZ3$u0ki=mL2.i' );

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
