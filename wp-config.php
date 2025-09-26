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
define( 'DB_NAME', 'slaesgrow_db' );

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
define( 'AUTH_KEY',         'Ch UXW>m)i vl|4IZ2P^,{U>[O! mVQ^}db7OE_+Jo.hX8XMv3O>^95s6%((,VqK' );
define( 'SECURE_AUTH_KEY',  'S>/|oyqflnL?2-+VoQE%-~}IgoJ0H;k{G5I{kHz]7SYVH<HKPj0!ubRCEPppuA3<' );
define( 'LOGGED_IN_KEY',    'R}yF/jO7A@:$oLJtCgx8zHavd5O&{HO3o.}E:n|sn8C}DOqwM?QeAMD5Wf6;A|zZ' );
define( 'NONCE_KEY',        'G#5QtI:./AD%EKN<:z30P=kSSZ?/}p%;_? Z70/kwA)(.RJ1p?Rc::{9,G^uExHK' );
define( 'AUTH_SALT',        '1V_[J/3mzPHh[v-phf7chk82(i.eWZ>n_SQ#lM3`36+UI[#|Ro~WK8cDc)GAk(Jk' );
define( 'SECURE_AUTH_SALT', '!WzTHF8sgFxdn,q390~5p&@rZ|B`-r3mg(Dpx ;n/u*_[BdPiM{u<])Wmf]0=!Z%' );
define( 'LOGGED_IN_SALT',   'TC!X70;eiOWj.=%8}t8^UM~L0;V@ICF)3>< 6H5m7591#zeaX8Yv4Gvp}QQU;wwx' );
define( 'NONCE_SALT',       'WS%l;tAD>&U)N>ZjH$P&@?Jv37K$pIu|3GO-R7P!{mK}{Tq@>@=1Y>OB$oEAy#,D' );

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
