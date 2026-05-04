<article class="blog-item">
    <p class="post-meta"><?php echo get_the_date(); ?> | <?php the_author(); ?></p>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

    <?php if (has_post_thumbnail()) : ?>
        <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large'); ?></a>
    <?php endif; ?>

    <p><?php the_excerpt(); ?></p>
    <a class="btn" href="<?php the_permalink(); ?>">Read More</a>
</article>
