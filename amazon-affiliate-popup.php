<?php
/**
 * Plugin Name: Amazon Affiliate Popup V4.0
 * Description: Exibe cards, carrosséis, banners e popups com produtos do WooCommerce + relatórios de cliques.
 * Version: 4.0
 * Author: Joabe Antonio de Oliveira
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Definições de caminhos e URLs
define( 'MPP_PATH', plugin_dir_path( __FILE__ ) );
define( 'MPP_URL', plugin_dir_url( __FILE__ ) );

// ----------------------
// INCLUDES
// ----------------------

// Helpers
require_once MPP_PATH . 'includes/helpers/class-products-helper.php';

// Admin
require_once MPP_PATH . 'includes/admin/class-settings.php';
require_once MPP_PATH . 'includes/admin/class-reports.php';

// Frontend
require_once MPP_PATH . 'includes/frontend/class-card.php';
require_once MPP_PATH . 'includes/frontend/class-carousel.php';
require_once MPP_PATH . 'includes/frontend/class-grid.php';
require_once MPP_PATH . 'includes/frontend/class-popup.php';
require_once MPP_PATH . 'includes/frontend/class-banner.php';
require_once MPP_PATH . 'includes/frontend/class-redirect.php';

// ----------------------
// CRIAÇÃO DA TABELA DE CLIQUES
// ----------------------
register_activation_hook( __FILE__, function() {
    global $wpdb;
    $table = $wpdb->prefix . 'mpp_clicks';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        product_id BIGINT(20) UNSIGNED NOT NULL,
        clicked_at DATETIME NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
});

// ----------------------
// INICIALIZAÇÃO DAS CLASSES
// ----------------------
add_action( 'plugins_loaded', function() {
    // Admin
    if ( class_exists( '\MPP\Admin\Settings' ) ) {
        (new \MPP\Admin\Settings())->init();
    }
    if ( class_exists( '\MPP\Admin\Reports' ) ) {
        (new \MPP\Admin\Reports())->init();
    }

    // Frontend
    if ( class_exists( '\MPP\Frontend\Card' ) ) {
        (new \MPP\Frontend\Card())->init();
    }
    if ( class_exists( '\MPP\Frontend\Carousel' ) ) {
        (new \MPP\Frontend\Carousel())->init();
    }
    if ( class_exists( '\MPP\Frontend\Grid' ) ) {
        (new \MPP\Frontend\Grid())->init();
    }
    if ( class_exists( '\MPP\Frontend\Popup' ) ) {
        (new \MPP\Frontend\Popup())->init();
    }
    if ( class_exists( '\MPP\Frontend\Banner' ) ) {
        (new \MPP\Frontend\Banner())->init();
    }
    if ( class_exists( '\MPP\Frontend\Redirect' ) ) {
        (new \MPP\Frontend\Redirect())->init();
    }
});
