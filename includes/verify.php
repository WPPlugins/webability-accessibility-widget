<?php
if (!defined('ABSPATH')) exit;

add_action('wp_ajax_webability_acwg_verify', function () {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['msg' => 'forbidden'], 403);
    }
    check_ajax_referer('webability_acwg_verify_nonce', 'nonce');

  $home = home_url('/');
  $parsed = wp_parse_url($home);
  $domain = $parsed['host'];
  $url  = 'https://api.webability.io/get-site?url=' . rawurlencode($domain);
  
  $resp = wp_remote_get($url, [
    'timeout'    => 10,
    'user-agent' => 'WebAbility-WordPress-Plugin/1.0',
    'headers'    => [
      'Authorization' => 'Bearer s54OL108w3-1sU5dJEZGY-secretive',
    ],
  ]);

  if (is_wp_error($resp)) {
    wp_send_json(['ok'=>false,'msg'=>'Network error: ' . $resp->get_error_message()]);
  }
  
  $code = wp_remote_retrieve_response_code($resp);
  $body = wp_remote_retrieve_body($resp);
  $data = json_decode($body, true);
  
  if ($code !== 200) {
    wp_send_json(['ok'=>false,'msg'=>'Domain not found in your WebAbility dashboard']);
  }
  
  if (json_last_error() !== JSON_ERROR_NONE) {
    wp_send_json(['ok'=>false,'msg'=>'Invalid response from analyzer service']);
  }
  
  // Check if domain verification was successful
  $detected = isset($data['success']) && $data['success'] === true;

  // Persist the verification result so it renders on next page load
  update_option('webability_verified', $detected ? 1 : 0, true);

  wp_send_json(['ok'=>$detected, 'raw'=>$data, 'domain'=>$domain]);
});
