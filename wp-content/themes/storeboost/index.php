<?php get_header(); ?>

<section class="py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (have_posts()) : ?>
            <div class="grid gap-8">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="rounded-xl border p-6"
                        :class="theme === 'dark' ? 'bg-shop-dark-card border-shop-dark-border' : 'bg-shop-card border-shop-border'">
                        <h2 class="text-xl font-bold">
                            <a href="<?php the_permalink(); ?>" class="hover:text-accent transition-colors"><?php the_title(); ?></a>
                        </h2>
                        <div class="mt-3" :class="theme === 'dark' ? 'text-shop-dark-muted' : 'text-shop-muted'">
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p>No posts found.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
