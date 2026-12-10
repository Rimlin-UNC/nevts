<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<?php if(sip_is_app_page()): ?>
<div id="root"></div><noscript>Для работы сайта и калькуляторов включите JavaScript.</noscript>
<?php else: ?>
<main style="max-width:1000px;margin:50px auto;padding:24px"><a href="<?php echo esc_url(home_url('/')); ?>">← На главную</a>
<?php if(have_posts()): while(have_posts()): the_post(); ?><article><h1><?php the_title(); ?></h1><?php the_content(); wp_link_pages(); ?></article><?php endwhile; the_posts_pagination(); else: ?><h1>Страница не найдена</h1><?php endif; ?></main>
<?php endif; ?>
<?php wp_footer(); ?></body></html>
