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
define( 'DB_NAME', 'wp_db' );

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
define( 'AUTH_KEY',         'crIM8:19u8v5iTfI>U:exlV/GsJX,e#|u=D)BdOV&f`)2R&0UEiIp%O[2gP [wuJ' );
define( 'SECURE_AUTH_KEY',  'R4~QhsxV![^W|5.i1(j?y3_q<e7pTF/k.4Oi0bCQaT6d|rOl e%J_vj#rBHp&65f' );
define( 'LOGGED_IN_KEY',    '_trnXlZyrp5~L|D??qm}PAv13c8oIOzkK_X[.JU|~5J9W]6|rL1F&R$RI2: ^{UU' );
define( 'NONCE_KEY',        'e3rqr$E:TqZfOQ#Hz2I$?C517-IB|X$j1HG)j`4M[{{Iy`<xtgdXEZ*;_C0[:E[Q' );
define( 'AUTH_SALT',        'XOZscSMfj{KsHpI==V~h/^S=dfxCgb@8^#==3z>M$6A!RCu]fM}L-l]148x<%Cc`' );
define( 'SECURE_AUTH_SALT', 'kA^HnY+FqyDV@pFu3WCN>Lr[-yr2av4DmyRD1,V&#vG~59HNX4uWn,np~cgIT[2k' );
define( 'LOGGED_IN_SALT',   'HVH?k]+JC}4_4lnr?L;/h}.~9Ia9,_ ;~@H>hL:MoE[`([=6z#>fO;JG[qLvfW&h' );
define( 'NONCE_SALT',       'yU~pWXU;@@SNf?p;1iI$gYEfmAafTkfVB*!(p][?qMV+59b$!>9{3=O:<Pdj]hG;' );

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
