<?php
/**
 * The address WordPress sends its emails from.
 *
 * @package App\Mail
 */

declare( strict_types=1 );

namespace App\Mail;

use OffsetWP\Bundle\HookBundle\Attribute\AsFilter;
use OffsetWP\Bundle\HookBundle\Attribute\AsHookHandler;

/**
 * Gives WordPress a sender it accepts, on a site served from localhost.
 *
 * WordPress sends from "wordpress@" followed by the host of the site. On localhost, that
 * domain has no dot: is_email() refuses the address, PHPMailer refuses to send, and no
 * email leaves, not even for Mailpit. A site on a real domain keeps its own sender.
 */
#[AsHookHandler]
final class Sender {

	/**
	 * Replaces a sender WordPress would refuse.
	 *
	 * @param string $from The sender WordPress built, or a plugin set.
	 * @return string
	 */
	#[AsFilter( 'wp_mail_from' )]
	private function from( string $from ): string {
		return is_email( $from ) ? $from : 'wordpress@localhost.localdomain';
	}
}
