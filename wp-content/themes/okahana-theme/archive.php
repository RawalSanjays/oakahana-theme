<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package medist
 */

get_header();
?>
<div class="archive-box">
            
            <div class="archive-box--title">
                <div class="small-t2">
                    <div class="container">
                    	<?php
				echo post_type_archive_title( '<h2>', '</h2>' );
				the_archive_description( '<div class="archive-description">', '</div>' );
					$qo = get_queried_object();

				?>
                    </div>
                </div>
            </div>
		<?php if ( have_posts() ) : ?>
			<div class="archive-box--list small-t2">
                <div class="container">
                	<div class="row">
                	<?php 
                	if($qo->name == 'album'){
                		echo '<div class="album-container">';
                	}
                	if($qo->name == 'notice'){
                		echo '<div class="col-md-12"><ul>';
                	}
                	?>
			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', get_post_type() );
			endwhile;
			the_posts_navigation();
		else :
			get_template_part( 'template-parts/content', 'none' );
		endif;
		?>
		
                </div>
                	</div>
                	</div>
				</div>
            </div>
</div>

<div id="myModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg" class="img-fluid">
</div>
<?php
//get_sidebar();
get_footer();
