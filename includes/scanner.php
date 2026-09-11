<?php
if (!defined('ABSPATH')) exit;

define('WEBABILITY_SCAN_RESULTS_KEY', 'webability_scan_results');
define('WEBABILITY_SCAN_META_KEY', 'webability_scan_meta');
define('WEBABILITY_SCANS_KEY', 'webability_scans');

// NOTE: The previous scan source, analyzer.webability.io, is permanently offline
// (confirmed HTTP 503, 2026-09-10). The wp_ajax_webability_acwg_scan handler that
// called it has been removed. A replacement scan source (platform/api) is planned
// before this file is re-added to the plugin bootstrap. The mapping/resolver
// functions below are kept — they're reusable once a live scan source exists.

/**
 * AJAX: Delete a scanned URL from results.
 */
add_action('wp_ajax_webability_acwg_delete_scan', function () {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['msg' => 'Forbidden'], 403);
    }
    check_ajax_referer('webability_acwg_scanner_nonce', 'nonce');

    $url_key = isset($_POST['url_key']) ? sanitize_text_field($_POST['url_key']) : '';
    if (empty($url_key)) {
        wp_send_json_error(['msg' => 'Missing URL key']);
    }

    $all_scans = get_option(WEBABILITY_SCANS_KEY, []);
    if (isset($all_scans[$url_key])) {
        unset($all_scans[$url_key]);
        update_option(WEBABILITY_SCANS_KEY, $all_scans, false);
    }

    wp_send_json_success(['msg' => 'Scan removed']);
});

/**
 * AJAX: Set active scan URL (load its results into the detail view).
 */
add_action('wp_ajax_webability_acwg_set_active_scan', function () {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['msg' => 'Forbidden'], 403);
    }
    check_ajax_referer('webability_acwg_scanner_nonce', 'nonce');

    $url_key = isset($_POST['url_key']) ? sanitize_text_field($_POST['url_key']) : '';
    $all_scans = get_option(WEBABILITY_SCANS_KEY, []);

    if (empty($url_key) || !isset($all_scans[$url_key])) {
        wp_send_json_error(['msg' => 'Scan not found']);
    }

    $scan = $all_scans[$url_key];

    // Set as active scan for the fixer to work with
    update_option(WEBABILITY_SCAN_RESULTS_KEY, $scan['results'], false);
    update_option(WEBABILITY_SCAN_META_KEY, [
        'last_scan'    => $scan['last_scan'],
        'url'          => $scan['url'],
        'total_issues' => $scan['total_issues'],
        'auto_fixable' => $scan['auto_fixable'],
    ], false);

    wp_send_json_success(['msg' => 'Active scan set', 'url' => $scan['url']]);
});

/**
 * Map analyzer fixes to WordPress-actionable items.
 */
function webability_acwg_map_fixes($fixes, $scan_url = '') {
    $mapped = [];
    foreach ($fixes as $fix) {
        $item = [
            'selector'      => isset($fix['selector']) ? $fix['selector'] : '',
            'action'        => isset($fix['action']) ? $fix['action'] : 'review',
            'attributes'    => isset($fix['attributes']) ? $fix['attributes'] : [],
            'issue_type'    => isset($fix['issue_type']) ? $fix['issue_type'] : '',
            'description'   => isset($fix['description']) ? $fix['description'] : '',
            'wcag'          => isset($fix['wcag']) ? $fix['wcag'] : '',
            'impact'        => isset($fix['impact']) ? $fix['impact'] : 'moderate',
            'suggested_fix' => isset($fix['suggested_fix']) ? $fix['suggested_fix'] : '',
            'fix_target'    => 'manual',
            'wp_object_id'  => 0,
            'auto_fixable'  => false,
            'status'        => 'open',
        ];

        // Determine fix target and auto-fixability
        $target = webability_acwg_resolve_fix_target($item, $scan_url);
        $item['fix_target']   = $target['type'];
        $item['wp_object_id'] = $target['id'];
        $item['auto_fixable'] = $target['auto'];

        $mapped[] = $item;
    }
    return $mapped;
}

/**
 * Resolve a fix to a WordPress object (attachment, post, or theme hook).
 */
function webability_acwg_resolve_fix_target($fix, $scan_url = '') {
    $selector = $fix['selector'];
    $type     = $fix['issue_type'];

    // Image alt text: look for wp-image-{ID} in selector
    if (in_array($type, ['missing_alt', 'empty_alt_functional'], true)) {
        if (preg_match('/wp-image-(\d+)/', $selector, $m)) {
            $att_id = intval($m[1]);
            if (wp_attachment_is_image($att_id)) {
                return ['type' => 'attachment', 'id' => $att_id, 'auto' => true];
            }
        }
        // Try to resolve by src URL
        if (preg_match('/src=["\']([^"\']+)["\']/', $selector, $m)) {
            $att_id = attachment_url_to_postid($m[1]);
            if ($att_id) {
                return ['type' => 'attachment', 'id' => $att_id, 'auto' => true];
            }
        }
    }

    // Structural/theme-level fixes
    $theme_types = ['missing_focus_indicator', 'bypass_blocks', 'language_of_page'];
    if (in_array($type, $theme_types, true)) {
        return ['type' => 'theme', 'id' => 0, 'auto' => true];
    }

    // Content fixes: headings, links — resolve post from scanned URL first
    $content_types = ['empty_heading', 'multiple_h1', 'empty_link'];
    if (in_array($type, $content_types, true)) {
        $post_id = 0;
        if ($scan_url) {
            $post_id = url_to_postid($scan_url);
        }
        if (!$post_id) {
            $meta = get_option(WEBABILITY_SCAN_META_KEY, []);
            if (!empty($meta['url'])) {
                $post_id = url_to_postid($meta['url']);
            }
        }
        if ($post_id) {
            return ['type' => 'post_content', 'id' => $post_id, 'auto' => true];
        }
    }

    return ['type' => 'manual', 'id' => 0, 'auto' => false];
}

