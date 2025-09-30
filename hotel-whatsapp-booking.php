<?php
/*
Plugin Name: Hotel WhatsApp Booking
Description: Booking form that redirects to WhatsApp with selected details. Drop the [hotel_booking_form] shortcode anywhere (Elementor supported).
Version: 1.1.0
Author: Ahtisham
Text Domain: hotel-whatsapp-booking
*/

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'HWB_VER', '1.1.0' );
define( 'HWB_PATH', plugin_dir_path( __FILE__ ) );
define( 'HWB_URL', plugin_dir_url( __FILE__ ) );

// Activation: set default options if not present
register_activation_hook( __FILE__, function() {
    if ( false === get_option( 'hwb_whatsapp_number', false ) ) {
        add_option( 'hwb_whatsapp_number', '' );
    }
    if ( false === get_option( 'hwb_message_prefix', false ) ) {
        add_option( 'hwb_message_prefix', 'Hello, I want to check availability:' );
    }
} );

// Admin and frontend
require_once HWB_PATH . 'includes/class-hwb-admin.php';
require_once HWB_PATH . 'includes/class-hwb-frontend.php';

// Init
add_action( 'plugins_loaded', function() {
    new HWB_Admin();
    new HWB_Frontend();
} );