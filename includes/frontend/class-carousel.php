<?php
namespace MPP\Frontend;

use MPP\Helpers\Products_Helper;

if ( ! defined( 'ABSPATH' ) ) exit;

class Carousel {

    public function init() {
        add_shortcode( 'mpp_carousel', [ $this, 'render_carousel' ] );
    }

    /**
     * Shortcode [mpp_carousel categoria="slug" quantidade="5"]
     */
    public function render_carousel( $atts ) {
        $atts = shortcode_atts( [
            'categoria' => '',
            'quantidade'=> 5,
        ], $atts, 'mpp_carousel' );

        $products = [];

        if ( ! empty( $atts['categoria'] ) ) {
            $products = Products_Helper::get_products_by_category( $atts['categoria'], $atts['quantidade'] );
        }

        // Fallback para produtos relacionados ou aleatórios
        if ( empty( $products ) ) {
            $products = Products_Helper::get_related_products( $atts['quantidade'] );
        }

        if ( empty( $products ) ) return '';

        // Carregar CSS
        wp_enqueue_style( 'mpp-style', MPP_URL . 'assets/css/style.css', [], '1.0' );

        ob_start(); ?>
        <div class="mpp-carousel">
            <?php foreach ( $products as $p ): ?>
                <div class="mpp-carousel-item">
                    <a href="<?php echo esc_url( $p['url'] ); ?>" target="_blank">
                        <img src="<?php echo esc_url( $p['image'] ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>">
                        <h4><?php echo esc_html( $p['title'] ); ?></h4>
                        <span class="mpp-price"><?php echo $p['price']; ?></span>
                        <button class="mpp-btn">Ver na Amazon</button>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
