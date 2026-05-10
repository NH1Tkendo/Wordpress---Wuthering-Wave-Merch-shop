<?php
/**
 * Plugin Name: WW Merch Setup (Khôi phục)
 * Description: Bộ khung cốt lõi kiểm soát hiển thị lưới sản phẩm và giao diện cao cấp.
 * Version: 1.0.0
 * Author: Ngô Bá Tài
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'WW_SETUP_PATH', plugin_dir_path( __FILE__ ) );
define( 'WW_SETUP_URL', plugin_dir_url( __FILE__ ) );

// Tải bộ máy xử lý Grid sản phẩm
require_once WW_SETUP_PATH . 'includes/class-ww-product-grid.php';

// Chặn Heartbeat API
add_action( 'init', function() {
    wp_deregister_script('heartbeat');
}, 1 );
