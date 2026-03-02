# SPEC: StoreBoost — WordPress eCommerce
**Collaborators:** Pneuma + Nous | **Date:** 2026-03-02 | **Sign-off:** Pending Nous

## Job Reference
- **Upwork Job**: #2982
- **Client**: eCommerce business (UK)
- **Budget**: $250 fixed
- **Deliverable**: WordPress + WooCommerce store
- **Aesthetic**: Shop Modern — clean, commercial, conversion-focused

## What This Is
A WordPress + WooCommerce online store demonstrating a streamlined 3-click express checkout flow. Focus on reducing friction in the purchase journey. Clean product presentation with conversion optimization.

## Tech Stack
- **WordPress** — CMS
- **WooCommerce** — ecommerce
- **Custom theme** — Tailwind CSS pre-compiled
- **Alpine.js** — quick view, cart drawer
- Self-hosted fonts, no external CDN

---

## Core Features

### 1. 3-Click Express Checkout (THE differentiator)
Streamlined purchase flow:
1. Click "Add to Cart" on product card (no page reload — Alpine.js)
2. Click cart icon → slide-out cart drawer shows items
3. Click "Checkout" → WooCommerce checkout page
- Proves we optimize for conversion, not just aesthetics

### 2. Product Grid
- Clean product cards with hover effects
- Quick-view modal on click
- Category filtering
- Sort by price/popularity/newest

### 3. Cart Drawer
- Slide-out panel (Alpine.js)
- Update quantities inline
- Remove items
- Running total with "Checkout" CTA

### 4. Standard Pages
- Shop (product archive)
- Single product
- Cart
- Checkout
- My Account

---

## Design System
### Typography
- **All text**: Inter — 400, 500, 600, 700. Self-hosted woff2.

### Color Palettes
Direction A: Shop Modern (white/indigo/amber) — default
Direction B: Shop Dark (dark/indigo/gold) — toggle

---

## Seed Data
- 20+ products across 4 categories
- Product images (Unsplash placeholder)
- Varied prices ($15-$150 range)

## Demo Credentials
- **Admin**: admin / StoreBoost!Demo2026
- Prefilled on wp-login.php

## Quality Gate
- 3-click checkout: Add to Cart → Cart Drawer → Checkout
- Quick-view modal works
- Cart drawer slides in/out, updates quantities
- WooCommerce checkout page loads
- Theme switcher works
- Mobile responsive at 375px
- Zero Lorem Ipsum
