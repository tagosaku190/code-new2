<?php get_header(); ?>

<main>

    <div id="mainvisual">
	<img src="<?php header_image(); ?>" alt="Main Visual">
    </div>

    <div class="container">

	<section id="about">

	    <h2 class="section-title">About</h2>
	    <?php
	    $about_page = get_page_by_path('about'); // スラッグが'about'のページを取得
	    if ($about_page) :
	    ?>
		<div class="content">
		    <div class="about-image">
			<img src="<?php echo get_template_directory_uri(); ?>/img/about.jpg" alt="Profile">
		    </div>
		    <div class="about-text">
			<h3 class="name"><?php echo get_the_title($about_page->ID); ?></h3>
			<p><?php echo apply_filters('the_content', $about_page->post_content); ?></p>
		    </div>
		</div>
	    <?php endif; ?>
	</section>

        <section id="bicycle">
            <h2 class="section-title">Bicycle</h2>

	<div class="post-list">
	    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
	        <article class="post-item">
	            <a href="<?php the_permalink(); ?>">
	                <?php if (has_post_thumbnail()) : ?>
	                    <?php the_post_thumbnail('medium'); ?>
	                <?php else : ?>
	                    <img src="<?php echo get_template_directory_uri(); ?>/img/bicycle1.jpg" alt="">
	                <?php endif; ?>
	                <p><?php the_title(); ?></p>
	            </a>
	        </article>
	    <?php endwhile; endif; ?>
	</div>

        </section>

	<?php /* 0121-add-start */ ?>
	<section id="portfolio">
	    <h2 class="section-title">New Portfolio</h2>
	    <div class="post-list">
	        <?php
	        $args = array(
	            'category_name' => 'portfolio', // 手順1で作ったスラッグを指定
	            'posts_per_page' => 3          // 表示したい件数
	        );
	        $portfolio_query = new WP_Query($args);
	        if ($portfolio_query->have_posts()) : 
	            while ($portfolio_query->have_posts()) : $portfolio_query->the_post(); 
	        ?>
	            <article class="post-item">
       	         	<a href="<?php the_permalink(); ?>">
                    		<?php if (has_post_thumbnail()) : ?>
                        		<?php the_post_thumbnail('medium'); ?>
                    		<?php else : ?>
                        		<img src="<?php echo get_template_directory_uri(); ?>/img/default.jpg" alt="">
                    		<?php endif; ?>
                    		<p><?php the_title(); ?></p>
                	</a>
            	</article>
        	<?php 
            		endwhile; 
            		wp_reset_postdata(); // クエリをリセット（重要！）
        		endif; 
        	?>
    	  </div>
	</section>
	<?php /* 0121-add-end */ ?>

    </div>
</main>

<?php get_footer(); ?>
