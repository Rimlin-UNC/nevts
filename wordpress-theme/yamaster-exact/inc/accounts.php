<?php
if (!defined('ABSPATH')) { exit; }
function sip_preferences() {
    $defaults=array('savedArticles'=>array(),'favoriteListings'=>array(),'avatarId'=>null,'notifications'=>array());
    if (!is_user_logged_in()) { return $defaults; }
    $saved=get_user_meta(get_current_user_id(),'sip_preferences',true);
    return array_merge($defaults,is_array($saved)?$saved:array());
}
function sip_like_count($id) {
    global $wpdb;
    return (int)$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->usermeta} WHERE meta_key = %s AND meta_value = '1'",'sip_like_'.absint($id)));
}
function sip_liked_articles() {
    if (!is_user_logged_in()) { return array(); }
    $ids=array();
    foreach (get_user_meta(get_current_user_id()) as $key=>$values) { if (preg_match('/^sip_like_([0-9]+)$/',$key,$m) && $values[0]==='1') { $ids[]=(int)$m[1]; } }
    return $ids;
}
add_action('rest_api_init',function () {
    $permission=function () { return is_user_logged_in()?true:new WP_Error('sip_auth','Войдите, чтобы сохранить изменения.',array('status'=>401)); };
    register_rest_route('sip/v1','/preferences',array('methods'=>'POST','permission_callback'=>$permission,'callback'=>function ($r) {
        $prefs=sip_preferences(); $key=$r->get_param('key');
        if (in_array($key,array('savedArticles','favoriteListings'),true)) {
            $id=absint($r->get_param('id')); $post=get_post($id); $type=$key==='savedArticles'?'sip_article':'sip_listing';
            if (!$post || $post->post_type!==$type || $post->post_status!=='publish') { return new WP_Error('sip_item','Материал не найден.',array('status'=>404)); }
            $ids=array_map('absint',$prefs[$key]); $index=array_search($id,$ids,true);
            if ($index===false) { if(count($ids)>=1000) { return new WP_Error('sip_limit','Не более 1000 избранных материалов.',array('status'=>400)); } $ids[]=$id; } else { unset($ids[$index]); }
            $prefs[$key]=array_values($ids);
        } elseif ($key==='avatarId') {
            $id=$r->get_param('value'); $allowed=array_column(sip_seed('avatars'),'id');
            if ($id!==null && !in_array($id,$allowed,true)) { return new WP_Error('sip_avatar','Неизвестный аватар.',array('status'=>400)); }
            $prefs['avatarId']=$id;
        } elseif ($key==='notification') {
            $index=$r->get_param('index');
            if (!is_numeric($index) || (int)$index<0 || (int)$index>4 || !is_bool($r->get_param('value'))) { return new WP_Error('sip_pref','Неверная настройка.',array('status'=>400)); }
            $prefs['notifications'][(int)$index]=$r->get_param('value');
        } else { return new WP_Error('sip_pref','Неизвестная настройка.',array('status'=>400)); }
        update_user_meta(get_current_user_id(),'sip_preferences',$prefs);
        return $prefs;
    }));
    register_rest_route('sip/v1','/like',array('methods'=>'POST','permission_callback'=>$permission,'callback'=>function ($r) {
        $id=absint($r->get_param('id')); $post=get_post($id);
        if (!$post || $post->post_type!=='sip_article' || $post->post_status!=='publish') { return new WP_Error('sip_article','Статья не найдена.',array('status'=>404)); }
        $key='sip_like_'.$id; $uid=get_current_user_id();
        $liked=get_user_meta($uid,$key,true)!=='1';
        if ($liked) { update_user_meta($uid,$key,'1'); } else { delete_user_meta($uid,$key); }
        return array('liked'=>$liked,'count'=>sip_like_count($id));
    }));
});
function sip_public_leaderboard() {
    $authors=array();
    foreach (get_posts(array('post_type'=>'sip_article','post_status'=>'publish','numberposts'=>500)) as $post) {
        $id=$post->post_author; $user=get_userdata($id); if (!$user) { continue; }
        if (!isset($authors[$id])) { $authors[$id]=array('id'=>(int)$id,'name'=>$user->display_name,'avatar'=>'ЯМ','articlesCount'=>0,'totalLikes'=>0,'totalComments'=>0,'discount'=>0,'rank'=>0,'qualifiedBonusArticles'=>0); }
        $likes=sip_like_count($post->ID); $comments=(int)get_comments_number($post->ID);
        $authors[$id]['articlesCount']++; $authors[$id]['totalLikes']+=$likes; $authors[$id]['totalComments']+=$comments;
        if ($likes>=20 || $comments>=10) { $authors[$id]['qualifiedBonusArticles']++; }
    }
    foreach ($authors as &$a) { $a['discount']=min(15,floor($a['articlesCount']/10)+0.5*floor($a['qualifiedBonusArticles']/10)); } unset($a);
    usort($authors,function ($a,$b) { return ($b['articlesCount']<=>$a['articlesCount']) ?: ($b['totalLikes']<=>$a['totalLikes']); });
    $authors=array_slice($authors,0,10); foreach ($authors as $i=>&$a) { $a['rank']=$i+1; } unset($a);
    return $authors;
}
