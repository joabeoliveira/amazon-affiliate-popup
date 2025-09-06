<?php
namespace MPP\Admin;

if ( ! defined( 'ABSPATH' ) ) exit;

class Settings {

    public function init() {
        add_action( 'admin_menu', [ $this, 'add_menu' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
    }

    public function add_menu() {
        add_options_page(
            'Configurações Produtos',
            'Produtos Afiliados',
            'manage_options',
            'mpp-settings',
            [ $this, 'render_settings_page' ]
        );
    }

    public function register_settings() {
        // Registrar opções
        register_setting( 'mpp_settings_group', 'mpp_affiliate_id' );
        register_setting( 'mpp_settings_group', 'mpp_fallback_category' );
        register_setting( 'mpp_settings_group', 'mpp_popup_enabled' );
        register_setting( 'mpp_settings_group', 'mpp_popup_delay' );
        register_setting( 'mpp_settings_group', 'mpp_banner_position' );

        add_settings_section( 'mpp_main_section', 'Configurações Gerais', null, 'mpp-settings' );

        // ID de afiliado
        add_settings_field(
            'mpp_affiliate_id',
            'ID de Afiliado Amazon',
            [ $this, 'field_affiliate_id' ],
            'mpp-settings',
            'mpp_main_section'
        );

        // Categoria fallback
        add_settings_field(
            'mpp_fallback_category',
            'Categoria Fallback',
            [ $this, 'field_fallback_category' ],
            'mpp-settings',
            'mpp_main_section'
        );

        // Ativar popup
        add_settings_field(
            'mpp_popup_enabled',
            'Ativar Popup',
            [ $this, 'field_popup_enabled' ],
            'mpp-settings',
            'mpp_main_section'
        );

        // Tempo popup
        add_settings_field(
            'mpp_popup_delay',
            'Tempo para Exibir (segundos)',
            [ $this, 'field_popup_delay' ],
            'mpp-settings',
            'mpp_main_section'
        );

        // Posição do banner
        add_settings_field(
            'mpp_banner_position',
            'Posição do Banner',
            [ $this, 'field_banner_position' ],
            'mpp-settings',
            'mpp_main_section'
        );
    }

    // ---------------- Campos ----------------

    public function field_affiliate_id() {
        $value = get_option( 'mpp_affiliate_id', '' );
        echo '<input type="text" name="mpp_affiliate_id" value="' . esc_attr( $value ) . '" class="regular-text">';
        echo '<p class="description">Informe seu ID de afiliado Amazon.</p>';
    }

    public function field_fallback_category() {
        $value = get_option( 'mpp_fallback_category', '' );

        $terms = get_terms( [
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
        ] );

        echo '<select name="mpp_fallback_category">';
        echo '<option value="">-- Nenhuma (usar produtos aleatórios) --</option>';
        foreach ( $terms as $term ) {
            $selected = selected( $value, $term->slug, false );
            echo '<option value="' . esc_attr( $term->slug ) . '" ' . $selected . '>' . esc_html( $term->name ) . '</option>';
        }
        echo '</select>';
        echo '<p class="description">Categoria usada se não houver produtos relacionados ao post.</p>';
    }

    public function field_popup_enabled() {
        $value = get_option( 'mpp_popup_enabled', '0' );
        echo '<input type="checkbox" name="mpp_popup_enabled" value="1" ' . checked(1, $value, false) . '> Ativar popup automático';
    }

    public function field_popup_delay() {
        $value = get_option( 'mpp_popup_delay', '10' );
        echo '<input type="number" name="mpp_popup_delay" value="' . esc_attr( $value ) . '" min="3" max="60">';
        echo '<p class="description">Defina após quantos segundos o popup deve aparecer.</p>';
    }

    public function field_banner_position() {
        $value = get_option( 'mpp_banner_position', 'end' );
        ?>
        <select name="mpp_banner_position">
            <option value="start" <?php selected( $value, 'start' ); ?>>Início do artigo</option>
            <option value="middle" <?php selected( $value, 'middle' ); ?>>Meio do artigo</option>
            <option value="end" <?php selected( $value, 'end' ); ?>>Fim do artigo</option>
        </select>
        <p class="description">Defina onde o banner será inserido dentro do post.</p>
        <?php
    }

    // ---------------- Renderizar página ----------------

    public function render_settings_page() { ?>
        <div class="wrap">
            <h1>Configurações - Produtos Afiliados</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( 'mpp_settings_group' );
                do_settings_sections( 'mpp-settings' );
                submit_button();
                ?>
            </form>
        </div>
    <?php }
}
