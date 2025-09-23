<?php
/**
 * Uninstall script for WebAbility Accessibility Widget
 * 
 * This file runs when the plugin is deleted (not just deactivated)
 */

// If uninstall not called from WordPress, then exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete plugin options
delete_option('webability_options');

// For multisite installations
if (is_multisite()) {
    $sites = get_sites(array(
        'number' => 0, // Get all sites
        'fields' => 'ids'
    ));
    
    foreach ($sites as $site_id) {
        switch_to_blog($site_id);
        delete_option('webability_options');
        restore_current_blog();
    }
}

// Clean up any transients or cache
delete_transient('webability_widget_cache');

// Note: We don't delete user data here as it might be intentional to keep settings
// Users can manually clean database if needed
