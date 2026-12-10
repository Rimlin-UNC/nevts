<?php get_header(); ?>
<main id="main"><section><div class="wrap entry-content">
<?php if(have_posts()): while(have_posts()): the_post(); ?>
<article <?php post_class(); ?>><h1><?php if(!is_singular()): ?><a href="<?php the_permalink(); ?>"><?php endif; ?><?php the_title(); ?><?php if(!is_singular()): ?></a><?php endif; ?></h1><?php if(is_singular()) { the_content(); wp_link_pages(); } else { the_excerpt(); } ?></article>
<?php endwhile; the_posts_pagination(); else: ?><h1>Материалы не найдены</h1><?php endif; ?>
</div></section></main><?php get_footer(); ?>
