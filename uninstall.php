<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Remove only this plugin's own setting, including on multisite installations.
if ( is_multisite() ) {
	$digiaccess_offset = 0;
	do {
		$digiaccess_site_ids = get_sites( array( 'fields' => 'ids', 'number' => 100, 'offset' => $digiaccess_offset ) );
		foreach ( $digiaccess_site_ids as $digiaccess_site_id ) {
			delete_blog_option( $digiaccess_site_id, 'digiaccess_smartplugin_enabled' );
		}
		$digiaccess_offset += count( $digiaccess_site_ids );
	} while ( count( $digiaccess_site_ids ) === 100 );
} else {
	delete_option( 'digiaccess_smartplugin_enabled' );
}
