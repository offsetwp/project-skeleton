<?php
/**
 * The version of WordPress, kept out of what the site prints.
 *
 * @package App\Security
 */

declare( strict_types=1 );

namespace App\Security;

use OffsetWP\Bundle\HookBundle\Attribute\AsAction;
use OffsetWP\Bundle\HookBundle\Attribute\AsFilter;
use OffsetWP\Bundle\HookBundle\Attribute\AsHookHandler;

/**
 * Keeps the version of WordPress out of the pages: whoever reads it knows which flaws the site
 * is open to.
 *
 * WordPress appends its version to the address of each of its own stylesheets and scripts —
 * ?ver=7.1.2 — for browsers to fetch them again once it updates, and to the addresses of
 * load-scripts.php and load-styles.php, which serve them grouped on the login page and in the
 * admin. A hash of that version takes its place: unreadable, and new on every update all the
 * same. The versions of plugins and themes stay as they are.
 */
#[AsHookHandler]
final class WordPressVersion {

	/**
	 * Replaces the version of WordPress in the address of a stylesheet, a script or a module.
	 *
	 * In the admin and on the login page, where WordPress concatenates its own scripts, it
	 * filters a script before it skips the handles that only group others — jquery, for
	 * one —, whose address is false: false goes back as it came.
	 *
	 * @param string|false $src The address, or false for a handle that only groups others.
	 * @return string|false
	 */
	#[AsFilter( 'style_loader_src' )]
	#[AsFilter( 'script_loader_src' )]
	#[AsFilter( 'script_module_loader_src' )]
	private function hide( string|false $src ): string|false {
		if ( false === $src ) {
			return $src;
		}

		$version = get_bloginfo( 'version' );

		parse_str( (string) wp_parse_url( $src, PHP_URL_QUERY ), $query );

		if ( ( $query['ver'] ?? null ) !== $version ) {
			return $src;
		}

		return add_query_arg( 'ver', $this->hash(), $src );
	}

	/**
	 * Replaces the version WordPress gives its own scripts and stylesheets, once it has set it:
	 * the version of those registered without one, and of the addresses of load-scripts.php and
	 * load-styles.php, which serve them grouped on the login page and in the admin. No filter
	 * reaches those two addresses, and the login page prints them to anyone.
	 *
	 * wp_hash() is pluggable: WordPress declares it once the plugins have loaded, and a plugin
	 * that queues a file as it loads builds these lists before. The hash then waits for
	 * plugins_loaded.
	 *
	 * @param \WP_Scripts|\WP_Styles $dependencies The scripts, or the stylesheets.
	 * @return void
	 */
	#[AsAction( 'wp_default_scripts', priority: 11 )]
	#[AsAction( 'wp_default_styles', priority: 11 )]
	private function defaults( \WP_Scripts|\WP_Styles $dependencies ): void {
		if ( ! function_exists( 'wp_hash' ) ) {
			add_action( 'plugins_loaded', fn () => $this->defaults( $dependencies ) );

			return;
		}

		$dependencies->default_version = $this->hash();
	}

	/**
	 * Removes the generator tag, which names WordPress and its version in the <head> and in
	 * the feeds.
	 *
	 * @param string $generator The tag.
	 * @return string
	 */
	#[AsFilter( 'the_generator' )]
	private function generator( string $generator ): string {
		unset( $generator );

		return '';
	}

	/**
	 * The version of WordPress, hashed: unreadable, and new on every update.
	 *
	 * @return string
	 */
	private function hash(): string {
		return substr( wp_hash( get_bloginfo( 'version' ) ), 0, 8 );
	}
}
