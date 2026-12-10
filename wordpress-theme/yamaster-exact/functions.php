<?php
/** WordPress host for the original SIP application. */
if (!defined('ABSPATH')) { exit; }
add_action('after_setup_theme', function () { add_theme_support('title-tag'); add_theme_support('post-thumbnails'); });
add_action('init', function () {
    register_post_type('sip_article', array('label'=>'СИП: статьи', 'public'=>false, 'show_ui'=>true, 'show_in_rest'=>true, 'supports'=>array('title','editor','author','thumbnail','comments'), 'capability_type'=>'post', 'map_meta_cap'=>true));
    register_post_type('sip_listing', array('label'=>'СИП: объявления', 'public'=>false, 'show_ui'=>true, 'show_in_rest'=>true, 'supports'=>array('title','editor','author'), 'capability_type'=>'post', 'map_meta_cap'=>true));
});
function sip_seed($name) {
    $path = get_theme_file_path('/data/'.$name.'.json');
    return file_exists($path) ? json_decode(file_get_contents($path), true) : array();
}
function sip_data($type) {
    $out = array();
    $posts = get_posts(array('post_type'=>$type, 'post_status'=>'publish', 'numberposts'=>500, 'orderby'=>'date', 'order'=>'DESC'));
    foreach ($posts as $p) {
        $d = get_post_meta($p->ID, '_sip_original', true);
        if (!is_array($d)) { $d = array(); }
        $d['id'] = $p->ID;
        $d['title'] = $p->post_title;
        $d['content'] = $p->post_content;
        $d['likes'] = sip_like_count($p->ID);
        $author = get_userdata($p->post_author);
        $name = $author ? $author->display_name : 'Ямастер';
        if ($type === 'sip_article') {
            $d = array_merge(array('slug'=>$p->post_name, 'excerpt'=>wp_trim_words(wp_strip_all_tags($p->post_content),35), 'category'=>'Новости', 'tags'=>array(), 'date'=>get_the_date('', $p), 'readTime'=>'5 мин', 'image'=>'', 'author'=>$name, 'authorAvatar'=>'ЯМ', 'likes'=>0, 'views'=>0, 'comments'=>array()), $d);
            // Only WordPress-approved comments are public; prototype comments remain seed content.
            foreach (get_comments(array('post_id'=>$p->ID,'status'=>'approve','number'=>200)) as $c) {
                $d['comments'][] = array('id'=>(int)$c->comment_ID,'author'=>$c->comment_author,'avatar'=>'ЯМ','text'=>$c->comment_content,'date'=>mysql2date('d.m.Y',$c->comment_date),'likes'=>0);
            }
        } else {
            $d['description'] = $p->post_content;
            $d = array_merge(array('city'=>'','price'=>0,'category'=>'sip-panels','postedAt'=>get_the_date('', $p),'views'=>0,'inquiries'=>0,'seller'=>array('name'=>$name,'avatar'=>'ЯМ','rating'=>0,'verified'=>false),'specs'=>array(),'tags'=>array(),'images'=>array()),$d);
        }
        $out[] = $d;
    }
    return $out;
}
function sip_profile() {
    if (!is_user_logged_in()) { return null; }
    $u = wp_get_current_user();
    $articles = array(); $listings = array();
    foreach (get_posts(array('post_type'=>array('sip_article','sip_listing'),'author'=>$u->ID,'post_status'=>array('publish','pending','draft','private'),'numberposts'=>500)) as $p) {
        $status = $p->post_status === 'publish' ? 'published' : ($p->post_status === 'pending' ? 'moderation' : 'draft');
        $item = array('id'=>$p->ID,'title'=>$p->post_title,'status'=>$status,'date'=>get_the_date('', $p),'likes'=>sip_like_count($p->ID),'comments'=>(int)get_comments_number($p->ID),'views'=>0,'qualifiesForBonus'=>(sip_like_count($p->ID)>=20 || get_comments_number($p->ID)>=10));
        if ($p->post_type === 'sip_article') { $articles[] = $item; } else { $meta=get_post_meta($p->ID,'_sip_original',true); $listings[]=array_merge($item,array('category'=>$meta['category'] ?? 'sip-panels','city'=>$meta['city'] ?? '', 'price'=>$meta['price'] ?? 0,'inquiries'=>0)); }
    }
    $published=array_values(array_filter($articles,function ($a) {return $a['status']==='published';}));
    $qualifying=count(array_filter($published,function ($a) {return $a['qualifiesForBonus'];}));
    $discount=min(15,floor(count($published)/10)+0.5*floor($qualifying/10));
    return array('id'=>$u->ID,'name'=>$u->display_name,'email'=>$u->user_email,'phone'=>(string)get_user_meta($u->ID,'sip_phone',true),'avatar'=>'ЯМ','registeredDate'=>mysql2date('d.m.Y',$u->user_registered),'articlesCount'=>count($articles),'totalLikes'=>array_sum(array_column($articles,'likes')),'totalComments'=>array_sum(array_column($articles,'comments')),'totalViews'=>0,'discount'=>$discount,'level'=>'Новичок','articles'=>$articles,'listings'=>$listings,'badges'=>array());
}
add_action('wp_enqueue_scripts', function () {
    if (!sip_is_app_page()) { return; }
    $manifest_path = get_theme_file_path('/assets/manifest.json');
    if (!file_exists($manifest_path)) { return; }
    $manifest = json_decode(file_get_contents($manifest_path), true);
    $entry = $manifest['index.html'];
    foreach ($entry['css'] ?? array() as $i=>$css) { wp_enqueue_style('sip-app-'.$i, get_theme_file_uri('/assets/'.$css), array(), '1.1.0'); }
    wp_enqueue_style('sip-font','https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap',array(),null);
    wp_enqueue_script('sip-app',get_theme_file_uri('/assets/'.$entry['file']),array(),'1.1.0',true);
    $pages=sip_page_urls();
    $return = $pages['dashboard'];
    $config = array('api'=>rest_url('sip/v1/'),'nonce'=>wp_create_nonce('wp_rest'),'login'=>wp_login_url($return),'logout'=>wp_logout_url(home_url('/')),'register'=>wp_registration_url(),'recovery'=>wp_lostpassword_url($return),'admin'=>admin_url(),'profile'=>sip_profile(),'pages'=>$pages,'settings'=>sip_settings(),'preferences'=>sip_preferences(),'likedArticles'=>sip_liked_articles(),'leaderboard'=>sip_public_leaderboard());
    if (empty($config['settings']['site']['privacy'])) { $config['settings']['site']['privacy']=get_privacy_policy_url(); }
    if (get_option('sip_imported_v1')) { $config['articles']=sip_data('sip_article'); $config['listings']=sip_data('sip_listing'); }
    wp_add_inline_script('sip-app','window.sipWP = '.wp_json_encode($config, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
});
add_filter('script_loader_tag', function ($tag,$handle) { return $handle==='sip-app' ? str_replace('<script ', '<script type="module" ', preg_replace('/ type=["\'][^"\']*["\']/', '', $tag)) : $tag; },10,2);
add_action('template_redirect', function () {
    if (is_front_page() && is_user_logged_in()) { nocache_headers(); }
});
add_action('rest_api_init', function () {
    $permission = function () { return is_user_logged_in() ? true : new WP_Error('sip_auth','Сначала войдите в личный кабинет.',array('status'=>401)); };
    register_rest_route('sip/v1','/profile',array('methods'=>'POST','permission_callback'=>$permission,'callback'=>function ($r) {
        $name = sanitize_text_field((string)$r->get_param('name'));
        if (!$name || strlen($name)>200) { return new WP_Error('sip_name','Укажите имя до 200 символов.',array('status'=>400)); }
        $result=wp_update_user(array('ID'=>get_current_user_id(),'display_name'=>$name));
        if (is_wp_error($result)) { return $result; }
        update_user_meta(get_current_user_id(),'sip_phone',sanitize_text_field((string)$r->get_param('phone')));
        return array('saved'=>true);
    }));
    foreach (array('articles'=>'sip_article','listings'=>'sip_listing') as $route=>$type) {
        register_rest_route('sip/v1','/'.$route,array('methods'=>'POST','permission_callback'=>$permission,'callback'=>function ($r) use ($type) {
            $title=sanitize_text_field((string)$r->get_param('title')); $content=sanitize_textarea_field((string)$r->get_param('content'));
            if (!$title || !$content || strlen($title)>500 || strlen($content)>100000) { return new WP_Error('sip_input','Проверьте заголовок и текст (до 100 КБ).',array('status'=>400)); }
            $uid=get_current_user_id(); $last=(int)get_user_meta($uid,'sip_last_submission',true);
            if (time()-$last<15) { return new WP_Error('sip_limit','Подождите 15 секунд перед следующей отправкой.',array('status'=>429)); }
            $meta=array('category'=>sanitize_text_field((string)$r->get_param('category')),'tags'=>array_values(array_filter(array_map('sanitize_text_field',explode(',',substr((string)$r->get_param('tags'),0,2000))))));
            if ($type==='sip_listing') {
                $allowed=array('sip-panels','lumber','hardware','services','land','equipment','ready-homes');
                if (!in_array($meta['category'],$allowed,true) || !is_numeric($r->get_param('price')) || (float)$r->get_param('price')<=0) { return new WP_Error('sip_listing_input','Проверьте категорию и цену.',array('status'=>400)); }
                $meta['city']=sanitize_text_field((string)$r->get_param('city')); $meta['price']=(float)$r->get_param('price'); $meta['unit']=sanitize_text_field((string)$r->get_param('unit')); $meta['specs']=array_map('sanitize_text_field',explode(',',(string)$r->get_param('specs')));
            }
            $images=$r->get_param('images') ?? array(); $validated=array();
            if (in_array($type,array('sip_listing','sip_article'),true)) {
                if (!is_array($images) || count($images)>10) { return new WP_Error('sip_images','Не более 10 фотографий.',array('status'=>400)); }
                foreach ($images as $image) {
                    if (!is_string($image) || strlen($image)>150000 || !preg_match('#^data:image/webp;base64,([A-Za-z0-9+/=]+)$#',$image,$match)) { return new WP_Error('sip_image','Требуется сжатое WebP-изображение.',array('status'=>400)); }
                    $bytes=base64_decode($match[1],true); $info=$bytes ? @getimagesizefromstring($bytes) : false;
                    if (!$info || $info['mime']!=='image/webp' || strlen($bytes)>102400 || $info[0]>2000 || $info[1]>2000) { return new WP_Error('sip_image','Фото должно быть WebP до 100 КБ и 2000×2000.',array('status'=>400)); }
                    $validated[]=$bytes;
                }
            }
            $id=wp_insert_post(array('post_type'=>$type,'post_status'=>'pending','post_title'=>$title,'post_content'=>$content,'post_author'=>$uid),true);
            if (is_wp_error($id)) { return $id; }
            if (in_array($type,array('sip_listing','sip_article'),true)) {
                $meta['images']=array();
                foreach ($validated as $bytes) {
                    $upload=wp_upload_bits('sip-'.wp_generate_uuid4().'.webp',null,$bytes);
                    if ($upload['error']) { wp_delete_post($id,true); return new WP_Error('sip_upload','Не удалось сохранить фото. Повторите отправку.',array('status'=>500)); }
                    $attachment=wp_insert_attachment(array('post_mime_type'=>'image/webp','post_title'=>$title,'post_status'=>'inherit','post_author'=>$uid),$upload['file'],$id,true);
                    if (is_wp_error($attachment)) { wp_delete_file($upload['file']); wp_delete_post($id,true); return $attachment; }
                    $meta['images'][]=esc_url_raw($upload['url']);
                    if ($type==='sip_article' && empty($meta['image'])) { $meta['image']=esc_url_raw($upload['url']); set_post_thumbnail($id,$attachment); }
                }
            }
            update_post_meta($id,'_sip_original',$meta); update_user_meta($uid,'sip_last_submission',time());
            return array('id'=>$id,'status'=>'pending');
        }));
    }
    register_rest_route('sip/v1','/comments',array('methods'=>'POST','permission_callback'=>$permission,'callback'=>function ($r) {
        $post=get_post(absint($r->get_param('article'))); $text=sanitize_textarea_field((string)$r->get_param('text'));
        if (!$post || $post->post_type!=='sip_article' || $post->post_status!=='publish' || !$text || strlen($text)>10000) { return new WP_Error('sip_comment','Комментарий недоступен.',array('status'=>400)); }
        $u=wp_get_current_user();
        $id=wp_new_comment(array('comment_post_ID'=>$post->ID,'comment_content'=>$text,'user_id'=>$u->ID,'comment_author'=>$u->display_name,'comment_author_email'=>$u->user_email),true);
        return is_wp_error($id) ? $id : array('id'=>$id,'message'=>'Комментарий отправлен. Публикация зависит от настроек модерации.');
    }));
});
add_action('admin_menu',function () { add_theme_page('Ямастер: установка','Ямастер: установка','manage_options','sip-setup','sip_setup_page'); });
function sip_setup_page() {
    if (!current_user_can('manage_options')) { return; }
    echo '<div class="wrap"><h1>Ямастер — оригинальный прототип</h1><p>Импорт переносит статьи и объявления прототипа в WordPress. Это демонстрационные данные, проверьте их перед публикацией. Повторный импорт не перезаписывает правки.</p>';
    if (isset($_POST['sip_import'])) {
        check_admin_referer('sip_import');
        $failed=false;
        foreach (array('blogArticles'=>'sip_article','listings'=>'sip_listing') as $file=>$type) {
            foreach (sip_seed($file) as $d) {
                $seed=$type.'_'.$d['id'];
                $exists=get_posts(array('post_type'=>$type,'post_status'=>'any','meta_key'=>'_sip_seed','meta_value'=>$seed,'numberposts'=>1));
                if ($exists) { continue; }
                $images=$r->get_param('images') ?? array(); $validated=array();
            if (in_array($type,array('sip_listing','sip_article'),true)) {
                if (!is_array($images) || count($images)>10) { return new WP_Error('sip_images','Не более 10 фотографий.',array('status'=>400)); }
                foreach ($images as $image) {
                    if (!is_string($image) || strlen($image)>150000 || !preg_match('#^data:image/webp;base64,([A-Za-z0-9+/=]+)$#',$image,$match)) { return new WP_Error('sip_image','Требуется сжатое WebP-изображение.',array('status'=>400)); }
                    $bytes=base64_decode($match[1],true); $info=$bytes ? @getimagesizefromstring($bytes) : false;
                    if (!$info || $info['mime']!=='image/webp' || strlen($bytes)>102400 || $info[0]>2000 || $info[1]>2000) { return new WP_Error('sip_image','Фото должно быть WebP до 100 КБ и 2000×2000.',array('status'=>400)); }
                    $validated[]=$bytes;
                }
            }
            $id=wp_insert_post(array('post_type'=>$type,'post_status'=>'publish','post_title'=>sanitize_text_field($d['title']),'post_content'=>wp_kses_post($d['content'] ?? $d['description'] ?? ''),'post_author'=>get_current_user_id()),true);
                if (is_wp_error($id)) { $failed=true; continue; }
                update_post_meta($id,'_sip_seed',$seed); update_post_meta($id,'_sip_original',$d);
            }
        }
        if (!$failed) { update_option('sip_imported_v1',1,false); }
        echo $failed ? '<p>Часть записей не импортирована. Повторите импорт.</p>' : '<p>Импорт завершён. Блог и объявления теперь берутся из WordPress.</p>';
    }
    echo '<form method="post">'; wp_nonce_field('sip_import'); submit_button('Импортировать содержимое прототипа','primary','sip_import'); echo '</form><p>Статьи и объявления редактируются в соответствующих разделах слева. Пользователи — в разделе «Пользователи», модерация — через статус записей. Регистрация включается в «Настройки → Общие»; роль новых пользователей — «Подписчик».</p><p>Главная и тарифы калькуляторов пока редактируются в исходниках React. Фото остаются на внешних адресах оригинала. OAuth, SMS, постоянные лайки, уведомления и реальные бонусы не подключены. Фото объявлений сохраняются в медиабиблиотеке.</p></div>';
}

add_action('init',function () {
    register_post_type('sip_lead',array('label'=>'СИП: заявки расчёта','public'=>false,'show_ui'=>true,'supports'=>array('title','editor'),'capability_type'=>'post','map_meta_cap'=>true,'capabilities'=>array('create_posts'=>'do_not_allow')));
});
add_action('rest_api_init',function () {
    register_rest_route('sip/v1','/leads',array('methods'=>'POST','permission_callback'=>function ($r) {
        return wp_verify_nonce($r->get_header('X-WP-Nonce'),'wp_rest') ? true : new WP_Error('sip_nonce','Обновите страницу перед отправкой.',array('status'=>403));
    },'callback'=>function ($r) {
        $name=sanitize_text_field((string)$r->get_param('name')); $phone=sanitize_text_field((string)$r->get_param('phone'));
        $calc=$r->get_param('calculation');
        if (!$name || strlen($name)>200 || strlen($phone)>60 || !preg_match('/[0-9]{3}/',$phone) || !is_array($calc) || strlen(wp_json_encode($calc))>30000) { return new WP_Error('sip_lead_input','Проверьте имя, телефон и параметры расчёта.',array('status'=>400)); }
        $key='sip_lead_'.hash_hmac('sha256',$_SERVER['REMOTE_ADDR'] ?? '',wp_salt());
        if (get_transient($key)) { return new WP_Error('sip_limit','Заявка уже отправлялась. Повторите через минуту.',array('status'=>429)); }
        $body="Имя: ".$name."\nТелефон: ".$phone."\nПараметры (предварительный расчёт):\n".wp_json_encode(map_deep($calc,'sanitize_text_field'),JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
        $id=wp_insert_post(array('post_type'=>'sip_lead','post_status'=>'private','post_title'=>$name.' — '.current_time('mysql'),'post_content'=>$body),true);
        if (is_wp_error($id)) { return $id; }
        set_transient($key,1,60);
        return array('id'=>$id,'saved'=>true);
    }));
});

add_action('add_meta_boxes',function () {
    foreach (array('sip_article','sip_listing') as $type) {
        add_meta_box('sip_details','Параметры карточки','sip_meta_box',$type,'normal');
    }
});
function sip_meta_box($post) {
    wp_nonce_field('sip_details','sip_details_nonce');
    $meta=get_post_meta($post->ID,'_sip_original',true); if (!is_array($meta)) { $meta=array(); }
    $fields=$post->post_type==='sip_listing' ? array('category'=>'Категория: sip-panels, lumber, hardware, services, land, equipment, ready-homes','city'=>'Город','price'=>'Цена','unit'=>'Единица цены') : array('category'=>'Категория статьи','excerpt'=>'Краткое описание','image'=>'URL изображения','readTime'=>'Время чтения');
    foreach ($fields as $key=>$label) {
        echo '<p><label>'.esc_html($label).'<br><input class="widefat" name="sip_fields['.esc_attr($key).']" value="'.esc_attr($meta[$key] ?? '').'"></label></p>';
    }
    if ($post->post_type==='sip_listing') { foreach ($meta['images'] ?? array() as $image) { echo '<img src="'.esc_url($image).'" alt="Фото объявления" style="max-width:150px;margin:4px">'; } }
}
add_action('save_post',function ($id) {
    if (!in_array(get_post_type($id),array('sip_article','sip_listing'),true) || wp_is_post_autosave($id) || wp_is_post_revision($id) || !isset($_POST['sip_details_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sip_details_nonce'])),'sip_details') || !current_user_can('edit_post',$id)) { return; }
    $fields=isset($_POST['sip_fields']) && is_array($_POST['sip_fields']) ? wp_unslash($_POST['sip_fields']) : array();
    $meta=get_post_meta($id,'_sip_original',true); if (!is_array($meta)) { $meta=array(); }
    $allowed=get_post_type($id)==='sip_listing' ? array('category','city','price','unit') : array('category','excerpt','image','readTime');
    foreach ($allowed as $key) {
        if (!isset($fields[$key]) || !is_scalar($fields[$key])) { continue; }
        $meta[$key]=$key==='image' ? esc_url_raw($fields[$key]) : ($key==='price' ? max(0,(float)$fields[$key]) : sanitize_text_field($fields[$key]));
    }
    update_post_meta($id,'_sip_original',$meta);
});

require_once __DIR__.'/inc/content.php';
require_once __DIR__.'/inc/pages.php';
require_once __DIR__.'/inc/accounts.php';
