<?php
/**
 * Plugin Name: Villegas Under Construction
 * Description: Simple under construction mode.
 * Version: 1.0
 * Author: Antigravity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Add admin menu
add_action('admin_menu', 'vuc_add_admin_menu');
function vuc_add_admin_menu() {
    add_menu_page('Under Construction', 'Under Construction', 'manage_options', 'villegas-under-construction', 'vuc_settings_page', 'dashicons-hammer');
}

// Settings page content
function vuc_settings_page() {
    ?>
    <div class="wrap">
        <h1>Under Construction Settings</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('vuc_settings_group');
            do_settings_sections('villegas-under-construction');
            ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Enable Under Construction Mode</th>
                    <td>
                        <input type="checkbox" name="vuc_enabled" value="1" <?php checked(1, get_option('vuc_enabled'), true); ?> />
                        <p class="description">Check this box to show the "Site is under construction" message to non-logged-in users.</p>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Under Construction Message</th>
                    <td>
                        <input type="text" name="vuc_message" value="<?php echo esc_attr(get_option('vuc_message', 'Site is under construction')); ?>" class="regular-text" />
                        <p class="description">Enter the message to display to visitors.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// Register settings
add_action('admin_init', 'vuc_register_settings');
function vuc_register_settings() {
    register_setting('vuc_settings_group', 'vuc_enabled');
    register_setting('vuc_settings_group', 'vuc_message', 'sanitize_text_field');
}

// Handle the redirect/message
add_action('template_redirect', 'vuc_handle_construction_mode');
function vuc_handle_construction_mode() {
    // Check if mode is enabled
    if ( ! get_option('vuc_enabled') ) {
        return;
    }

    // Allow logged-in users to access the site
    if ( is_user_logged_in() ) {
        return;
    }

    // Display the message and exit
    $message = get_option('vuc_message', 'Site is under construction');
    wp_die(
        esc_html($message), 
        'Under Construction', 
        array( 'response' => 503 )
    );
}
