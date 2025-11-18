<?php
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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'jm141600' );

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
define( 'AUTH_KEY',         '05fXL1IH1gV^CJVuqoj$v*w.rV#h0x CW[!;eq`9rQL%g>y0rlqEc(*g1O_l2.$/' );
define( 'SECURE_AUTH_KEY',  'J.76a>gQ04KD&~tmO%NqHH@/eMcQ)SiLt5@ON70;XUo[|i$ppy!I:>Wn5~v;v[gu' );
define( 'LOGGED_IN_KEY',    'N<i;>FyPF9h%e46|Kn~BV3ZMb%DWO&=`C8[|ISs$U|2K!RExeIk3 0*xdeRb7h/Z' );
define( 'NONCE_KEY',        'na%oySt SjGE23 |#!+X>f}w_Q*n_3|NR:m^J;i/uF5O8h^RCV>d.G!N|xT{eZ2>' );
define( 'AUTH_SALT',        '{o bN$v+dDd%ttyLZ,WExK*8(3bc,;+Qp|4P)=>v>E~U=KOdGxYzf`#wnd!]+)<G' );
define( 'SECURE_AUTH_SALT', '=/{h>qJ~GjO#a`W%?u{}<1N:Vt+e+g|4}ODdqiV5wW6n?R^]G-[<uhJ:`#}NnIDE' );
define( 'LOGGED_IN_SALT',   '):Tn2;b>M9,5scUwrp:&!*;-XEKwSJ>#(.&$OXqIPnc<-OaWJ*yOH7B71:)C7D:N' );
define( 'NONCE_SALT',       '.S<[;~kR{YbfcT3Qf9r.Sb`TvQzy{!nbO1dIfn16C^bI3R(xSTT;]P*of:j*ASG(' );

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
