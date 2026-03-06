<?php
define( 'WP_CACHE', true ); // Added by WP Rocket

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
define( 'DB_NAME', 'conectaregioncaribe_wordpress' );
/** Database username */
define( 'DB_USER', 'conectaregioncaribe' );
/** Database password */
define( 'DB_PASSWORD', 'ewmFhjcllsK0bzkg1yhCgSvPG' );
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
define( 'AUTH_KEY',          '1.GG(-8g1L3AeI10$^$v<wyyX;/0c(5^&d@^S%W7s41=rp|]n9+(T?Q5<y0?-B]#' );
define( 'SECURE_AUTH_KEY',   '-Rp4s}SLf1[xy+eN}q6NUjD[KR2 %{/jdzZ{,5KLfSOq{v):Y~l)C]R0oE#M-<]2' );
define( 'LOGGED_IN_KEY',     '-9o;4:AYlJKW=G0]i0 AE5~[oDf5d,W>gAd.4Sec1EW~p(pS/uw4J-%Y}5j|pP:U' );
define( 'NONCE_KEY',         'uTV XpKJ, ke/Z,*TG_FVRu]_9ME0q51SrO%gj;v:J9^ir>L5x)Zg/oqqhh&%Mh-' );
define( 'AUTH_SALT',         'y58J4d@T*M_Yg$q&Q9b({7zMKqVUzLase21&%Hq^GbRjd z_Vj4$xdJ/3CU~Hh@E' );
define( 'SECURE_AUTH_SALT',  ';>81,^MDysymEQD=+GGB#:StRZB*]gn.Dzm,`-0u_.;Jww>unp?]_rE|0,%5[23T' );
define( 'LOGGED_IN_SALT',    'S3C`,)-ybh$jZ;|kai@:.)PBWNiWe.w/d;[psJ5r^o:Rr~SfgE<xaf8%eye3Wv`Y' );
define( 'NONCE_SALT',        'zlWlanr_oGpPfq^#(CDpv(*TGR{7p[d{W.B&m-9SSm)h1G8F#l=$|!ypTqH d*V5' );
define( 'WP_CACHE_KEY_SALT', '3N$K6PF4nQd7Kj(_??]:eQe:CtrdJ65jkq^u+4*-;qV}VO1s@,#R^9/DiUi(J#es' );
/**#@-*/
/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp96_';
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
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';