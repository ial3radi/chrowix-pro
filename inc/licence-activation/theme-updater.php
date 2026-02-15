<?php
/**
 * Easy Digital Downloads Theme Updater
 *
 * @package EDD Theme Updater
 */

// Includes the files needed for the theme updater
if ( !class_exists( 'EDD_Theme_Updater_Admin' ) ) {
	include( dirname( __FILE__ ) . '/theme-updater-admin.php' );
}

// Loads the updater classes
$updater = new EDD_Theme_Updater_Admin(

	// Config settings
	$config = array(
		'remote_api_url' => 'https://desertthemes.com/', // Site where EDD is hosted
		'item_name' => 'Chrowix Pro', // Name of theme
		'theme_slug' => 'chrowix-pro', // Theme slug
		'version' => '1.0', // The current version of this theme
		'author' => 'Desert Themes', // The author of this theme
		'download_id' => '', // Optional, used for generating a license renewal link
		'renew_url' => '' // Optional, allows for a custom license renewal link
	),

	// Strings
	$strings = array(
		'theme-license' => __( 'Theme License', 'chromax-pro' ),
		'enter-key' => __( 'Enter your theme license key.', 'chromax-pro' ),
		'license-key' => __( 'License Key', 'chromax-pro' ),
		'license-action' => __( 'License Action', 'chromax-pro' ),
		'deactivate-license' => __( 'Deactivate License', 'chromax-pro' ),
		'activate-license' => __( 'Activate License', 'chromax-pro' ),
		'status-unknown' => __( 'License status is unknown.', 'chromax-pro' ),
		'renew' => __( 'Renew?', 'chromax-pro' ),
		'unlimited' => __( 'unlimited', 'chromax-pro' ),
		'license-key-is-active' => __( 'License key is active.', 'chromax-pro' ),
		'expires%s' => __( 'Expires %s.', 'chromax-pro' ),
		'%1$s/%2$-sites' => __( 'You have %1$s / %2$s sites activated.', 'chromax-pro' ),
		'license-key-expired-%s' => __( 'License key expired %s.', 'chromax-pro' ),
		'license-key-expired' => __( 'License key has expired.', 'chromax-pro' ),
		'license-keys-do-not-match' => __( 'License keys do not match.', 'chromax-pro' ),
		'license-is-inactive' => __( 'License is inactive.', 'chromax-pro' ),
		'license-key-is-disabled' => __( 'License key is disabled.', 'chromax-pro' ),
		'site-is-inactive' => __( 'Site is inactive.', 'chromax-pro' ),
		'license-status-unknown' => __( 'License status is unknown.', 'chromax-pro' ),
		'update-notice' => __( "Updating this theme will lose any customizations you have made. 'Cancel' to stop, 'OK' to update.", 'chromax-pro' ),
		'update-available' => __('<strong>%1$s %2$s</strong> is available. <a href="%3$s" class="thickbox" title="%4s">Check out what\'s new</a> or <a href="%5$s"%6$s>update now</a>.', 'chromax-pro' )
	)

);