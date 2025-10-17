<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'royoltec_wp168' );

/** Database username */
define( 'DB_USER', 'royoltec_wp168' );

/** Database password */
define( 'DB_PASSWORD', 'lp0T]8Sf6[' );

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
define( 'AUTH_KEY',         's5puwgmptazh8y32sio53ts0uynyjmknxvy9khnwaz1jv1daevz3emoe2rbyqxhp' );
define( 'SECURE_AUTH_KEY',  'gegbvztw9wwwfcfnvnbt356mcebwjitvsprh5euaecwpu0fmbaocslqluzaeh8qt' );
define( 'LOGGED_IN_KEY',    'hculpc98kilc0yfqn28tyug0iapxk4ykeqq5jjmfgussia1lp1ibmfjhxbctpyve' );
define( 'NONCE_KEY',        '4jmktenl0t2r9y1pmhkmtnbb7helozu3gfbfrs5pgsxsbytkqmssp5il5hyyfjez' );
define( 'AUTH_SALT',        '3fvsgerz26pc7jjnkp9ogzx56flrecgvh1f5chtfmikf7nz3jfowck1fuzqn7cok' );
define( 'SECURE_AUTH_SALT', 'dkuxwzvriyegsivmgnebulmplijhbfjfmuk7rw4zlp1sdimmsmdi7a5r0ryfr4wn' );
define( 'LOGGED_IN_SALT',   '5vyllp4khjhdknchdlc491hevzcjkoxdsmvzwlo6esmefnsspp5gvacr1mxvpccr' );
define( 'NONCE_SALT',       '52jrvaeigkazuh6qnr6qleskreowlukx5bs75bfly4e3xwi8erh2xrzu3xcit3bq' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp4e_';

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
