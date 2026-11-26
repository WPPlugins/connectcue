<?php
/**
 * Activation and deactivation routines.
 *
 * @package Vynatics\ConnectCue
 */

declare(strict_types=1);

namespace Vynatics\ConnectCue;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Activator {
	private const MINIMUM_WORDPRESS = '6.4';
	private const MINIMUM_PHP       = '8.0';

	/**
	 * Activate the plugin.
	 *
	 * @param bool $network_wide Whether activated network-wide.
	 */
	public static function activate( bool $network_wide = false ): void {
		self::assert_requirements();

		if ( is_multisite() && $network_wide ) {
			$site_ids = get_sites( array( 'fields' => 'ids', 'number' => 0 ) );
			foreach ( $site_ids as $site_id ) {
				switch_to_blog( (int) $site_id );
				self::activate_site();
				restore_current_blog();
			}
			return;
		}

		self::activate_site();
	}

	public static function deactivate(): void {
		// No recurring jobs or rewrite rules are registered.
	}

	private static function activate_site(): void {
		Options::migrate_legacy();
		Options::ensure_defaults();
		update_option( Options::VERSION_OPTION, CONNECTCUE_VERSION, false );
	}

	private static function assert_requirements(): void {
		global $wp_version;

		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP, '<' ) ) {
			deactivate_plugins( CONNECTCUE_BASENAME );
			/* translators: %s: Minimum supported PHP version. */
			$message = __( 'ConnectCue requires PHP %s or newer.', 'connectcue' );
			wp_die(
				esc_html( sprintf( $message, self::MINIMUM_PHP ) ),
				esc_html__( 'Plugin activation failed', 'connectcue' ),
				array( 'back_link' => true )
			);
		}

		if ( version_compare( (string) $wp_version, self::MINIMUM_WORDPRESS, '<' ) ) {
			deactivate_plugins( CONNECTCUE_BASENAME );
			/* translators: %s: Minimum supported WordPress version. */
			$message = __( 'ConnectCue requires WordPress %s or newer.', 'connectcue' );
			wp_die(
				esc_html( sprintf( $message, self::MINIMUM_WORDPRESS ) ),
				esc_html__( 'Plugin activation failed', 'connectcue' ),
				array( 'back_link' => true )
			);
		}
	}
}
