<?php get_header(); ?>

<?php while (have_posts()) : the_post();
    global $product;
    $image = wp_get_attachment_image_url($product->get_image_id(), 'large') ?: wc_placeholder_img_src('large');
    $gallery_ids = $product->get_gallery_image_ids();
    $cats = wp_get_post_terms($product->get_id(), 'product_cat');
    $on_sale = $product->is_on_sale();
    $regular = $product->get_regular_price();
    $sale = $product->get_sale_price();
?>

<section class="py-8 md:py-12" x-data="{ selectedImage: '<?php echo esc_url($image); ?>', quantity: 1 }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-8 text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
            <a href="<?php echo home_url('/'); ?>" class="hover:text-accent transition-colors">Home</a>
            <span class="mx-2">/</span>
            <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="hover:text-accent transition-colors">Shop</a>
            <?php if (!empty($cats) && !is_wp_error($cats)) : ?>
                <span class="mx-2">/</span>
                <a href="<?php echo get_term_link($cats[0]); ?>" class="hover:text-accent transition-colors"><?php echo esc_html($cats[0]->name); ?></a>
            <?php endif; ?>
            <span class="mx-2">/</span>
            <span><?php the_title(); ?></span>
        </nav>

        <div class="grid md:grid-cols-2 gap-8 md:gap-12">
            <!-- Product Images -->
            <div>
                <div class="aspect-square rounded-2xl overflow-hidden border mb-4"
                    :class="theme === 'dark' ? 'bg-shop-dark-surface border-shop-dark-border' : 'bg-shop-surface border-shop-border'">
                    <img :src="selectedImage" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover">
                </div>
                <?php if (!empty($gallery_ids)) : ?>
                    <div class="grid grid-cols-4 gap-3">
                        <button @click="selectedImage = '<?php echo esc_url($image); ?>'"
                            class="aspect-square rounded-lg overflow-hidden border-2 transition-all"
                            :class="selectedImage === '<?php echo esc_url($image); ?>' ? 'border-accent' : (theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border')">
                            <img src="<?php echo esc_url($image); ?>" alt="" class="w-full h-full object-cover">
                        </button>
                        <?php foreach ($gallery_ids as $gid) :
                            $gimg = wp_get_attachment_image_url($gid, 'medium');
                            if (!$gimg) continue;
                        ?>
                            <button @click="selectedImage = '<?php echo esc_url($gimg); ?>'"
                                class="aspect-square rounded-lg overflow-hidden border-2 transition-all"
                                :class="selectedImage === '<?php echo esc_url($gimg); ?>' ? 'border-accent' : (theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border')">
                                <img src="<?php echo esc_url($gimg); ?>" alt="" class="w-full h-full object-cover">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Product Details -->
            <div class="flex flex-col">
                <?php if (!empty($cats) && !is_wp_error($cats)) : ?>
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent"><?php echo esc_html($cats[0]->name); ?></span>
                <?php endif; ?>
                <h1 class="text-2xl md:text-3xl font-extrabold mt-2"><?php the_title(); ?></h1>

                <!-- Price -->
                <div class="mt-4">
                    <?php if ($on_sale) : ?>
                        <div class="flex items-center gap-3">
                            <span class="text-3xl font-extrabold text-sale">$<?php echo esc_html($sale); ?></span>
                            <span class="text-xl line-through" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">$<?php echo esc_html($regular); ?></span>
                            <?php
                            $discount = round((($regular - $sale) / $regular) * 100);
                            ?>
                            <span class="bg-sale/10 text-sale text-sm font-semibold px-2 py-0.5 rounded">-<?php echo $discount; ?>%</span>
                        </div>
                    <?php else : ?>
                        <span class="text-3xl font-extrabold">$<?php echo esc_html($regular); ?></span>
                    <?php endif; ?>
                </div>

                <!-- Short Description -->
                <div class="mt-4 leading-relaxed" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                    <?php echo wpautop($product->get_short_description()); ?>
                </div>

                <!-- Quantity + Add to Cart -->
                <div class="mt-6 flex items-center gap-4">
                    <div class="flex items-center border rounded-lg overflow-hidden"
                        :class="theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border'">
                        <button @click="quantity = Math.max(1, quantity - 1)"
                            class="w-10 h-10 flex items-center justify-center transition-colors"
                            :class="theme === 'dark' ? 'hover:bg-shop-dark-surface' : 'hover:bg-shop-surface'">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </button>
                        <span class="w-12 h-10 flex items-center justify-center font-semibold text-sm border-x"
                            :class="theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border'"
                            x-text="quantity"></span>
                        <button @click="quantity++"
                            class="w-10 h-10 flex items-center justify-center transition-colors"
                            :class="theme === 'dark' ? 'hover:bg-shop-dark-surface' : 'hover:bg-shop-surface'">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </button>
                    </div>
                    <button @click="addToCart(<?php echo $product->get_id(); ?>, quantity)" class="btn-primary flex-1">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        Add to Cart
                    </button>
                </div>

                <!-- Features -->
                <div class="mt-8 grid grid-cols-2 gap-3">
                    <div class="flex items-center gap-2 text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                        <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Free Shipping
                    </div>
                    <div class="flex items-center gap-2 text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                        <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Secure Checkout
                    </div>
                    <div class="flex items-center gap-2 text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                        <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        30-Day Returns
                    </div>
                    <div class="flex items-center gap-2 text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                        <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Express Checkout
                    </div>
                </div>

                <!-- Full Description -->
                <?php if ($product->get_description()) : ?>
                    <div class="mt-8 pt-8 border-t" :class="theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border'">
                        <h3 class="font-bold mb-3">Description</h3>
                        <div class="prose prose-sm max-w-none" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                            <?php echo wpautop($product->get_description()); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Related Products -->
        <?php
        $related_ids = wc_get_related_products($product->get_id(), 4);
        if (!empty($related_ids)) :
            $related_products = array_map('wc_get_product', $related_ids);
        ?>
            <div class="mt-16 md:mt-24">
                <h2 class="text-2xl font-extrabold tracking-tight mb-8">You Might Also Like</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    <?php foreach ($related_products as $rel) :
                        if (!$rel) continue;
                        $rel_image = wp_get_attachment_image_url($rel->get_image_id(), 'medium') ?: wc_placeholder_img_src('medium');
                        $rel_cats = wp_get_post_terms($rel->get_id(), 'product_cat', ['fields' => 'names']);
                        $rel_cat = !empty($rel_cats) ? $rel_cats[0] : '';
                        $rel_on_sale = $rel->is_on_sale();
                        $rel_regular = $rel->get_regular_price();
                        $rel_sale = $rel->get_sale_price();
                    ?>
                        <div class="product-card border group cursor-pointer"
                            :class="theme === 'dark' ? 'bg-shop-dark-card border-shop-dark-border' : 'bg-shop-card border-shop-border'"
                            @click="quickView = {
                                id: <?php echo $rel->get_id(); ?>,
                                name: <?php echo json_encode($rel->get_name()); ?>,
                                description: <?php echo json_encode(wp_strip_all_tags($rel->get_short_description() ?: $rel->get_description())); ?>,
                                image: <?php echo json_encode($rel_image); ?>,
                                regular_price: <?php echo json_encode($rel_regular); ?>,
                                sale_price: <?php echo json_encode($rel_sale ?: ''); ?>,
                                category: <?php echo json_encode($rel_cat); ?>,
                                permalink: <?php echo json_encode(get_permalink($rel->get_id())); ?>
                            }">
                            <div class="relative aspect-square overflow-hidden"
                                :class="theme === 'dark' ? 'bg-shop-dark-surface' : 'bg-shop-surface'">
                                <img src="<?php echo esc_url($rel_image); ?>" alt="<?php echo esc_attr($rel->get_name()); ?>"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy">
                                <?php if ($rel_on_sale) : ?>
                                    <span class="absolute top-3 left-3 bg-sale text-white text-xs font-bold px-2.5 py-1 rounded-full">SALE</span>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-medium uppercase tracking-wider"
                                    :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'"><?php echo esc_html($rel_cat); ?></span>
                                <h3 class="font-semibold mt-1 text-sm"><?php echo esc_html($rel->get_name()); ?></h3>
                                <div class="flex items-center justify-between mt-3">
                                    <div class="flex items-center gap-2">
                                        <?php if ($rel_on_sale) : ?>
                                            <span class="text-lg font-bold text-sale">$<?php echo esc_html($rel_sale); ?></span>
                                            <span class="text-sm line-through" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">$<?php echo esc_html($rel_regular); ?></span>
                                        <?php else : ?>
                                            <span class="text-lg font-bold">$<?php echo esc_html($rel_regular); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <button @click.stop="addToCart(<?php echo $rel->get_id(); ?>)"
                                        class="w-9 h-9 rounded-full bg-accent text-white flex items-center justify-center transition-all hover:bg-accent-light hover:scale-110 active:scale-95">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>
