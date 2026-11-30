<?php
/**
 * The configuration itself lives in 'config/', out of the web root.
 *
 * WordPress looks for 'wp-config.php' in ABSPATH, then one level up: here. This file loads
 * 'wp-settings.php' itself, rather than 'config/wp-config.php', because wp-cli requires the
 * file it finds to load it directly.
 *
 * @package App
 */

/** The configuration, read from the environment. */
require_once dirname( __DIR__ ) . '/config/wp-config.php';

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
