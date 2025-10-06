<?php
/*
Plugin Name: Alino Extra
Plugin URI: https://gossipthemes.com/alino-extra
Description: This is a helper plugin for Alino Theme.
Author: Gossip Themes
Version: 1.0
Author URI: https://gossipthemes.com
*/

/**  Related Theme Type */

global $related_theme_type;
$related_theme_type = array('Alino','Alino Child');
//define current theme name
$current_theme = !empty( wp_get_theme() ) ? wp_get_theme()->get('Name') : '';
define('CURRENT_THEME_NAME',$current_theme);


/*
 * Define Plugin Dir Path
 * @since 1.0.0
 * */
define('ALINO_EXTRA_SELF_PATH','alino-extra/alino-extra.php');
define('ALINO_EXTRA_ROOT_PATH',plugin_dir_path(__FILE__));
define('ALINO_EXTRA_ROOT_URL',plugin_dir_url(__FILE__));
define('ALINO_EXTRA_LIB',ALINO_EXTRA_ROOT_PATH.'/lib');
define('ALINO_EXTRA_INC',ALINO_EXTRA_ROOT_PATH .'/inc');
define('ALINO_EXTRA_ADMIN',ALINO_EXTRA_INC .'/admin');
define('ALINO_EXTRA_ADMIN_ASSETS',ALINO_EXTRA_ROOT_URL .'inc/admin/assets');
define('ALINO_EXTRA_CSS',ALINO_EXTRA_ROOT_URL .'assets/css');
define('ALINO_EXTRA_JS',ALINO_EXTRA_ROOT_URL .'assets/js');
define('ALINO_EXTRA_ELEMENTOR',ALINO_EXTRA_INC .'/elementor');
define('ALINO_EXTRA_SHORTCODES',ALINO_EXTRA_INC .'/shortcodes');
define('ALINO_EXTRA_WIDGETS',ALINO_EXTRA_INC .'/widgets');

/** Plugin version **/
define('ALINO_CORE_VERSION','1.0.0');

//initial file
include_once ABSPATH .'wp-admin/includes/plugin.php';

if ( is_plugin_active(ALINO_EXTRA_SELF_PATH) ) {

	if ( !in_array(CURRENT_THEME_NAME,$GLOBALS['related_theme_type']) && file_exists(ALINO_EXTRA_INC .'/cs-framework-functions.php') ) {
		
		require_once ALINO_EXTRA_INC .'/cs-framework-functions.php';
		
	}

	//plugin core file include
	
	if ( file_exists(ALINO_EXTRA_INC .'/class-alino-extra-init.php') ) {
		require_once ALINO_EXTRA_INC .'/class-alino-extra-init.php';
	}

	
	//Demo data import 
	
	if (file_exists(ALINO_EXTRA_INC .'/demo-import.php')){
		require_once ALINO_EXTRA_INC .'/demo-import.php';
	}
	
}


include_once( ALINO_EXTRA_ADMIN . '/custom-post-type-base.php');
/**
 * Megamenu
 */
$megamenu_args = array(
    'menu_icon' => 'dashicons-grid-view'
);

$megamenu = new Alino_Register_Custom_Post_Type( 'Megamenu', 'Mega Menus', $megamenu_args);



