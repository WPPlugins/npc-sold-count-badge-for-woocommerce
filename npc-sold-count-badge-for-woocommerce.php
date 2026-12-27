<?php
/**
 * Plugin Name:       NPC Sold Count Badge for WooCommerce – Show Units Sold & Total Sales Count
 * Description:       Show "12 sold" on the product page, from WooCommerce's own sales figure, once a product has sold enough.
 * Version:           0.1.1
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            NPC
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       npc-sold-count-badge-for-woocommerce
 * WC requires at least: 7.0
 * WC tested up to:     11.4
 *
 * @package NPC
 */

defined( 'ABSPATH' ) || exit;

define( 'NPC_SCB_VERSION', '0.1.1' );
define( 'NPC_SCB_DIR', plugin_dir_path( __FILE__ ) );

require_once NPC_SCB_DIR . 'includes/class-npc-scb-settings.php';
require_once NPC_SCB_DIR . 'includes/class-npc-scb-frontend.php';

// NPC reads the product's sales figure through WooCommerce's own API and stores nothing on orders.
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

add_action(
	'plugins_loaded',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		( new NPC_SCB_Frontend() )->hooks();
		if ( is_admin() ) {
			( new NPC_SCB_Settings() )->hooks();
		}
	}
);
