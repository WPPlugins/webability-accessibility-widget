<?php
if (!defined('ABSPATH')) exit;

// AJAX: Save statement as a WordPress page
add_action('wp_ajax_webability_acwg_save_statement', function () {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['msg' => 'forbidden'], 403);
    }
    check_ajax_referer('webability_acwg_verify_nonce', 'nonce');

    $statement = isset($_POST['statement']) ? wp_kses_post(wp_unslash($_POST['statement'])) : '';
    if (empty($statement)) {
        wp_send_json_error(['msg' => 'Empty statement']);
    }

    // Save to option for preview persistence
    update_option('webability_acwg_statement', $statement);

    // Check if we already have a statement page
    $page_id = get_option('webability_acwg_statement_page_id', 0);
    $page_exists = $page_id && get_post_status($page_id);

    $page_data = [
        'post_title'   => 'Accessibility Statement',
        'post_content' => $statement,
        'post_status'  => 'publish',
        'post_type'    => 'page',
        'post_author'  => get_current_user_id(),
    ];

    if ($page_exists) {
        $page_data['ID'] = $page_id;
        $result = wp_update_post($page_data, true);
    } else {
        $result = wp_insert_post($page_data, true);
        if (!is_wp_error($result)) {
            update_option('webability_acwg_statement_page_id', $result);
        }
    }

    if (is_wp_error($result)) {
        wp_send_json_error(['msg' => $result->get_error_message()]);
    }

    wp_send_json_success(['url' => get_permalink($result), 'page_id' => $result]);
});

function webability_acwg_render_statement_page() {
    $statement = get_option('webability_acwg_statement', '');
    $industries = [
        'E-commerce', 'Healthcare', 'Education', 'Financial Services',
        'Technology', 'Government', 'Non-profit', 'Real Estate',
        'Travel & Hospitality', 'Media & Entertainment', 'Professional Services', 'Other',
    ];
    $standards = [
        'wcag22aa'   => 'WCAG 2.2 AA',
        'wcag21aa'   => 'WCAG 2.1 AA',
        'wcag22aaa'  => 'WCAG 2.2 AAA',
        'section508' => 'Section 508',
        'eaa'        => 'European Accessibility Act',
        'aoda'       => 'AODA',
    ];
    ?>
    <div id="webability-statement" class="wa-statement-wrap">
        <div class="wa-design-grid">
            <!-- Left: Form -->
            <div class="wa-design-settings">
                <!-- Company Information -->
                <div class="wa-design-card">
                    <h3 class="wa-design-card-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        Company Information
                    </h3>
                    <p class="wa-design-card-desc">Fill in your details to generate a customized accessibility statement.</p>

                    <div class="wa-form-group">
                        <label for="wa-stmt-company" class="wa-label">Company Name <span class="wa-required">*</span></label>
                        <input type="text" id="wa-stmt-company" class="wa-input" value="<?php echo esc_attr(get_bloginfo('name')); ?>" placeholder="Your Company Name" required>
                    </div>
                    <div class="wa-form-group">
                        <label for="wa-stmt-url" class="wa-label">Website URL <span class="wa-required">*</span></label>
                        <input type="url" id="wa-stmt-url" class="wa-input" value="<?php echo esc_attr(home_url('/')); ?>" required>
                    </div>
                    <div class="wa-form-group">
                        <label for="wa-stmt-email" class="wa-label">Contact Email <span class="wa-required">*</span></label>
                        <input type="email" id="wa-stmt-email" class="wa-input" value="<?php echo esc_attr(get_option('admin_email')); ?>" required>
                    </div>
                    <div class="wa-form-group">
                        <label for="wa-stmt-industry" class="wa-label">Industry <span class="wa-required">*</span></label>
                        <select id="wa-stmt-industry" class="wa-select">
                            <option value="">Select Industry</option>
                            <?php foreach ($industries as $ind): ?>
                            <option value="<?php echo esc_attr($ind); ?>"><?php echo esc_html($ind); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="wa-form-group">
                        <label for="wa-stmt-standard" class="wa-label">Standard</label>
                        <select id="wa-stmt-standard" class="wa-select">
                            <?php foreach ($standards as $val => $label): ?>
                            <option value="<?php echo esc_attr($val); ?>"><?php echo esc_html($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Optional Contact Fields -->
                <div class="wa-design-card">
                    <h3 class="wa-design-card-title wa-toggle-optional" id="wa-toggle-optional">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        Additional Contact Details
                        <span class="wa-toggle-arrow" id="wa-toggle-arrow">&#9660;</span>
                    </h3>
                    <div class="wa-optional-fields" id="wa-optional-fields" style="display:none;">
                        <div class="wa-form-group">
                            <label for="wa-stmt-phone" class="wa-label">Phone Number</label>
                            <input type="tel" id="wa-stmt-phone" class="wa-input" placeholder="+1 (555) 000-0000">
                        </div>
                        <div class="wa-form-group">
                            <label for="wa-stmt-visitor-address" class="wa-label">Visitor Address</label>
                            <input type="text" id="wa-stmt-visitor-address" class="wa-input" placeholder="123 Main St, City, State">
                        </div>
                        <div class="wa-form-group">
                            <label for="wa-stmt-postal-address" class="wa-label">Postal Address</label>
                            <input type="text" id="wa-stmt-postal-address" class="wa-input" placeholder="PO Box 123, City, State">
                        </div>
                        <div class="wa-form-group">
                            <label for="wa-stmt-form-url" class="wa-label">Online Feedback Form URL</label>
                            <input type="url" id="wa-stmt-form-url" class="wa-input" placeholder="https://yoursite.com/contact">
                        </div>
                    </div>
                </div>

                <!-- Enhancements -->
                <div class="wa-design-card">
                    <h3 class="wa-design-card-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        Enhancements
                    </h3>
                    <p class="wa-design-card-desc">Add extra detail sections to strengthen your statement.</p>
                    <div class="wa-enhancement-options">
                        <label class="wa-enhancement-option">
                            <input type="checkbox" value="add-testing" class="wa-enhancement-check">
                            <span class="wa-enhancement-label">
                                <strong>Testing Procedures</strong>
                                <small>Add detailed automated &amp; manual testing info</small>
                            </span>
                        </label>
                        <label class="wa-enhancement-option">
                            <input type="checkbox" value="add-timeline" class="wa-enhancement-check">
                            <span class="wa-enhancement-label">
                                <strong>Response Timelines</strong>
                                <small>Add priority issue handling &amp; SLA commitments</small>
                            </span>
                        </label>
                        <label class="wa-enhancement-option">
                            <input type="checkbox" value="add-training" class="wa-enhancement-check">
                            <span class="wa-enhancement-label">
                                <strong>Staff Training</strong>
                                <small>Add certification &amp; training program details</small>
                            </span>
                        </label>
                        <label class="wa-enhancement-option">
                            <input type="checkbox" value="add-standards" class="wa-enhancement-check">
                            <span class="wa-enhancement-label">
                                <strong>Additional Standards</strong>
                                <small>Add ISO, BITV, RGAA, and mobile compliance</small>
                            </span>
                        </label>
                    </div>
                </div>

                <button type="button" id="wa-generate-stmt" class="button button-primary wa-btn-generate">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    Generate Statement
                </button>
            </div>

            <!-- Right: Preview -->
            <div class="wa-design-preview">
                <div class="wa-preview-card wa-statement-preview">
                    <div class="wa-stmt-header-row">
                        <h3 class="wa-design-card-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            Statement Preview
                        </h3>
                        <div class="wa-format-tabs" id="wa-format-tabs" style="display:none;">
                            <button type="button" class="wa-format-tab wa-format-active" data-format="html">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                                HTML
                            </button>
                            <button type="button" class="wa-format-tab" data-format="markdown">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7V4a2 2 0 0 1 2-2h8.5L20 7.5V20a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3"/></svg>
                                Markdown
                            </button>
                            <button type="button" class="wa-format-tab" data-format="text">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="17" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="17" y1="18" x2="3" y2="18"/></svg>
                                Text
                            </button>
                        </div>
                    </div>
                    <div id="wa-stmt-output" class="wa-stmt-output">
                        <?php if ($statement): ?>
                            <?php echo wp_kses_post($statement); ?>
                        <?php else: ?>
                            <div class="wa-stmt-empty">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#c3c4c7" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                <p>Your statement will be shown here after generation.</p>
                                <p class="wa-stmt-hint">Fill in the form and click "Generate Statement" to create your accessibility statement.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="wa-stmt-actions" id="wa-stmt-actions" style="display:<?php echo $statement ? 'flex' : 'none'; ?>;">
                        <button type="button" id="wa-save-stmt" class="button button-primary">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Publish as Page
                        </button>
                        <button type="button" id="wa-copy-stmt" class="button">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            Copy
                        </button>
                        <button type="button" id="wa-download-stmt" class="button">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            Download
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
