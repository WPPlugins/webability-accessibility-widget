<?php
if (!defined('ABSPATH')) exit;

function webability_acwg_defaults() {
  return [
    'enabled'        => 0,
    'lang'           => 'auto',
    'position'       => 'bottom-right',
    'offset_x'       => 15,
    'offset_y'       => 15,
    'icon_type'      => 'm-full',
    'debug'          => 0,
    'analyzer'       => 0,
    'analyze_url'    => '',
    'exclude_logged' => 1,
  ];
}

function webability_acwg_get_options() {
  return wp_parse_args(get_option(WEBABILITY_ACWG_OPT_KEY, []), webability_acwg_defaults());
}

add_action('admin_init', function () {
  register_setting('webability_settings', WEBABILITY_ACWG_OPT_KEY, [
    'type'              => 'array',
    'sanitize_callback' => 'wa_sanitize',
    'default'           => webability_acwg_defaults(),
  ]);

  add_settings_section('wa_main', __('Widget Settings','webability-accessibility-widget'), function () {
    echo '<p>'.esc_html__('Configure the WebAbility accessibility widget position and appearance.','webability-accessibility-widget').'</p>';
  }, 'webability');

  add_settings_field('wa_enabled', __('Enable widget','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    echo '<label><input type="checkbox" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[enabled]" value="1" '.checked(1,$o['enabled'],false).' /> '.esc_html__('Enable','webability-accessibility-widget').'</label>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_position', __('Widget Position','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    $positions = [
      'bottom-right' => __('Bottom Right','webability-accessibility-widget'),
      'bottom-left'  => __('Bottom Left','webability-accessibility-widget'),
      'top-right'    => __('Top Right','webability-accessibility-widget'),
      'top-left'     => __('Top Left','webability-accessibility-widget'),
      'center-right' => __('Center Right','webability-accessibility-widget'),
      'center-left'  => __('Center Left','webability-accessibility-widget'),
      'bottom-center' => __('Bottom Center','webability-accessibility-widget'),
      'top-center'   => __('Top Center','webability-accessibility-widget'),
    ];
    echo '<select name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[position]">';
    foreach ($positions as $value => $label) {
      echo '<option value="'.esc_attr($value).'" '.selected($o['position'], $value, false).'>'.esc_html($label).'</option>';
    }
    echo '</select>';
    echo '<p class="description">'.esc_html__('Choose where the accessibility widget appears on your website.','webability-accessibility-widget').'</p>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_lang', __('Widget Language','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    echo '<input type="text" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[lang]" value="'.esc_attr($o['lang']).'" class="regular-text" />';
    echo '<p class="description">'.esc_html__('Use "auto" to follow the visitor language, or enter a supported locale like en, es, fr, pt-BR, zh_Hans, or zh_Hant.','webability-accessibility-widget').'</p>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_offset', __('Widget Offset (pixels)','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    echo '<label>'.esc_html__('X (horizontal):','webability-accessibility-widget').' <input type="number" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[offset_x]" value="'.esc_attr($o['offset_x']).'" min="-999" max="999" style="width: 80px;" /></label> ';
    echo '<label>'.esc_html__('Y (vertical):','webability-accessibility-widget').' <input type="number" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[offset_y]" value="'.esc_attr($o['offset_y']).'" min="-999" max="999" style="width: 80px;" /></label>';
    echo '<p class="description">'.esc_html__('Adjust the widget position by pixels. Use negative values to move left/up, positive to move right/down.','webability-accessibility-widget').'</p>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_icon_type', __('Widget Icon Type','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    $icon_types = [
      's-full' => __('Small Floating Button','webability-accessibility-widget'),
      'm-full' => __('Medium Floating Button','webability-accessibility-widget'),
      'l-full' => __('Large Floating Button','webability-accessibility-widget'),
      's-compact' => __('Small Footer Button','webability-accessibility-widget'),
      'm-compact' => __('Medium Footer Button','webability-accessibility-widget'),
      'l-compact' => __('Large Footer Button','webability-accessibility-widget'),
      'hidden' => __('Hidden Widget','webability-accessibility-widget'),
    ];
    echo '<select name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[icon_type]">';
    foreach ($icon_types as $value => $label) {
      echo '<option value="'.esc_attr($value).'" '.selected($o['icon_type'], $value, false).'>'.esc_html($label).'</option>';
    }
    echo '</select>';
    echo '<p class="description">'.esc_html__('Choose the widget presentation mode that maps to the v2 data-asw-icon-type contract.','webability-accessibility-widget').'</p>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_analyzer', __('Enable AI Analyzer','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    echo '<label><input type="checkbox" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[analyzer]" value="1" '.checked(1,$o['analyzer'],false).' /> '.esc_html__('Pass data-asw-analyzer="true" to the widget','webability-accessibility-widget').'</label>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_analyze_url', __('Analyze URL Override','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    echo '<input type="url" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[analyze_url]" value="'.esc_attr($o['analyze_url']).'" class="regular-text code" placeholder="https://example.com/landing-page" />';
    echo '<p class="description">'.esc_html__('Optional override for data-asw-analyze-url when the analyzer should inspect a different canonical URL.','webability-accessibility-widget').'</p>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_debug', __('Enable Debug Mode','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    echo '<label><input type="checkbox" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[debug]" value="1" '.checked(1,$o['debug'],false).' /> '.esc_html__('Pass data-asw-debug="true" for troubleshooting','webability-accessibility-widget').'</label>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_exclude', __('Hide for logged-in users','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    echo '<label><input type="checkbox" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[exclude_logged]" value="1" '.checked(1,$o['exclude_logged'],false).' /> '.esc_html__('Don\'t load on admin/logged-in views','webability-accessibility-widget').'</label>';
  }, 'webability', 'wa_main');
});

function wa_sanitize($in) {
  $out = webability_acwg_defaults();

  $out['enabled']        = !empty($in['enabled']) ? 1 : 0;
  $out['lang']           = isset($in['lang']) ? sanitize_text_field($in['lang']) : 'auto';
  $out['exclude_logged'] = !empty($in['exclude_logged']) ? 1 : 0;
  $out['debug']          = !empty($in['debug']) ? 1 : 0;
  $out['analyzer']       = !empty($in['analyzer']) ? 1 : 0;

  // Validate position
  $valid_positions = ['bottom-right', 'bottom-left', 'top-right', 'top-left', 'center-right', 'center-left', 'bottom-center', 'top-center'];
  $out['position'] = isset($in['position']) && in_array($in['position'], $valid_positions, true) ? $in['position'] : 'bottom-right';

  // Validate offset values
  $out['offset_x'] = isset($in['offset_x']) ? max(-999, min(999, intval($in['offset_x']))) : 0;
  $out['offset_y'] = isset($in['offset_y']) ? max(-999, min(999, intval($in['offset_y']))) : 0;

  $valid_icon_types = ['s-full', 'm-full', 'l-full', 's-compact', 'm-compact', 'l-compact', 'hidden'];
  $out['icon_type'] = isset($in['icon_type']) && in_array($in['icon_type'], $valid_icon_types, true) ? $in['icon_type'] : 'm-full';

  if (!preg_match('/^(auto|[A-Za-z]{2,3}(?:[-_][A-Za-z0-9]{2,8})?)$/', $out['lang'])) {
    $out['lang'] = 'auto';
  }

  $out['analyze_url'] = isset($in['analyze_url']) ? esc_url_raw(trim($in['analyze_url'])) : '';

  return $out;
}
