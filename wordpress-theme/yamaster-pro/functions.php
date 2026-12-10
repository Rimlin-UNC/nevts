<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', array('search-form','comment-form','gallery','caption','style','script'));
    register_nav_menus(array('primary' => 'Основное меню'));
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('yamaster-pro', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('yamaster-pro', get_theme_file_uri('/assets/site.js'), array(), '1.0.0', true);
});
add_action('customize_register', function ($c) {
    $c->add_section('yp_content', array('title'=>'Ямастер: тексты и контакты'));
    foreach (array('headline'=>'Строим дома из СИП-панелей под ключ','lead'=>'Собственное производство панелей, комплектация и строительство — от проекта до отделки.','phone'=>'','email'=>'') as $key=>$default) {
        $c->add_setting('yp_'.$key, array('default'=>$default, 'sanitize_callback'=>$key==='email'?'sanitize_email':'sanitize_text_field'));
        $c->add_control('yp_'.$key, array('section'=>'yp_content','label'=>array('headline'=>'Главный заголовок','lead'=>'Описание','phone'=>'Телефон','email'=>'Email для обращений')[$key]));
    }
});
function yp_anchor($id) { return esc_url(home_url('/#'.$id)); }
