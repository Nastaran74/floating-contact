# Floating Contact

A lightweight floating contact button for any WordPress site. One tap opens WhatsApp, phone, Telegram and Instagram — the channels visitors in Iran actually use.

## Features

- Animated floating button with a soft pulse, smooth open/close and staggered channel list
- Channels: WhatsApp (with a pre-filled greeting), phone call, Telegram, Instagram — empty ones are hidden
- **Settings page** (Settings → دکمه‌ی تماس) built with the **WordPress Settings API**: channels, greeting, brand color (native color picker), left/right position, mobile-only mode
- Brand color applied as a CSS variable via `wp_add_inline_style`
- Inline SVG icons: no icon font, no extra HTTP request
- Accessible: `aria-expanded`, keyboard focus styles, closes with Esc or an outside click, respects "reduce motion"
- Assets load only when at least one channel is set
- Every value sanitized on save (`sanitize_hex_color`, digit-only phone numbers, safe usernames) and escaped on output

## Developer hooks

```php
// Add a custom channel (e.g. Bale or Eitaa).
add_filter( 'fc_channels', function ( $channels, $settings ) {
    $channels[] = array( 'key' => 'bale', 'label' => 'بله', 'url' => 'https://ble.ir/username' );
    return $channels;
}, 10, 2 );
```

## Structure

```
floating-contact/
├── floating-contact.php
├── includes/
│   ├── class-fc-settings.php   Settings API page, fields, sanitization
│   └── class-fc-widget.php     Front-end button, channels, SVG icons
└── assets/ (css, js)
```

**Requirements:** WordPress 6.0+, PHP 7.4+
