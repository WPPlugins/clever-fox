<?php
/*
Plugin Name: Clever Fox
Plugin URI:
Description: The Clever Fox plugin adds sections functionality to the Startkit theme and Others Nayra's Themes. This plugin for only startkit themes. Clever Fox is a plugin build to enhance the functionality of WordPress Theme made by Nayra Themes.
Version: 1.0.4
Author: nayrathemes
Author URI: https://nayrathemes.com
Text Domain: clever-fox
*/
define( 'CLEVERFOX_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CLEVERFOX_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

function cleverfox_activate() {
	$theme = wp_get_theme(); // gets the current theme
			 require_once('inc/startkit/features/section-slider.php');
			 require_once('inc/startkit/features/section-info.php');
			 require_once('inc/startkit/features/section-service.php');
			 require_once('inc/startkit/features/section-testimonial.php');
			 require_once('inc/startkit/features/section-breadcrumb.php');
			 require_once('inc/startkit/features/navigation.php');
			 require_once('inc/startkit/sections/section-slider.php');
			 require_once('inc/startkit/sections/section-flash.php');
			 require_once('inc/startkit/sections/section-service.php');
			 require_once('inc/startkit/sections/section-testimonial.php');
			 require_once('inc/startkit/typography_style.php');
			 require_once('inc/startkit/features/section-typography.php');
			 require_once('inc/startkit/features/section-style-configurator.php');
			 require_once('inc/startkit/own-theme.php');
/**
 * Load Custom select control in Customizer
 */
define( 'OUR_DIRECTORY', plugin_dir_url( __FILE__ ) . '/inc/startkit/custom-controls/' );
define( 'OUR_DIRECTORY_URI', plugin_dir_url( __FILE__ ) . '/inc/startkit/custom-controls/' );
if ( class_exists( 'WP_Customize_Control' ) ) {
require_once('inc/startkit/custom-controls/controls/range-validator/range-control.php');	
require_once('inc/startkit/custom-controls/controls/select/select-control.php');
require_once('inc/startkit/custom-controls/Tabs/class/startkit-customize-control-tabs.php');
require_once('inc/startkit/custom-controls/category/category-dropdown-custom-control.php');
}
}
add_action( 'init', 'cleverfox_activate' );

$theme = wp_get_theme();	
register_activation_hook( __FILE__, 'cleverfox_install_function');
function cleverfox_install_function()
{	
$item_details_page = get_option('item_details_page'); 
    if(!$item_details_page){
	require_once('inc/startkit/default-pages/upload-media.php');
	require_once('inc/startkit/default-pages/home-page.php');
	require_once('inc/startkit/default-widgets/default-widget.php');
	update_option( 'item_details_page', 'Done' );
    }
}
//Sanatize text
function cleverfox_startkit_home_page_sanitize_text( $input ) {

		return wp_kses_post( force_balance_tags( $input ) );

}

function cleverfox_innofit_home_page_sanitize_text( $input ) {

		return wp_kses_post( force_balance_tags( $input ) );

}
?>