<?php
/**
 * Settings page built with the WordPress Settings API.
 * All options live in one array option: fc_settings.
 *
 * @package FloatingContact
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FC_Settings {

	const OPTION = 'fc_settings';
	const PAGE   = 'floating-contact';

	public static function defaults() {
		return array(
			'whatsapp'  => '',
			'phone'     => '',
			'telegram'  => '',
			'instagram' => '',
			'greeting'  => 'سلام! چطور می‌توانیم کمکتان کنیم؟',
			'color'     => '#16a34a',
			'position'  => 'right',
			'mobile'    => '0',
		);
	}

	public static function get() {
		return wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
	}

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	public function menu() {
		add_options_page( 'دکمه‌ی تماس شناور', 'دکمه‌ی تماس', 'manage_options', self::PAGE, array( $this, 'page' ) );
	}

	public function assets( $hook ) {
		if ( 'settings_page_' . self::PAGE === $hook ) {
			// Built-in WordPress color picker.
			wp_enqueue_style( 'wp-color-picker' );
			wp_enqueue_script( 'wp-color-picker' );
			wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){ $(".fc-color").wpColorPicker(); });' );
		}
	}

	public function register() {
		register_setting(
			'fc_group',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);

		add_settings_section( 'fc_channels', 'راه‌های ارتباطی', '__return_false', self::PAGE );
		add_settings_section( 'fc_look', 'ظاهر و نمایش', '__return_false', self::PAGE );

		$fields = array(
			'whatsapp'  => array( 'fc_channels', 'شماره‌ی واتساپ', 'text', '989121234567 (بدون + و صفر اول)' ),
			'phone'     => array( 'fc_channels', 'شماره‌ی تماس', 'text', '02112345678' ),
			'telegram'  => array( 'fc_channels', 'آیدی تلگرام', 'text', 'username (بدون @)' ),
			'instagram' => array( 'fc_channels', 'آیدی اینستاگرام', 'text', 'username' ),
			'greeting'  => array( 'fc_look', 'پیام خوش‌آمد', 'text', '' ),
			'color'     => array( 'fc_look', 'رنگ اصلی', 'color', '' ),
			'position'  => array( 'fc_look', 'موقعیت', 'position', '' ),
			'mobile'    => array( 'fc_look', 'فقط در موبایل', 'checkbox', '' ),
		);

		foreach ( $fields as $key => list( $section, $label, $type, $placeholder ) ) {
			add_settings_field(
				'fc_' . $key,
				$label,
				array( $this, 'field' ),
				self::PAGE,
				$section,
				array(
					'key'         => $key,
					'type'        => $type,
					'placeholder' => $placeholder,
					'label_for'   => 'fc_' . $key,
				)
			);
		}
	}

	public function field( $args ) {
		$settings = self::get();
		$key      = $args['key'];
		$name     = self::OPTION . '[' . $key . ']';
		$value    = $settings[ $key ];

		switch ( $args['type'] ) {
			case 'color':
				printf( '<input type="text" id="fc_%1$s" name="%2$s" value="%3$s" class="fc-color">', esc_attr( $key ), esc_attr( $name ), esc_attr( $value ) );
				break;

			case 'position':
				foreach ( array( 'right' => 'راست', 'left' => 'چپ' ) as $pos => $label ) {
					printf(
						'<label style="margin-left:16px"><input type="radio" name="%1$s" value="%2$s" %3$s> %4$s</label>',
						esc_attr( $name ),
						esc_attr( $pos ),
						checked( $value, $pos, false ),
						esc_html( $label )
					);
				}
				break;

			case 'checkbox':
				printf( '<input type="checkbox" id="fc_%1$s" name="%2$s" value="1" %3$s>', esc_attr( $key ), esc_attr( $name ), checked( $value, '1', false ) );
				break;

			default:
				printf(
					'<input type="text" id="fc_%1$s" name="%2$s" value="%3$s" placeholder="%4$s" class="regular-text" dir="auto">',
					esc_attr( $key ),
					esc_attr( $name ),
					esc_attr( $value ),
					esc_attr( $args['placeholder'] )
				);
		}
	}

	/**
	 * Cleans every value before it is saved.
	 *
	 * @param array $input Raw form values.
	 * @return array
	 */
	public function sanitize( $input ) {
		$input = (array) $input;
		$clean = self::defaults();

		$digits = function ( $v ) {
			return preg_replace( '/\D/', '', (string) $v );
		};

		$clean['whatsapp']  = $digits( $input['whatsapp'] ?? '' );
		$clean['phone']     = $digits( $input['phone'] ?? '' );
		$clean['telegram']  = preg_replace( '/[^A-Za-z0-9_]/', '', ltrim( (string) ( $input['telegram'] ?? '' ), '@' ) );
		$clean['instagram'] = preg_replace( '/[^A-Za-z0-9_.]/', '', ltrim( (string) ( $input['instagram'] ?? '' ), '@' ) );
		$clean['greeting']  = sanitize_text_field( $input['greeting'] ?? '' );
		$clean['color']     = sanitize_hex_color( $input['color'] ?? '' ) ?: self::defaults()['color'];
		$clean['position']  = in_array( $input['position'] ?? '', array( 'left', 'right' ), true ) ? $input['position'] : 'right';
		$clean['mobile']    = empty( $input['mobile'] ) ? '0' : '1';

		return $clean;
	}

	public function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1>دکمه‌ی تماس شناور</h1>
			<p>هر کانالی را که خالی بگذارید، نمایش داده نمی‌شود.</p>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'fc_group' );
				do_settings_sections( self::PAGE );
				submit_button( 'ذخیره‌ی تنظیمات' );
				?>
			</form>
		</div>
		<?php
	}
}
