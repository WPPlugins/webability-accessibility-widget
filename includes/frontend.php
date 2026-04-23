<?php
if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
  if (is_admin() || is_feed() || is_preview()) return;

  // Ensure the function exists before calling it
  if (!function_exists('webability_acwg_get_options')) {
    return;
  }

  $o = webability_acwg_get_options();
  if (empty($o['enabled'])) return;
  if (!empty($o['exclude_logged']) && is_user_logged_in()) return;
  if (function_exists('is_amp_endpoint') && is_amp_endpoint()) return;

  // Enqueue WebAbility script with user settings
  wp_enqueue_script(
    'webability-widget',
    'https://widget-v2.webability.io/widget.min.js',
    array(),
    '1.0.0',
    true // Load in footer
  );
  
  // Add script attributes via wp_script_add_data
  wp_script_add_data('webability-widget', 'defer', true);
  
  // Add custom attributes via filter
  add_filter('script_loader_tag', function($tag, $handle) use ($o) {
    if ($handle === 'webability-widget') {
      $position = esc_attr($o['position']);
      $offset = esc_attr($o['offset_x'] . ',' . $o['offset_y']);
      $lang = esc_attr(isset($o['language']) ? $o['language'] : 'en');
      $color = esc_attr(isset($o['widget_color']) ? $o['widget_color'] : '#2563eb');
      $size = esc_attr(isset($o['trigger_size']) ? $o['trigger_size'] : 'medium');
      $icon_type = esc_attr(isset($o['icon_type']) ? $o['icon_type'] : 'm-full');

      $attrs = ' data-asw-lang="' . $lang . '"'
             . ' data-asw-position="' . $position . '"'
             . ' data-asw-debug="false"'
             . ' data-asw-analyzer="true"'
             . ' data-asw-offset="' . $offset . '"'
             . ' data-asw-color="' . $color . '"'
             . ' data-asw-size="' . $size . '"'
             . ' data-asw-icon-type="' . $icon_type . '"'
             . ' data-no-optimize="1"'
             . ' defer';

      $tag = str_replace(' src=', $attrs . ' src=', $tag);
    }
    return $tag;
  }, 10, 2);
}, 20);
