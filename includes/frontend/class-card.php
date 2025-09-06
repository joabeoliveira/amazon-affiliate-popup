<?php
namespace MPP\Frontend;

use MPP\Helpers\Products_Helper;

if ( ! defined( 'ABSPATH' ) ) exit;

class Card {

    public function init() {
        add_shortcode( 'mpp_card', [ $this, 'render_card' ] );
    }

    /**
     * Shortcode [mpp_card id="123"]
     */
    public function render_card( $atts ) {
        $atts = shortcode_atts( [
            'id' => 0,
        ], $atts, 'mpp_card' );

        $product_id = (int) $atts['id'];
        $product_data = [];

        if ( $product_id ) {
            $prod = wc_get_product( $product_id );
            if ( $prod ) {
                $product_data[] = [
                    'title' => $prod->get_name(),
                    'image' => get_the_post_thumbnail_url( $prod->get_id(), 'medium' ),
                    'price' => $prod->get_price_html(),
                    'url'   => home_url( "/mpp-click/" . $prod->get_id() )
                ];
            }
        }

        // Se não passou ID ou produto não existe, usar fallback
        if ( empty( $product_data ) ) {
            $product_data = Products_Helper::get_related_products( 1 );
        }

        if ( empty( $product_data ) ) return '';

        $p = $product_data[0];

        // Carregar CSS
        wp_enqueue_style( 'mpp-style', MPP_URL . 'assets/css/style.css', [], '1.0' );

        ob_start(); ?>
        <div class="mpp-card">
            <a href="<?php echo esc_url( $p['url'] ); ?>" target="_blank">
                <img src="<?php echo esc_url( $p['image'] ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>">
                <h4><?php echo esc_html( $p['title'] ); ?></h4>
                <span class="mpp-price"><?php echo $p['price']; ?></span>
                <button class="mpp-btn">Ver na Amazon</button>
            </a>
        </div>
        <?php
        return ob_get_clean();
    }
}
