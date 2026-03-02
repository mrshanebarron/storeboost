<?php
/**
 * StoreBoost Theme Functions
 */

// Theme setup
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);

    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'primary' => __('Primary Menu', 'storeboost'),
    ]);
});

// Enqueue scripts and styles
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('storeboost-tailwind', get_template_directory_uri() . '/app.css', [], '1.0.0');
    wp_enqueue_style('storeboost-style', get_stylesheet_uri(), ['storeboost-tailwind'], '1.0.0');

    wp_enqueue_script('alpine', get_template_directory_uri() . '/js/alpine.min.js', [], '3.14', ['in_footer' => false, 'strategy' => 'defer']);

    // WooCommerce AJAX cart
    if (function_exists('WC')) {
        wp_localize_script('alpine', 'storeboost_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('storeboost_cart'),
            'cart_url' => wc_get_cart_url(),
            'checkout_url' => wc_get_checkout_url(),
        ]);
    }
});

// Dequeue default WooCommerce styles we're replacing
add_filter('woocommerce_enqueue_styles', function ($styles) {
    unset($styles['woocommerce-general']);
    unset($styles['woocommerce-layout']);
    unset($styles['woocommerce-smallscreen']);
    return $styles;
});

// AJAX Add to Cart
add_action('wp_ajax_storeboost_add_to_cart', 'storeboost_ajax_add_to_cart');
add_action('wp_ajax_nopriv_storeboost_add_to_cart', 'storeboost_ajax_add_to_cart');
function storeboost_ajax_add_to_cart() {
    check_ajax_referer('storeboost_cart', 'nonce');

    $product_id = absint($_POST['product_id'] ?? 0);
    $quantity = absint($_POST['quantity'] ?? 1);

    if (!$product_id) {
        wp_send_json_error(['message' => 'Invalid product']);
    }

    $added = WC()->cart->add_to_cart($product_id, $quantity);

    if ($added) {
        WC()->cart->calculate_totals();
        wp_send_json_success([
            'cart_count' => WC()->cart->get_cart_contents_count(),
            'cart_total' => WC()->cart->get_cart_total(),
            'cart_items' => storeboost_get_cart_items(),
        ]);
    } else {
        wp_send_json_error(['message' => 'Could not add to cart']);
    }
}

// AJAX Get Cart
add_action('wp_ajax_storeboost_get_cart', 'storeboost_ajax_get_cart');
add_action('wp_ajax_nopriv_storeboost_get_cart', 'storeboost_ajax_get_cart');
function storeboost_ajax_get_cart() {
    wp_send_json_success([
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'cart_total' => WC()->cart->get_cart_total(),
        'cart_items' => storeboost_get_cart_items(),
    ]);
}

// AJAX Remove from Cart
add_action('wp_ajax_storeboost_remove_from_cart', 'storeboost_ajax_remove_from_cart');
add_action('wp_ajax_nopriv_storeboost_remove_from_cart', 'storeboost_ajax_remove_from_cart');
function storeboost_ajax_remove_from_cart() {
    check_ajax_referer('storeboost_cart', 'nonce');

    $cart_item_key = sanitize_text_field($_POST['cart_item_key'] ?? '');
    if ($cart_item_key) {
        WC()->cart->remove_cart_item($cart_item_key);
        WC()->cart->calculate_totals();
    }

    wp_send_json_success([
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'cart_total' => WC()->cart->get_cart_total(),
        'cart_items' => storeboost_get_cart_items(),
    ]);
}

function storeboost_get_cart_items() {
    $items = [];
    foreach (WC()->cart->get_cart() as $key => $item) {
        $product = $item['data'];
        $items[] = [
            'key'       => $key,
            'name'      => $product->get_name(),
            'price'     => strip_tags(wc_price($product->get_price())),
            'quantity'  => $item['quantity'],
            'subtotal'  => strip_tags(wc_price($item['line_total'])),
            'image'     => wp_get_attachment_image_url($product->get_image_id(), 'thumbnail') ?: wc_placeholder_img_src('thumbnail'),
            'permalink' => $product->get_permalink(),
        ];
    }
    return $items;
}

// WooCommerce: change number of products per page
add_filter('loop_shop_per_page', function () {
    return 20;
});

// WooCommerce: change number of columns
add_filter('loop_shop_columns', function () {
    return 4;
});

// Disable WooCommerce block styles
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('wc-blocks-style');
    wp_dequeue_style('wc-blocks-vendors-style');
}, 100);

// Add product placeholder images with SVG
add_filter('woocommerce_placeholder_img_src', function () {
    return get_template_directory_uri() . '/img/placeholder.svg';
});

// Remove default WooCommerce wrapper
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

// Custom WooCommerce wrappers
add_action('woocommerce_before_main_content', function () {
    echo '<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">';
}, 10);

add_action('woocommerce_after_main_content', function () {
    echo '</div>';
}, 10);

// Disable WooCommerce redirect on activation
add_filter('woocommerce_prevent_automatic_wizard_redirect', '__return_true');
add_filter('woocommerce_enable_setup_wizard', '__return_false');

// Set image sizes
add_action('after_setup_theme', function () {
    add_image_size('product-card', 400, 400, true);
    add_image_size('product-large', 800, 800, true);
}, 20);
