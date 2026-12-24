<?php
/**
 * The settings page: WooCommerce > Sold Count Badge.
 *
 * @package NPC
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings: the threshold, the message and the colour.
 */
class NPC_SCB_Settings {

	const OPTION = 'npc_scb_settings';

	/**
	 * Defaults, also used when an option is missing.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'   => 0,
			'threshold' => 5,
			'message'   => __( '{count} sold', 'npc-sold-count-badge-for-woocommerce' ),
			'color'     => '#2e7d32',
		);
	}

	/**
	 * The saved settings merged over the defaults.
	 *
	 * @return array
	 */
	public static function get() {
		$saved = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
	}

	/**
	 * Register hooks.
	 */
	public function hooks() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register' ) );
	}

	/**
	 * Add the page under WooCommerce.
	 */
	public function menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Sold Count Badge', 'npc-sold-count-badge-for-woocommerce' ),
			__( 'Sold Count Badge', 'npc-sold-count-badge-for-woocommerce' ),
			'manage_woocommerce',
			'npc-sold-count-badge',
			array( $this, 'render' )
		);
	}

	/**
	 * Register the option with its sanitiser.
	 */
	public function register() {
		register_setting(
			'npc_scb',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);
	}

	/**
	 * Clean what the form sent.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$out   = self::defaults();

		$out['enabled']   = empty( $input['enabled'] ) ? 0 : 1;
		$out['threshold'] = isset( $input['threshold'] ) ? max( 1, absint( wp_unslash( $input['threshold'] ) ) ) : $out['threshold'];
		$out['message']   = isset( $input['message'] ) ? sanitize_text_field( wp_unslash( $input['message'] ) ) : $out['message'];
		$color            = isset( $input['color'] ) ? sanitize_hex_color( wp_unslash( $input['color'] ) ) : '';
		$out['color']     = $color ? $color : $out['color'];
		return $out;
	}

	/**
	 * Draw the page.
	 */
	public function render() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$s    = self::get();
		$name = self::OPTION;
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Sold Count Badge', 'npc-sold-count-badge-for-woocommerce' ); ?></h1>
			<p><?php esc_html_e( 'Shows how many units of a product have really been sold, on the product page, once the number reaches the minimum you set.', 'npc-sold-count-badge-for-woocommerce' ); ?></p>
			<form method="post" action="options.php">
				<?php settings_fields( 'npc_scb' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Show the badge', 'npc-sold-count-badge-for-woocommerce' ); ?></th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[enabled]" value="1" <?php checked( 1, (int) $s['enabled'] ); ?>> <?php esc_html_e( 'On', 'npc-sold-count-badge-for-woocommerce' ); ?></label></td>
					</tr>
					<tr>
						<th scope="row"><label for="npc_scb_threshold"><?php esc_html_e( 'Show once at least this many are sold', 'npc-sold-count-badge-for-woocommerce' ); ?></label></th>
						<td><input id="npc_scb_threshold" type="number" min="1" class="small-text" name="<?php echo esc_attr( $name ); ?>[threshold]" value="<?php echo esc_attr( $s['threshold'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="npc_scb_message"><?php esc_html_e( 'Message', 'npc-sold-count-badge-for-woocommerce' ); ?></label></th>
						<td><input id="npc_scb_message" type="text" class="large-text" name="<?php echo esc_attr( $name ); ?>[message]" value="<?php echo esc_attr( $s['message'] ); ?>">
							<p class="description"><?php esc_html_e( '{count} is replaced with the number sold.', 'npc-sold-count-badge-for-woocommerce' ); ?></p></td>
					</tr>
					<tr>
						<th scope="row"><label for="npc_scb_color"><?php esc_html_e( 'Text colour', 'npc-sold-count-badge-for-woocommerce' ); ?></label></th>
						<td><input id="npc_scb_color" type="text" class="code" size="9" maxlength="7" name="<?php echo esc_attr( $name ); ?>[color]" value="<?php echo esc_attr( $s['color'] ); ?>"></td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
