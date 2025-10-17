<?php
/**
 * Plugin Name: Custom Admin Dashboard Welcome
 * Description: Adds a customizable welcome widget to the WordPress admin dashboard with quick links and messaging.
 * Version: 1.0.0
 * Author: thegoodB0rg
 * Text Domain: cadw
 *
 * @package Custom_Admin_Dashboard_Welcome
 */

defined( 'ABSPATH' ) || exit;

define( 'CADW_PLUGIN_VERSION', '1.0.0' );
define( 'CADW_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CADW_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CADW_OPTION_NAME', 'cadw_settings' );

require_once CADW_PLUGIN_DIR . 'includes/settings-helpers.php';
require_once CADW_PLUGIN_DIR . 'includes/class-cadw-dashboard-widget.php';
require_once CADW_PLUGIN_DIR . 'includes/class-cadw-settings-page.php';

/**
 * Loads the plugin textdomain.
 *
 * @return void
 */
function cadw_load_textdomain() {
    load_plugin_textdomain( 'cadw', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'cadw_load_textdomain' );

/**
 * Initializes plugin components.
 *
 * @return void
 */
function cadw_bootstrap() {
    $widget        = new \CADW\Dashboard_Widget();
    $settings_page = new \CADW\Settings_Page();

    $widget->register();
    $settings_page->register();
}
add_action( 'plugins_loaded', 'cadw_bootstrap', 20 );

/**
 * Activates plugin defaults on first run.
 *
 * @return void
 */
function cadw_activate() {
    if ( false === get_option( CADW_OPTION_NAME ) ) {
        add_option( CADW_OPTION_NAME, \CADW\get_default_settings() );
    }

    set_transient( 'cadw_activation_redirect', true, 30 );
}
register_activation_hook( __FILE__, 'cadw_activate' );

/**
 * Redirects site admins to the settings page after activation.
 *
 * @return void
 */
function cadw_maybe_redirect_to_settings() {
    if ( ! get_transient( 'cadw_activation_redirect' ) ) {
        return;
    }

    delete_transient( 'cadw_activation_redirect' );

    if ( wp_doing_ajax() || is_network_admin() || ! current_user_can( 'manage_options' ) ) {
        return;
    }

    wp_safe_redirect( admin_url( 'admin.php?page=' . \CADW\Settings_Page::PAGE_SLUG ) );
    exit;
}
add_action( 'admin_init', 'cadw_maybe_redirect_to_settings' );

/**
 * Adds a Settings shortcut link on the plugins list screen.
 *
 * @param array $links Existing action links.
 * @return array
 */
function cadw_plugin_action_links( $links ) {
    $settings_link = sprintf(
        '<a href="%s">%s</a>',
        esc_url( admin_url( 'admin.php?page=' . \CADW\Settings_Page::PAGE_SLUG ) ),
        esc_html__( 'Settings', 'cadw' )
    );

    array_unshift( $links, $settings_link );

    return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'cadw_plugin_action_links' );