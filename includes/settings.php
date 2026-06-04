<?php
if (!defined('ABSPATH')) exit;

function webability_acwg_defaults() {
  return [
    'enabled'        => 1,
    'position'       => 'bottom-right',
    'offset_x'       => 15,
    'offset_y'       => 15,
    'exclude_logged' => 1,
    'language'       => 'en',
    'trigger_size'   => 'medium',
    'widget_color'   => '#2563eb',
    'icon_type'      => 'm-full',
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
    ];
    echo '<select name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[position]">';
    foreach ($positions as $value => $label) {
      echo '<option value="'.esc_attr($value).'" '.selected($o['position'], $value, false).'>'.esc_html($label).'</option>';
    }
    echo '</select>';
    echo '<p class="description">'.esc_html__('Choose where the accessibility widget appears on your website.','webability-accessibility-widget').'</p>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_offset', __('Widget Offset (pixels)','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    echo '<label>'.esc_html__('X (horizontal):','webability-accessibility-widget').' <input type="number" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[offset_x]" value="'.esc_attr($o['offset_x']).'" min="-999" max="999" style="width: 80px;" /></label> ';
    echo '<label>'.esc_html__('Y (vertical):','webability-accessibility-widget').' <input type="number" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[offset_y]" value="'.esc_attr($o['offset_y']).'" min="-999" max="999" style="width: 80px;" /></label>';
    echo '<p class="description">'.esc_html__('Adjust the widget position by pixels. Use negative values to move left/up, positive to move right/down.','webability-accessibility-widget').'</p>';
  }, 'webability', 'wa_main');

  add_settings_field('wa_exclude', __('Hide for logged-in users','webability-accessibility-widget'), function () {
    $o = webability_acwg_get_options();
    echo '<label><input type="checkbox" name="'.esc_attr(WEBABILITY_ACWG_OPT_KEY).'[exclude_logged]" value="1" '.checked(1,$o['exclude_logged'],false).' /> '.esc_html__('Don\'t load on admin/logged-in views','webability-accessibility-widget').'</label>';
  }, 'webability', 'wa_main');
});

function wa_sanitize($in) {
  $out = webability_acwg_defaults();

  $out['enabled']        = !empty($in['enabled']) ? 1 : 0;
  $out['exclude_logged'] = !empty($in['exclude_logged']) ? 1 : 0;

  // Validate position
  $valid_positions = ['bottom-right', 'bottom-left', 'top-right', 'top-left', 'center-right', 'center-left'];
  $out['position'] = in_array($in['position'], $valid_positions) ? $in['position'] : 'bottom-right';

  // Validate offset values
  $out['offset_x'] = isset($in['offset_x']) ? max(-999, min(999, intval($in['offset_x']))) : 0;
  $out['offset_y'] = isset($in['offset_y']) ? max(-999, min(999, intval($in['offset_y']))) : 0;

  // Widget design options
  $valid_languages = ['en','es','fr','de','pt','it','nl','pl','ru','ja','ko','zh','ar','he','hi','auto'];
  $out['language'] = isset($in['language']) && in_array($in['language'], $valid_languages) ? $in['language'] : 'en';

  $valid_sizes = ['small','medium','large'];
  $out['trigger_size'] = isset($in['trigger_size']) && in_array($in['trigger_size'], $valid_sizes) ? $in['trigger_size'] : 'medium';

  // Use custom color picker value if no preset swatch was selected
  $color = isset($in['widget_color']) ? $in['widget_color'] : '';
  if (empty($color) && !empty($in['widget_color_picker'])) {
      $color = $in['widget_color_picker'];
  }
  $out['widget_color'] = sanitize_hex_color($color) ?: '#2563eb';

  $valid_icon_types = ['m-full', 'm-compact', 'hidden'];
  $out['icon_type'] = isset($in['icon_type']) && in_array($in['icon_type'], $valid_icon_types) ? $in['icon_type'] : 'm-full';

  return $out;
}
