<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <script>
        // Theme init before Alpine
        document.documentElement.setAttribute('data-theme',
            localStorage.getItem('storeboost-theme') || 'modern'
        );
    </script>
    <style>
        [data-theme="dark"] { --sb-bg: #0F172A; --sb-surface: #1E293B; --sb-card: #334155; --sb-text: #F1F5F9; --sb-muted: #94A3B8; --sb-border: #475569; }
        [data-theme="modern"] { --sb-bg: #FFFFFF; --sb-surface: #F8FAFC; --sb-card: #FFFFFF; --sb-text: #0F172A; --sb-muted: #64748B; --sb-border: #E2E8F0; }
        body { background-color: var(--sb-bg); color: var(--sb-text); transition: background-color 0.3s, color 0.3s; }
    </style>
</head>
<body <?php body_class(); ?>
    x-data="{
        theme: localStorage.getItem('storeboost-theme') || 'modern',
        cartOpen: false,
        cartCount: 0,
        cartTotal: '$0.00',
        cartItems: [],
        mobileMenuOpen: false,
        quickView: null,
        toggleTheme() {
            this.theme = this.theme === 'modern' ? 'dark' : 'modern';
            localStorage.setItem('storeboost-theme', this.theme);
            document.documentElement.setAttribute('data-theme', this.theme);
        },
        async loadCart() {
            try {
                const fd = new FormData();
                fd.append('action', 'storeboost_get_cart');
                const res = await fetch(storeboost_ajax.ajax_url, { method: 'POST', body: fd });
                const json = await res.json();
                if (json.success) {
                    this.cartCount = json.data.cart_count;
                    this.cartTotal = json.data.cart_total;
                    this.cartItems = json.data.cart_items;
                }
            } catch(e) { console.error('Cart load error', e); }
        },
        async addToCart(productId, qty = 1) {
            try {
                const fd = new FormData();
                fd.append('action', 'storeboost_add_to_cart');
                fd.append('nonce', storeboost_ajax.nonce);
                fd.append('product_id', productId);
                fd.append('quantity', qty);
                const res = await fetch(storeboost_ajax.ajax_url, { method: 'POST', body: fd });
                const json = await res.json();
                if (json.success) {
                    this.cartCount = json.data.cart_count;
                    this.cartTotal = json.data.cart_total;
                    this.cartItems = json.data.cart_items;
                    this.cartOpen = true;
                }
            } catch(e) { console.error('Add to cart error', e); }
        },
        async removeFromCart(key) {
            try {
                const fd = new FormData();
                fd.append('action', 'storeboost_remove_from_cart');
                fd.append('nonce', storeboost_ajax.nonce);
                fd.append('cart_item_key', key);
                const res = await fetch(storeboost_ajax.ajax_url, { method: 'POST', body: fd });
                const json = await res.json();
                if (json.success) {
                    this.cartCount = json.data.cart_count;
                    this.cartTotal = json.data.cart_total;
                    this.cartItems = json.data.cart_items;
                }
            } catch(e) { console.error('Remove from cart error', e); }
        },
        init() { this.loadCart(); }
    }"
    :class="theme === 'dark' ? 'bg-shop-dark-bg text-shop-dark-text' : 'bg-shop-bg text-shop-text'"
>

<!-- Fixed Navigation -->
<header class="fixed top-0 left-0 right-0 z-50 backdrop-blur-md border-b transition-colors duration-300"
    :class="theme === 'dark' ? 'bg-shop-dark-bg/90 border-shop-dark-border' : 'bg-shop-bg/90 border-shop-border'">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="<?php echo home_url('/'); ?>" class="flex items-center gap-2 group">
                <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center transition-transform group-hover:scale-110">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold tracking-tight">Store<span class="text-accent">Boost</span></span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8">
                <a href="<?php echo home_url('/'); ?>" class="text-sm font-medium transition-colors hover:text-accent"
                    :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Home</a>
                <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="text-sm font-medium transition-colors hover:text-accent"
                    :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Shop</a>
                <?php
                $cats = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 4]);
                if (!is_wp_error($cats) && $cats) :
                    foreach ($cats as $cat) : ?>
                        <a href="<?php echo get_term_link($cat); ?>" class="text-sm font-medium transition-colors hover:text-accent"
                            :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'"><?php echo esc_html($cat->name); ?></a>
                    <?php endforeach;
                endif; ?>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-3">
                <!-- Theme Toggle -->
                <button @click="toggleTheme()" class="relative w-10 h-10 rounded-full flex items-center justify-center transition-colors"
                    :class="theme === 'dark' ? 'hover:bg-shop-dark-surface' : 'hover:bg-shop-surface'">
                    <svg x-show="theme === 'modern'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <svg x-show="theme === 'dark'" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </button>

                <!-- Cart Button -->
                <button @click="cartOpen = !cartOpen" class="relative w-10 h-10 rounded-full flex items-center justify-center transition-colors"
                    :class="theme === 'dark' ? 'hover:bg-shop-dark-surface' : 'hover:bg-shop-surface'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span x-show="cartCount > 0" x-text="cartCount"
                        class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-accent text-white text-xs font-bold rounded-full flex items-center justify-center"></span>
                </button>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden w-10 h-10 rounded-full flex items-center justify-center transition-colors"
                    :class="theme === 'dark' ? 'hover:bg-shop-dark-surface' : 'hover:bg-shop-surface'">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-1 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-1 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden pb-4 border-t"
            :class="theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border'">
            <div class="flex flex-col gap-2 pt-4">
                <a href="<?php echo home_url('/'); ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors hover:text-accent">Home</a>
                <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors hover:text-accent">Shop</a>
                <?php
                if (!is_wp_error($cats) && $cats) :
                    foreach ($cats as $cat) : ?>
                        <a href="<?php echo get_term_link($cat); ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors hover:text-accent"><?php echo esc_html($cat->name); ?></a>
                    <?php endforeach;
                endif; ?>
            </div>
        </div>
    </nav>
</header>

<!-- Cart Drawer -->
<div x-show="cartOpen" x-cloak class="fixed inset-0 z-[60]">
    <!-- Backdrop -->
    <div @click="cartOpen = false" x-show="cartOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>

    <!-- Drawer Panel -->
    <div x-show="cartOpen"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="absolute right-0 top-0 bottom-0 w-full max-w-md shadow-2xl border-l flex flex-col"
        :class="theme === 'dark' ? 'bg-shop-dark-bg border-shop-dark-border' : 'bg-shop-bg border-shop-border'">

        <!-- Drawer Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b"
            :class="theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border'">
            <h2 class="text-lg font-bold">Your Cart (<span x-text="cartCount">0</span>)</h2>
            <button @click="cartOpen = false" class="w-8 h-8 flex items-center justify-center rounded-full transition-colors"
                :class="theme === 'dark' ? 'hover:bg-shop-dark-surface' : 'hover:bg-shop-surface'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto px-6 py-4">
            <!-- Empty State -->
            <div x-show="cartItems.length === 0" class="flex flex-col items-center justify-center h-full text-center">
                <svg class="w-16 h-16 mb-4" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <p class="font-medium mb-1">Your cart is empty</p>
                <p class="text-sm" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">Browse our collection and find something you love.</p>
                <a :href="storeboost_ajax.cart_url.replace('/cart/', '/shop/')" @click="cartOpen = false"
                    class="btn-primary mt-6 text-sm">Start Shopping</a>
            </div>

            <!-- Item List -->
            <template x-for="item in cartItems" :key="item.key">
                <div class="flex gap-4 py-4 border-b last:border-0"
                    :class="theme === 'dark' ? 'border-shop-dark-border' : 'border-shop-border'">
                    <img :src="item.image" :alt="item.name" class="w-16 h-16 object-cover rounded-lg flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <a :href="item.permalink" class="text-sm font-medium hover:text-accent transition-colors line-clamp-1" x-text="item.name"></a>
                        <p class="text-sm mt-0.5" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                            Qty: <span x-text="item.quantity"></span>
                        </p>
                        <p class="text-sm font-semibold mt-1" x-text="item.subtotal"></p>
                    </div>
                    <button @click="removeFromCart(item.key)" class="self-start w-7 h-7 flex items-center justify-center rounded-full transition-colors text-sale hover:bg-sale/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </template>
        </div>

        <!-- Drawer Footer -->
        <div x-show="cartItems.length > 0" class="px-6 py-4 border-t"
            :class="theme === 'dark' ? 'border-shop-dark-border bg-shop-dark-surface' : 'border-shop-border bg-shop-surface'">
            <div class="flex items-center justify-between mb-4">
                <span class="font-medium">Total</span>
                <span class="text-lg font-bold" x-text="cartTotal"></span>
            </div>
            <a :href="storeboost_ajax.checkout_url" class="btn-primary w-full text-center block">Checkout</a>
            <a :href="storeboost_ajax.cart_url" class="btn-outline w-full text-center block mt-2 text-sm">View Cart</a>
        </div>
    </div>
</div>

<!-- Quick View Modal -->
<div x-show="quickView" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
    <div @click="quickView = null" x-show="quickView"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>

    <div x-show="quickView"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden border"
        :class="theme === 'dark' ? 'bg-shop-dark-bg border-shop-dark-border' : 'bg-shop-bg border-shop-border'">

        <button @click="quickView = null" class="absolute top-4 right-4 z-10 w-8 h-8 flex items-center justify-center rounded-full transition-colors"
            :class="theme === 'dark' ? 'bg-shop-dark-surface hover:bg-shop-dark-card' : 'bg-shop-surface hover:bg-gray-200'">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div class="grid md:grid-cols-2">
            <div class="aspect-square" :class="theme === 'dark' ? 'bg-shop-dark-surface' : 'bg-shop-surface'">
                <img :src="quickView?.image" :alt="quickView?.name" class="w-full h-full object-cover">
            </div>
            <div class="p-6 flex flex-col">
                <span class="text-xs font-semibold uppercase tracking-wider text-accent" x-text="quickView?.category"></span>
                <h3 class="text-xl font-bold mt-2" x-text="quickView?.name"></h3>
                <p class="mt-2 text-sm leading-relaxed flex-1" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'" x-text="quickView?.description"></p>
                <div class="mt-4">
                    <template x-if="quickView?.sale_price">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl font-bold text-sale" x-text="'$' + quickView?.sale_price"></span>
                            <span class="text-lg line-through" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'" x-text="'$' + quickView?.regular_price"></span>
                        </div>
                    </template>
                    <template x-if="!quickView?.sale_price">
                        <span class="text-2xl font-bold" x-text="'$' + quickView?.regular_price"></span>
                    </template>
                </div>
                <button @click="addToCart(quickView?.id); quickView = null;" class="btn-primary mt-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Add to Cart
                </button>
                <a :href="quickView?.permalink" class="btn-outline mt-2 text-sm text-center">View Full Details</a>
            </div>
        </div>
    </div>
</div>

<!-- Spacer for fixed header -->
<div class="h-16"></div>
