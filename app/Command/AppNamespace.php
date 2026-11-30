<?php
/**
 * The namespace of the wp-cli commands of the project: `wp app`, which groups them the way
 * wp-cli groups its own under `wp language`.
 *
 * wp-cli prints the docblock of the class, never builds it: its first line beside `app`, in
 * `wp help`, and the rest in `wp help app`. The class extends one of wp-cli, which only wp-cli
 * loads: config/services.php leaves it out of the container, and config/wp-cli.php registers
 * it before the commands it groups.
 *
 * @package App\Command
 */

declare( strict_types=1 );

namespace App\Command;

use WP_CLI\Dispatcher\CommandNamespace;

/**
 * Manages the application: its cache, its keys and salts.
 *
 * ## EXAMPLES
 *
 *     # Empty the cache of the application.
 *     $ wp app cache clear
 *
 *     # Write a fresh set of keys and salts to .env.
 *     $ wp app salts generate --file=.env
 */
final class AppNamespace extends CommandNamespace {
}
