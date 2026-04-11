<?php
if (!defined('ABSPATH')) exit;

function webability_acwg_bool_attr($value) {
  return !empty($value) ? 'true' : 'false';
}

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
  
  // Add custom attributes via script_loader_tag in a deterministic way.
  add_filter('script_loader_tag', function($tag, $handle, $src) use ($o) {
    if ($handle !== 'webability-widget') return $tag;

    $position = isset($o['position']) ? sanitize_text_field($o['position']) : 'bottom-right';
    $offsetX = isset($o['offset_x']) ? intval($o['offset_x']) : 0;
    $offsetY = isset($o['offset_y']) ? intval($o['offset_y']) : 0;
    $lang = isset($o['lang']) ? sanitize_text_field($o['lang']) : 'auto';
    $iconType = isset($o['icon_type']) ? sanitize_text_field($o['icon_type']) : 'm-full';
    $debug = webability_acwg_bool_attr(isset($o['debug']) ? $o['debug'] : 0);
    $analyzer = webability_acwg_bool_attr(isset($o['analyzer']) ? $o['analyzer'] : 0);
    $analyzeUrl = isset($o['analyze_url']) ? esc_url_raw($o['analyze_url']) : '';

    $attributes = array(
      'id' => 'webability-widget-js',
      'data-asw-lang' => $lang,
      'data-asw-position' => $position,
      'data-asw-offset' => $offsetX . ',' . $offsetY,
      'data-asw-icon-type' => $iconType,
      'data-asw-debug' => $debug,
      'data-asw-analyzer' => $analyzer,
      'data-asw-analyze-url' => $analyzeUrl,
      'defer' => true,
      'src' => esc_url($src),
    );

    $attributeHtml = '';
    foreach ($attributes as $name => $value) {
      if ($value === true) {
        $attributeHtml .= ' ' . esc_attr($name);
        continue;
      }

      if ($value === null || $value === false || $value === '') {
        continue;
      }

      $attributeHtml .= sprintf(' %s="%s"', esc_attr($name), esc_attr((string) $value));
    }

    return sprintf("<script%s></script>\n", $attributeHtml);
  }, 10, 3);
}, 20);
