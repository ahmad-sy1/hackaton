<?php
/**
 * Backup schedule (UpdraftPlus). Run with: wp eval-file /provision/maintenance.php
 * Idempotent: options are overwritten, cron events only added when missing.
 */

defined( 'ABSPATH' ) || exit;

$log = static function ( $message ) {
	WP_CLI::log( '  ' . $message );
};

require_once ABSPATH . 'wp-admin/includes/plugin.php';

if ( ! is_plugin_active( 'updraftplus/updraftplus.php' ) ) {
	WP_CLI::error( 'UpdraftPlus is not active.' );
}

/*
 * Database daily (orders change every day), files weekly (they barely change).
 * Keep 14 database backups and 4 file backups.
 */
update_option( 'updraft_interval_database', 'daily' );
update_option( 'updraft_retain_db', 14 );
update_option( 'updraft_interval', 'weekly' );
update_option( 'updraft_retain', 4 );

// Local backups only in this demo; in production also an external destination.
update_option( 'updraft_service', array( '' ) );
update_option( 'updraft_split_every', 400 );
update_option( 'updraft_include_uploads', 1 );
update_option( 'updraft_include_themes', 1 );
update_option( 'updraft_include_plugins', 1 );
update_option( 'updraft_include_others', 1 );
update_option( 'updraft_report_warningsonly', array( 0 ) );
$log( 'UpdraftPlus: database daily (keep 14), files weekly (keep 4).' );

/*
 * UpdraftPlus normally schedules its cron events when the settings form is saved.
 * Writing the options from WP-CLI skips that, so schedule the events here.
 */
$events = array(
	'updraft_backup_database' => array( 'daily', 30 * MINUTE_IN_SECONDS ),
	'updraft_backup'          => array( 'weekly', HOUR_IN_SECONDS ),
);

foreach ( $events as $hook => $settings ) {
	list( $recurrence, $delay ) = $settings;

	$next = wp_next_scheduled( $hook );
	if ( $next ) {
		$log( sprintf( '%s already scheduled for %s.', $hook, gmdate( 'Y-m-d H:i', $next ) . ' UTC' ) );
		continue;
	}

	$scheduled = wp_schedule_event( time() + $delay, $recurrence, $hook );
	if ( false === $scheduled || is_wp_error( $scheduled ) ) {
		WP_CLI::error( sprintf( 'Could not schedule %s.', $hook ) );
	}
	$log( sprintf( '%s scheduled (%s), first run %s UTC.', $hook, $recurrence, gmdate( 'Y-m-d H:i', time() + $delay ) ) );
}

WP_CLI::success( 'maintenance.php done.' );
