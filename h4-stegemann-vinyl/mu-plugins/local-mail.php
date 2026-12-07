<?php
/**
 * Plugin Name: Stegemann Vinyl local mail
 * Description: Routes outgoing mail to the local Mailpit container so order and forum mail
 *              is testable without sending anything to the outside world.
 * Version:     1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Only active when the container sets LOCAL_SMTP_HOST, so the same code is inert in production.
 */
add_action(
	'phpmailer_init',
	function ( $phpmailer ) {
		$host = getenv( 'LOCAL_SMTP_HOST' );
		if ( empty( $host ) ) {
			return;
		}

		$phpmailer->isSMTP();
		$phpmailer->Host        = $host;
		$phpmailer->Port        = 1025;
		$phpmailer->SMTPAuth    = false;
		$phpmailer->SMTPAutoTLS = false;
		$phpmailer->SMTPSecure  = '';

		// WordPress falls back to wordpress@localhost, which is not a deliverable address.
		if ( str_ends_with( (string) $phpmailer->From, '@localhost' ) ) {
			$phpmailer->From   = 'winkel@example.com';
			$phpmailer->Sender = 'winkel@example.com';
		}
	}
);
