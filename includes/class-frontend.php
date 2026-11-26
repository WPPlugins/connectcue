<?php
/**
 * Frontend notifier.
 *
 * @package Vynatics\ConnectCue
 */

declare(strict_types=1);

namespace Vynatics\ConnectCue;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Frontend {
	private bool $rendered = false;

	public function register_hooks(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_body_open', array( $this, 'render' ), 5 );
		add_action( 'wp_footer', array( $this, 'render' ), 1 );
	}

	public function enqueue_assets(): void {
		if ( ! $this->should_load() ) {
			return;
		}

		$settings = Options::get_all();
		wp_enqueue_style(
			'connectcue-frontend',
			CONNECTCUE_URL . 'assets/public/connectcue.css',
			array(),
			CONNECTCUE_VERSION
		);

		wp_add_inline_style( 'connectcue-frontend', $this->dynamic_css( $settings ) );

		wp_enqueue_script(
			'connectcue-frontend',
			CONNECTCUE_URL . 'assets/public/connectcue.js',
			array(),
			CONNECTCUE_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		$config = array(
			'showOnLoad'          => (bool) $settings['show_on_load'],
			'showOnline'          => (bool) $settings['show_online'],
			'showOffline'         => (bool) $settings['show_offline'],
			'dismissible'         => (bool) $settings['dismissible'],
			'onlineAutoHide'      => (int) $settings['online_auto_hide'],
			'offlineAutoHide'     => (int) $settings['offline_auto_hide'],
			'healthCheckEnabled'  => (bool) $settings['enable_health_check'],
			'healthCheckInterval' => (int) $settings['health_check_interval'] * 1000,
			'healthCheckTimeout'  => (int) $settings['health_check_timeout'] * 1000,
			'healthCheckUrl'      => $settings['health_check_url'] ?: rest_url( 'connectcue/v1/ping' ),
			'debug'               => (bool) $settings['debug'],
			'messages'            => array(
				'online'   => array(
					'title'   => (string) $settings['online_title'],
					'message' => (string) $settings['online_message'],
				),
				'offline'  => array(
					'title'   => (string) $settings['offline_title'],
					'message' => (string) $settings['offline_message'],
				),
				'checking' => array(
					'title'   => (string) $settings['checking_title'],
					'message' => (string) $settings['checking_message'],
				),
			),
			'retryText'           => (string) $settings['retry_text'],
		);

		wp_add_inline_script(
			'connectcue-frontend',
			'window.ConnectCueConfig = ' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';',
			'before'
		);
	}

	public function render(): void {
		if ( $this->rendered || ! $this->should_load() ) {
			return;
		}
		$this->rendered = true;

		$settings = Options::get_all();
		$classes  = array(
			'connectcue',
			'connectcue--' . sanitize_html_class( (string) $settings['position'] ),
			'connectcue--animation-' . sanitize_html_class( (string) $settings['animation'] ),
			'connectcue--skin-' . sanitize_html_class( (string) $settings['skin'] ),
			! empty( $settings['dismissible'] ) ? 'connectcue--dismissible' : 'connectcue--no-dismiss',
			'connectcue--hidden',
		);
		?>
		<div id="connectcue-notification" class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" role="status" aria-live="polite" aria-atomic="true" hidden>
			<div class="connectcue__indicator" aria-hidden="true">
				<span class="connectcue__icon connectcue__icon--online"><?php echo wp_kses( Options::icon_svg( 'online', $settings ), Options::svg_allowed_tags() ); ?></span>
				<span class="connectcue__icon connectcue__icon--offline"><?php echo wp_kses( Options::icon_svg( 'offline', $settings ), Options::svg_allowed_tags() ); ?></span>
				<span class="connectcue__icon connectcue__icon--checking"><?php echo wp_kses( Options::icon_svg( 'checking', $settings ), Options::svg_allowed_tags() ); ?></span>
			</div>
			<div class="connectcue__content">
				<strong class="connectcue__title"></strong>
				<span class="connectcue__message"></span>
				<span class="connectcue__retry" hidden></span>
			</div>
			<button class="connectcue__close" type="button" aria-label="<?php esc_attr_e( 'Dismiss connection notification', 'connectcue' ); ?>" title="<?php esc_attr_e( 'Close', 'connectcue' ); ?>"<?php if ( empty( $settings['dismissible'] ) ) : ?> hidden<?php endif; ?>>
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M7 7l10 10M17 7 7 17"/></svg>
			</button>
			<div class="connectcue__progress" aria-hidden="true"></div>
		</div>
		<?php
	}

	private function should_load(): bool {
		$settings = Options::get_all();
		$should   = ! empty( $settings['enabled'] )
			&& ! is_admin()
			&& ! wp_doing_ajax()
			&& ! wp_is_json_request()
			&& ! is_feed()
			&& ! is_robots()
			&& ! is_trackback();

		if ( $should && ! empty( $settings['exclude_administrators'] ) && current_user_can( 'manage_options' ) ) {
			$should = false;
		}

		/**
		 * Filters whether frontend assets and markup should load.
		 *
		 * @param bool                 $should Whether to load.
		 * @param array<string, mixed> $settings Effective settings.
		 */
		return (bool) apply_filters( 'connectcue_should_enqueue', $should, $settings );
	}

	/**
	 * Build scoped CSS custom properties.
	 *
	 * @param array<string, mixed> $settings Settings.
	 */
	private function dynamic_css( array $settings ): string {
		return sprintf(
			'#connectcue-notification{--connectcue-accent:%1$s;--connectcue-success:%2$s;--connectcue-error:%3$s;--connectcue-surface:%4$s;--connectcue-text:%5$s;--connectcue-radius:%6$dpx;--connectcue-width:%7$dpx;}',
			Options::safe_css_color( $settings['accent_color'] ?? null, '#2563eb' ),
			Options::safe_css_color( $settings['success_color'] ?? null, '#16a34a' ),
			Options::safe_css_color( $settings['error_color'] ?? null, '#dc2626' ),
			Options::safe_css_color( $settings['surface_color'] ?? null, '#ffffff' ),
			Options::safe_css_color( $settings['text_color'] ?? null, '#111827' ),
			Options::safe_css_pixels( $settings['border_radius'] ?? null, 0, 32 ),
			Options::safe_css_pixels( $settings['max_width'] ?? null, 280, 640 )
		);
	}
}
