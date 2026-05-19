<?php get_header(); ?>

<section class="news-archive common_sec_03">
    <div class="container">
        <h1>お知らせ一覧</h1>

        <?php
        $news_query = new WP_Query(array(
            'post_type' => 'news',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC'
        ));
        ?>

        <?php if ($news_query->have_posts()) : ?>
            <ul class="news-list">
                <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>
                    <li class="news-item">
                        <a href="<?php the_permalink(); ?>">
                            <span class="news-date"><?php echo get_the_date('Y.m.d'); ?></span>
                            <h3 class="news-title"><?php the_title(); ?></h3>
                        </a>
                    </li>
                <?php endwhile; ?>
            </ul>

            <?php wp_reset_postdata(); ?>

        <?php else : ?>
            <p>お知らせはありません。</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>