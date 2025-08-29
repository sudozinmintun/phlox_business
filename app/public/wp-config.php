<?php
/** Enable W3 Total Cache */
define('WP_CACHE', true); // Added by W3 Total Cache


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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          '@mJwGp/7&Nl{-AxAh@_>rvk=Az:L&qg>jU+5;,[x/yTG^Oegh+rc+?;@V)h;-T8o' );
define( 'SECURE_AUTH_KEY',   'RZAsvnyq2/F~M~a*JQg3/bLe=t`HHI=Z#{/?#CvB]HbT#KDN7rQ?D?4u}?o}uR5W' );
define( 'LOGGED_IN_KEY',     '|~K*b;Md1)Zuu):-m?{v}_Rjq`^%[q/|:9i$hF4w!C/%y:s><>=fNAEw2A.kL$f:' );
define( 'NONCE_KEY',         'lIqSWw*MB@6VqjQ:!dME=byp]H+ e3p,gXE;mV(2SL!`J/K>S6QzG9_9NQbx=$@(' );
define( 'AUTH_SALT',         'ZqVhP&:$xu(pHMuAX7`6uU.<*b]mmF-rHvpQZ^Y)S.!{~%|E&6x*n{amPhtJI(.d' );
define( 'SECURE_AUTH_SALT',  'NB!fCt0%3=|IF|X)x-#7Vu@$v:70^FnAgos2n#=6BMwNKFL}VCbN[lhn3~<o]; x' );
define( 'LOGGED_IN_SALT',    ')%N?2@c)v(hi8P*:vfDBsoz7oKyf?68<dp)0)WuMgWL2g.*iLkleALO!ad*}/Bru' );
define( 'NONCE_SALT',        'XtY@2M1uCE9EQ:bB#!^l23]]aEL/Bfg|f`u#Hv_(gl(HP4tV5q(%EG8Ly<g%g5~]' );
define( 'WP_CACHE_KEY_SALT', '8+<a0,|?j B>C!!*/zjoTQ?Q3Ui6]Zs)}]Xe:J%U7xLI?q0/*V0~7WRbZy&0(US5' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
