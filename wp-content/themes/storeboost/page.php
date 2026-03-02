<?php get_header(); ?>

<section class="py-8 md:py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php while (have_posts()) : the_post(); ?>
            <h1 class="text-3xl font-extrabold tracking-tight mb-8"><?php the_title(); ?></h1>
            <div class="prose max-w-none" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php get_footer(); ?>
