<?php
/**
 * Plugin Name:       Floating Contact
 * Description:       A floating contact button that opens WhatsApp, phone, Telegram and Instagram — with a settings page for channels, color, position and greeting.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Nastaran Azizi
 * Author URI:        https://github.com/Nastaran74
 * License:           GPL-2.0-or-later
 * Text Domain:       floating-contact
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_VERSION', '1.0.0' );
define( 'FC_URL', plugin_dir_url( __FILE__ ) );

require_once plugin_dir_path( __FILE__ ) . 'includes/class-fc-settings.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-fc-widget.php';

new FC_Settings();
new FC_Widget();

// "Settings" link next to the plugin name on the Plugins screen.
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=floating-contact' ) ) . '">تنظیمات</a>' );
		return $links;
	}
);
