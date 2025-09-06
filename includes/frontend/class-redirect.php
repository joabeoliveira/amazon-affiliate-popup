<?php
namespace MPP\Frontend;

if ( ! defined( 'ABSPATH' ) ) exit;

class Redirect {

    public function init() {
        add_action( 'init', [ $this, 'add_rewrite_rule' ] );
        add_action( 'template_redirect', [ $this, 'handle_redirect' ] );
    }

    // Criar regra de URL amigável
    public function add_rewrite_rule() {
        add_rewrite_rule( '^mpp-click/([0-9]+)/?', 'index.php?mpp_product_id=$matches[1]', 'top' );
        add_rewrite_tag( '%mpp_product_id%', '([0-9]+)' );
    }

    // Processar redirecionamento
    public function handle_redirect() {
        $product_id = get_query_var( 'mpp_product_id' );
        if ( ! $product_id ) return;

        global $wpdb;
        $table = $wpdb->prefix . 'mpp_clicks';

        // Registrar clique
        $wpdb->insert( $table, [
            'product_id' => $product_id,
            'clicked_at' => current_time( 'mysql' )
        ] );

        // Redirecionar para o link do produto
        $product = wc_get_product( $product_id );
        if ( $product ) {
            wp_redirect( $product->get_product_url() );
            exit;
        }

        // Fallback caso produto não exista
        wp_redirect( home_url() );
        exit;
    }
}
