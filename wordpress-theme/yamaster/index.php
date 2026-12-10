<?php get_header(); ?>

<main id="main" class="section">
	<div class="container entry-content">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class(); ?>>
					<h1><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h1>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<h1><?php esc_html_e( 'Материалы скоро появятся', 'yamaster' ); ?></h1>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
