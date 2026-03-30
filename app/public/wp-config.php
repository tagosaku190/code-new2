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
define( 'AUTH_KEY',          'zXO3kq:>#qfJ44)[}aX]^8UhiqUg32]_Z(@t]^-={L[!<{3JxbbA(Gh+|m_M5c8,' );
define( 'SECURE_AUTH_KEY',   'AU^zcmIXB6_#8Uc:Gz[s@UP6NrLtTpV-/WYWweAY.jn>jURg|x$(]MeO=pRf^bGL' );
define( 'LOGGED_IN_KEY',     'F]7&;GqoWg{!svc4g}6#zm7jV}bb^ZiQrZ1q@E*H0*h6&0dTnR=lgU8M]}{2cD<D' );
define( 'NONCE_KEY',         'qsOwt.](Y9j8Dgh+Gek?df;3s~4<-CG%+[ULcu#x).#e-aqLWR|(tG.OFG&8l{-z' );
define( 'AUTH_SALT',         'f6)J36Ed3-vm#l[q!57Mu9KqZX5z?:R1cACaJ8PX< Qv%zrpd0srlb#k~n!x]@f;' );
define( 'SECURE_AUTH_SALT',  'p9[KLG%X=Y7X)&ShL0!V`} u/#9~s*z([MFTa9B>,iB@8a@lAdDZQ 9lsjBAmgki' );
define( 'LOGGED_IN_SALT',    'wR+?~cUtx/=x^HxSo@*C$w?EGWhJ^CNWYG)58k{jKvnyK7~oj8~Ou~51$79dg?&*' );
define( 'NONCE_SALT',        'FJ8aeMcDE#&#<dzYMJ%7Ou_wXKD%YJIa*HC&NBQi_,[l; RI8w[EMEkpW h.`K^8' );
define( 'WP_CACHE_KEY_SALT', 'kQ*^{x6ts/`%||pT%+~zUghU}rruDfhW*pV]9T#${s:kU@k=V{$[fO-{.}9e<!|b' );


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
