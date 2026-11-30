<?php
/**
 * The WordPress configuration, read from the environment.
 *
 * It lives out of the web root: 'public/wp-config.php' requires it, then loads
 * 'wp-settings.php'. Every value comes from the '.env' file at the root of the project,
 * which '.env.example' documents.
 *
 * No variable is declared here but $table_prefix: whatever this file declares lands in the
 * global scope, which WordPress and every plugin share.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package App
 */

use OffsetWP\Support\Env;
use Symfony\Component\Dotenv\Dotenv;

if ( ! is_file( dirname( __DIR__ ) . '/vendor/autoload.php' ) ) {
	die( '`vendor/autoload.php` not found. Did you run `composer install`?' );
}

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! is_file( dirname( __DIR__ ) . '/.env' ) ) {
	die( '`.env` not found. Copy `.env.example` to `.env` and fill it in.' );
}

( new Dotenv() )->load( dirname( __DIR__ ) . '/.env' );

define( 'WP_ENVIRONMENT_TYPE', Env::string( 'WP_ENVIRONMENT_TYPE', 'production' ) );

// ** Database settings ** //
/** The name of the database for WordPress */
define( 'DB_NAME', Env::string( 'DB_DATABASE' ) );

/** Database username */
define( 'DB_USER', Env::string( 'DB_USERNAME' ) );

/** Database password */
define( 'DB_PASSWORD', Env::string( 'DB_PASSWORD' ) );

/** Database hostname */
define( 'DB_HOST', Env::string( 'DB_HOST', 'localhost' ) );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Read with Env::string(), never Env::get(): a salt may hold a '|', which Env::get() would
 * split into an array. Changing them invalidates every existing cookie, which logs every
 * user out.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY', Env::string( 'AUTH_KEY' ) );
define( 'SECURE_AUTH_KEY', Env::string( 'SECURE_AUTH_KEY' ) );
define( 'LOGGED_IN_KEY', Env::string( 'LOGGED_IN_KEY' ) );
define( 'NONCE_KEY', Env::string( 'NONCE_KEY' ) );
define( 'AUTH_SALT', Env::string( 'AUTH_SALT' ) );
define( 'SECURE_AUTH_SALT', Env::string( 'SECURE_AUTH_SALT' ) );
define( 'LOGGED_IN_SALT', Env::string( 'LOGGED_IN_SALT' ) );
define( 'NONCE_SALT', Env::string( 'NONCE_SALT' ) );
/**#@-*/

/**
 * WordPress database table prefix.
 *
 * Changing this value after WordPress is installed will make your site think it has not
 * been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = Env::string( 'DB_PREFIX', 'wp_' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- WordPress reads it from here.

/**
 * For developers: WordPress debugging mode. The kernel follows it too.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', Env::boolean( 'WP_DEBUG' ) );

/*
 * What the dashboard may change on disk. Composer installs the core and the extensions, so
 * an update or an installation made from the dashboard would drift from composer.lock, and
 * the next `composer install` would undo it.
 */
define( 'AUTOMATIC_UPDATER_DISABLED', ! Env::boolean( 'WP_CAN_AUTOMATIC_UPDATE' ) );
define( 'DISALLOW_FILE_EDIT', ! Env::boolean( 'WP_CAN_EDIT_FILE' ) );
define( 'DISALLOW_FILE_MODS', ! Env::boolean( 'WP_CAN_EDIT_MODS' ) );

if ( 'production' === WP_ENVIRONMENT_TYPE ) {
	define( 'FS_METHOD', 'direct' ); // Fixes a production bug, so that plugins and translations can be updated.
}

/* Add any custom values between this line and the "stop editing" line. */

/**
 * The revisions kept per post: 0 keeps none, -1 keeps them all. Unset, WordPress decides,
 * and keeps them all.
 */
if ( Env::has( 'WP_POST_REVISIONS' ) ) {
	define( 'WP_POST_REVISIONS', Env::integer( 'WP_POST_REVISIONS' ) );
}

/** The site answers on WP_HOME, the core Composer installs in 'public/wp' on WP_SITEURL. */
define( 'WP_HOME', rtrim( Env::string( 'WP_HOME' ), '/' ) );
define( 'WP_SITEURL', WP_HOME . '/wp' );

/** The content lives out of the core, in 'public/app'. */
define( 'WP_CONTENT_DIR', dirname( __DIR__ ) . '/public/app' );
define( 'WP_CONTENT_URL', WP_HOME . '/app' );

/**
 * The theme `wp core install` activates, and the one WordPress falls back on when the
 * active theme goes missing. Unset, WordPress picks its own default.
 */
if ( Env::has( 'WP_DEFAULT_THEME' ) ) {
	define( 'WP_DEFAULT_THEME', Env::string( 'WP_DEFAULT_THEME' ) );
}

/** Loads the 'advanced-cache.php' drop-in, which a page cache plugin provides. */
define( 'WP_CACHE', Env::boolean( 'WP_CACHE' ) );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/public/wp/' );
}
