<?php
/**
 * The badge on the single product page.
 *
 * @package NPC
 */

defined( 'ABSPATH' ) || exit;

/**
 * Frontend: builds the sold-count message.
 */
class NPC_SCB_Frontend {

	/**
	 * Register hooks.
	 */
	public function hooks() {
		add_action( 'woocommerce_single_product_summary', array( $this, 'render' ), 25 );
	}

	/**
	 * Echo the badge for the current product.
	 */
	public function render() {
		global $product;
		if ( $product instanceof WC_Product ) {
			echo wp_kses_post( $this->html( $product ) );
		}
	}

	/**
	 * The badge for a product, or an empty string.
	 *
	 * @param WC_Product $product The product.
	 * @return string
	 */
	public function html( $product ) {
		$s = NPC_SCB_Settings::get();
		if ( empty( $s['enabled'] ) ) {
			return '';
		}
		$count   = (int) $product->get_total_sales();
		$minimum = (int) $s['threshold'];
		/**
		 * Lets a site change the number of sales from which the badge shows.
		 *
		 * @param int        $minimum The number.
		 * @param WC_Product $product The product.
		 */
		$minimum = (int) apply_filters( 'npc_scb_threshold', $minimum, $product );
		if ( $count < 1 || $count < $minimum ) {
			return '';
		}
		$color = sanitize_hex_color( $s['color'] );
		$color = $color ? $color : '#2e7d32';

		return sprintf(
			'<p class="npc-scb" role="status" style="margin:0 0 1em;font-weight:600;color:%1$s"><span dir="auto">%2$s</span></p>',
			esc_attr( $color ),
			esc_html( str_replace( '{count}', (string) $count, $s['message'] ) )
		);
	}
}
