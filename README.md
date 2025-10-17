# Custom Admin Dashboard Welcome

A WordPress plugin that adds a customizable welcome widget to the WordPress admin dashboard with quick links and messaging.

## Description

This plugin provides site administrators with a friendly, branded welcome panel on the WordPress dashboard. The welcome widget displays:

- A customizable title and welcome message
- Quick action links for common admin tasks
- Beautiful gradient design with modern styling
- Responsive layout that works on all devices

## Features

- **Customizable Welcome Message**: Add a friendly greeting with rich text formatting support
- **Quick Links Management**: Add up to 10 quick action links with custom icons and labels
- **Open in New Tab**: Option to open links in new tabs
- **Dashicons Support**: Use any WordPress Dashicon for visual cues
- **Easy Settings Page**: Intuitive admin interface for configuration
- **Responsive Design**: Works seamlessly on desktop and mobile admin interfaces

## Installation

1. Upload the `custom-admin-dashboard-welcome` folder to `/wp-content/plugins/`
2. Activate the plugin through the Plugins menu in WordPress
3. Navigate to the "Welcome Widget" settings page to customize

## Usage

### Basic Setup

1. Go to **Welcome Widget** in the main admin menu
2. Edit the widget title (e.g., "Welcome Back!" or "Good Morning!")
3. Craft your welcome message using the rich text editor
4. Add quick links that your team uses most frequently
5. Click **Save Changes**

### Quick Links

- **Label**: The text displayed for the link
- **URL**: The destination URL (can be internal or external)
- **Dashicon**: WordPress icon class (e.g., `dashicons-edit`, `dashicons-admin-page`)
- **Open in New Tab**: Check to open the link in a new browser tab

## Settings

All plugin settings are stored in the WordPress options table under the `cadw_settings` key.

### Default Settings

```php
array(
    'welcome_title'   => 'Welcome Back!',
    'welcome_message' => 'Here are a few quick links to get you started today.',
    'quick_links'     => array(
        array(
            'label'   => 'Add New Post',
            'url'     => admin_url( 'post-new.php' ),
            'icon'    => 'dashicons-edit',
            'new_tab' => false,
        ),
        // ... more default links
    ),
)
```

## Requirements

- WordPress 5.0 or higher
- PHP 7.2 or higher

## Author

**theGoodB0rg**

## Version

1.0.0

## License

GPL v2 or later

## Support

For issues or feature requests, please contact the plugin author.
