<?php
/**
 * Plugin Name: App
 * Description: Boots the application kernel.
 *
 * @package App
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The kernel boots once, here: app() returns it everywhere else.
app( 'app', App\Kernel::configure()->boot() );
