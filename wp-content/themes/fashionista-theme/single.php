<?php get_header(); ?>

<main class="page-content">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article>
                <p class="post-meta">Published on <?php echo get_the_date(); ?> by <?php the_author(); ?></p>
                <h1><?php the_title(); ?></h1>
                <?php if (has_post_thumbnail()) : the_post_thumbnail('large'); endif; ?>
                <div><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
