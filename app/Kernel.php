<?php
/**
 * The configuration of the application kernel.
 *
 * @package App
 */

declare( strict_types=1 );

namespace App;

use OffsetWP\Framework\Configuration\KernelBuilder;
use OffsetWP\Framework\Kernel as BaseKernel;
use OffsetWP\Support\Env;

/**
 * The kernel of the project, configured: the mu-plugin boots it once, and app() returns it.
 *
 * The builder builds an OffsetWP\Framework\Kernel: this class is never instantiated, so an
 * instance method it overrode would never run.
 *
 * @package App
 */
final class Kernel extends BaseKernel {
	/**
	 * Configures the kernel of the project, which the mu-plugin boots: its environment and
	 * its debugging follow WordPress (WP_ENVIRONMENT_TYPE, WP_DEBUG), its configuration is
	 * config/. A second boot would build a second kernel, and register every hook twice.
	 *
	 * @param string $root_path The root of the project; by default, the folder above app/.
	 * @return KernelBuilder
	 */
	public static function configure( string $root_path = '' ): KernelBuilder {
		$root_path = ! empty( $root_path ) ? $root_path : dirname( __DIR__ );

		return parent::configure( $root_path )
			->environment( Env::type() )
			->debug( Env::isDebug() )
			->config( $root_path . DIRECTORY_SEPARATOR . 'config' );
	}
}
