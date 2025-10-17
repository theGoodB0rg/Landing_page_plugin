<?php
namespace CADW;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Returns the default settings for the welcome widget.
 *
 * @return array
 */
function get_default_settings() {
    return array(
        'welcome_title'   => __( 'Welcome Back!', 'cadw' ),
        'welcome_message' => __( 'Here are a few quick links to get you started today.', 'cadw' ),
        'quick_links'     => array(
            array(
                'label'   => __( 'Add New Post', 'cadw' ),
                'url'     => admin_url( 'post-new.php' ),
                'icon'    => 'dashicons-edit',
                'new_tab' => false,
            ),
            array(
                'label'   => __( 'Manage Pages', 'cadw' ),
                'url'     => admin_url( 'edit.php?post_type=page' ),
                'icon'    => 'dashicons-admin-page',
                'new_tab' => false,
            ),
            array(
                'label'   => __( 'View Site', 'cadw' ),
                'url'     => home_url(),
                'icon'    => 'dashicons-admin-site',
                'new_tab' => true,
            ),
        ),
    );
}

/**
 * Retrieves settings merged with defaults.
 *
 * @return array
 */
function get_settings() {
    $defaults = get_default_settings();
    $stored   = get_option( CADW_OPTION_NAME, array() );

    if ( ! is_array( $stored ) ) {
        $stored = array();
    }

    if ( empty( $stored['quick_links'] ) || ! is_array( $stored['quick_links'] ) ) {
        $stored['quick_links'] = array();
    }

    $stored['quick_links'] = array_map( __NAMESPACE__ . '\\sanitize_link_structure', $stored['quick_links'] );
    $stored['quick_links'] = array_values( array_filter( $stored['quick_links'] ) );

    $merged = wp_parse_args( $stored, $defaults );

    if ( empty( $merged['quick_links'] ) ) {
        $merged['quick_links'] = $defaults['quick_links'];
    }

    return $merged;
}

/**
 * Normalizes a single link item.
 *
 * @param array $link Raw link entry.
 * @return array
 */
function sanitize_link_structure( $link ) {
    if ( empty( $link ) || ! is_array( $link ) ) {
        return array();
    }

    if ( empty( $link['label'] ) || empty( $link['url'] ) ) {
        return array();
    }

    return array(
        'label'   => sanitize_text_field( $link['label'] ),
        'url'     => esc_url_raw( $link['url'] ),
        'icon'    => isset( $link['icon'] ) ? sanitize_html_class( $link['icon'] ) : '',
        'new_tab' => ! empty( $link['new_tab'] ),
    );
}
