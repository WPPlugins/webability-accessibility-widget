<?php
if (!defined('ABSPATH')) exit;

function webability_acwg_render_design_page() {
    $o = webability_acwg_get_options();
    $positions = [
        'top-left'     => 'Top Left',
        'top-right'    => 'Top Right',
        'center-left'  => 'Center Left',
        'center-right' => 'Center Right',
        'bottom-left'  => 'Bottom Left',
        'bottom-right' => 'Bottom Right',
    ];
    // Normalize legacy position values
    if (!isset($positions[$o['position']])) {
        $o['position'] = 'bottom-right';
    }
    // Normalize icon type
    if (!isset($o['icon_type']) || !isset($icon_types[$o['icon_type']])) {
        $o['icon_type'] = 'm-full';
    }
    $languages = [
        'en' => 'English',
        'es' => 'Spanish',
        'fr' => 'French',
        'de' => 'German',
        'pt' => 'Portuguese',
        'it' => 'Italian',
        'nl' => 'Dutch',
        'pl' => 'Polish',
        'ru' => 'Russian',
        'ja' => 'Japanese',
        'ko' => 'Korean',
        'zh' => 'Chinese',
        'ar' => 'Arabic',
        'he' => 'Hebrew',
        'hi' => 'Hindi',
        'auto' => 'Auto-detect',
    ];
    $sizes = [
        'small'  => 'Small',
        'medium' => 'Medium',
        'large'  => 'Large',
    ];
    $colors = ['#2563eb','#7c3aed','#059669','#dc2626','#d97706','#0891b2','#4f46e5','#1e1e1e'];
    $icon_types = [
        'm-full'    => 'Full Widget',
        'm-compact' => 'Compact Widget',
        'hidden'    => 'Custom Trigger',
    ];
    ?>
    <div id="webability-design" class="wa-design-wrap">
        <form method="post" action="options.php" id="wa-design-form">
            <?php settings_fields('webability_settings'); ?>
            <input type="hidden" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[enabled]" value="<?php echo esc_attr($o['enabled']); ?>">
            <input type="hidden" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[exclude_logged]" value="<?php echo esc_attr($o['exclude_logged']); ?>">

            <div class="wa-design-grid">
                <!-- Left: Settings -->
                <div class="wa-design-settings">
                    <!-- Position -->
                    <div class="wa-design-card">
                        <h3 class="wa-design-card-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M3 9h18"/></svg>
                            Position
                        </h3>
                        <p class="wa-design-card-desc">Choose where the widget appears on your site.</p>
                        <div class="wa-position-grid">
                            <?php foreach ($positions as $val => $label): ?>
                            <label class="wa-position-cell <?php echo $o['position'] === $val ? 'wa-position-active' : ''; ?>">
                                <input type="radio" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[position]" value="<?php echo esc_attr($val); ?>" <?php checked($o['position'], $val); ?>>
                                <span class="wa-position-dot" data-pos="<?php echo esc_attr($val); ?>"></span>
                                <span class="wa-position-label"><?php echo esc_html($label); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="wa-offset-row">
                            <label class="wa-offset-field">
                                <span>Offset X</span>
                                <input type="number" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[offset_x]" value="<?php echo esc_attr($o['offset_x']); ?>" min="-999" max="999">
                                <span class="wa-offset-unit">px</span>
                            </label>
                            <label class="wa-offset-field">
                                <span>Offset Y</span>
                                <input type="number" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[offset_y]" value="<?php echo esc_attr($o['offset_y']); ?>" min="-999" max="999">
                                <span class="wa-offset-unit">px</span>
                            </label>
                        </div>
                    </div>

                    <!-- Color -->
                    <div class="wa-design-card">
                        <h3 class="wa-design-card-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="10.5" r="2.5"/><circle cx="8.5" cy="7.5" r="2.5"/><circle cx="6.5" cy="12.5" r="2.5"/><path d="M12 22c5.52 0 10-4.48 10-10S17.52 2 12 2 2 6.48 2 12s4.48 10 10 10z"/></svg>
                            Color
                        </h3>
                        <p class="wa-design-card-desc">Match the widget to your brand.</p>
                        <div class="wa-color-swatches">
                            <?php foreach ($colors as $hex): ?>
                            <label class="wa-color-swatch <?php echo $o['widget_color'] === $hex ? 'wa-color-active' : ''; ?>">
                                <input type="radio" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[widget_color]" value="<?php echo esc_attr($hex); ?>" <?php checked($o['widget_color'], $hex); ?>>
                                <span class="wa-swatch-circle" style="background: <?php echo esc_attr($hex); ?>;"></span>
                            </label>
                            <?php endforeach; ?>
                            <label class="wa-color-custom">
                                <input type="color" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[widget_color_picker]" value="<?php echo esc_attr($o['widget_color']); ?>" class="wa-color-input">
                                <span class="wa-swatch-circle wa-swatch-custom">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Size & Language -->
                    <div class="wa-design-card wa-design-card-split">
                        <div class="wa-design-half">
                            <h3 class="wa-design-card-title">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="10" rx="2"/><path d="M16 3v4M8 3v4M16 17v4M8 17v4"/></svg>
                                Size
                            </h3>
                            <div class="wa-size-options">
                                <?php foreach ($sizes as $val => $label): ?>
                                <label class="wa-size-option <?php echo $o['trigger_size'] === $val ? 'wa-size-active' : ''; ?>">
                                    <input type="radio" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[trigger_size]" value="<?php echo esc_attr($val); ?>" <?php checked($o['trigger_size'], $val); ?>>
                                    <span><?php echo esc_html($label); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="wa-design-half">
                            <h3 class="wa-design-card-title">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                                Language
                            </h3>
                            <select name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[language]" class="wa-select">
                                <?php foreach ($languages as $val => $label): ?>
                                <option value="<?php echo esc_attr($val); ?>" <?php selected($o['language'], $val); ?>><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Trigger Icon -->
                    <div class="wa-design-card">
                        <h3 class="wa-design-card-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                            Trigger Icon
                        </h3>
                        <p class="wa-design-card-desc">Switch between the full widget icon, compact text badge, or hidden mode.</p>
                        <div class="wa-icon-type-options">
                            <?php foreach ($icon_types as $val => $label): ?>
                            <label class="wa-icon-type-option <?php echo $o['icon_type'] === $val ? 'wa-icon-type-active' : ''; ?>">
                                <input type="radio" name="<?php echo esc_attr(WEBABILITY_ACWG_OPT_KEY); ?>[icon_type]" value="<?php echo esc_attr($val); ?>" <?php checked($o['icon_type'], $val); ?>>
                                <span class="wa-icon-type-label"><?php echo esc_html($label); ?></span>
                                <?php if ($val === 'm-full'): ?>
                                <img src="<?php echo esc_url(WEBABILITY_WIDGET_URL . 'assets/full_widget_icon.svg'); ?>" alt="Full Widget" width="32" height="32">
                                <?php elseif ($val === 'm-compact'): ?>
                                <span class="wa-icon-type-badge wa-badge-compact">Site Accessibility</span>
                                <?php else: ?>
                                <span class="wa-icon-type-badge wa-badge-hidden">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </span>
                                <?php endif; ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Right: Live Preview -->
                <div class="wa-design-preview">
                    <div class="wa-preview-card">
                        <h3 class="wa-design-card-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            Preview
                        </h3>
                        <p class="wa-design-card-desc">This is how the widget button will appear on your site.</p>
                        <div class="wa-preview-browser">
                            <div class="wa-preview-toolbar">
                                <span class="wa-preview-dot wa-dot-red"></span>
                                <span class="wa-preview-dot wa-dot-yellow"></span>
                                <span class="wa-preview-dot wa-dot-green"></span>
                                <span class="wa-preview-url">yoursite.com</span>
                            </div>
                            <div class="wa-preview-viewport" id="wa-preview-viewport">
                                <div class="wa-preview-content">
                                    <div class="wa-preview-header"></div>
                                    <div class="wa-preview-block wa-preview-block-lg"></div>
                                    <div class="wa-preview-block-row">
                                        <div class="wa-preview-block wa-preview-block-sm"></div>
                                        <div class="wa-preview-block wa-preview-block-sm"></div>
                                        <div class="wa-preview-block wa-preview-block-sm"></div>
                                    </div>
                                    <div class="wa-preview-block wa-preview-block-md"></div>
                                </div>
                                <div class="wa-preview-widget-btn" id="wa-preview-btn" data-position="<?php echo esc_attr($o['position']); ?>" data-icon-type="<?php echo esc_attr($o['icon_type']); ?>">
                                    <img src="<?php echo esc_url(WEBABILITY_WIDGET_URL . 'assets/full_widget_icon.svg'); ?>" alt="Widget" width="44" height="44">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wa-design-actions">
                <?php submit_button(__('Save Design', 'webability-accessibility-widget'), 'primary', 'submit', false); ?>
            </div>
        </form>
    </div>
    <?php
}
