<?php
/**
 * Uninstall Disable Extras.
 *
 * @package Disable_Extras
 */

defined('WP_UNINSTALL_PLUGIN') || exit;

/**
 * Remove plugin settings for the current site.
 */
function disable_extras_uninstall_site(): void {
  delete_option('disable_extras_options');
}

if (is_multisite()) {
  $disable_extras_site_ids = get_sites(['fields' => 'ids', 'number' => 0]);
  foreach ($disable_extras_site_ids as $disable_extras_site_id) {
    switch_to_blog((int) $disable_extras_site_id);
    disable_extras_uninstall_site();
    restore_current_blog();
  }
} else {
  disable_extras_uninstall_site();
}
