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
  wp_enqueue_script('webability-acwg-admin', plugins_url('../wa-admin.js', __FILE__), ['jquery'], WEBABILITY_WIDGET_VERSION, true);
  wp_localize_script('webability-acwg-admin', 'WEBABILITY_ACWG_VERIFY', [
    'ajax' => admin_url('admin-ajax.php'),
    'nonce' => wp_create_nonce('webability_acwg_verify_nonce'),
  ]);
  // Scanner JS disabled for now
  // wp_enqueue_script('webability-acwg-scanner', plugins_url('../wa-admin-scanner.js', __FILE__), [], WEBABILITY_WIDGET_VERSION, true);
  // wp_localize_script('webability-acwg-scanner', 'WEBABILITY_SCANNER', [
  //   'ajax'  => admin_url('admin-ajax.php'),
  //   'nonce' => wp_create_nonce('webability_acwg_scanner_nonce'),
  // ]);
  wp_enqueue_style('webability-acwg-scanner-css', plugins_url('../wa-admin-scanner.css', __FILE__), [], WEBABILITY_WIDGET_VERSION);
});

function webability_acwg_render_admin_page() {
  if (!current_user_can('manage_options')) return;
  $active_tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'settings';
  ?>
  <div class="wrap">
    <h1>WebAbility Accessibility</h1>
    <nav class="nav-tab-wrapper">
      <a href="<?php echo esc_url(admin_url('admin.php?page=webability&tab=settings')); ?>" class="nav-tab <?php echo $active_tab === 'settings' ? 'nav-tab-active' : ''; ?>">
        <?php esc_html_e('Widget Settings', 'webability-accessibility-widget'); ?>
      </a>
      <a href="<?php echo esc_url(admin_url('admin.php?page=webability&tab=design')); ?>" class="nav-tab <?php echo $active_tab === 'design' ? 'nav-tab-active' : ''; ?>">
        <?php esc_html_e('Widget Design', 'webability-accessibility-widget'); ?>
      </a>
      <!-- Scanner tab disabled for now
      <a href="<?php echo esc_url(admin_url('admin.php?page=webability&tab=scanner')); ?>" class="nav-tab <?php echo $active_tab === 'scanner' ? 'nav-tab-active' : ''; ?>">
        <?php esc_html_e('Scanner', 'webability-accessibility-widget'); ?>
      </a>
      -->
      <a href="<?php echo esc_url(admin_url('admin.php?page=webability&tab=statement')); ?>" class="nav-tab <?php echo $active_tab === 'statement' ? 'nav-tab-active' : ''; ?>">
        <?php esc_html_e('Statement', 'webability-accessibility-widget'); ?>
      </a>
    </nav>

    <?php if ($active_tab === 'settings'): ?>
    <div class="wa-tab-content">
      <?php $o = webability_acwg_get_options(); ?>
      <div id="webability-settings" class="wa-settings-wrap">
        <form method="post" action="options.php">
          <?php settings_fields('webability_settings'); ?>
          <!-- Preserve design-tab fields so they don't get wiped on save -->
          <input type="hidden" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[language]" value="<?php echo esc_attr($o['language']); ?>">
          <input type="hidden" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[trigger_size]" value="<?php echo esc_attr($o['trigger_size']); ?>">
          <input type="hidden" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[widget_color]" value="<?php echo esc_attr($o['widget_color']); ?>">
          <input type="hidden" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[icon_type]" value="<?php echo esc_attr($o['icon_type']); ?>">

          <div class="wa-settings-grid">
            <!-- Left: Settings Cards -->
            <div class="wa-settings-cards">
              <!-- Widget Status -->
              <div class="wa-design-card">
                <h3 class="wa-design-card-title">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="M9 12l2 2 4-4"/></svg>
                  Widget Status
                </h3>
                <p class="wa-design-card-desc">Enable or disable the accessibility widget on your website.</p>
                <label class="wa-toggle-row">
                  <span class="wa-toggle-switch">
                    <input type="checkbox" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[enabled]" value="1" <?php checked(1, $o['enabled']); ?>>
                    <span class="wa-toggle-slider"></span>
                  </span>
                  <span class="wa-toggle-text"><?php echo $o['enabled'] ? 'Widget is <strong>active</strong>' : 'Widget is <strong>disabled</strong>'; ?></span>
                </label>
              </div>

              <!-- Position & Offset -->
              <div class="wa-design-card">
                <h3 class="wa-design-card-title">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M3 9h18"/></svg>
                  Position
                </h3>
                <p class="wa-design-card-desc">Choose where the accessibility widget appears on your website.</p>
                <div class="wa-form-group">
                  <label class="wa-label" for="wa-settings-position">Widget Position</label>
                  <select id="wa-settings-position" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[position]" class="wa-select">
                    <?php
                    $positions = ['bottom-right'=>'Bottom Right','bottom-left'=>'Bottom Left','top-right'=>'Top Right','top-left'=>'Top Left'];
                    foreach ($positions as $val => $label):
                    ?>
                    <option value="<?php echo esc_attr($val); ?>" <?php selected($o['position'], $val); ?>><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="wa-offset-inline">
                  <div class="wa-form-group wa-form-half">
                    <label class="wa-label" for="wa-settings-offset-x">Offset X</label>
                    <div class="wa-input-with-unit">
                      <input type="number" id="wa-settings-offset-x" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[offset_x]" value="<?php echo esc_attr($o['offset_x']); ?>" min="-999" max="999" class="wa-input">
                      <span class="wa-unit">px</span>
                    </div>
                  </div>
                  <div class="wa-form-group wa-form-half">
                    <label class="wa-label" for="wa-settings-offset-y">Offset Y</label>
                    <div class="wa-input-with-unit">
                      <input type="number" id="wa-settings-offset-y" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[offset_y]" value="<?php echo esc_attr($o['offset_y']); ?>" min="-999" max="999" class="wa-input">
                      <span class="wa-unit">px</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Visibility -->
              <div class="wa-design-card">
                <h3 class="wa-design-card-title">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                  Visibility
                </h3>
                <p class="wa-design-card-desc">Control when the widget is shown to users.</p>
                <label class="wa-toggle-row">
                  <span class="wa-toggle-switch">
                    <input type="checkbox" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[exclude_logged]" value="1" <?php checked(1, $o['exclude_logged']); ?>>
                    <span class="wa-toggle-slider"></span>
                  </span>
                  <span class="wa-toggle-text">Hide for logged-in / admin users</span>
                </label>
              </div>

              <button type="submit" class="button button-primary wa-btn-save-settings">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save Settings
              </button>
            </div>

            <!-- Right: Verify Installation -->
            <div class="wa-settings-sidebar">
              <div class="wa-design-card wa-verify-card">
                <h3 class="wa-design-card-title">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                  Verify Installation
                </h3>
                <p class="wa-design-card-desc">Confirm your domain is registered on your WebAbility.io account.</p>
                <?php $verified = get_option('webability_verified', 0); ?>
                <div class="wa-verify-status <?php echo $verified ? 'wa-verify-success' : ''; ?>" id="wa-verify-status">
                  <div class="wa-verify-icon">
                    <?php if ($verified): ?>
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/></svg>
                    <?php else: ?>
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    <?php endif; ?>
                  </div>
                  <p class="wa-verify-msg"><?php echo $verified ? 'Widget detected' : 'Not verified yet'; ?></p>
                </div>
                <button type="button" id="webability-acwg-verify" class="button button-primary wa-btn-verify">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 4 12 14.01 9 11.01"/></svg>
                  <?php echo $verified ? 'Re-verify' : 'Verify Domain'; ?>
                </button>
              </div>

              <div class="wa-design-card wa-quick-links">
                <h3 class="wa-design-card-title">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                  Quick Links
                </h3>
                <ul class="wa-links-list">
                  <li><a href="https://app.webability.io" target="_blank" rel="noopener">WebAbility Dashboard</a></li>
                  <li><a href="https://webability.io/docs" target="_blank" rel="noopener">Documentation</a></li>
                  <li><a href="mailto:support@webability.io">Contact Support</a></li>
                </ul>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
    <?php elseif ($active_tab === 'design'): ?>
    <div class="wa-tab-content">
      <?php webability_acwg_render_design_page(); ?>
    </div>
    <?php /* Scanner disabled for now
    elseif ($active_tab === 'scanner'): ?>
    <div class="wa-tab-content">
      <?php webability_acwg_render_scanner_page(); ?>
    </div>
    <?php */ ?>
    <?php elseif ($active_tab === 'statement'): ?>
    <div class="wa-tab-content">
      <?php webability_acwg_render_statement_page(); ?>
    </div>
    <?php endif; ?>
  </div>
  <?php
}
