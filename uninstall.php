<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

global $wpdb;
$table = $wpdb->prefix . 'mpp_clicks';

// Deletar tabela de cliques
$wpdb->query( "DROP TABLE IF EXISTS $table" );

// Remover opções do plugin
delete_option( 'mpp_affiliate_id' );
delete_option( 'mpp_fallback_category' );
delete_option( 'mpp_popup_enabled' );
delete_option( 'mpp_popup_delay' );
delete_option( 'mpp_banner_position' );
