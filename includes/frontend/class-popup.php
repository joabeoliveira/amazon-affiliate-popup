<?php
namespace MPP\Frontend;

use MPP\Helpers\Products_Helper;

if ( ! defined( 'ABSPATH' ) ) exit;

class Popup {

    public function init() {
        add_action( 'wp_footer', [ $this, 'render_popup' ] );
    }

    public function render_popup() {
        $enabled = get_option( 'mpp_popup_enabled', '0' );
        $delay   = (int) get_option( 'mpp_popup_delay', 10 );

        if ( $enabled !== '1' ) return;

        $products = Products_Helper::get_related_products( 1 );
        if ( empty( $products ) ) return;

        $p = $products[0];

        // Carregar CSS e JS
        wp_enqueue_style( 'mpp-style', MPP_URL . 'assets/css/style.css', [], '1.0' );
        wp_enqueue_script( 'mpp-popup', MPP_URL . 'assets/js/popup.js', [], '1.0', true );

        // Passar tempo para JS
        wp_localize_script( 'mpp-popup', 'mppPopup', [ 'delay' => $delay ] );

        ?>
        <div id="mpp-popup" class="mpp-popup">
            <div class="mpp-popup-content">
                <span id="mpp-close">&times;</span>
                <a href="<?php echo esc_url( $p['url'] ); ?>" target="_blank">
                    <img src="<?php echo esc_url( $p['image'] ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>">
                    <h4><?php echo esc_html( $p['title'] ); ?></h4>
                    <span class="mpp-price"><?php echo $p['price']; ?></span>
                    <button class="mpp-btn">Ver na Amazon</button>
                </a>
            </div>
        </div>
        <?php
    }
}
