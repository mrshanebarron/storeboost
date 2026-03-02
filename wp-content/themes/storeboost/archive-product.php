<?php get_header(); ?>

<section class="py-8 md:py-12" x-data="{
    activeCategory: 'all',
    filterCategory(slug) {
        this.activeCategory = slug;
    }
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <?php if (is_product_category()) : ?>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight"><?php single_term_title(); ?></h1>
                <?php if (term_description()) : ?>
                    <p class="mt-2" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'"><?php echo term_description(); ?></p>
                <?php endif; ?>
            <?php else : ?>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">All Products</h1>
                <p class="mt-2" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Browse our complete collection</p>
            <?php endif; ?>
        </div>

        <!-- Category Tabs (only on main shop page) -->
        <?php if (!is_product_category()) : ?>
            <div class="flex flex-wrap gap-2 mb-8">
                <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>"
                    class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 border
                    <?php echo !is_product_category() && !isset($_GET['product_cat']) ? 'bg-accent text-white border-accent' : ''; ?>"
                    :class="<?php echo !is_product_category() ? "''" : "theme === 'dark' ? 'border-shop-dark-border hover:border-accent' : 'border-shop-border hover:border-accent'"; ?>">
                    All
                </a>
                <?php
                $shop_cats = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true]);
                if (!is_wp_error($shop_cats)) :
                    foreach ($shop_cats as $cat) : ?>
                        <a href="<?php echo get_term_link($cat); ?>"
                            class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 border"
                            :class="theme === 'dark' ? 'border-shop-dark-border hover:border-accent hover:text-accent' : 'border-shop-border hover:border-accent hover:text-accent'">
                            <?php echo esc_html($cat->name); ?>
                            <span class="ml-1 text-xs opacity-60">(<?php echo $cat->count; ?>)</span>
                        </a>
                    <?php endforeach;
                endif; ?>
            </div>
        <?php endif; ?>

        <!-- Product Grid -->
        <?php if (woocommerce_product_loop()) : ?>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                <?php
                while (have_posts()) : the_post();
                    global $product;
                    $image = wp_get_attachment_image_url($product->get_image_id(), 'medium') ?: wc_placeholder_img_src('medium');
                    $cats = wp_get_post_terms($product->get_id(), 'product_cat', ['fields' => 'names']);
                    $cat_name = !empty($cats) ? $cats[0] : '';
                    $on_sale = $product->is_on_sale();
                    $regular = $product->get_regular_price();
                    $sale = $product->get_sale_price();
                ?>
                    <div class="product-card border group cursor-pointer"
                        :class="theme === 'dark' ? 'bg-shop-dark-card border-shop-dark-border' : 'bg-shop-card border-shop-border'"
                        @click="quickView = {
                            id: <?php echo $product->get_id(); ?>,
                            name: <?php echo json_encode($product->get_name()); ?>,
                            description: <?php echo json_encode(wp_strip_all_tags($product->get_short_description() ?: $product->get_description())); ?>,
                            image: <?php echo json_encode($image); ?>,
                            regular_price: <?php echo json_encode($regular); ?>,
                            sale_price: <?php echo json_encode($sale ?: ''); ?>,
                            category: <?php echo json_encode($cat_name); ?>,
                            permalink: <?php echo json_encode(get_permalink()); ?>
                        }">
                        <div class="relative aspect-square overflow-hidden"
                            :class="theme === 'dark' ? 'bg-shop-dark-surface' : 'bg-shop-surface'">
                            <img src="<?php echo esc_url($image); ?>" alt="<?php the_title_attribute(); ?>"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                loading="lazy">
                            <?php if ($on_sale) : ?>
                                <span class="absolute top-3 left-3 bg-sale text-white text-xs font-bold px-2.5 py-1 rounded-full">SALE</span>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300 flex items-center justify-center">
                                <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white text-shop-text text-xs font-semibold px-4 py-2 rounded-full shadow-lg">Quick View</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <span class="text-xs font-medium uppercase tracking-wider"
                                :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'"><?php echo esc_html($cat_name); ?></span>
                            <h3 class="font-semibold mt-1 text-sm"><?php the_title(); ?></h3>
                            <p class="text-xs mt-1 line-clamp-2" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                                <?php echo wp_trim_words($product->get_short_description(), 12); ?>
                            </p>
                            <div class="flex items-center justify-between mt-3">
                                <div class="flex items-center gap-2">
                                    <?php if ($on_sale) : ?>
                                        <span class="text-lg font-bold text-sale">$<?php echo esc_html($sale); ?></span>
                                        <span class="text-sm line-through" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">$<?php echo esc_html($regular); ?></span>
                                    <?php else : ?>
                                        <span class="text-lg font-bold">$<?php echo esc_html($regular); ?></span>
                                    <?php endif; ?>
                                </div>
                                <button @click.stop="addToCart(<?php echo $product->get_id(); ?>)"
                                    class="w-9 h-9 rounded-full bg-accent text-white flex items-center justify-center transition-all hover:bg-accent-light hover:scale-110 active:scale-95"
                                    title="Add to Cart">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                <?php
                the_posts_pagination([
                    'mid_size'  => 2,
                    'prev_text' => '&larr; Previous',
                    'next_text' => 'Next &rarr;',
                ]);
                ?>
            </div>
        <?php else : ?>
            <div class="text-center py-20">
                <svg class="w-16 h-16 mx-auto mb-4" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <h2 class="text-xl font-bold">No products found</h2>
                <p class="mt-2" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Try a different category or check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
