<?php
/** Run against an isolated disposable WordPress installation, never a live database.
 * SIP_WP_TEST_ROOT=/path/to/test-wordpress php tests/wordpress-integration.php
 */
$root=getenv('SIP_WP_TEST_ROOT');
if (!$root || !file_exists($root.'/wp-load.php') || !getenv('SIP_ALLOW_TEST_WRITES')) { fwrite(STDERR,"Use SIP_WP_TEST_ROOT and SIP_ALLOW_TEST_WRITES=1 with a disposable database.\n"); exit(2); }
$_SERVER['HTTP_HOST']='sip.test'; $_SERVER['SERVER_NAME']='sip.test'; $_SERVER['REQUEST_METHOD']='GET';
require $root.'/wp-load.php';
if (get_stylesheet()!=='yamaster-exact') { throw new Exception('Activate yamaster-exact first'); }
function check($ok,$label) { if(!$ok) { throw new Exception('FAIL: '.$label); } echo 'PASS: '.$label."\n"; }
function call_sip($path,$body) { $r=new WP_REST_Request('POST','/sip/v1/'.$path); $r->set_body_params($body); if ($path==='leads') { $r->set_header('X-WP-Nonce',wp_create_nonce('wp_rest')); } return rest_do_request($r); }
check(function_exists('sip_settings'),'theme loaded');
check(isset(sip_settings()['advancedPrices']['sip']['150']['12']),'price settings loaded');
try { sip_validate_tree(array('rate'=>-1),array('rate'=>100)); check(false,'negative tariff'); } catch(InvalidArgumentException $e) { check(true,'negative tariff rejected'); }
try { sip_validate_tree(array('bad'=>1),array('rate'=>100)); check(false,'schema'); } catch(InvalidArgumentException $e) { check(true,'wrong content schema rejected'); }
check(sip_validate_tree(array('name'=>'<script>x</script>OK'),array('name'=>''))['name']==='OK','content sanitized');
wp_set_current_user(0);
check(call_sip('articles',array('title'=>'Unauthenticated','content'=>'Blocked'))->get_status()===401,'anonymous article submission rejected');
check(call_sip('preferences',array('key'=>'avatarId','value'=>null))->get_status()===401,'anonymous preference writes rejected');
$uid=wp_create_user('sip_case_'.wp_generate_password(8,false),wp_generate_password(),'sip-'.wp_generate_password(8,false).'@example.test');
check(!is_wp_error($uid),'test subscriber created'); wp_set_current_user($uid);
check(!current_user_can('manage_options'),'subscriber has no administrator privileges');
$r=call_sip('profile',array('name'=>'SIP Test','phone'=>'+358 123456789','role'=>'administrator'));
check($r->get_status()===200 && get_userdata($uid)->display_name==='SIP Test','profile saved');
check(!current_user_can('manage_options'),'profile cannot elevate role');
$r=call_sip('articles',array('title'=>'Integration article','content'=>'Article text','post_author'=>1,'post_status'=>'publish'));
check($r->get_status()===200,'article endpoint succeeds'); $article=$r->get_data()['id']; $p=get_post($article);
check($p->post_status==='pending' && (int)$p->post_author===$uid,'article author and moderation enforced server-side');
update_user_meta($uid,'sip_last_submission',0);
$r=call_sip('listings',array('title'=>'Test listing','content'=>'Description','category'=>'sip-panels','city'=>'Helsinki','price'=>1200,'images'=>array()));
check($r->get_status()===200,'listing saved'); $listing=$r->get_data()['id'];
update_user_meta($uid,'sip_last_submission',0);
$r=call_sip('listings',array('title'=>'Bad image','content'=>'Description','category'=>'sip-panels','price'=>100,'images'=>array('data:image/webp;base64,PHNjcmlwdD4=')));
check($r->get_status()===400,'invalid photo rejected');
check(call_sip('preferences',array('key'=>'favoriteListings','id'=>$listing))->get_status()===404,'unpublished listing cannot be bookmarked');
wp_publish_post($article);wp_publish_post($listing);
$r=call_sip('preferences',array('key'=>'favoriteListings','id'=>$listing));
check(in_array($listing,$r->get_data()['favoriteListings'],true),'favorite saved');
wp_cache_delete($uid,'user_meta');check(in_array($listing,sip_preferences()['favoriteListings'],true),'favorite read back from database');
check(call_sip('preferences',array('key'=>'avatarId','value'=>'<script>'))->get_status()===400,'arbitrary avatar rejected');
$r=call_sip('preferences',array('key'=>'avatarId','value'=>'bear'));check($r->get_status()===200 && sip_preferences()['avatarId']==='bear','avatar preference saved');
$r=call_sip('like',array('id'=>$article));check($r->get_status()===200 && $r->get_data()['count']===1,'unique user like saved');
$r=call_sip('like',array('id'=>$article));check($r->get_data()['count']===0,'like removed without duplication');
$r=call_sip('leads',array('name'=>'SIP Test','phone'=>'+3581234567','calculation'=>array('area'=>100)));check($r->get_status()===200,'calculation request saved');$lead=$r->get_data()['id'];check(get_post_status($lead)==='private','lead is private');wp_delete_post($lead,true);

$profile=sip_profile();check($profile['id']===$uid && count($profile['articles'])===1 && count($profile['listings'])===1,'cabinet contains own entries');
$urls_before=sip_page_urls();check(sip_create_app_pages()===false,'native WordPress pages created');
$count=count(get_posts(array('post_type'=>'page','numberposts'=>100)));sip_create_app_pages();check(count(get_posts(array('post_type'=>'page','numberposts'=>100)))===$count,'page creation idempotent');
$pages=get_posts(array('post_type'=>'page','meta_key'=>'_sip_screen','meta_value'=>'calculator','numberposts'=>1));
global $wp_query;$wp_query=new WP_Query(array('page_id'=>$pages[0]->ID));
check(sip_is_app_page(),'calculator WordPress page recognized');
do_action('wp_enqueue_scripts');
$script=wp_scripts()->registered['sip-app'];check(strpos(implode('', $script->extra['before']),'window.sipWP')!==false,'app bootstrap enqueued on internal page');
$tag=apply_filters('script_loader_tag','<script type="text/javascript" src="app.js"></script>','sip-app');
check(substr_count($tag,'type=')===1 && strpos($tag,'type="module"')!==false,'single module type attribute');
$admins=get_users(array('role'=>'administrator','number'=>1));check(!empty($admins),'test administrator exists');wp_set_current_user($admins[0]->ID);
require_once ABSPATH.'wp-admin/includes/template.php';
$before=get_option('sip_content_v2',null);$values=sip_settings()['basePricePerM2'];$values['150']=17000;
$_POST=array('sip_section'=>'basePricePerM2','sip_values'=>$values);$_REQUEST['_wpnonce']=wp_create_nonce('sip_content');
ob_start();sip_content_page();$html=ob_get_clean();
check(sip_settings()['basePricePerM2']['150']===17000,'admin tariff change persisted without rebuild');
check(strpos($html,'sip_values[150]')!==false,'admin uses native form field names');
if($before===null)delete_option('sip_content_v2');else update_option('sip_content_v2',$before);
$_POST=array();$_REQUEST=array();
wp_delete_post($article,true);wp_delete_post($listing,true);require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($uid);
echo "ALL INTEGRATION TESTS PASSED\n";
