<?php
define( 'WP_CACHE', true );

 // Added by WP Rocket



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
define( 'DB_NAME', 'u978133169_aMsry' );

/** Database username */
define( 'DB_USER', 'u978133169_YHrLn' );

/** Database password */
define( 'DB_PASSWORD', 'Ph2TZ1uM1E' );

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
define( 'AUTH_KEY',          'b!d2.MOKHXd-JyyjZ4iz0SZi7$kGHjaCm-Lyz6etj{-Y5ZF/{>R<lB1It@i$.01z' );
define( 'SECURE_AUTH_KEY',   'Zl9l;T0mA}3yw<6yon*t>v&wp0)qG:[XI7-G]C7%Id7gQ+0KaMf3 {P]Vi/:l^}D' );
define( 'LOGGED_IN_KEY',     '?TLajs|F[}E9z79u<}P![F4Be~HY1RFCY+^cWxhZ<,<vf>0hfJVawct}M7GM!v!^' );
define( 'NONCE_KEY',         '2dE=upxWNFTz=eDBLsz!v3#f vE`{$Q=TwVEx&T85F_E4p3?4d|9{/#6oX!P&HlE' );
define( 'AUTH_SALT',         'mt&b:/>py_FyKn/>Jp(=ad$2toQk3[YrnSv;7gXFbio2:DvJ1y)`u%sNv/z&f{!+' );
define( 'SECURE_AUTH_SALT',  's.T8B:$q2Y%REG*hoVuJwV]ggkQP[O]K=2U[zS&BxuqCzyzW$zi+]TZaFm4}Y]J|' );
define( 'LOGGED_IN_SALT',    '^uH<FbFm2+  z NcOdFLk8C|H{P{PTr@XM Ab4&%K`v->>(y]7S@Soy;>n3d*?r0' );
define( 'NONCE_SALT',        '0{W:gGvK2TEgGqrPm0%7J;PA=vFD!Yzmm)cc-1~KIOt)r8%6VX.?fu-O&P(c==LT' );
define( 'WP_CACHE_KEY_SALT', '`h2sd;Qf_mIKj^2a*{i3)MZ6Pnn5cw~4zr`Qa3_DqEZBr{61Ma^l0D3gru@k!F0D' );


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



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
define( 'WP_SITEURL', 'http://digifier.co.uk' );
define( 'WP_HOME', 'http://digifier.co.uk' );
