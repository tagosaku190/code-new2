<?php get_header(); ?>

<main>
    <div id="mainvisual">
        <img src="<?php echo get_template_directory_uri(); ?>/img/mainvisual.jpg" alt="Main Visual">
    </div>

    <div class="container">
		
        <section id="about">
            <h2 class="section-title">About</h2>
            <div class="content">
                <div class="about-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/about.jpg" alt="プロフィール画像">
                </div>
                <div class="about-text">
                    <h3 class="name">Kakeru Miyaichi</h3>
                    <p>テキストテキストテキストテキストテキストテキストテキスト<br>
                       テキストテキストテキストテキストテキストテキストテキスト</p>
                </div>
            </div>
        </section>

        <section id="bicycle">
            <h2 class="section-title">Bicycle</h2>
            <ul class="post-list">
                <li class="post-item">
                    <div class="post-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/bicycle1.jpg" alt="Bicycle 1">
                    </div>
                    <h3 class="post-title">タイトルタイトル</h3>
                    <p class="post-text">テキストテキストテキスト</p>
                </li>
                <li class="post-item">
                    <div class="post-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/bicycle2.jpg" alt="Bicycle 2">
                    </div>
                    <h3 class="post-title">タイトルタイトル</h3>
                    <p class="post-text">テキストテキストテキスト</p>
                </li>
                <li class="post-item">
                    <div class="post-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/bicycle3.jpg" alt="Bicycle 3">
                    </div>
                    <h3 class="post-title">タイトルタイトル</h3>
                    <p class="post-text">テキストテキストテキスト</p>
                </li>
            </ul>
        </section>
    </div>
</main>

<?php get_footer(); ?>