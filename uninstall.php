<?php
if (! defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

/**
 * Clean plugin data on uninstall
 */
delete_option('shfb_options');
