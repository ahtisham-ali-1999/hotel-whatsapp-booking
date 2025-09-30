<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class HWB_Admin {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'menu' ] );
        add_action( 'admin_init', [ $this, 'settings' ] );
    }

    public function menu() {
        add_options_page(
            __( 'Hotel WhatsApp Booking', 'hotel-whatsapp-booking' ),
            __( 'WhatsApp Booking', 'hotel-whatsapp-booking' ),
            'manage_options',
            'hotel-whatsapp-booking',
            [ $this, 'page' ]
        );
    }

    public function settings() {
        register_setting( 'hwb_settings', 'hwb_whatsapp_number', [
            'type' => 'string',
            'sanitize_callback' => [ $this, 'sanitize_phone' ],
            'default' => ''
        ] );
        register_setting( 'hwb_settings', 'hwb_message_prefix', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => 'Hello, I want to check availability:'
        ] );

        add_settings_section( 'hwb_main', __( 'Main Settings', 'hotel-whatsapp-booking' ), function(){
            echo '<p>' . esc_html__( 'Enter the WhatsApp number and optional message prefix.', 'hotel-whatsapp-booking' ) . '</p>';
        }, 'hwb_settings' );

        add_settings_field( 'hwb_whatsapp_number', __( 'WhatsApp Number (with country code, digits only)', 'hotel-whatsapp-booking' ), function(){
            $val = get_option( 'hwb_whatsapp_number', '' );
            echo "<input type='text' name='hwb_whatsapp_number' value='" . esc_attr( $val ) . "' class='regular-text' placeholder='923001234567'>";
            echo '<p class="description">' . esc_html__( 'Example: 923001234567 for Pakistan. No plus sign or spaces.', 'hotel-whatsapp-booking' ) . '</p>';
        }, 'hwb_settings', 'hwb_main' );

        add_settings_field( 'hwb_message_prefix', __( 'Message Prefix', 'hotel-whatsapp-booking' ), function(){
            $val = get_option( 'hwb_message_prefix', 'Hello, I want to check availability:' );
            echo "<input type='text' name='hwb_message_prefix' value='" . esc_attr( $val ) . "' class='regular-text'>";
        }, 'hwb_settings', 'hwb_main' );
    }

    public function page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Hotel WhatsApp Booking', 'hotel-whatsapp-booking' ); ?></h1>
            <form method="post" action="options.php">
                <?php
                    settings_fields( 'hwb_settings' );
                    do_settings_sections( 'hwb_settings' );
                    submit_button();
                ?>
            </form>
            <hr/>
            <h2><?php esc_html_e( 'Usage', 'hotel-whatsapp-booking' ); ?></h2>
            <p><?php esc_html_e( 'Insert the shortcode', 'hotel-whatsapp-booking' ); ?> <code>[hotel_booking_form]</code> <?php esc_html_e( 'into any page or Elementor Shortcode widget.', 'hotel-whatsapp-booking' ); ?></p>
            <p><?php esc_html_e( 'Shortcode attributes (optional):', 'hotel-whatsapp-booking' ); ?> <code>nights_max</code>, <code>adults_max</code>, <code>children_max</code>, <code>rooms_max</code>. <?php esc_html_e( 'Example:', 'hotel-whatsapp-booking' ); ?> <code>[hotel_booking_form nights_max="30" adults_max="6"]</code></p>
        </div>
        <?php
    }

    public function sanitize_phone( $val ) {
        // Keep digits only
        return preg_replace( '/\D+/', '', $val );
    }
}