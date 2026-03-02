<footer class="border-t mt-20 transition-colors duration-300"
    :class="theme === 'dark' ? 'bg-shop-dark-surface border-shop-dark-border' : 'bg-shop-surface border-shop-border'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <!-- Brand Column -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight">Store<span class="text-accent">Boost</span></span>
                </div>
                <p class="text-sm leading-relaxed"
                    :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                    Your one-stop shop for quality products. Fast checkout, fast shipping, fast smiles.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="text-sm transition-colors hover:text-accent"
                        :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Shop All</a></li>
                    <?php
                    $footer_cats = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true]);
                    if (!is_wp_error($footer_cats)) :
                        foreach ($footer_cats as $cat) : ?>
                            <li><a href="<?php echo get_term_link($cat); ?>" class="text-sm transition-colors hover:text-accent"
                                :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'"><?php echo esc_html($cat->name); ?></a></li>
                        <?php endforeach;
                    endif; ?>
                    <li><a href="<?php echo wc_get_cart_url(); ?>" class="text-sm transition-colors hover:text-accent"
                        :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Cart</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider mb-4">Support</h4>
                <ul class="space-y-2">
                    <li class="text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        support@storeboost.test
                    </li>
                    <li class="text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        (555) 123-4567
                    </li>
                    <li class="text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Free shipping on orders $50+</li>
                    <li class="text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">30-day returns</li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="mt-12 pt-8 border-t flex flex-col sm:flex-row items-center justify-between gap-4"
            :class="theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border'">
            <p class="text-xs" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">&copy; <?php echo date('Y'); ?> StoreBoost. All rights reserved.</p>
            <div class="flex items-center gap-4">
                <span class="text-xs" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Secure Checkout</span>
                <span class="text-xs" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">|</span>
                <span class="text-xs" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">SSL Encrypted</span>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
