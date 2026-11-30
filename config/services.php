<?php
/**
 * The service container.
 *
 * @package App
 */

declare( strict_types=1 );

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function ( ContainerConfigurator $container ): void {
	$services = $container->services();

	$services
		->defaults()
		->autowire()
		->autoconfigure()
		->public();

	// Every class under app/ is a service, but the kernel, and the namespace of the wp-cli
	// commands, which extends a class of wp-cli that the container cannot find outside of it.
	// Relative resources are resolved from the directory of this file, hence '../app/'.
	$services
		->load( 'App\\', '../app/' )
		->exclude( array( '../app/Kernel.php', '../app/Command/AppNamespace.php' ) );
};
