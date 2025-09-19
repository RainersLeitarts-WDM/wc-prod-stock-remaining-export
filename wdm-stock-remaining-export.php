<?php 
/**
 * Plugin Name: WDM Stock Remaining
 * Description: Adds the ability to donwload stock info for products and variations
 * Version: 1.0.0
 * Author: WDM
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}



// Add button for variations
add_action('woocommerce_product_after_variable_attributes', function ($loop, $variation_data, $variation) {
    $download_url = admin_url('admin-post.php?action=download_product_csv&product_id=' . $variation->ID);
    echo '<p><a class="button button-secondary" href="' . esc_url($download_url) . '">Download stock data</a></p>';
}, 10, 3);

// Add button for simple products under Inventory tab
add_action('woocommerce_product_options_inventory_product_data', function () {
    global $post;
    $download_url = admin_url('admin-post.php?action=download_product_csv&product_id=' . $post->ID);
    echo '<p><a class="button button-secondary" href="' . esc_url($download_url) . '">Download stock data</a></p>';
});

// Handle CSV generation for both
add_action('admin_post_download_product_csv', function () {
    if (empty($_GET['product_id'])) {
        wp_die('Missing product ID ❌');
    }

    $product_id = intval($_GET['product_id']);
    $product = wc_get_product($product_id);

    if (!$product) {
        wp_die('Invalid product ❌');
    }

    // Collect data
    $name   = $product->get_name();;
    $stock  = $product->get_stock_quantity();
    $sku    = $product->get_sku();
    $price  = $product->get_price();

    // Prepare CSV
    $filename = 'atlikumi-' . $product_id . '.csv';
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    // Headings
    fputcsv($output, ['Nosaukums', 'Stock']);
    // Data row
    fputcsv($output, [$name, $stock]);
    fclose($output);
    exit;
});