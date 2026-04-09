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
define( 'DB_NAME', 'website' );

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
define( 'AUTH_KEY',         'S/W{rjK<T.Eed]~|grwv-4/Hh~toHbuDVt#b0}1GlVRVl/VVk9Pe:)p?bu$I4[,q' );
define( 'SECURE_AUTH_KEY',  'w)!Jo7wflF=[*(_U#sxer2s]a;@6:3#330wbO=`w/Mp,N.kaxTd?v#-w^%sJQ$X>' );
define( 'LOGGED_IN_KEY',    '/Y/rg2kxs%ROC,=s24;|Q9@ _61-E{97I+BdLf!!:Gqp}f.uivxh>nPHe0eXl>e0' );
define( 'NONCE_KEY',        'mqme`<iSoD]8{PhMe}ChCK2QR[ByTt[IaRher6 qbYz8ziK*5:0GPu#GnK ]`X+q' );
define( 'AUTH_SALT',        ')m+F#3ACW],6/z/W|&?hpt8c6yu0uB*/3Dgj>L-]%hP9}Pa8t&T]Co{#FX%z-W?V' );
define( 'SECURE_AUTH_SALT', 'xPqUDxbHE0Ec=nj9DhPmEwQB=m8KVcDWY>m[!J^=_Ht-Wwzq@U+A!R-O#AD,R(OR' );
define( 'LOGGED_IN_SALT',   ';MVo{t~~lxOxF%Rm`AfO|mo,-b;fd?nXD!eb|JVS]w,`i~:g&q|cu7/K)#%$ sLS' );
define( 'NONCE_SALT',       'klcYv,|IpZ9zYFs#u#?NxalQ r9~c;Lmmzl#]SBYz,m/+9r8Ne8/Ex$=ef,}L=w$' );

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
