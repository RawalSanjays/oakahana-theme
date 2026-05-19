<?php get_header(); ?>

<div class="container" style="max-width:1200px; margin:0 auto; padding:120px 20px 60px;">
    <?php if(have_posts()) : ?>
        <?php while(have_posts()) : the_post(); ?>
            <h1 class="page-title" style="color:#0a205b; margin-bottom:30px;"><?php the_title(); ?></h1>
            <div class="page-content">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <p>コンテンツが見つかりません。</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>