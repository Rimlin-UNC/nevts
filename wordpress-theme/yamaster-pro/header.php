<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#main">Перейти к содержимому</a>
<header class="header"><div class="wrap nav"><a class="brand" href="<?php echo esc_url(home_url('/')); ?>">Я<span>Мастер</span><small>СИП-ПАНЕЛИ И ДОМА</small></a><nav aria-label="Основная навигация"><?php if(has_nav_menu('primary')) { wp_nav_menu(array('theme_location'=>'primary','container'=>false)); } else { ?><a href="<?php echo yp_anchor('panels'); ?>">Продукция</a><a href="<?php echo yp_anchor('services'); ?>">Услуги</a><a href="<?php echo yp_anchor('projects'); ?>">Проекты</a><a href="<?php echo yp_anchor('calculator'); ?>">Калькулятор</a><?php } ?></nav><a class="btn small" href="<?php echo yp_anchor('contact'); ?>">Обсудить проект ↗</a></div></header>
