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
  if (function_exists('is_amp_endpoint') && is_amp_endpoint()) return;

  // Enqueue WebAbility script with user settings
  wp_enqueue_script(
    'webability-widget',
    // enhancer.webability.io is the widget host the product publishes (website/src/lib/widgetSnippet.js).
    // widget-v2 and widget are legacy names kept alive for older installs, and our guides must not teach them.
    'https://enhancer.webability.io/widget.min.js',
    array(),
    '1.0.0',
    true // Load in footer
  );
  
  // Add script attributes via wp_script_add_data
  wp_script_add_data('webability-widget', 'defer', true);
  
  // Add custom attributes via filter
  add_filter('script_loader_tag', function($tag, $handle) use ($o) {
    if ($handle === 'webability-widget') {
      $attrs = webability_acwg_widget_script_attrs($o);
      $tag = str_replace(' src=', $attrs . ' src=', $tag);
    }
    return $tag;
  }, 10, 2);
}, 20);
