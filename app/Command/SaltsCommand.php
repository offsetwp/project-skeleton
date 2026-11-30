<?php
/**
 * The wp-cli command that generates the keys and salts of WordPress.
 *
 * @package App\Command
 */

declare( strict_types=1 );

namespace App\Command;

use WP_CLI;

/**
 * Generates the keys and salts of WordPress.
 *
 * They are generated before WordPress can load: without them, or without a database, it
 * cannot. The command is registered from config/wp-cli.php, which wp-cli loads first,
 * rather than on cli_init, which only fires once WordPress has loaded.
 */
final class SaltsCommand {

	/**
	 * The keys and salts config/wp-config.php reads.
	 *
	 * @var string[]
	 */
	private const KEYS = array(
		'AUTH_KEY',
		'SECURE_AUTH_KEY',
		'LOGGED_IN_KEY',
		'NONCE_KEY',
		'AUTH_SALT',
		'SECURE_AUTH_SALT',
		'LOGGED_IN_SALT',
		'NONCE_SALT',
	);

	/**
	 * The characters `wp config shuffle-salts` draws from. Neither a quote nor a backslash:
	 * a value stays as it is between single quotes, in '.env'.
	 *
	 * @var string
	 */
	private const CHARACTERS = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-_ []{}<>~`+=,.;:/?|';

	/**
	 * Generates a fresh set of keys and salts, in the format of '.env'.
	 *
	 * Generate them once per environment: with the same keys, a cookie issued by one
	 * environment would be accepted by the other. Changing them logs every user out.
	 *
	 * ## OPTIONS
	 *
	 * [--file=<file>]
	 * : The environment file to write them to, such as .env. A key it holds already is replaced, a key it lacks is added at the end. Without it, they are printed.
	 *
	 * ## EXAMPLES
	 *
	 *     wp app salts generate
	 *     wp app salts generate --file=.env
	 *
	 * @when before_wp_load
	 *
	 * @param string[]              $args       The positional arguments, none.
	 * @param array<string, string> $assoc_args The options.
	 * @return void
	 */
	public function generate( array $args, array $assoc_args ): void {
		$lines = array();

		foreach ( self::KEYS as $key ) {
			$lines[ $key ] = sprintf( "%s='%s'", $key, $this->random_value() );
		}

		if ( ! isset( $assoc_args['file'] ) ) {
			array_map( array( WP_CLI::class, 'line' ), $lines );
			return;
		}

		$file = $assoc_args['file'];

		// A file that does not exist is more likely a typo than an environment to start.
		if ( ! is_file( $file ) ) {
			WP_CLI::error( sprintf( '%s not found.', $file ) );
		}

		$contents = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- WordPress is not loaded.

		foreach ( $lines as $key => $line ) {
			// A callback rather than a replacement string: the values hold '$', which
			// preg_replace() would read as a reference.
			$contents = (string) preg_replace_callback( '/^' . $key . '=.*$/m', static fn () => $line, $contents, -1, $count );

			if ( 0 === $count ) {
				$contents = rtrim( $contents, "\n" ) . "\n" . $line . "\n";
			}
		}

		file_put_contents( $file, $contents ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- WordPress is not loaded.

		WP_CLI::success( sprintf( 'Wrote the keys and salts to %s.', $file ) );
	}

	/**
	 * A value of 64 characters, drawn the way `wp config shuffle-salts` draws them.
	 *
	 * @return string
	 */
	private function random_value(): string {
		$value = '';

		for ( $i = 0; $i < 64; $i++ ) {
			$value .= self::CHARACTERS[ random_int( 0, strlen( self::CHARACTERS ) - 1 ) ];
		}

		return $value;
	}
}
