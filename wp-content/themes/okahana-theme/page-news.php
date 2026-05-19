<?php
/**
 * Template Name: ニュースページ
 * Image Overlay Card Layout - Like Reference Site
 */
get_header(); 

$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<main id="main" class="feature-main">
    <div class="feature-mask" <?php if($featured_image) echo 'style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url(' . esc_url($featured_image) . '); background-size: cover; background-position: center;"'; else echo 'style="background: linear-gradient(135deg, #E57CB5, #C96AA0);"'; ?>>
        <div class="feature-mask-inner">
            <h2><strong>NEWS</strong><span><?php the_title(); ?></span></h2>
        </div>
    </div>

  <div class="page-breadcrumb">
        <div class="container">
            <a href="<?php echo home_url('/'); ?>">ホーム</a>
            <span class="separator">›</span>
            <span class="current"><?php the_title(); ?></span>
        </div>
    </div>

    <section class="news-page-section">
        <div class="container">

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

                <ul class="news-list-simple">
                    <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>

                        <li>
                            <a href="<?php the_permalink(); ?>">
                                <span class="news-date"><?php echo get_the_date('Y.m.d'); ?></span>
                                <h3 class="news-title"><?php the_title(); ?></h3>
                            </a>
                        </li>

                    <?php endwhile; ?>
                </ul>

                <?php wp_reset_postdata(); ?>

            <?php else : ?>
                <p class="no-news">お知らせはありません。</p>
            <?php endif; ?>

        </div>
    </section>

</main>

<style>
.news-page-section {
    padding: 80px 0;
    
}

.news-list-simple {
    list-style: none;
    padding: 0;
    margin-top: 60px !important;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
}

.news-list-simple li {
    border-bottom: 1px solid #e5e5e5;
}

.news-list-simple li:last-child {
    border-bottom: none;
}

.news-list-simple li a {
    display: flex;
    align-items: center;
    gap: 30px;
    padding: 25px 30px;
    text-decoration: none;
    transition: 0.3s;
}

.news-list-simple li a:hover {
    background: #f5f5f5;
}

.news-date {
    font-size: 13px;
    color: #888;
    display: inline-block;
    margin-bottom: 12px;
}

.news-title {
    font-size: 18px !important;
    line-height: 1.5;
    margin: 0;
    color: #0c2b60;
}

.no-news {
    text-align: center;
    font-size: 18px;
    color: #666;
}

@media screen and (max-width: 768px) {
    .news-page-section {
        padding: 60px 0;
    }

    .news-list-simple li a {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .news-title {
        font-size: 20px;
    }
}
</style>

<?php get_footer(); ?>