<?php
if (!defined('ABSPATH')) { exit; }
function sip_page_definitions() {
    return array('blog'=>array('blog','Блог'),'services'=>array('services','Услуги'),'marketplace'=>array('marketplace','Объявления'),'dashboard'=>array('account','Личный кабинет'),'calculator'=>array('calculator','Калькулятор строительства'));
}
function sip_is_app_page() { return is_front_page() || (is_page() && in_array(get_post_meta(get_queried_object_id(),'_sip_screen',true),array_keys(sip_page_definitions()),true)); }
function sip_page_urls() {
    $out=array('home'=>home_url('/'));
    foreach (sip_page_definitions() as $screen=>$definition) {
        $posts=get_posts(array('post_type'=>'page','post_status'=>'publish','meta_key'=>'_sip_screen','meta_value'=>$screen,'numberposts'=>1));
        $out[$screen]=$posts ? get_permalink($posts[0]) : add_query_arg('sip_page',$screen,home_url('/'));
    }
    return $out;
}
add_action('admin_post_sip_create_pages',function () {
    if (!current_user_can('manage_options')) { wp_die('Недостаточно прав'); }
    check_admin_referer('sip_create_pages');
    $failed=sip_create_app_pages();
    wp_safe_redirect(add_query_arg(array('page'=>'sip-pages','sip_created'=>$failed?'partial':'yes'),admin_url('themes.php'))); exit;
});
add_action('admin_menu',function () { add_theme_page('Страницы приложения','Ямастер: страницы','manage_options','sip-pages',function () {
    if (!current_user_can('manage_options')) { return; }
    echo '<div class="wrap"><h1>Страницы приложения</h1><p>Создайте настоящие страницы WordPress для блога, услуг, объявлений, кабинета и калькулятора. Существующий контент не перезаписывается. Повторное нажатие не создаёт копий.</p><form action="'.esc_url(admin_url('admin-post.php')).'" method="post"><input type="hidden" name="action" value="sip_create_pages">';
    wp_nonce_field('sip_create_pages'); submit_button('Создать страницы'); echo '</form><ul>';
    foreach (sip_page_urls() as $screen=>$url) { echo '<li>'.esc_html($screen).': <a href="'.esc_url($url).'">'.esc_html($url).'</a></li>'; }
    echo '</ul><p>Адреса также работают с обычными постоянными ссылками (?page_id=…). Содержимое этих экранов задаётся приложением; обычные страницы WordPress, включая политику, выводятся отдельно.</p></div>';
}); });
add_action('template_redirect',function () {
    if (sip_is_app_page()) {
        // Every app document contains per-session REST data. Prevent shared-cache account leaks.
        nocache_headers();
        if ((get_post_meta(get_queried_object_id(),'_sip_screen',true)==='dashboard' || (isset($_GET['sip_page']) && $_GET['sip_page']==='dashboard')) && !is_user_logged_in()) { auth_redirect(); }
    }
});
add_filter('wp_robots',function ($robots) { if (is_page() && get_post_meta(get_queried_object_id(),'_sip_screen',true)==='dashboard') { $robots['noindex']=true; $robots['nofollow']=true; } return $robots; });

function sip_create_app_pages() {
    $failed=false;
    foreach (sip_page_definitions() as $screen=>$definition) {
        $existing=get_posts(array('post_type'=>'page','post_status'=>array('publish','draft','private','pending'),'meta_key'=>'_sip_screen','meta_value'=>$screen,'numberposts'=>1));
        if ($existing) { continue; }
        // Never overwrite an unrelated existing page with the same slug.
        $id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>$definition[1],'post_name'=>$definition[0],'post_content'=>''),true);
        if (is_wp_error($id)) { $failed=true; continue; }
        update_post_meta($id,'_sip_screen',$screen);
    }
    return $failed;
}
