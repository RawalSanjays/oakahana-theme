<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
    
    <h1 style="text-align: center; padding: 150px 20px 20px;"><?php the_title(); ?></h1>
    
    <div style="max-width: 800px; margin: 0 auto; padding: 20px;">
        <?php the_content(); ?>
    </div>
    
<?php endwhile; ?>

<?php get_footer(); ?>