<?php
/**
 * Delete what the plugin stored when it is deleted from the Plugins screen.
 *
 * @package MagicReplyReviews
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete the plugin's options and sidebar widget settings on the current site.
 */
function magicreply_uninstall_site() {
	$options = array(
		'magicreply_widget_id',
		'magicreply_default_height',
		'magicreply_default_theme',
		'magicreply_show_attribution',
		'magicreply_api_base_url',
		'widget_magicreply_reviews_widget',
	);
	foreach ( $options as $option ) {
		delete_option( $option );
	}
}

if ( is_multisite() && function_exists( 'get_sites' ) ) {
	$magicreply_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $magicreply_site_ids as $magicreply_site_id ) {
		switch_to_blog( $magicreply_site_id );
		magicreply_uninstall_site();
		restore_current_blog();
	}
} else {
	magicreply_uninstall_site();
}
