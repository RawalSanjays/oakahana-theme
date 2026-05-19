<?php
/**
 * Template Name: ブログページ
 * Image Overlay Card Layout - Like Reference Site
 */
get_header(); 

$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<main id="main" class="feature-main">
    <div class="feature-mask" <?php if($featured_image) echo 'style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url(' . esc_url($featured_image) . '); background-size: cover; background-position: center;"'; else echo 'style="background: linear-gradient(135deg, #E57CB5, #C96AA0);"'; ?>>
        <div class="feature-mask-inner">
            <h2><strong>BLOG</strong><span><?php the_title(); ?></span></h2>
        </div>
    </div>

  <div class="page-breadcrumb">
        <div class="container">
            <a href="<?php echo home_url('/'); ?>">ホーム</a>
            <span class="separator">›</span>
            <span class="current"><?php the_title(); ?></span>
        </div>
    </div>

    <!-- BLOG LISTING WITH SIDEBAR -->
    <div class="bp-blog-listing">
        <div class="bp-container">
            <div class="bp-layout">
                
                <!-- MAIN CONTENT - Image Overlay Cards -->
                <div id="bp-mainbox">
                    <ul class="bp-news-list">
                        <?php
                        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                        $blog_query = new WP_Query(array(
                            'post_type' => 'blog',
                            'posts_per_page' => 9,
                            'paged' => $paged
                        ));
                        
                        if ($blog_query->have_posts()) :
                            while ($blog_query->have_posts()) : $blog_query->the_post(); 
                                $categories = get_the_category();
                                ?>
                                <li class="bp-clearfix">
                                    <a href="<?php the_permalink(); ?>" class="bp-photo">
                                        <p class="bp-ica">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <img src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php the_title(); ?>">
                                            <?php else : ?>
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-blog.jpg" alt="<?php the_title(); ?>">
                                            <?php endif; ?>
                                        </p>
                                    </a>
                                    <div class="bp-info">
                                        <p class="bp-cate">
                                            <?php echo get_the_date('Y.m.d'); ?>
                                            <?php if (!empty($categories)) : ?>
                                                <?php foreach ($categories as $category) : ?>
                                                    <a href="<?php echo get_category_link($category->term_id); ?>"><?php echo $category->name; ?></a>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </p>
                                        <span>
                                            <a href="<?php the_permalink(); ?>" class="bp-title-link"><?php the_title(); ?></a>
                                        </span>
                                    </div>
                                </li>
                            <?php endwhile; 
                            wp_reset_postdata();
                        else : ?>
                            <li class="bp-no-posts">ブログ記事がありません。</li>
                        <?php endif; ?>
                    </ul>
                    
                    <!-- PAGINATION -->
                    <?php if ($blog_query->max_num_pages > 1) : ?>
                        <div class="bp-pager">
                            <?php
                            echo paginate_links(array(
                                'total' => $blog_query->max_num_pages,
                                'current' => $paged,
                                'prev_text' => '‹',
                                'next_text' => '›',
                                'mid_size' => 2,
                                'end_size' => 1,
                                'type' => 'list'
                            ));
                            ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- SIDEBAR -->
                <div id="bp-side">
                    
                    <!-- お知らせウィジェット -->
                    <div class="bp-widget">
                        <h3 class="bp-widget-title">お知らせ</h3>
                        <ul>
                            <?php 
                            $news_query = new WP_Query(array(
                                'post_type' => 'news', 
                                'posts_per_page' => 10
                            ));
                            while ($news_query->have_posts()) : $news_query->the_post(); ?>
                                <li>
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </li>
                            <?php endwhile; 
                            wp_reset_postdata(); ?>
                        </ul>
                    </div>
                    
                    <!-- カテゴリーウィジェット -->
                    <div class="bp-widget">
                        <h3 class="bp-widget-title">カテゴリー</h3>
                        <ul>
                            <?php 
                            $categories = get_categories(array(
                                'taxonomy' => 'category',
                                'hide_empty' => true,
                                'orderby' => 'name',
                                'order' => 'ASC'
                            ));
                            foreach ($categories as $category) : ?>
                                <li class="cat-item">
                                    <a href="<?php echo get_category_link($category->term_id); ?>">
                                        <?php echo $category->name; ?>
                                        <span class="bp-cat-count">(<?php echo $category->count; ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- 月別アーカイブウィジェット -->
                    <div class="bp-widget">
                        <h3 class="bp-widget-title">月別アーカイブ</h3>
                        <ul>
                            <?php 
                            $archives = wp_get_archives(array(
                                'type' => 'monthly',
                                'post_type' => 'blog',
                                'show_post_count' => true,
                                'echo' => 0,
                                'format' => 'html'
                            ));
                            echo $archives;
                            ?>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>

<style>

</style>

<?php get_footer(); ?>