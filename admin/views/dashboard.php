<?php
use Vynatics\ConnectCue\Options;

/** @var array<string, mixed> $settings */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap connectcue-admin">
	<div class="connectcue-admin__hero">
		<div>
			<span class="connectcue-admin__eyebrow"><?php esc_html_e( 'ConnectCue', 'connectcue' ); ?></span>
			<h1><?php esc_html_e( 'Connection status, without the server load.', 'connectcue' ); ?></h1>
			<p><?php esc_html_e( 'Deliver fast, accessible online and offline notifications using a dependency-free frontend runtime.', 'connectcue' ); ?></p>
			<div class="connectcue-admin__actions">
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=connectcue-settings' ) ); ?>"><?php esc_html_e( 'Configure detector', 'connectcue' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=connectcue-system' ) ); ?>"><?php esc_html_e( 'View system status', 'connectcue' ); ?></a>
			</div>
		</div>
		<div class="connectcue-admin__hero-badge" aria-hidden="true">
			<span class="dashicons dashicons-cloud-saved"></span>
			<strong><?php echo esc_html( CONNECTCUE_VERSION ); ?></strong>
			<small><?php esc_html_e( 'Commercial Edition', 'connectcue' ); ?></small>
		</div>
	</div>

	<div class="connectcue-admin__stats">
		<div class="connectcue-admin__stat">
			<span><?php esc_html_e( 'Detector', 'connectcue' ); ?></span>
			<strong class="<?php echo esc_attr( ! empty( $settings['enabled'] ) ? 'is-good' : 'is-muted' ); ?>"><?php echo ! empty( $settings['enabled'] ) ? esc_html__( 'Active', 'connectcue' ) : esc_html__( 'Disabled', 'connectcue' ); ?></strong>
		</div>
		<div class="connectcue-admin__stat">
			<span><?php esc_html_e( 'Runtime', 'connectcue' ); ?></span>
			<strong><?php esc_html_e( 'Vanilla JavaScript', 'connectcue' ); ?></strong>
		</div>
		<div class="connectcue-admin__stat">
			<span><?php esc_html_e( 'Verification', 'connectcue' ); ?></span>
			<strong><?php echo ! empty( $settings['enable_health_check'] ) ? esc_html__( 'Health check', 'connectcue' ) : esc_html__( 'Browser events', 'connectcue' ); ?></strong>
		</div>
		<div class="connectcue-admin__stat">
			<span><?php esc_html_e( 'Position', 'connectcue' ); ?></span>
			<strong><?php echo esc_html( ucwords( str_replace( '-', ' ', (string) $settings['position'] ) ) ); ?></strong>
		</div>
	</div>

	<div class="connectcue-admin__grid connectcue-admin__grid--2">
		<section class="connectcue-admin__card">
			<div class="connectcue-admin__card-head">
				<div><span class="connectcue-admin__kicker"><?php esc_html_e( 'Live preview', 'connectcue' ); ?></span><h2><?php esc_html_e( 'Notification states', 'connectcue' ); ?></h2></div>
			</div>
			<div class="connectcue-preview" data-state="online" style="--preview-surface:<?php echo esc_attr( Options::safe_css_color( $settings['surface_color'] ?? null, '#ffffff' ) ); ?>;--preview-text:<?php echo esc_attr( Options::safe_css_color( $settings['text_color'] ?? null, '#111827' ) ); ?>;--preview-success:<?php echo esc_attr( Options::safe_css_color( $settings['success_color'] ?? null, '#16a34a' ) ); ?>;--preview-error:<?php echo esc_attr( Options::safe_css_color( $settings['error_color'] ?? null, '#dc2626' ) ); ?>;--preview-radius:<?php echo esc_attr( (string) Options::safe_css_pixels( $settings['border_radius'] ?? null, 0, 32 ) ); ?>px;">
				<div class="connectcue-preview__icon" aria-hidden="true">
					<span class="connectcue-preview__state-icon" data-preview-icon="online"><?php echo wp_kses( Options::icon_svg( 'online', $settings ), Options::svg_allowed_tags() ); ?></span>
					<span class="connectcue-preview__state-icon" data-preview-icon="offline"><?php echo wp_kses( Options::icon_svg( 'offline', $settings ), Options::svg_allowed_tags() ); ?></span>
					<span class="connectcue-preview__state-icon" data-preview-icon="checking"><?php echo wp_kses( Options::icon_svg( 'checking', $settings ), Options::svg_allowed_tags() ); ?></span>
				</div>
				<div><strong data-preview-title><?php echo esc_html( (string) $settings['online_title'] ); ?></strong><p data-preview-message><?php echo esc_html( (string) $settings['online_message'] ); ?></p></div>
				<span class="connectcue-preview__close" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M7 7l10 10M17 7 7 17"/></svg></span>
			</div>
			<div class="connectcue-admin__button-row">
				<button type="button" class="button is-selected" data-preview-state="online"><?php esc_html_e( 'Online', 'connectcue' ); ?></button>
				<button type="button" class="button" data-preview-state="offline"><?php esc_html_e( 'Offline', 'connectcue' ); ?></button>
				<button type="button" class="button" data-preview-state="checking"><?php esc_html_e( 'Checking', 'connectcue' ); ?></button>
			</div>
			<div id="connectcue-preview-data" hidden
				data-online-title="<?php echo esc_attr( (string) $settings['online_title'] ); ?>"
				data-online-message="<?php echo esc_attr( (string) $settings['online_message'] ); ?>"
				data-offline-title="<?php echo esc_attr( (string) $settings['offline_title'] ); ?>"
				data-offline-message="<?php echo esc_attr( (string) $settings['offline_message'] ); ?>"
				data-checking-title="<?php echo esc_attr( (string) $settings['checking_title'] ); ?>"
				data-checking-message="<?php echo esc_attr( (string) $settings['checking_message'] ); ?>"></div>
		</section>

		<section class="connectcue-admin__card">
			<div class="connectcue-admin__card-head"><div><span class="connectcue-admin__kicker"><?php esc_html_e( 'Production readiness', 'connectcue' ); ?></span><h2><?php esc_html_e( 'Built for commercial distribution', 'connectcue' ); ?></h2></div></div>
			<ul class="connectcue-admin__checklist">
				<li><span class="dashicons dashicons-yes"></span><div><strong><?php esc_html_e( 'Conflict-isolated', 'connectcue' ); ?></strong><small><?php esc_html_e( 'Namespaced PHP, unique asset handles, scoped CSS and one frontend global.', 'connectcue' ); ?></small></div></li>
				<li><span class="dashicons dashicons-yes"></span><div><strong><?php esc_html_e( 'Low overhead', 'connectcue' ); ?></strong><small><?php esc_html_e( 'No jQuery, no bundled libraries and no aggressive AJAX polling.', 'connectcue' ); ?></small></div></li>
				<li><span class="dashicons dashicons-yes"></span><div><strong><?php esc_html_e( 'Secure settings', 'connectcue' ); ?></strong><small><?php esc_html_e( 'Settings API validation, capability checks and escaped output.', 'connectcue' ); ?></small></div></li>
				<li><span class="dashicons dashicons-yes"></span><div><strong><?php esc_html_e( 'Accessible UI', 'connectcue' ); ?></strong><small><?php esc_html_e( 'ARIA live status, keyboard controls and reduced-motion support.', 'connectcue' ); ?></small></div></li>
			</ul>
		</section>
	</div>
</div>
