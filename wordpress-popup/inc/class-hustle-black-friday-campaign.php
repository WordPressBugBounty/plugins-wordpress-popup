<?php
/**
 * File for the Hustle_Black_Friday_Campaign class.
 *
 * @package Hustle
 * @since 7.8.14.6
 */

/**
 * Class Hustle_Black_Friday_Campaign.
 * Loads the WPMU DEV Black Friday campaign sub module for Free installs only.
 *
 * @since 7.8.14.6
 */
class Hustle_Black_Friday_Campaign {

	/**
	 * Initiate the Black Friday campaign sub module.
	 *
	 * @since 7.8.14.6
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_black_friday_campaign_module' ) );
	}

	/**
	 * Register the Black Friday campaign module.
	 * Dates, locations, dismissals, multisite, user role and plugin priority
	 * are all handled by the sub module itself.
	 *
	 * Free-only: this class is instantiated from WordPress_Popup_Module_Admin,
	 * which is stripped from the Pro build, and the sub module is excluded
	 * from the Pro build in gulpfile.js. Opt_In_Utils::is_free() is not used
	 * because it reports Pro in dev checkouts (lib/wpmudev-dashboard exists).
	 *
	 * @since 7.8.14.6
	 * @return void
	 */
	public function register_black_friday_campaign_module() {
		$black_friday_path = Opt_In::$plugin_path . 'lib/wpmudev-black-friday/campaign.php';
		if ( ! file_exists( $black_friday_path ) ) {
			return;
		}

		// Another WPMU DEV plugin may have already loaded the module.
		if ( class_exists( '\WPMUDEV\Modules\BlackFriday\Campaign' ) ) {
			return;
		}

		require_once $black_friday_path;
		new \WPMUDEV\Modules\BlackFriday\Campaign();
	}
}
