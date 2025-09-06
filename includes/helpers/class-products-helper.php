<?php
namespace MPP\Helpers;

if ( ! defined( 'ABSPATH' ) ) exit;

class Products_Helper {

    /**
     * Retorna produtos relacionados ao post atual
     * @param int $limit Número máximo de produtos
     * @return array
     */
    public static function get_related_products( $limit = 3 ) {
        global $post;

        if ( ! $post ) return [];

        // 1. Pegar categorias do post atual
        $post_cats = wp_get_post_categories( $post->ID, [ 'fields' => 'all' ] );
        $cat_slugs = [];

        if ( ! empty( $post_cats ) ) {
            foreach ( $post_cats as $c ) {
                $cat_slugs[] = get_category( $c )->slug;
            }
        }

        // 2. Buscar produtos pela mesma categoria
        if ( ! empty( $cat_slugs ) ) {
            $args = [
                'post_type'      => 'product',
                'posts_per_page' => $limit,
                'tax_query'      => [
                    [
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => $cat_slugs,
                    ],
                ],
            ];

            $query = get_posts( $args );
            if ( $query ) {
                return self::map_products( $query );
            }
        }

        // 3. Fallback: categoria definida no painel
        $fallback_cat = get_option( 'mpp_fallback_category', '' );
        if ( $fallback_cat ) {
            $args = [
                'post_type'      => 'product',
                'posts_per_page' => $limit,
                'tax_query'      => [
                    [
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => $fallback_cat,
                    ],
                ],
            ];

            $query = get_posts( $args );
            if ( $query ) {
                return self::map_products( $query );
            }
        }

        // 4. Último recurso: produtos aleatórios
        $args = [
            'post_type'      => 'product',
            'posts_per_page' => $limit,
            'orderby'        => 'rand',
        ];
        $query = get_posts( $args );
        return self::map_products( $query );
    }

    /**
     * Retorna produtos por categoria específica
     * @param string $slug
     * @param int $limit
     * @return array
     */
    public static function get_products_by_category( $slug, $limit = 6 ) {
        $args = [
            'post_type'      => 'product',
            'posts_per_page' => $limit,
            'tax_query'      => [
                [
                    'taxonomy' => 'product_cat',
                    'field'    => 'slug',
                    'terms'    => $slug,
                ],
            ],
        ];

        $query = get_posts( $args );
        return self::map_products( $query );
    }

    /**
     * Mapeia objetos WP_Post/WC_Product em array com dados necessários
     * @param array $posts
     * @return array
     */
    private static function map_products( $posts ) {
        $products = [];
        foreach ( $posts as $p ) {
            $prod = wc_get_product( $p->ID );
            if ( ! $prod ) continue;

            $products[] = [
                'title' => $prod->get_name(),
                'image' => get_the_post_thumbnail_url( $prod->get_id(), 'medium' ),
                'price' => $prod->get_price_html(),
                'url'   => home_url( "/mpp-click/" . $prod->get_id() ) // redirecionamento seguro
            ];
        }
        return $products;
    }
}
