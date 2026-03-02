<?php get_header(); ?>

<!-- Hero Section -->
<section class="relative overflow-hidden">
    <!-- Hero image -->
    <div class="absolute inset-0">
        <img src="<?php echo get_template_directory_uri(); ?>/images/hero.jpg" alt="" class="w-full h-full object-cover opacity-10">
        <div class="absolute inset-0 bg-gradient-to-b from-shop-dark-bg/70 via-shop-dark-bg/90 to-shop-dark-bg"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32 relative">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold mb-6 border"
                    :class="theme === 'dark' ? 'bg-shop-dark-surface border-shop-dark-border text-accent' : 'bg-indigo-50 border-indigo-100 text-accent'">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                    </svg>
                    Express Checkout in 3 Clicks
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight">
                    Shop smarter.<br>
                    <span class="text-accent">Checkout faster.</span>
                </h1>
                <p class="mt-6 text-lg leading-relaxed max-w-lg"
                    :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                    Curated products, instant cart, and a checkout flow so smooth you'll forget you're shopping online.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="btn-primary">
                        Browse Products
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
                <!-- Stats -->
                <div class="mt-12 flex gap-8">
                    <div>
                        <div class="text-2xl font-extrabold">500+</div>
                        <div class="text-xs mt-0.5" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Products</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold">2.4s</div>
                        <div class="text-xs mt-0.5" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Avg Checkout</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold">99%</div>
                        <div class="text-xs mt-0.5" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Happy Customers</div>
                    </div>
                </div>
            </div>

            <!-- Hero Visual -->
            <div class="relative hidden md:block">
                <div class="absolute inset-0 bg-gradient-to-br from-accent/20 to-accent-light/10 rounded-3xl blur-3xl"></div>
                <div class="relative grid grid-cols-2 gap-4">
                    <?php
                    $hero_products = wc_get_products([
                        'limit'   => 4,
                        'orderby' => 'rand',
                        'status'  => 'publish',
                    ]);
                    foreach ($hero_products as $i => $product) :
                        $image = wp_get_attachment_image_url($product->get_image_id(), 'medium') ?: wc_placeholder_img_src('medium');
                        $translate = $i % 2 === 0 ? '' : 'translate-y-6';
                    ?>
                        <div class="<?php echo $translate; ?>">
                            <div class="rounded-2xl overflow-hidden shadow-lg border aspect-square"
                                :class="theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border'">
                                <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" class="w-full h-full object-cover">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight">Featured Products</h2>
                <p class="mt-2" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Handpicked favorites from our collection</p>
            </div>
            <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="hidden sm:inline-flex items-center text-sm font-semibold text-accent hover:text-accent-light transition-colors">
                View All
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <?php
            $featured = wc_get_products([
                'limit'   => 8,
                'orderby' => 'date',
                'order'   => 'DESC',
                'status'  => 'publish',
            ]);
            foreach ($featured as $product) :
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
                        description: <?php echo json_encode($product->get_short_description() ?: $product->get_description()); ?>,
                        image: <?php echo json_encode($image); ?>,
                        regular_price: <?php echo json_encode($regular); ?>,
                        sale_price: <?php echo json_encode($sale ?: ''); ?>,
                        category: <?php echo json_encode($cat_name); ?>,
                        permalink: <?php echo json_encode(get_permalink($product->get_id())); ?>
                    }">
                    <div class="relative aspect-square overflow-hidden"
                        :class="theme === 'dark' ? 'bg-shop-dark-surface' : 'bg-shop-surface'">
                        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($product->get_name()); ?>"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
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
                        <h3 class="font-semibold mt-1 text-sm"><?php echo esc_html($product->get_name()); ?></h3>
                        <div class="flex items-center gap-2 mt-2">
                            <?php if ($on_sale) : ?>
                                <span class="text-lg font-bold text-sale">$<?php echo esc_html($sale); ?></span>
                                <span class="text-sm line-through" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">$<?php echo esc_html($regular); ?></span>
                            <?php else : ?>
                                <span class="text-lg font-bold">$<?php echo esc_html($regular); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 md:py-24 transition-colors duration-300"
    :class="theme === 'dark' ? 'bg-shop-dark-surface' : 'bg-shop-surface'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold tracking-tight">Shop by Category</h2>
            <p class="mt-2" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Find exactly what you're looking for</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <?php
            $category_icons = [
                'electronics'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                'home-living'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
                'fashion'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
                'sports'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
            ];
            $categories = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC']);
            if (!is_wp_error($categories)) :
                foreach ($categories as $cat) :
                    $icon = $category_icons[$cat->slug] ?? $category_icons['electronics'];
            ?>
                <a href="<?php echo get_term_link($cat); ?>"
                    class="group rounded-2xl p-6 md:p-8 text-center border transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:border-accent/30"
                    :class="theme === 'dark' ? 'bg-shop-dark-card border-shop-dark-border' : 'bg-shop-card border-shop-border'">
                    <div class="w-14 h-14 mx-auto rounded-xl bg-accent/10 flex items-center justify-center mb-4 transition-transform group-hover:scale-110 group-hover:bg-accent/20">
                        <svg class="w-7 h-7 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <?php echo $icon; ?>
                        </svg>
                    </div>
                    <h3 class="font-bold"><?php echo esc_html($cat->name); ?></h3>
                    <p class="text-sm mt-1" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                        <?php echo $cat->count; ?> product<?php echo $cat->count !== 1 ? 's' : ''; ?>
                    </p>
                </a>
            <?php endforeach;
            endif; ?>
        </div>
    </div>
</section>

<!-- Express Checkout CTA -->
<section class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden border"
            :class="theme === 'dark' ? 'bg-gradient-to-br from-shop-dark-surface to-shop-dark-card border-shop-dark-border' : 'bg-gradient-to-br from-indigo-50 to-white border-shop-border'">
            <div class="absolute inset-0 bg-gradient-to-r from-accent/5 to-accent-light/5"></div>
            <div class="relative px-8 py-12 md:px-16 md:py-20 text-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-accent/10 text-accent text-sm font-semibold mb-6">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                    </svg>
                    3-Click Express Checkout
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight max-w-2xl mx-auto">
                    From browse to bought in under 3 seconds
                </h2>
                <p class="mt-4 text-lg max-w-xl mx-auto" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                    Click a product, add to cart, checkout. No friction, no forms to fill, no waiting. Just fast, secure shopping.
                </p>
                <div class="mt-10 flex flex-wrap justify-center gap-8">
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full bg-accent text-white flex items-center justify-center text-lg font-bold mb-2">1</div>
                        <span class="text-sm font-medium">Browse & Click</span>
                    </div>
                    <div class="hidden sm:flex items-center pb-6">
                        <svg class="w-8 h-4" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full bg-accent text-white flex items-center justify-center text-lg font-bold mb-2">2</div>
                        <span class="text-sm font-medium">Add to Cart</span>
                    </div>
                    <div class="hidden sm:flex items-center pb-6">
                        <svg class="w-8 h-4" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full bg-accent text-white flex items-center justify-center text-lg font-bold mb-2">3</div>
                        <span class="text-sm font-medium">Checkout</span>
                    </div>
                </div>
                <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="btn-primary mt-10 text-lg px-10 py-4">
                    Start Shopping
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
