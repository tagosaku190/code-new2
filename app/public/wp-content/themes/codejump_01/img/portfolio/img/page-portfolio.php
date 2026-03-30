<?php get_header(); ?>

<main>
    <div id="mainvisual">
        <?php if (get_header_image()) : ?>
            <img src="<?php header_image(); ?>" alt="Main Visual">
        <?php endif; ?>
    </div>

    <div class="container">
        <section id="index">
            <h2 class="section-title"><?php the_title(); ?></h2>

            <div class="post-list portfolio-grid">
                <?php
                $args = array(
                    'category_name' => 'portfolio',
                    'posts_per_page' => -1 
                );
                $portfolio_query = new WP_Query($args);

                if ($portfolio_query->have_posts()) : 
                    while ($portfolio_query->have_posts()) : $portfolio_query->the_post(); 
                ?>
                    <article class="post-item">
                        <a href="<?php the_permalink(); ?>">
                            <div class="post-image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large'); ?>
                                <?php endif; ?>
                            </div>
                            <p class="post-title"><?php the_title(); ?></p>
                        </a>
                    </article>
                <?php 
                    endwhile; 
                    wp_reset_postdata(); 
                endif; 
                ?>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>
