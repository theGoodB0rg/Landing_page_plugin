<?php
namespace CADW;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Settings_Page {
    const PAGE_SLUG       = 'cadw-dashboard-welcome';
    const OPTION_GROUP    = 'cadw_settings_group';
    const MENU_CAPABILITY = 'manage_options';

    /**
     * Holds the page hooks for enqueue lookups.
     *
     * @var array
     */
    private $page_hooks = array();

    /**
     * Hooks admin related actions for the settings page.
     *
     * @return void
     */
    public function register() {
        add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
    }

    /**
     * Adds the settings page as a top-level menu item.
     *
     * @return void
     */
    public function add_menu_page() {
        $hooks = array();

        $hooks[] = add_menu_page(
            __( 'Custom Admin Dashboard Welcome', 'cadw' ),
            __( 'Welcome Widget', 'cadw' ),
            self::MENU_CAPABILITY,
            self::PAGE_SLUG,
            array( $this, 'render_page' ),
            'dashicons-welcome-widgets-menus',
            58
        );

        $hooks[] = add_submenu_page(
            self::PAGE_SLUG,
            __( 'Welcome Widget Settings', 'cadw' ),
            __( 'Settings', 'cadw' ),
            self::MENU_CAPABILITY,
            self::PAGE_SLUG,
            array( $this, 'render_page' )
        );

        $hooks = array_filter( $hooks );
        $this->page_hooks = array_unique( array_merge( $this->page_hooks, $hooks ) );

        foreach ( $hooks as $hook ) {
            add_action( 'load-' . $hook, array( $this, 'add_help_tab' ) );
        }
    }

    /**
     * Registers the settings and sections displayed on the page.
     *
     * @return void
     */
    public function register_settings() {
        register_setting(
            self::OPTION_GROUP,
            CADW_OPTION_NAME,
            array(
                'type'              => 'array',
                'sanitize_callback' => array( $this, 'sanitize_settings' ),
                'default'           => get_default_settings(),
            )
        );

        add_settings_section(
            'cadw_general_section',
            __( 'Welcome Content', 'cadw' ),
            array( $this, 'render_general_section_intro' ),
            self::PAGE_SLUG
        );

        add_settings_field(
            'cadw_welcome_title',
            __( 'Widget Title', 'cadw' ),
            array( $this, 'render_title_field' ),
            self::PAGE_SLUG,
            'cadw_general_section'
        );

        add_settings_field(
            'cadw_welcome_message',
            __( 'Welcome Message', 'cadw' ),
            array( $this, 'render_message_field' ),
            self::PAGE_SLUG,
            'cadw_general_section'
        );

        add_settings_section(
            'cadw_links_section',
            __( 'Quick Links', 'cadw' ),
            array( $this, 'render_links_section_intro' ),
            self::PAGE_SLUG
        );

        add_settings_field(
            'cadw_quick_links',
            __( 'Links', 'cadw' ),
            array( $this, 'render_links_field' ),
            self::PAGE_SLUG,
            'cadw_links_section'
        );
    }

    /**
     * Sanitizes settings before persistence.
     *
     * @param array $settings Raw settings payload from the form submission.
     * @return array
     */
    public function sanitize_settings( $settings ) {
        $defaults = get_default_settings();
        $result   = array(
            'welcome_title'   => $defaults['welcome_title'],
            'welcome_message' => $defaults['welcome_message'],
            'quick_links'     => $defaults['quick_links'],
        );

        if ( ! is_array( $settings ) ) {
            return $result;
        }

        if ( isset( $settings['welcome_title'] ) ) {
            $result['welcome_title'] = sanitize_text_field( $settings['welcome_title'] );
        }

        if ( isset( $settings['welcome_message'] ) ) {
            $result['welcome_message'] = wp_kses_post( $settings['welcome_message'] );
        }

        if ( ! empty( $settings['quick_links'] ) && is_array( $settings['quick_links'] ) ) {
            $links = array();

            foreach ( $settings['quick_links'] as $link ) {
                $sanitized = sanitize_link_structure( $link );

                if ( empty( $sanitized ) ) {
                    continue;
                }

                $links[] = $sanitized;

                if ( count( $links ) >= 10 ) {
                    break; // Prevent unbounded growth.
                }
            }

            if ( ! empty( $links ) ) {
                $result['quick_links'] = $links;
            }
        }

        return $result;
    }

    /**
     * Renders intro copy for the welcome content section.
     *
     * @return void
     */
    public function render_general_section_intro() {
        echo '<p>' . esc_html__( 'Customize the heading and greeting displayed in the dashboard widget.', 'cadw' ) . '</p>';
    }

    /**
     * Renders intro copy for the links section.
     *
     * @return void
     */
    public function render_links_section_intro() {
        echo '<p>' . esc_html__( 'Add quick access links for your site managers. Use the Add link button to include additional shortcuts.', 'cadw' ) . '</p>';
    }

    /**
     * Output the field markup for the widget title.
     *
     * @return void
     */
    public function render_title_field() {
        $settings = get_settings();
        ?>
        <input type="text" name="<?php echo esc_attr( CADW_OPTION_NAME . '[welcome_title]' ); ?>" value="<?php echo esc_attr( $settings['welcome_title'] ); ?>" class="regular-text" />
        <p class="description"><?php esc_html_e( 'This text appears as the widget headline.', 'cadw' ); ?></p>
        <?php
    }

    /**
     * Output the field markup for the widget message.
     *
     * @return void
     */
    public function render_message_field() {
        $settings = get_settings();

        wp_editor(
            $settings['welcome_message'],
            'cadw_welcome_message',
            array(
                'textarea_name' => CADW_OPTION_NAME . '[welcome_message]',
                'textarea_rows' => 6,
                'media_buttons' => false,
                'teeny'         => true,
                'quicktags'     => false,
            )
        );

        echo '<p class="description">' . esc_html__( 'Keep it short and friendly. Basic formatting is supported.', 'cadw' ) . '</p>';
    }

    /**
     * Output the quick links field markup.
     *
     * @return void
     */
    public function render_links_field() {
        $settings = get_settings();
        $links    = $settings['quick_links'];
        ?>
        <div class="cadw-links" data-cadw-links>
            <?php foreach ( $links as $index => $link ) : ?>
                <?php $this->render_single_link_row( $index, $link ); ?>
            <?php endforeach; ?>
        </div>
        <p>
            <button type="button" class="button button-secondary" data-cadw-add-link>
                <?php esc_html_e( 'Add link', 'cadw' ); ?>
            </button>
        </p>
        <template id="cadw-link-template">
            <?php $this->render_single_link_row( '__index__', array( 'label' => '', 'url' => '', 'icon' => '', 'new_tab' => false ) ); ?>
        </template>
        <p class="description"><?php esc_html_e( 'Use Dashicons class names for icons, e.g. dashicons-admin-site. Leave blank to omit.', 'cadw' ); ?></p>
        <?php
    }

    /**
     * Renders a single quick link row.
     *
     * @param int|string $index Array index for the link.
     * @param array      $link  Link data.
     * @return void
     */
    private function render_single_link_row( $index, $link ) {
        $label = isset( $link['label'] ) ? $link['label'] : '';
        $url   = isset( $link['url'] ) ? $link['url'] : '';
        $icon  = isset( $link['icon'] ) ? $link['icon'] : '';
        $new   = ! empty( $link['new_tab'] );
        ?>
        <div class="cadw-link" data-cadw-link-row>
            <div class="cadw-link__fields">
                <label>
                    <span class="cadw-link__label"><?php esc_html_e( 'Label', 'cadw' ); ?></span>
                    <input type="text" name="<?php echo esc_attr( CADW_OPTION_NAME . '[quick_links][' . $index . '][label]' ); ?>" value="<?php echo esc_attr( $label ); ?>" class="regular-text" />
                </label>
                <label>
                    <span class="cadw-link__label"><?php esc_html_e( 'URL', 'cadw' ); ?></span>
                    <input type="url" name="<?php echo esc_attr( CADW_OPTION_NAME . '[quick_links][' . $index . '][url]' ); ?>" value="<?php echo esc_attr( $url ); ?>" class="regular-text" />
                </label>
                <label>
                    <span class="cadw-link__label"><?php esc_html_e( 'Dashicon', 'cadw' ); ?></span>
                    <input type="text" name="<?php echo esc_attr( CADW_OPTION_NAME . '[quick_links][' . $index . '][icon]' ); ?>" value="<?php echo esc_attr( $icon ); ?>" class="regular-text" />
                </label>
            </div>
            <div class="cadw-link__actions">
                <label class="cadw-link__checkbox">
                    <input type="checkbox" name="<?php echo esc_attr( CADW_OPTION_NAME . '[quick_links][' . $index . '][new_tab]' ); ?>" value="1"<?php checked( $new ); ?> />
                    <?php esc_html_e( 'Open in new tab', 'cadw' ); ?>
                </label>
                <button type="button" class="button-link-delete" data-cadw-remove-link>
                    <?php esc_html_e( 'Remove', 'cadw' ); ?>
                </button>
            </div>
        </div>
        <?php
    }

    /**
     * Renders the full settings page.
     *
     * @return void
     */
    public function render_page() {
        if ( ! current_user_can( self::MENU_CAPABILITY ) ) {
            return;
        }
        ?>
        <div class="wrap cadw-settings">
            <h1><?php esc_html_e( 'Custom Admin Dashboard Welcome', 'cadw' ); ?></h1>
            <p class="cadw-settings__intro"><?php esc_html_e( 'This plugin adds a friendly welcome panel to your WordPress dashboard. Update the text and shortcuts below to keep your team focused on the right next steps.', 'cadw' ); ?></p>
            <ol class="cadw-settings__steps">
                <li><?php esc_html_e( 'Adjust the widget title to match your tone of voice.', 'cadw' ); ?></li>
                <li><?php esc_html_e( 'Craft a short welcome message with the editor; formatting like bold or links is supported.', 'cadw' ); ?></li>
                <li><?php esc_html_e( 'Configure quick links for the tasks you want admins to jump into, then click Save Changes.', 'cadw' ); ?></li>
            </ol>
            <form action="options.php" method="post">
                <?php
                settings_fields( self::OPTION_GROUP );
                do_settings_sections( self::PAGE_SLUG );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Adds contextual help to the settings screen.
     *
     * @return void
     */
    public function add_help_tab() {
        $screen = get_current_screen();

        if ( ! $screen ) {
            return;
        }

        $screen->add_help_tab(
            array(
                'id'      => 'cadw-overview',
                'title'   => __( 'Overview', 'cadw' ),
                'content' => '<p>' . esc_html__( 'Use the Welcome Widget settings to tailor the dashboard greeting and provide quick access to important admin tasks.', 'cadw' ) . '</p>'
                    . '<ol><li>' . esc_html__( 'Set a welcoming headline that reflects your brand voice.', 'cadw' ) . '</li>'
                    . '<li>' . esc_html__( 'Keep the message concise: call out news, priorities, or tone-setting notes.', 'cadw' ) . '</li>'
                    . '<li>' . esc_html__( 'Add links for the most common workflows. Use Dashicons classes to include visual cues.', 'cadw' ) . '</li></ol>',
            )
        );

        $screen->set_help_sidebar(
            '<p><strong>' . esc_html__( 'Need ideas?', 'cadw' ) . '</strong> ' . esc_html__( 'Link to things like team SOPs, analytics dashboards, or onboarding docs to speed up daily workflows.', 'cadw' ) . '</p>'
        );
    }

    /**
     * Enqueues scripts and styles for the settings interface.
     *
     * @param string $hook Current admin page hook suffix.
     * @return void
     */
    public function enqueue_assets( $hook ) {
        if ( empty( $this->page_hooks ) || ! in_array( $hook, $this->page_hooks, true ) ) {
            return;
        }

        wp_enqueue_style(
            'cadw-settings',
            CADW_PLUGIN_URL . 'assets/css/settings-page.css',
            array(),
            CADW_PLUGIN_VERSION
        );

        wp_enqueue_script(
            'cadw-settings',
            CADW_PLUGIN_URL . 'assets/js/settings-page.js',
            array(),
            CADW_PLUGIN_VERSION,
            true
        );
    }
}