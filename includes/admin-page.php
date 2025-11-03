<?php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
  add_menu_page(
    'WebAbility Accessibility Widget', // Page title
    'WebAbility', // Menu title
    'manage_options', // Capability
    'webability', // Menu slug
    'webability_acwg_render_admin_page', // Function
    'dashicons-universal-access', // Icon (accessibility icon)
    30 // Position (after Comments)
  );
});

add_action('admin_enqueue_scripts', function($hook){
  if ($hook !== 'toplevel_page_webability') return;
  wp_enqueue_script('webability-acwg-admin', plugins_url('../wa-admin.js', __FILE__), ['jquery'], '1.0.0', true);
  wp_localize_script('webability-acwg-admin', 'WEBABILITY_ACWG_VERIFY', [
    'ajax' => admin_url('admin-ajax.php'),
    'nonce' => wp_create_nonce('webability_acwg_verify_nonce'),
  ]);
});

function webability_acwg_render_admin_page() {
  if (!current_user_can('manage_options')) return;
  ?>
  <div class="wrap">
    <h1>WebAbility Accessibility Widget</h1>
    <form method="post" action="options.php">
      <?php settings_fields('webability_settings'); do_settings_sections('webability'); submit_button(); ?>
    </form>
    <hr/>
    <h2><?php esc_html_e('Verify Installation','webability-accessibility-widget'); ?></h2>
    <p><?php esc_html_e('Click Verify to confirm that your domain is added on your Webability.io account.','webability-accessibility-widget'); ?></p>
    <p><button id="webability-acwg-verify" class="button button-primary"><?php esc_html_e('Verify','webability-accessibility-widget'); ?></button> <span id="webability-acwg-status"></span></p>
  </div>
  <?php
}
