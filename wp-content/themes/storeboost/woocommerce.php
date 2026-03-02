<?php
/**
 * WooCommerce Template Wrapper
 *
 * When woocommerce.php exists, WooCommerce uses it for ALL pages.
 * Route product archives to our custom archive-product.php template,
 * and handle cart/checkout/my-account here.
 */

// Product archives and category pages → use our custom template
if (is_shop() || is_product_taxonomy()) {
    get_template_part('archive', 'product');
    return;
}

// Single product → use our custom template
if (is_product()) {
    get_template_part('single', 'product');
    return;
}

// Everything else: cart, checkout, my-account
get_header(); ?>

<section class="py-8 md:py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (is_cart()) : ?>
            <h1 class="text-3xl font-extrabold tracking-tight mb-8">Shopping Cart</h1>
        <?php elseif (is_checkout()) : ?>
            <h1 class="text-3xl font-extrabold tracking-tight mb-8">Checkout</h1>
        <?php elseif (is_account_page()) : ?>
            <h1 class="text-3xl font-extrabold tracking-tight mb-8">My Account</h1>
        <?php else : ?>
            <h1 class="text-3xl font-extrabold tracking-tight mb-8"><?php the_title(); ?></h1>
        <?php endif; ?>

        <div class="woocommerce-content rounded-2xl border p-6 md:p-8"
            :class="theme === 'dark' ? 'bg-shop-dark-card border-shop-dark-border' : 'bg-shop-card border-shop-border'">
            <?php woocommerce_content(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
