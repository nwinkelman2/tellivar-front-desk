<?php
/**
 * Plugin Name: Tellivar Front Desk
 * Plugin URI: https://tellivarai.com/desk
 * Description: Answers your visitors at once, out of your own pages. What your site does not say becomes a message to you.
 * Version: 1.0.0
 * Requires at least: 5.7
 * Requires PHP: 7.4
 * Author: Tellivar
 * Author URI: https://tellivarai.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: tellivar-front-desk
 */

defined( 'ABSPATH' ) || exit;

const TELLIVAR_DESK_OPTION = 'tellivar_desk_key';

/** The key as it was copied, or nothing. The whole line of code may be pasted as well. */
function tellivar_desk_clean( $given ) {
	$given = is_string( $given ) ? trim( wp_unslash( $given ) ) : '';
	if ( preg_match( '/(?:^|\s)data-desk\s*=\s*(["\'])([A-Za-z0-9_-]{16,64})\1(?=\s|>|$)/', $given, $hit ) ) {
		return $hit[2];
	}
	if ( '' === $given || preg_match( '/^[A-Za-z0-9_-]{16,64}$/D', $given ) ) {
		return $given;
	}
	add_settings_error( TELLIVAR_DESK_OPTION, 'tellivar-desk-key', __( 'That is not a desk key. Copy it from the Front desk page in your Tellivar.', 'tellivar-front-desk' ) );
	return get_option( TELLIVAR_DESK_OPTION, '' );
}

add_action( 'admin_init', function () {
	register_setting( 'tellivar_desk', TELLIVAR_DESK_OPTION, array( 'type' => 'string', 'default' => '', 'sanitize_callback' => 'tellivar_desk_clean' ) );
} );

add_action( 'admin_menu', function () {
	add_options_page( __( 'Tellivar Front Desk', 'tellivar-front-desk' ), __( 'Tellivar Front Desk', 'tellivar-front-desk' ), 'manage_options', 'tellivar-front-desk', 'tellivar_desk_page' );
} );

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=tellivar-front-desk' ) ) . '">' . esc_html__( 'Settings', 'tellivar-front-desk' ) . '</a>' );
	return $links;
} );

function tellivar_desk_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$key = get_option( TELLIVAR_DESK_OPTION, '' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Tellivar Front Desk', 'tellivar-front-desk' ); ?></h1>
		<p><?php echo $key ? esc_html__( 'Key saved. After your site is verified, open it to check the desk.', 'tellivar-front-desk' ) : esc_html__( 'Paste the key of your desk, and it answers your visitors on every page.', 'tellivar-front-desk' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'tellivar_desk' ); ?>
			<table class="form-table" role="presentation"><tr>
				<th scope="row"><label for="tellivar_desk_key"><?php esc_html_e( 'Desk key', 'tellivar-front-desk' ); ?></label></th>
				<td><input id="tellivar_desk_key" name="<?php echo esc_attr( TELLIVAR_DESK_OPTION ); ?>" class="regular-text code" value="<?php echo esc_attr( $key ); ?>" autocomplete="off">
				<p class="description"><a href="https://tellivarai.com/desk" target="_blank" rel="noopener"><?php esc_html_e( 'Make a desk for this site', 'tellivar-front-desk' ); ?></a></p></td>
			</tr></table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/** Nothing is loaded from anywhere until a key was saved. */
add_action( 'wp_footer', function () {
	$key = get_option( TELLIVAR_DESK_OPTION, '' );
	if ( is_string( $key ) && preg_match( '/^[A-Za-z0-9_-]{16,64}$/D', $key ) ) {
		wp_print_script_tag( array( 'src' => 'https://tellivarai.com/desk.js', 'async' => true, 'referrerpolicy' => 'no-referrer', 'data-desk' => $key ) );
	}
} );
