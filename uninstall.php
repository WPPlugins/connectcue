<?php
/**
 * Plugin uninstall routine.
 *
 * @package Vynatics\ConnectCue
 */

declare(strict_types=1);

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$connectcue_delete_site_data = static function (): void {
	$settings = get_option( 'connectcue_settings', array() );
	if ( ! is_array( $settings ) || empty( $settings['remove_data_on_uninstall'] ) ) {
		return;
	}

	delete_option( 'connectcue_settings' );
	delete_option( 'connectcue_version' );

	// Do not delete predecessor settings: they may belong to another installed plugin.
	// Only ConnectCue-owned options are removed, and only when explicitly requested.
};

if ( is_multisite() ) {
	$site_ids = get_sites( array( 'fields' => 'ids', 'number' => 0 ) );
	foreach ( $site_ids as $site_id ) {
		switch_to_blog( (int) $site_id );
		$connectcue_delete_site_data();
		restore_current_blog();
	}
} else {
	$connectcue_delete_site_data();
}
