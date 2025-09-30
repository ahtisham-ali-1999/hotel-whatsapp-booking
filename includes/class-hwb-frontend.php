<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class HWB_Frontend {

    public function __construct() {
        add_shortcode( 'hotel_booking_form', [ $this, 'shortcode' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
    }

    public function register_assets() {
        wp_register_style( 'hwb-frontend', HWB_URL . 'assets/css/frontend.css', [], HWB_VER );
        wp_register_script( 'hwb-frontend', HWB_URL . 'assets/js/frontend.js', [], HWB_VER, true );

        // Localize defaults
        wp_localize_script( 'hwb-frontend', 'HWB', [
            'wa' => esc_js( get_option( 'hwb_whatsapp_number', '' ) ),
            'prefix' => esc_js( get_option( 'hwb_message_prefix', 'Hello, I want to check availability:' ) ),
        ] );
    }

    public function shortcode( $atts ) {
        $atts = shortcode_atts( [
            'nights_max'   => 30,
            'adults_max'   => 10,
            'children_max' => 10,
            'rooms_max'    => 10,
            'button_text'  => __( 'Check Availability!', 'hotel-whatsapp-booking' ),
        ], $atts, 'hotel_booking_form' );

        wp_enqueue_style( 'hwb-frontend' );
        wp_enqueue_script( 'hwb-frontend' );

        // Build select options
        $nights = $this->options_range( 1, intval( $atts['nights_max'] ), __( 'Night', 'hotel-whatsapp-booking' ) );
        $adults = $this->options_range( 1, intval( $atts['adults_max'] ), __( 'Adults', 'hotel-whatsapp-booking' ) );
        $children = $this->options_range( 0, intval( $atts['children_max'] ), __( 'Children', 'hotel-whatsapp-booking' ) );
        $rooms = $this->options_range( 1, intval( $atts['rooms_max'] ), __( 'Room', 'hotel-whatsapp-booking' ) );

        ob_start(); ?>
        <div class="hwb-wrap elementor-form">
            <form class="hwb-form" onsubmit="return false;">
                <div class="hwb-row">
                    <div class="hwb-field elementor-field-group">
                        <input type="date" class="hwb-date elementor-field elementor-size-sm" required aria-label="<?php esc_attr_e('Check-in date','hotel-whatsapp-booking'); ?>">
                    </div>
                    <div class="hwb-field elementor-field-group">
                        <select class="hwb-nights elementor-field elementor-select-wrapper elementor-size-sm" aria-label="<?php esc_attr_e('Nights','hotel-whatsapp-booking'); ?>">
                            <?php echo $nights; ?>
                        </select>
                    </div>
                    <div class="hwb-field elementor-field-group">
                        <select class="hwb-adults elementor-field elementor-select-wrapper elementor-size-sm" aria-label="<?php esc_attr_e('Adults','hotel-whatsapp-booking'); ?>">
                            <?php echo $adults; ?>
                        </select>
                    </div>
                    <div class="hwb-field elementor-field-group">
                        <select class="hwb-children elementor-field elementor-select-wrapper elementor-size-sm" aria-label="<?php esc_attr_e('Children','hotel-whatsapp-booking'); ?>">
                            <?php echo $children; ?>
                        </select>
                    </div>
                    <div class="hwb-field elementor-field-group">
                        <select class="hwb-rooms elementor-field elementor-select-wrapper elementor-size-sm" aria-label="<?php esc_attr_e('Rooms','hotel-whatsapp-booking'); ?>">
                            <?php echo $rooms; ?>
                        </select>
                    </div>
                    <div class="hwb-field elementor-field-group hwb-submit">
                        <a href="#" class="elementor-button elementor-size-sm elementor-button-primary hwb-submit-btn">
                            <span class="elementor-button-content-wrapper">
                                <span class="elementor-button-text"><?php echo esc_html( $atts['button_text'] ); ?></span>
                            </span>
                        </a>
                    </div>
                </div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

    private function options_range( $start, $end, $label ) {
        $out = '';
        for ( $i = $start; $i <= $end; $i++ ) {
            $text = $i . ' ' . $label;
            if ( $i !== 1 && $label !== __( 'Room', 'hotel-whatsapp-booking' ) ) {
                // crude pluralization for English-like labels (Adults, Children already plural)
                if ( $label === __( 'Night', 'hotel-whatsapp-booking' ) ) $text = $i . ' ' . __( 'Nights', 'hotel-whatsapp-booking' );
            }
            if ( $label === __( 'Room', 'hotel-whatsapp-booking' ) ) {
                $text = $i . ' ' . ( $i === 1 ? __( 'Room', 'hotel-whatsapp-booking' ) : __( 'Rooms', 'hotel-whatsapp-booking' ) );
            }
            $out .= '<option value="' . esc_attr( $text ) . '">' . esc_html( $text ) . '</option>';
        }
        return $out;
    }
}