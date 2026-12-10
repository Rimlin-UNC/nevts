<?php
if (!defined('ABSPATH')) { exit; }
function sip_settings() {
    $defaults=sip_seed('settings');
    $saved=get_option('sip_content_v2',array());
    return array_merge($defaults,is_array($saved)?$saved:array());
}
/** Accept only the existing schema; reject structural changes rather than breaking React. */
function sip_validate_tree($value,$schema,$path='') {
    if (is_array($schema)) {
        if (!is_array($value) || count($value)!==count($schema)) { throw new InvalidArgumentException($path.': неверная структура'); }
        $out=array();
        foreach ($schema as $key=>$default) {
            if (!array_key_exists($key,$value)) { throw new InvalidArgumentException($path.': отсутствует '.$key); }
            $out[$key]=sip_validate_tree($value[$key],$default,$path.'.'.$key);
        }
        return $out;
    }
    if (is_bool($schema)) { return $value==='1' || $value===true; }
    if (is_int($schema) || is_float($schema)) {
        if (!is_numeric($value) || !is_finite((float)$value) || (float)$value<0 || (float)$value>1000000000) { throw new InvalidArgumentException($path.': неверное число'); }
        return is_int($schema)?(int)$value:(float)$value;
    }
    if (!is_scalar($value) || strlen((string)$value)>100000) { throw new InvalidArgumentException($path.': неверный текст'); }
    $text=(string)$value;
    if (preg_match('/(image|privacy|terms|whatsapp)$/i',$path)) { return esc_url_raw($text,array('http','https')); }
    return sanitize_textarea_field($text);
}
function sip_settings_fields($value,$name,$level=0) {
    $labels=array('processSteps'=>'Этапы строительства','site'=>'Заголовок и контакты','sipPanels'=>'СИП-панели','ospOptions'=>'ОСП','services'=>'Услуги на главной','advantages'=>'Преимущества','projects'=>'Проекты','blogPosts'=>'Анонсы блога','reviews'=>'Отзывы','faqItems'=>'Вопросы и ответы','serviceCategories'=>'Категории услуг','servicesData'=>'Подробные услуги','whyUsStats'=>'Показатели','comparisonData'=>'Сравнение','advancedPrices'=>'Тарифы Pro-калькулятора','basePricePerM2'=>'Тарифы домокомплекта','servicePrices'=>'Тарифы базовых услуг');
    foreach ($value as $key=>$item) {
        $field=$name.'['.$key.']'; $label=$labels[$key] ?? (is_int($key)?'Элемент '.($key+1):$key);
        if (is_array($item)) {
            echo '<details style="margin:12px 0;padding:10px;border:1px solid #ccd0d4"><summary><strong>'.esc_html($label).'</strong></summary>';
            sip_settings_fields($item,$field,$level+1); echo '</details>';
        } else {
            echo '<p><label>'.esc_html($label).'<br>';
            if (is_bool($item)) {
                echo '<select name="'.esc_attr($field).'"><option value="1" '.selected($item,true,false).'>Да</option><option value="0" '.selected($item,false,false).'>Нет</option></select>';
            } elseif (is_numeric($item) && !is_string($item)) {
                echo '<input type="number" min="0" max="1000000000" step="any" name="'.esc_attr($field).'" value="'.esc_attr($item).'">';
            } else {
                echo '<textarea class="widefat" rows="2" name="'.esc_attr($field).'">'.esc_textarea($item).'</textarea>';
            }
            echo '</label></p>';
        }
    }
}
add_action('admin_menu',function () { add_theme_page('Контент и тарифы','Ямастер: контент','manage_options','sip-content','sip_content_page'); });
function sip_content_page() {
    if (!current_user_can('manage_options')) { return; }
    $settings=sip_settings();
    echo '<div class="wrap"><h1>Ямастер: контент и тарифы</h1><p>Изменения применяются без пересборки темы. Сохранение работает по одному разделу. Размер и состав карточек сохраняются, чтобы не нарушить оригинальный дизайн. Для фото указывайте URL из медиабиблиотеки.</p>';
    if (isset($_POST['sip_section']) && is_string($_POST['sip_section'])) {
        check_admin_referer('sip_content');
        $section=sanitize_key(wp_unslash($_POST['sip_section']));
        // sanitize_key lowercases camelCase; select actual schema key without trusting the request.
        foreach (array_keys($settings) as $key) { if (sanitize_key($key)===$section) { $section=$key; break; } }
        if (array_key_exists($section,$settings) && isset($_POST['sip_values'])) {
            try {
                $settings[$section]=sip_validate_tree(wp_unslash($_POST['sip_values']),$settings[$section],$section);
                update_option('sip_content_v2',$settings,false);
                echo '<div class="notice notice-success"><p>Раздел сохранён.</p></div>';
            } catch (InvalidArgumentException $e) { echo '<div class="notice notice-error"><p>'.esc_html($e->getMessage()).'</p></div>'; }
        }
    }
    foreach ($settings as $section=>$value) {
        echo '<form method="post" style="background:white;padding:16px;margin:16px 0">'; wp_nonce_field('sip_content');
        echo '<input type="hidden" name="sip_section" value="'.esc_attr($section).'">';
        echo '<h2>'.esc_html($section).'</h2>';
        sip_settings_fields($value,'sip_values');
        submit_button('Сохранить этот раздел'); echo '</form>';
    }
    echo '</div>';
}
