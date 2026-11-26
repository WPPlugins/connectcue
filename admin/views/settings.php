<?php
use Vynatics\ConnectCue\Options;

/** @var array<string, mixed> $settings */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$checkbox = static function ( string $key, bool $checked ): void {
	printf( '<input type="hidden" name="%1$s[%2$s]" value="0">', esc_attr( Options::OPTION_NAME ), esc_attr( $key ) );
	printf( '<input type="checkbox" id="connectcue-%2$s" name="%1$s[%2$s]" value="1" %3$s>', esc_attr( Options::OPTION_NAME ), esc_attr( $key ), checked( $checked, true, false ) );
};
?>
<div class="wrap connectcue-admin">
	<div class="connectcue-admin__page-head">
		<div><span class="connectcue-admin__eyebrow"><?php esc_html_e( 'ConnectCue', 'connectcue' ); ?></span><h1><?php esc_html_e( 'Settings', 'connectcue' ); ?></h1><p><?php esc_html_e( 'Control behavior, appearance, messaging and verification from one validated settings object.', 'connectcue' ); ?></p></div>
		<span class="connectcue-admin__version">v<?php echo esc_html( CONNECTCUE_VERSION ); ?></span>
	</div>
	<?php settings_errors(); ?>

	<form method="post" action="options.php" class="connectcue-settings-form">
		<?php settings_fields( 'connectcue_settings_group' ); ?>
		<div class="connectcue-admin__settings-layout">
			<nav class="connectcue-admin__tabs" aria-label="<?php esc_attr_e( 'Settings sections', 'connectcue' ); ?>">
				<button type="button" class="is-active" data-settings-tab="general"><span class="dashicons dashicons-admin-settings"></span><?php esc_html_e( 'General', 'connectcue' ); ?></button>
				<button type="button" data-settings-tab="appearance"><span class="dashicons dashicons-admin-appearance"></span><?php esc_html_e( 'Appearance', 'connectcue' ); ?></button>
				<button type="button" data-settings-tab="messages"><span class="dashicons dashicons-format-chat"></span><?php esc_html_e( 'Messages', 'connectcue' ); ?></button>
				<button type="button" data-settings-tab="advanced"><span class="dashicons dashicons-admin-tools"></span><?php esc_html_e( 'Advanced', 'connectcue' ); ?></button>
			</nav>

			<div class="connectcue-admin__settings-content">
				<section class="connectcue-admin__panel is-active" data-settings-panel="general">
					<div class="connectcue-admin__panel-head"><h2><?php esc_html_e( 'General behavior', 'connectcue' ); ?></h2><p><?php esc_html_e( 'Choose when the detector appears and who sees it.', 'connectcue' ); ?></p></div>
					<div class="connectcue-admin__field connectcue-admin__field--toggle"><div><label for="connectcue-enabled"><?php esc_html_e( 'Enable detector', 'connectcue' ); ?></label><p><?php esc_html_e( 'Load the connection notifier on public frontend pages.', 'connectcue' ); ?></p></div><label class="connectcue-switch"><?php $checkbox( 'enabled', (bool) $settings['enabled'] ); ?><span></span></label></div>
					<div class="connectcue-admin__field connectcue-admin__field--toggle"><div><label for="connectcue-show_on_load"><?php esc_html_e( 'Show initial status', 'connectcue' ); ?></label><p><?php esc_html_e( 'Display a status notification when a page first loads.', 'connectcue' ); ?></p></div><label class="connectcue-switch"><?php $checkbox( 'show_on_load', (bool) $settings['show_on_load'] ); ?><span></span></label></div>
					<div class="connectcue-admin__field connectcue-admin__field--toggle"><div><label for="connectcue-show_online"><?php esc_html_e( 'Show online notifications', 'connectcue' ); ?></label><p><?php esc_html_e( 'Notify visitors when connectivity is restored.', 'connectcue' ); ?></p></div><label class="connectcue-switch"><?php $checkbox( 'show_online', (bool) $settings['show_online'] ); ?><span></span></label></div>
					<div class="connectcue-admin__field connectcue-admin__field--toggle"><div><label for="connectcue-show_offline"><?php esc_html_e( 'Show offline notifications', 'connectcue' ); ?></label><p><?php esc_html_e( 'Notify visitors when connectivity is lost.', 'connectcue' ); ?></p></div><label class="connectcue-switch"><?php $checkbox( 'show_offline', (bool) $settings['show_offline'] ); ?><span></span></label></div>
					<div class="connectcue-admin__field connectcue-admin__field--toggle"><div><label for="connectcue-dismissible"><?php esc_html_e( 'Allow dismissal', 'connectcue' ); ?></label><p><?php esc_html_e( 'Show a close button. A new status change displays the notice again.', 'connectcue' ); ?></p></div><label class="connectcue-switch"><?php $checkbox( 'dismissible', (bool) $settings['dismissible'] ); ?><span></span></label></div>
					<div class="connectcue-admin__field connectcue-admin__field--toggle"><div><label for="connectcue-exclude_administrators"><?php esc_html_e( 'Exclude administrators', 'connectcue' ); ?></label><p><?php esc_html_e( 'Do not load the frontend detector for logged-in users who can manage options.', 'connectcue' ); ?></p></div><label class="connectcue-switch"><?php $checkbox( 'exclude_administrators', (bool) $settings['exclude_administrators'] ); ?><span></span></label></div>
					<div class="connectcue-admin__field-grid">
						<div class="connectcue-admin__field"><label for="connectcue-online-auto-hide"><?php esc_html_e( 'Online auto-hide (ms)', 'connectcue' ); ?></label><input id="connectcue-online-auto-hide" type="number" min="0" max="60000" step="100" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[online_auto_hide]" value="<?php echo esc_attr( (string) $settings['online_auto_hide'] ); ?>"><p><?php esc_html_e( 'Use 0 to keep it visible.', 'connectcue' ); ?></p></div>
						<div class="connectcue-admin__field"><label for="connectcue-offline-auto-hide"><?php esc_html_e( 'Offline auto-hide (ms)', 'connectcue' ); ?></label><input id="connectcue-offline-auto-hide" type="number" min="0" max="60000" step="100" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[offline_auto_hide]" value="<?php echo esc_attr( (string) $settings['offline_auto_hide'] ); ?>"><p><?php esc_html_e( '0 is recommended for offline notices.', 'connectcue' ); ?></p></div>
					</div>
				</section>

				<section class="connectcue-admin__panel" data-settings-panel="appearance" hidden>
					<div class="connectcue-admin__panel-head"><h2><?php esc_html_e( 'Appearance', 'connectcue' ); ?></h2><p><?php esc_html_e( 'Use scoped design controls that do not override theme or plugin styles.', 'connectcue' ); ?></p></div>
					<div class="connectcue-admin__field-grid">
						<div class="connectcue-admin__field"><label for="connectcue-position"><?php esc_html_e( 'Screen position', 'connectcue' ); ?></label><select id="connectcue-position" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[position]"><?php foreach ( array( 'top-left', 'top-center', 'top-right', 'bottom-left', 'bottom-center', 'bottom-right' ) as $position ) : ?><option value="<?php echo esc_attr( $position ); ?>" <?php selected( $settings['position'], $position ); ?>><?php echo esc_html( ucwords( str_replace( '-', ' ', $position ) ) ); ?></option><?php endforeach; ?></select></div>
						<div class="connectcue-admin__field"><label for="connectcue-animation"><?php esc_html_e( 'Animation', 'connectcue' ); ?></label><select id="connectcue-animation" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[animation]"><?php foreach ( array( 'fade', 'slide-up', 'slide-down', 'slide-left', 'slide-right', 'scale' ) as $animation ) : ?><option value="<?php echo esc_attr( $animation ); ?>" <?php selected( $settings['animation'], $animation ); ?>><?php echo esc_html( ucwords( str_replace( '-', ' ', $animation ) ) ); ?></option><?php endforeach; ?></select></div>
						<div class="connectcue-admin__field"><label for="connectcue-skin"><?php esc_html_e( 'Skin', 'connectcue' ); ?></label><select id="connectcue-skin" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[skin]"><?php foreach ( array( 'light', 'dark', 'glass', 'custom' ) as $skin ) : ?><option value="<?php echo esc_attr( $skin ); ?>" <?php selected( $settings['skin'], $skin ); ?>><?php echo esc_html( ucfirst( $skin ) ); ?></option><?php endforeach; ?></select></div>
						<div class="connectcue-admin__field"><label for="connectcue-max-width"><?php esc_html_e( 'Maximum width (px)', 'connectcue' ); ?></label><input id="connectcue-max-width" type="number" min="280" max="640" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[max_width]" value="<?php echo esc_attr( (string) $settings['max_width'] ); ?>"></div>
						<div class="connectcue-admin__field"><label for="connectcue-border-radius"><?php esc_html_e( 'Border radius (px)', 'connectcue' ); ?></label><input id="connectcue-border-radius" type="number" min="0" max="32" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[border_radius]" value="<?php echo esc_attr( (string) $settings['border_radius'] ); ?>"></div>
					</div>
					<div class="connectcue-admin__color-grid">
						<?php foreach ( array( 'accent_color' => __( 'Accent', 'connectcue' ), 'success_color' => __( 'Online', 'connectcue' ), 'error_color' => __( 'Offline', 'connectcue' ), 'surface_color' => __( 'Surface', 'connectcue' ), 'text_color' => __( 'Text', 'connectcue' ) ) as $key => $label ) : ?>
							<label><span><?php echo esc_html( $label ); ?></span><input type="color" name="<?php echo esc_attr( Options::OPTION_NAME . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( Options::safe_css_color( $settings[ $key ] ?? null, (string) Options::defaults()[ $key ] ) ); ?>"><code><?php echo esc_html( Options::safe_css_color( $settings[ $key ] ?? null, (string) Options::defaults()[ $key ] ) ); ?></code></label>
						<?php endforeach; ?>
					</div>

					<div class="connectcue-admin__subsection-head">
						<div><span class="connectcue-admin__kicker"><?php esc_html_e( 'Icon system', 'connectcue' ); ?></span><h3><?php esc_html_e( 'Custom toaster icons', 'connectcue' ); ?></h3></div>
						<p><?php esc_html_e( 'Paste a custom inline SVG for any status. Leave a field empty to use the premium built-in icon. SVG markup is sanitized before it is saved.', 'connectcue' ); ?></p>
					</div>
					<div class="connectcue-admin__icon-grid">
						<?php foreach ( array(
							'online' => __( 'Online', 'connectcue' ),
							'offline' => __( 'Offline', 'connectcue' ),
							'checking' => __( 'Checking', 'connectcue' ),
						) as $status => $label ) :
							$icon_key = $status . '_icon_svg';
							$has_custom_icon = '' !== trim( (string) ( $settings[ $icon_key ] ?? '' ) );
						?>
							<article class="connectcue-admin__icon-card connectcue-admin__icon-card--<?php echo esc_attr( $status ); ?>">
								<div class="connectcue-admin__icon-card-head">
									<span class="connectcue-admin__icon-preview" aria-hidden="true"><?php echo wp_kses( Options::icon_svg( $status, $settings ), Options::svg_allowed_tags() ); ?></span>
									<div><strong><?php echo esc_html( $label ); ?></strong><span class="connectcue-admin__icon-badge"><?php echo $has_custom_icon ? esc_html__( 'Custom active', 'connectcue' ) : esc_html__( 'Premium default', 'connectcue' ); ?></span></div>
								</div>
								<label for="connectcue-<?php echo esc_attr( $icon_key ); ?>"><?php esc_html_e( 'Custom SVG', 'connectcue' ); ?></label>
								<textarea id="connectcue-<?php echo esc_attr( $icon_key ); ?>" class="large-text code connectcue-admin__svg-input" rows="6" spellcheck="false" name="<?php echo esc_attr( Options::OPTION_NAME . '[' . $icon_key . ']' ); ?>" placeholder="&lt;svg viewBox=&quot;0 0 24 24&quot; ...&gt;...&lt;/svg&gt;"><?php echo esc_textarea( (string) ( $settings[ $icon_key ] ?? '' ) ); ?></textarea>
								<p><?php esc_html_e( 'Tip: use currentColor for fill or stroke so the icon follows the toaster status color.', 'connectcue' ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				</section>

				<section class="connectcue-admin__panel" data-settings-panel="messages" hidden>
					<div class="connectcue-admin__panel-head"><h2><?php esc_html_e( 'Notification copy', 'connectcue' ); ?></h2><p><?php esc_html_e( 'Keep messages concise so visitors can understand the status immediately.', 'connectcue' ); ?></p></div>
					<?php foreach ( array(
						'online_title' => __( 'Online title', 'connectcue' ),
						'online_message' => __( 'Online message', 'connectcue' ),
						'offline_title' => __( 'Offline title', 'connectcue' ),
						'offline_message' => __( 'Offline message', 'connectcue' ),
						'checking_title' => __( 'Checking title', 'connectcue' ),
						'checking_message' => __( 'Checking message', 'connectcue' ),
						'retry_text' => __( 'Retry text', 'connectcue' ),
					) as $key => $label ) : ?>
						<div class="connectcue-admin__field"><label for="connectcue-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label><input id="connectcue-<?php echo esc_attr( $key ); ?>" type="text" class="large-text" maxlength="180" name="<?php echo esc_attr( Options::OPTION_NAME . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( (string) $settings[ $key ] ); ?>"><?php if ( 'retry_text' === $key ) : ?>
							<p>
								<?php
								/* translators: %s: Literal placeholder to use in the notification message for remaining seconds. */
								esc_html_e( 'Use %s where the remaining seconds should appear.', 'connectcue' );
								?>
							</p>
						<?php endif; ?></div>
					<?php endforeach; ?>
				</section>

				<section class="connectcue-admin__panel" data-settings-panel="advanced" hidden>
					<div class="connectcue-admin__panel-head"><h2><?php esc_html_e( 'Advanced verification', 'connectcue' ); ?></h2><p><?php esc_html_e( 'Browser online/offline events are the default. Enable periodic verification only when your use case requires server reachability checks.', 'connectcue' ); ?></p></div>
					<div class="connectcue-admin__field connectcue-admin__field--toggle"><div><label for="connectcue-enable_health_check"><?php esc_html_e( 'Enable health checks', 'connectcue' ); ?></label><p><?php esc_html_e( 'Verify connectivity against a low-frequency endpoint. Minimum interval is 15 seconds.', 'connectcue' ); ?></p></div><label class="connectcue-switch"><?php $checkbox( 'enable_health_check', (bool) $settings['enable_health_check'] ); ?><span></span></label></div>
					<div class="connectcue-admin__field-grid">
						<div class="connectcue-admin__field"><label for="connectcue-health-interval"><?php esc_html_e( 'Check interval (seconds)', 'connectcue' ); ?></label><input id="connectcue-health-interval" type="number" min="15" max="3600" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[health_check_interval]" value="<?php echo esc_attr( (string) $settings['health_check_interval'] ); ?>"></div>
						<div class="connectcue-admin__field"><label for="connectcue-health-timeout"><?php esc_html_e( 'Request timeout (seconds)', 'connectcue' ); ?></label><input id="connectcue-health-timeout" type="number" min="2" max="30" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[health_check_timeout]" value="<?php echo esc_attr( (string) $settings['health_check_timeout'] ); ?>"></div>
					</div>
					<div class="connectcue-admin__field"><label for="connectcue-health-url"><?php esc_html_e( 'Custom health-check URL', 'connectcue' ); ?></label><input id="connectcue-health-url" type="url" class="large-text code" placeholder="<?php echo esc_attr( rest_url( 'connectcue/v1/ping' ) ); ?>" name="<?php echo esc_attr( Options::OPTION_NAME ); ?>[health_check_url]" value="<?php echo esc_attr( (string) $settings['health_check_url'] ); ?>"><p><?php esc_html_e( 'Leave empty to use the built-in REST endpoint. A same-origin URL is recommended to avoid CORS failures.', 'connectcue' ); ?></p></div>
					<div class="connectcue-admin__field connectcue-admin__field--toggle"><div><label for="connectcue-debug"><?php esc_html_e( 'Debug logging', 'connectcue' ); ?></label><p><?php esc_html_e( 'Write connection state changes to the browser console.', 'connectcue' ); ?></p></div><label class="connectcue-switch"><?php $checkbox( 'debug', (bool) $settings['debug'] ); ?><span></span></label></div>
					<div class="connectcue-admin__field connectcue-admin__field--toggle connectcue-admin__field--danger"><div><label for="connectcue-remove_data_on_uninstall"><?php esc_html_e( 'Remove data on uninstall', 'connectcue' ); ?></label><p><?php esc_html_e( 'Permanently delete ConnectCue settings when this plugin is deleted. Settings from older plugins are never deleted.', 'connectcue' ); ?></p></div><label class="connectcue-switch"><?php $checkbox( 'remove_data_on_uninstall', (bool) $settings['remove_data_on_uninstall'] ); ?><span></span></label></div>
				</section>

				<div class="connectcue-admin__savebar">
					<div><strong><?php esc_html_e( 'Ready to publish?', 'connectcue' ); ?></strong><span><?php esc_html_e( 'Changes apply immediately after saving.', 'connectcue' ); ?></span></div>
					<?php submit_button( __( 'Save changes', 'connectcue' ), 'primary', 'submit', false ); ?>
				</div>
			</div>
		</div>
	</form>
</div>
