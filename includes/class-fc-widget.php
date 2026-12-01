<?php
/**
 * Front-end floating button.
 *
 * @package FloatingContact
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FC_Widget {

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ) );
		add_action( 'wp_footer', array( $this, 'render' ) );
	}

	/**
	 * Builds the list of enabled channels.
	 *
	 * @param array $s Settings.
	 * @return array
	 */
	private function channels( array $s ) {
		$channels = array();

		if ( $s['whatsapp'] ) {
			$channels[] = array(
				'key'   => 'whatsapp',
				'label' => 'واتساپ',
				'url'   => 'https://wa.me/' . $s['whatsapp'] . ( $s['greeting'] ? '?text=' . rawurlencode( $s['greeting'] ) : '' ),
			);
		}
		if ( $s['phone'] ) {
			$channels[] = array( 'key' => 'phone', 'label' => 'تماس تلفنی', 'url' => 'tel:' . $s['phone'] );
		}
		if ( $s['telegram'] ) {
			$channels[] = array( 'key' => 'telegram', 'label' => 'تلگرام', 'url' => 'https://t.me/' . $s['telegram'] );
		}
		if ( $s['instagram'] ) {
			$channels[] = array( 'key' => 'instagram', 'label' => 'اینستاگرام', 'url' => 'https://instagram.com/' . $s['instagram'] );
		}

		/** Lets developers add or reorder channels. */
		return apply_filters( 'fc_channels', $channels, $s );
	}

	public function assets() {
		$s = FC_Settings::get();
		if ( empty( $this->channels( $s ) ) ) {
			return;
		}

		wp_enqueue_style( 'fc-front', FC_URL . 'assets/css/fc-front.css', array(), FC_VERSION );
		wp_enqueue_script( 'fc-front', FC_URL . 'assets/js/fc-front.js', array(), FC_VERSION, true );

		// The admin's chosen color becomes a CSS variable.
		wp_add_inline_style( 'fc-front', '.fc{--fc-color:' . sanitize_hex_color( $s['color'] ) . ';}' );
	}

	public function render() {
		$s        = FC_Settings::get();
		$channels = $this->channels( $s );

		if ( empty( $channels ) ) {
			return;
		}

		$classes = 'fc fc--' . $s['position'] . ( '1' === $s['mobile'] ? ' fc--mobile-only' : '' );
		?>
		<div class="<?php echo esc_attr( $classes ); ?>" dir="rtl">
			<div class="fc__panel" id="fc-panel" hidden>
				<?php if ( $s['greeting'] ) : ?>
					<p class="fc__greeting"><?php echo esc_html( $s['greeting'] ); ?></p>
				<?php endif; ?>
				<ul class="fc__list">
					<?php foreach ( $channels as $i => $c ) : ?>
						<li style="--fc-i:<?php echo (int) $i; ?>">
							<a class="fc__item fc__item--<?php echo esc_attr( $c['key'] ); ?>" href="<?php echo esc_url( $c['url'], array( 'https', 'tel' ) ); ?>" target="_blank" rel="noopener">
								<span class="fc__icon" aria-hidden="true"><?php echo $this->icon( $c['key'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span>
								<span><?php echo esc_html( $c['label'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<button type="button" class="fc__toggle" aria-expanded="false" aria-controls="fc-panel" aria-label="راه‌های ارتباطی">
				<span class="fc__toggle-open" aria-hidden="true"><?php echo $this->icon( 'chat' ); // phpcs:ignore ?></span>
				<span class="fc__toggle-close" aria-hidden="true">×</span>
			</button>
		</div>
		<?php
	}

	/**
	 * Inline SVG icons: no icon font, no extra request.
	 *
	 * @param string $key Icon name.
	 * @return string
	 */
	private function icon( $key ) {
		$icons = array(
			'chat'      => '<svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M4 4h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H8l-4 4V6a2 2 0 0 1 2-2z"/></svg>',
			'whatsapp'  => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.3-.5 0-1 .2-3.2-.7-2.7-1.1-4.4-3.9-4.6-4.1-.1-.2-1.1-1.4-1.1-2.7s.7-1.9.9-2.2c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.3.5-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.3z"/></svg>',
			'phone'     => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>',
			'telegram'  => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M21.9 4.6 18.7 19.6c-.2 1-.9 1.3-1.7.8l-4.8-3.5-2.3 2.2c-.3.3-.5.5-1 .5l.3-4.9 8.9-8c.4-.3-.1-.5-.6-.2L6.5 13.4 1.8 12c-1-.3-1-1 .2-1.5L20.5 3.4c.9-.3 1.6.2 1.4 1.2z"/></svg>',
			'instagram' => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
		);
		return $icons[ $key ] ?? '';
	}
}
