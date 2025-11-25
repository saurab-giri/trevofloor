<?php
get_header();
?>

	<main id="primary" class="site-main">

		<?php if ( have_posts() ) : 
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();
				?>
				<div class="archive-section">
					<?php the_content(); ?>
				</div>
				<?php

			endwhile;
		endif;
		?>

	</main><!-- #main -->

<?php
get_footer();