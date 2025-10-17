<?php
namespace CADW;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Dashboard_Widget {
    const WIDGET_ID = 'cadw_custom_welcome_widget';

    /**
     * Wires WordPress hooks for the dashboard widget.
     *
     * @return void
     */
    public function register() {
        add_action( 'wp_dashboard_setup', array( $this, 'register_widget' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
    }

    /**
     * Registers the dashboard widget.
     *
     * @return void
     */
    public function register_widget() {
        $settings = get_settings();

        wp_add_dashboard_widget(
            self::WIDGET_ID,
            esc_html( $settings['welcome_title'] ),
            array( $this, 'render_widget' )
        );
    }

    /**
     * Renders the welcome widget output.
     *
     * @return void
     */
    public function render_widget() {
        $settings = get_settings();
        $message  = wpautop( wp_kses_post( $settings['welcome_message'] ) );
        $links    = is_array( $settings['quick_links'] ) ? $settings['quick_links'] : array();

        echo '<div class="cadw-widget">';
        echo '<div class="cadw-widget__hero">';
        echo '<span class="cadw-widget__badge"><span class="dashicons dashicons-admin-site-alt3" aria-hidden="true"></span>' . esc_html__( 'Welcome Hub', 'cadw' ) . '</span>';
        echo '<div class="cadw-widget__message">' . $message . '</div>';
        echo '</div>';

        if ( ! empty( $links ) ) {
            echo '<div class="cadw-widget__section">';
            echo '<h3 class="cadw-widget__section-title">' . esc_html__( 'Quick actions', 'cadw' ) . '</h3>';
            echo '<ul class="cadw-widget__links">';

            foreach ( $links as $link ) {
                $this->render_link_item( $link );
            }

            echo '</ul>';
            echo '</div>';
        } else {
            echo '<p class="cadw-widget__empty">' . esc_html__( 'No quick links yet. Add some from the Welcome Widget settings.', 'cadw' ) . '</p>';
        }

        $this->render_footer();
        echo '</div>';
    }

    /**
     * Enqueues styling for the widget on the dashboard only.
     *
     * @param string $hook_suffix Current admin page hook.
     * @return void
     */
    public function enqueue_assets( $hook_suffix ) {
        if ( 'index.php' !== $hook_suffix ) {
            return;
        }

        wp_enqueue_style(
            'cadw-dashboard-widget',
            CADW_PLUGIN_URL . 'assets/css/dashboard-widget.css',
            array(),
            CADW_PLUGIN_VERSION
        );
    }

    /**
     * Renders a single quick link list item.
     *
     * @param array $link Sanitized link data.
     * @return void
     */
    private function render_link_item( $link ) {
        $label = isset( $link['label'] ) ? $link['label'] : '';
        $url   = isset( $link['url'] ) ? $link['url'] : '';
        $icon  = isset( $link['icon'] ) ? $link['icon'] : '';
        $new   = ! empty( $link['new_tab'] );

        if ( '' === $label || '' === $url ) {
            return;
        }

        $target = $new ? ' target="_blank" rel="noopener noreferrer"' : '';
        $icon_el = $icon
            ? '<span class="cadw-widget__link-icon dashicons ' . esc_attr( $icon ) . '" aria-hidden="true"></span>'
            : '<span class="cadw-widget__link-icon cadw-widget__link-icon--fallback dashicons dashicons-admin-links" aria-hidden="true"></span>';

        printf(
            '<li class="cadw-widget__link"><a href="%1$s" class="cadw-widget__anchor"%2$s>%3$s<span class="cadw-widget__link-label">%4$s</span><span class="cadw-widget__link-caret dashicons dashicons-arrow-right-alt2" aria-hidden="true"></span></a></li>',
            esc_url( $url ),
            $target,
            $icon_el,
            esc_html( $label )
        );
    }

    /**
     * Outputs the widget footer with a shortcut back to settings.
     *
     * @return void
     */
    private function render_footer() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        $settings_url = admin_url( 'admin.php?page=' . Settings_Page::PAGE_SLUG );

        echo '<footer class="cadw-widget__footer">';
        printf(
            '<a class="cadw-widget__footer-link" href="%1$s"><span class="dashicons dashicons-admin-generic" aria-hidden="true"></span>%2$s</a>',
            esc_url( $settings_url ),
            esc_html__( 'Update welcome widget content', 'cadw' )
        );
        echo '</footer>';
    }
}