<?php
/** @var array<string, mixed> $settings */
/** @var array<string, array<string, string|bool>> $system */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$report_lines = array( 'ConnectCue ' . CONNECTCUE_VERSION );
foreach ( $system as $row ) {
	$report_lines[] = $row['label'] . ': ' . $row['value'];
}
$report_lines[] = 'Detector enabled: ' . ( ! empty( $settings['enabled'] ) ? 'Yes' : 'No' );
$report_lines[] = 'Health checks: ' . ( ! empty( $settings['enable_health_check'] ) ? 'Enabled' : 'Disabled' );
?>
<div class="wrap connectcue-admin">
	<div class="connectcue-admin__page-head"><div><span class="connectcue-admin__eyebrow"><?php esc_html_e( 'Diagnostics', 'connectcue' ); ?></span><h1><?php esc_html_e( 'System status', 'connectcue' ); ?></h1><p><?php esc_html_e( 'Review the environment before distributing or troubleshooting the plugin.', 'connectcue' ); ?></p></div><button type="button" class="button" data-copy-system-report data-copied-label="<?php echo esc_attr__( 'Copied', 'connectcue' ); ?>"><?php esc_html_e( 'Copy report', 'connectcue' ); ?></button></div>
	<div class="connectcue-admin__grid connectcue-admin__grid--2">
		<section class="connectcue-admin__card">
			<div class="connectcue-admin__card-head"><div><span class="connectcue-admin__kicker"><?php esc_html_e( 'Environment', 'connectcue' ); ?></span><h2><?php esc_html_e( 'Compatibility checks', 'connectcue' ); ?></h2></div></div>
			<table class="connectcue-admin__status-table"><tbody>
			<?php foreach ( $system as $row ) : ?>
				<tr><th><?php echo esc_html( (string) $row['label'] ); ?></th><td><span class="connectcue-status-dot <?php echo esc_attr( ! empty( $row['good'] ) ? 'is-good' : 'is-warning' ); ?>"></span><code><?php echo esc_html( (string) $row['value'] ); ?></code></td></tr>
			<?php endforeach; ?>
			</tbody></table>
		</section>
		<section class="connectcue-admin__card">
			<div class="connectcue-admin__card-head"><div><span class="connectcue-admin__kicker"><?php esc_html_e( 'Runtime profile', 'connectcue' ); ?></span><h2><?php esc_html_e( 'Conflict prevention', 'connectcue' ); ?></h2></div></div>
			<ul class="connectcue-admin__checklist">
				<li><span class="dashicons dashicons-shield-alt"></span><div><strong><?php esc_html_e( 'No frontend dependency chain', 'connectcue' ); ?></strong><small><?php esc_html_e( 'The public script does not require jQuery or third-party packages.', 'connectcue' ); ?></small></div></li>
				<li><span class="dashicons dashicons-performance"></span><div><strong><?php esc_html_e( 'Event-driven detection', 'connectcue' ); ?></strong><small><?php esc_html_e( 'Connectivity changes use native browser events; optional checks are rate-limited.', 'connectcue' ); ?></small></div></li>
				<li><span class="dashicons dashicons-admin-generic"></span><div><strong><?php esc_html_e( 'Admin assets are isolated', 'connectcue' ); ?></strong><small><?php esc_html_e( 'Dashboard CSS and JavaScript only load on this plugin’s pages.', 'connectcue' ); ?></small></div></li>
			</ul>
		</section>
	</div>
	<textarea id="connectcue-system-report" class="screen-reader-text" readonly><?php echo esc_textarea( implode( "\n", $report_lines ) ); ?></textarea>
</div>
