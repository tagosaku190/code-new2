<?php get_header(); ?>

<main class="container">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="post-detail">
            <h1 class="post-title"><?php the_title(); ?></h1>
            <div class="post-meta">
                <time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date(); ?></time>
            </div>
            <div class="post-thumbnail">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large'); ?>
                <?php endif; ?>
            </div>
            <div class="post-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; endif; ?>

    <div class="back-to-top">
        <a href="<?php echo esc_url(home_url('/')); ?>">← ホームへ戻る</a>
    </div>
</main>

<?php get_footer(); ?>
