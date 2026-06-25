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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         '2%=w1k@KM3KAqt@n_CuAW;W5/zHql2QLyAGj:y@)^6kR-rb-<{[6xfzzT#Lt]?pV' );
define( 'SECURE_AUTH_KEY',  'Bq(s~b~>M{<}itM[Vv0.Lo*N%1A =%CVE$51}q#kX!_/po&r*G(TOAp8H-$vnNzY' );
define( 'LOGGED_IN_KEY',    '0)))u_ }yxw6%@+M ?(&lKNY:~8TVl>I.7;87lE` %(`v3_u+_nD*D|1M2B*7Ow&' );
define( 'NONCE_KEY',        'sH%aYR$H9Nmp6D9~[j>ILU/_aQ`u:Ir)Db[:4T7c,5OdUcbE^.kK+/uve&LWZghK' );
define( 'AUTH_SALT',        'IW{|@ciQ4V+9(Mhhp2/SLf{<X|fv3U<K.UD8=H,Qk/}08_=*q]5rQL,v<u8>Q+zo' );
define( 'SECURE_AUTH_SALT', 'a6[_Vt$zd;A5~HkPg0}sV2Y>/<xg=2Ag#}~{s *=L^Q NycA|Oy2m.V3s4HKeqjZ' );
define( 'LOGGED_IN_SALT',   'v^dr4{~#yg_1kX72WW3wj7Nq}?8TA?W1J%0v~Yt:!aB*w] xYm4bJ?B?.2*a*l%<' );
define( 'NONCE_SALT',       '!Erdc(c Ir00gky$a;NQlGdTw!d(>;MvuJJFrWo]NL9Z7]<yaoV@}6NYE}Fw]}{N' );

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
