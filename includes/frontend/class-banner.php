<?php
namespace MPP\Frontend;

use MPP\Helpers\Products_Helper;

if ( ! defined( 'ABSPATH' ) ) exit;

class Banner {

    public function init() {
        add_filter( 'the_content', [ $this, 'inject_banner' ] );
    }

    public function inject_banner( $content ) {
        if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
            return $content;
        }

        $position = get_option( 'mpp_banner_position', 'end' );
        $products = Products_Helper::get_related_products( 1 );

        if ( empty( $products ) ) return $content;

        $p = $products[0];

        // Carregar CSS
        wp_enqueue_style( 'mpp-style', MPP_URL . 'assets/css/style.css', [], '1.0' );

        $banner = '
        <div class="mpp-banner">
            <a href="' . esc_url( $p['url'] ) . '" target="_blank">
                <img src="' . esc_url( $p['image'] ) . '" alt="' . esc_attr( $p['title'] ) . '">
                <div class="mpp-banner-info">
                    <h4>' . esc_html( $p['title'] ) . '</h4>
                    <span class="mpp-price">' . $p['price'] . '</span>
                    <button class="mpp-btn">Ver na Amazon</button>
                </div>
            </a>
        </div>';

        switch ( $position ) {
            case 'start':
                return $banner . $content;
            case 'middle':
                $paragraphs = explode( '</p>', $content );
                $middle = floor( count( $paragraphs ) / 2 );
                array_splice( $paragraphs, $middle, 0, $banner );
                return implode( '</p>', $paragraphs );
            case 'end':
            default:
                return $content . $banner;
        }
    }
}
