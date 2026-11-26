<?php
/**
 * Plugin Name: digiaccess Digital Accessibility
 * Plugin URI: https://www.digiaccess.org/en/products/smartplugin/
 * Description: Connect your WordPress website to the digi·smartPlugin accessibility service.
 * Version: 1.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: digi·access GmbH
 * Author URI: https://www.digiaccess.org/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: digiaccess-digital-accessibility
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Load the service only after the administrator explicitly enables it. */
function digiaccess_smartplugin_enqueue() {
	if ( '1' !== (string) get_option( 'digiaccess_smartplugin_enabled', '0' ) ) {
		return;
	}

	// The external SaaS endpoint is unversioned and manages its own cache headers.
	wp_enqueue_script(
		'digiaccess-digital-accessibility',
		'https://download.digiaccess.org/digiaccess',
		array(),
		null,
		array( 'strategy' => 'defer', 'in_footer' => false )
	);
}
add_action( 'wp_enqueue_scripts', 'digiaccess_smartplugin_enqueue' );

/** Preserve the service's required script ID without affecting other scripts. */
function digiaccess_smartplugin_script_tag( $tag, $handle ) {
	if ( 'digiaccess-digital-accessibility' !== $handle ) {
		return $tag;
	}

	$processor = new WP_HTML_Tag_Processor( $tag );
	if ( $processor->next_tag( 'SCRIPT' ) ) {
		$processor->set_attribute( 'id', 'dacs' );
		$processor->set_attribute( 'defer', true );
	}
	return $processor->get_updated_html();
}
add_filter( 'script_loader_tag', 'digiaccess_smartplugin_script_tag', 10, 2 );

/** Only accept the checkbox's enabled value. */
function digiaccess_smartplugin_sanitize( $value ) {
	return is_scalar( $value ) && '1' === (string) $value ? '1' : '0';
}

function digiaccess_smartplugin_register_settings() {
	register_setting(
		'digiaccess_smartplugin_settings',
		'digiaccess_smartplugin_enabled',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'digiaccess_smartplugin_sanitize',
			'default'           => '0',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'digiaccess_smartplugin_register_settings' );

function digiaccess_smartplugin_menu() {
	add_options_page(
		'digi·access',
		'digi·access',
		'manage_options',
		'digiaccess-digital-accessibility',
		'digiaccess_smartplugin_settings_page'
	);
}
add_action( 'admin_menu', 'digiaccess_smartplugin_menu' );

function digiaccess_smartplugin_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$digiaccess_domain = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$digiaccess_activation_email = 'mailto:hallo@digiaccess.org?subject=' . rawurlencode( 'WordPress domain activation request' ) . '&body=' . rawurlencode( 'Please activate digi·smartPlugin for my WordPress website: ' . $digiaccess_domain . "\n\nName and contact details:\n" );
	?>
	<div class="wrap">
		<h1>digi·access</h1>
		<p><?php esc_html_e( 'Connect this website to the digi·smartPlugin service. An active trial or subscription and domain activation by digi·access are required. No license key is entered in WordPress.', 'digiaccess-digital-accessibility' ); ?></p>
		<h2><?php esc_html_e( 'Step 1: Request domain activation', 'digiaccess-digital-accessibility' ); ?></h2>
		<p><?php esc_html_e( 'If your domain is not yet activated by digi·access, send us an activation request. We need your website domain and contact details before the service can be enabled for your website. Clicking the email link opens a draft containing your domain; nothing is sent until you send the email yourself.', 'digiaccess-digital-accessibility' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( $digiaccess_activation_email ); ?>"><?php esc_html_e( 'Request activation by email', 'digiaccess-digital-accessibility' ); ?></a> <a href="https://www.digiaccess.org/en/contact-us/"><?php esc_html_e( 'Or use our contact form', 'digiaccess-digital-accessibility' ); ?></a></p>
		<p><a href="https://www.digiaccess.org/en/products/smartplugin/"><?php esc_html_e( 'Learn about technical remediation and accessibility assistance', 'digiaccess-digital-accessibility' ); ?></a> | <a href="https://www.digiaccess.org/en/products/accessmonitor/"><?php esc_html_e( 'Learn about accessibility monitoring', 'digiaccess-digital-accessibility' ); ?></a></p>
		<h2><?php esc_html_e( 'Step 2: Enable the integration', 'digiaccess-digital-accessibility' ); ?></h2>
		<p><?php esc_html_e( 'When enabled, the public website loads JavaScript from download.digiaccess.org. Visitors’ browsers connect to the external service and may transmit standard connection information, such as IP address and referrer, depending on browser settings. The service can modify the rendered page to provide accessibility features. This integration does not load the service in the WordPress administration area.', 'digiaccess-digital-accessibility' ); ?></p>
		<p><a href="https://www.digiaccess.org/en/privacy-policy/"><?php esc_html_e( 'Privacy policy', 'digiaccess-digital-accessibility' ); ?></a> | <a href="https://www.digiaccess.org/en/terms-and-conditions/"><?php esc_html_e( 'Terms and conditions', 'digiaccess-digital-accessibility' ); ?></a></p>
		<p><?php esc_html_e( 'Remove any existing manual digi·access script integration before enabling this plugin to avoid duplicate loading. After changing the setting, clear any page caches.', 'digiaccess-digital-accessibility' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'digiaccess_smartplugin_settings' ); ?>
			<fieldset>
				<legend><?php esc_html_e( 'Service integration', 'digiaccess-digital-accessibility' ); ?></legend>
				<input type="hidden" name="digiaccess_smartplugin_enabled" value="0" />
				<label for="digiaccess-digital-accessibility-enabled">
					<input type="checkbox" id="digiaccess-digital-accessibility-enabled" name="digiaccess_smartplugin_enabled" value="1" <?php checked( '1', (string) get_option( 'digiaccess_smartplugin_enabled', '0' ) ); ?> />
					<?php esc_html_e( 'Enable digi·smartPlugin on the public website', 'digiaccess-digital-accessibility' ); ?>
				</label>
			</fieldset>
			<?php submit_button(); ?>
		</form>
		<p><?php esc_html_e( 'Automated accessibility improvements have limitations. Manual testing and additional remediation may be necessary.', 'digiaccess-digital-accessibility' ); ?></p>
	</div>
	<?php
}
