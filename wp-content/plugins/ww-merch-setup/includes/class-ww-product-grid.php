<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class WW_Product_Grid {
    public static function init() {
        add_shortcode( 'ww_products', array( __CLASS__, 'render' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_styles' ) );
    }

    public static function enqueue_styles() {
        wp_enqueue_style( 'ww-homepage', WW_SETUP_URL . 'assets/homepage.css', array(), time() );
    }

    public static function render( $atts ) {
        if ( ! class_exists( 'WooCommerce' ) ) return '';

        $atts = shortcode_atts( array(
            'type'    => 'recent',
            'limit'   => 8,
            'columns' => 4,
        ), $atts, 'ww_products' );

        $args = array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => $atts['limit'],
            'fields'         => 'ids',
        );

        switch ( $atts['type'] ) {
            case 'best_selling':
                $args['meta_key'] = 'total_sales';
                $args['orderby']  = 'meta_value_num';
                $args['order']    = 'DESC';
                break;
            case 'sale':
                $args['post__in'] = array_merge( array(0), wc_get_product_ids_on_sale() );
                $args['orderby']  = 'date';
                $args['order']    = 'DESC';
                break;
            case 'featured':
                $args['tax_query'] = array( array(
                    'taxonomy' => 'product_visibility',
                    'field'    => 'name',
                    'terms'    => 'featured',
                ) );
                $args['orderby'] = 'date';
                $args['order']   = 'DESC';
                break;
            default:
                $args['orderby'] = 'date';
                $args['order']   = 'DESC';
                break;
        }

        $query = new WP_Query( $args );
        $ids   = $query->posts;

        if ( empty( $ids ) ) {
            return '<p style="text-align:center;color:#999;">Chưa có sản phẩm.</p>';
        }

        ob_start();
        ?>
        <div class="ww-pg-wrap">
        <?php foreach ( $ids as $pid ) :
            $product = wc_get_product( $pid );
            if ( ! $product || ! $product->is_visible() ) continue;

            $img_url     = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' );
            $placeholder = wc_placeholder_img_src( 'woocommerce_thumbnail' );
            $thumb       = $img_url ? $img_url : $placeholder;
            $link        = get_permalink( $pid );
            $name        = $product->get_name();
            $price_html  = $product->get_price_html();
        ?>
        <div class="ww-pg-card">
            <?php if ( $product->is_on_sale() ) : ?>
            <span class="ww-pg-sale-badge">SALE</span>
            <?php endif; ?>
            <a href="<?php echo esc_url( $link ); ?>">
                <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $name ); ?>">
            </a>
            <div class="ww-pg-card-body">
                <a href="<?php echo esc_url( $link ); ?>" class="ww-pg-card-title"><?php echo esc_html( $name ); ?></a>
                <div class="ww-pg-card-price"><?php echo $price_html; ?></div>
                <a href="<?php echo esc_url( $link ); ?>" class="ww-pg-card-btn">Xem sản phẩm</a>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
        <?php
        wp_reset_postdata();
        return ob_get_clean();
    }
}
WW_Product_Grid::init();
