<?php get_header(); ?>

<main id="main" class="section">
	<div class="container entry-content">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
