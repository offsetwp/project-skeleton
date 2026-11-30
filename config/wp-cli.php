<?php
/**
 * Loaded by wp-cli before WordPress, as wp-cli.local.yml requires.
 *
 * It quiets the deprecation notices of wp-cli's own libraries, and registers the commands
 * that run without WordPress.
 *
 * @package App
 */

// phpcs:disable WordPress.PHP.DevelopmentFunctions.prevent_path_disclosure_error_reporting, WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_error_reporting -- Setting it is what this file is for.

/*
 * The libraries inside the wp-cli phar raise deprecation notices under PHP 8.5, which would
 * bury the output of every command. The deprecations WordPress and plugins report stay:
 * they are E_USER_DEPRECATED.
 */
error_reporting( E_ALL ^ E_DEPRECATED );

// With WP_DEBUG on, wp-cli sets the reporting back to E_ALL while WordPress loads, from its
// own callback on this filter. This one runs after it.
WP_CLI::add_wp_hook(
	'enable_wp_debug_mode_checks',
	static function ( $enabled ) {
		error_reporting( error_reporting() & ~E_DEPRECATED );
		return $enabled;
	},
	11
);

/*
 * `wp app` first, which `wp help` lists with the summary of its class: a command added under a
 * namespace that does not exist yet gets an empty one, with no summary. Then `wp app salts`,
 * which runs before WordPress, which cannot load without the keys it generates: it is
 * registered here rather than on cli_init. Composer's autoloader is not loaded yet, hence the
 * requires.
 */
require_once dirname( __DIR__ ) . '/app/Command/AppNamespace.php';
require_once dirname( __DIR__ ) . '/app/Command/SaltsCommand.php';

WP_CLI::add_command( 'app', App\Command\AppNamespace::class );
WP_CLI::add_command( 'app salts', App\Command\SaltsCommand::class );
