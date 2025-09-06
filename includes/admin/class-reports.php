<?php
namespace MPP\Admin;

if ( ! defined( 'ABSPATH' ) ) exit;

class Reports {

    public function init() {
        add_action( 'admin_menu', [ $this, 'add_menu' ] );
    }

    public function add_menu() {
        add_submenu_page(
            'options-general.php',      // colocar dentro de "Configurações"
            'Relatórios de Cliques',
            'Relatórios',
            'manage_options',
            'mpp-reports',
            [ $this, 'render_reports_page' ]
        );
    }

    public function render_reports_page() {
        global $wpdb;
        $table = $wpdb->prefix . 'mpp_clicks';

        // Cliques por dia
        $daily = $wpdb->get_results("
            SELECT DATE(clicked_at) as day, COUNT(*) as total
            FROM $table
            GROUP BY DATE(clicked_at)
            ORDER BY day ASC
        ");

        // Top produtos
        $top = $wpdb->get_results("
            SELECT product_id, COUNT(*) as total
            FROM $table
            GROUP BY product_id
            ORDER BY total DESC
            LIMIT 5
        ");

        $days = [];
        $dayCounts = [];
        foreach ( $daily as $row ) {
            $days[] = $row->day;
            $dayCounts[] = $row->total;
        }

        $products = [];
        $productCounts = [];
        foreach ( $top as $row ) {
            $prod = wc_get_product( $row->product_id );
            if ( $prod ) {
                $products[] = $prod->get_name();
                $productCounts[] = $row->total;
            }
        }

        // Carregar Chart.js
        wp_enqueue_script( 'chartjs', 'https://cdn.jsdelivr.net/npm/chart.js', [], '4.4.1', true );

        ?>
        <div class="wrap">
            <h1>Relatórios de Cliques</h1>

            <h2>📈 Evolução de Cliques por Dia</h2>
            <canvas id="mppChartDaily" height="120"></canvas>

            <h2>🏆 Top 5 Produtos Mais Clicados</h2>
            <canvas id="mppChartProducts" height="120"></canvas>

            <script>
            document.addEventListener("DOMContentLoaded", function() {
                const ctxDaily = document.getElementById('mppChartDaily');
                new Chart(ctxDaily, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($days); ?>,
                        datasets: [{
                            label: 'Cliques por dia',
                            data: <?php echo json_encode($dayCounts); ?>,
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            tension: 0.3,
                            fill: true
                        }]
                    }
                });

                const ctxProducts = document.getElementById('mppChartProducts');
                new Chart(ctxProducts, {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($products); ?>,
                        datasets: [{
                            label: 'Cliques por produto',
                            data: <?php echo json_encode($productCounts); ?>,
                            backgroundColor: 'rgba(255, 159, 64, 0.7)',
                            borderColor: 'rgba(255, 159, 64, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        scales: { x: { beginAtZero: true } }
                    }
                });
            });
            </script>
        </div>
        <?php
    }
}
