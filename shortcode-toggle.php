<?php
/**
 * Plugin Name: Shortcode Toggle OOP
 * Description: A professional OOP-based plugin to control shortcode input visibility via an admin toggle.
 * Version: 1.2
 * Author: Muslim khan
 */

// Prevent direct access to the file
if ( ! defined( 'ABSPATH' ) ) exit;

class ShortcodeToggleOOP {

    // Define the option name for the database
    private $option_name = 'sto_input_status';

    /**
     * Constructor to initialize hooks
     */
    public function __construct() {
        // Register Admin Menu and Settings
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);

        // Register the Shortcode
        add_shortcode('user_input_form', [$this, 'render_shortcode']);
    }

    /**
     * Add the menu page to the WordPress Admin Sidebar
     */
    public function add_admin_menu() {
        add_menu_page(
            'Shortcode Control',      // Page Title
            'Shortcode OOP',          // Menu Title
            'manage_options',         // Capability required
            'shortcode-oop-settings', // Menu Slug
            [$this, 'settings_page_html'], // Callback function
            'dashicons-visibility'    // Icon
        );
    }

    /**
     * Register the setting to allow WordPress to handle data saving
     */
    public function register_settings() {
        register_setting('sto_settings_group', $this->option_name);
    }

    /**
     * Render the Admin Settings Page HTML
     */
    public function settings_page_html() {
        ?>
        <div class="wrap">
            <h1>Shortcode Input Control (OOP)</h1>
            <form method="post" action="options.php">
                <?php 
                settings_fields('sto_settings_group');
                $status = get_option($this->option_name);
                ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Enable Name & Email Fields?</th>
                        <td>
                            <label class="sto-switch">
                                <input type="checkbox" name="<?php echo $this->option_name; ?>" value="1" <?php checked(1, $status); ?>>
                                <span class="sto-slider"></span>
                            </label>
                            <p class="description">If disabled, the input fields will be hidden from the shortcode output.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Shortcode usage:</th>
                        <td><code>[user_input_form]</code></td>
                    </tr>
                </table>
                <?php submit_button('Save Settings'); ?>
            </form>
        </div>

        <style>
            /* Toggle Switch CSS */
            .sto-switch { position: relative; display: inline-block; width: 50px; height: 26px; }
            .sto-switch input { opacity: 0; width: 0; height: 0; }
            .sto-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
            .sto-slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
            input:checked + .sto-slider { background-color: #00a32a; }
            input:checked + .sto-slider:before { transform: translateX(24px); }
        </style>
        <?php
    }

    /**
     * Render the Shortcode [user_input_form]
     */
    public function render_shortcode() {
        // Fetch the current toggle status from database
        $status = get_option($this->option_name);

        // If toggle is ON (status is 1), show the input fields
        if ($status == 1) {
            ob_start(); // Start Output Buffering
            ?>
            <div class="sto-form-container" style="border: 2px solid #eee; padding: 20px; border-radius: 8px; max-width: 350px;">
                <div style="margin-bottom: 10px;">
                    <label>Full Name:</label><br>
                    <input type="text" name="user_name" style="width: 100%; padding: 5px;">
                </div>
                <div style="margin-bottom: 10px;">
                    <label>Email Address:</label><br>
                    <input type="email" name="user_email" style="width: 100%; padding: 5px;">
                </div>
                <button type="submit" style="background: #00a32a; color: #fff; border: none; padding: 8px 15px; cursor: pointer;">Submit</button>
            </div>
            <?php
            return ob_get_clean(); // Return the buffered HTML content
        }

        // If toggle is OFF, return a message or empty string
        return '<p><em>Input fields are currently disabled by the administrator.</em></p>';
    }
}

// Instantiate the class to activate the plugin logic
new ShortcodeToggleOOP();