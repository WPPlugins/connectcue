<?php
/**
 * Plugin Name:       ConnectCue
 * Description:       A lightweight, accessible internet connection status notifier with a commercial-grade dashboard and conflict-safe frontend runtime.
 * Version:           2.1.2
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            Vynatics
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       connectcue
 * Domain Path:       /languages
 *
 * @package Vynatics\ConnectCue
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CONNECTCUE_VERSION', '2.1.2' );
define( 'CONNECTCUE_FILE', __FILE__ );
define( 'CONNECTCUE_BASENAME', plugin_basename( __FILE__ ) );
define( 'CONNECTCUE_PATH', plugin_dir_path( __FILE__ ) );
define( 'CONNECTCUE_URL', plugin_dir_url( __FILE__ ) );

require_once CONNECTCUE_PATH . 'includes/class-options.php';
require_once CONNECTCUE_PATH . 'includes/class-activator.php';
require_once CONNECTCUE_PATH . 'includes/class-frontend.php';
require_once CONNECTCUE_PATH . 'admin/class-admin.php';
require_once CONNECTCUE_PATH . 'includes/class-plugin.php';

register_activation_hook( CONNECTCUE_FILE, array( Vynatics\ConnectCue\Activator::class, 'activate' ) );
register_deactivation_hook( CONNECTCUE_FILE, array( Vynatics\ConnectCue\Activator::class, 'deactivate' ) );

Vynatics\ConnectCue\Plugin::instance()->run();
