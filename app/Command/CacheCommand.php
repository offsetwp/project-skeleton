<?php
/**
 * The wp-cli command that empties the cache of the application.
 *
 * @package App\Command
 */

declare( strict_types=1 );

namespace App\Command;

use OffsetWP\Bundle\HookBundle\Attribute\AsAction;
use OffsetWP\Bundle\HookBundle\Attribute\AsHookHandler;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use WP_CLI;

/**
 * Manages the cache of the application.
 *
 * The cache holds what the kernel and its bundles build ahead of a request, such as the
 * templates Twig compiles, once a theme brings it. wp-cli prints the first line of this
 * docblock alone, as the summary of `wp app cache`.
 */
#[AsHookHandler]
final class CacheCommand {

	/**
	 * Where the cache lives, and where the project does.
	 *
	 * @param string $build_dir Where the kernel and its bundles keep what they build.
	 * @param string $root_path The root of the project.
	 */
	public function __construct(
		#[Autowire( '%kernel.build_dir%' )]
		private readonly string $build_dir,
		#[Autowire( '%kernel.root_path%' )]
		private readonly string $root_path,
	) {
	}

	/**
	 * Registers `wp app cache`, on the action wp-cli fires once WordPress has loaded. The
	 * class is only ever built when wp-cli runs.
	 *
	 * @return void
	 */
	#[AsAction( 'cli_init' )]
	private function register(): void {
		WP_CLI::add_command( 'app cache', $this );
	}

	/**
	 * Empties the cache of the application.
	 *
	 * With Twig, each template is compiled again on its next render.
	 *
	 * ## EXAMPLES
	 *
	 *     wp app cache clear
	 *
	 * @return void
	 */
	public function clear(): void {
		$build_dir = rtrim( $this->build_dir, '/' );

		// A cache folder holding the project means APP_BUILD_PATH is wrong: emptying it
		// would delete the project.
		if ( str_starts_with( $this->root_path . '/', $build_dir . '/' ) ) {
			WP_CLI::error( sprintf( 'Refusing to remove %s, which holds the project itself.', $this->build_dir ) );
		}

		if ( ! is_dir( $build_dir ) ) {
			WP_CLI::success( 'The cache is empty already.' );
			return;
		}

		( new Filesystem() )->remove( $build_dir );

		WP_CLI::success( sprintf( 'Removed %s.', str_replace( $this->root_path . '/', '', $build_dir ) ) );
	}
}
