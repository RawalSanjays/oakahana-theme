<?php
/**
 * Archive template for Blog
 */
get_header(); 
?>

<div class="archive-header" style="background: linear-gradient(135deg, #0c2b60, #1b4091); padding: 120px 20px 60px; text-align: center; color: #fff;">
    <div class="container">
        <h1 class="archive-title">ブログ</h1>
        <p class="archive-subtitle">BLOG</p>
    </div>
</div>

<div class="archive-content">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="blog-grid">
                <?php while (have_posts()) : the_post(); ?>
                <div class="blog-card">
                    <?php if (has_post_thumbnail()) : ?>
                    <div class="blog-image">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                    <div class="blog-info">
                        <span class="blog-date"><?php echo get_the_date('Y.m.d'); ?></span>
                        <h3 class="blog-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <p class="blog-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 30, '...'); ?></p>
                        <a href="<?php the_permalink(); ?>" class="blog-readmore">続きを読む →</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
            <div class="pagination">
                <?php the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => '←',
                    'next_text' => '→',
                )); ?>
            </div>
        <?php else : ?>
            <p>ブログ記事はありません。</p>
        <?php endif; ?>
    </div>
</div>

<style>
.archive-header {
    margin-top: 100px;
}
.archive-title {
    font-size: 42px;
    margin-bottom: 10px;
}
.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin: 50px 0;
}
.blog-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: 0.3s;
}
.blog-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.blog-image img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.blog-info {
    padding: 20px;
}
.blog-date {
    font-size: 12px;
    color: #999;
}
.blog-title {
    font-size: 18px;
    margin: 10px 0;
}
.blog-title a {
    color: #0a205b;
    text-decoration: none;
}
.blog-title a:hover {
    color: #1b4091;
}
.blog-excerpt {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
}
.blog-readmore {
    font-size: 13px;
    color: #1b4091;
    text-decoration: none;
}
.pagination {
    text-align: center;
    margin-top: 40px;
}
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}
@media (max-width: 768px) {
    .blog-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php get_footer(); ?>