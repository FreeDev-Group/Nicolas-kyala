<?php 
/*
* @packge Alino Extra
* @since 1.0.0
 */
function alino_import() { 
  return array(
  
    array(
      'import_file_name'             => __('Main Demo','alino-extra'),
      'page_title'                   => __('Import Demo Data','alino-extra'),
      'local_import_file'            => ALINO_EXTRA_ROOT_PATH.'/demo/demo-data.xml',
      'local_import_widget_file'     => ALINO_EXTRA_ROOT_PATH.'/demo/widget.wie',
      'local_import_customizer_file' => ALINO_EXTRA_ROOT_PATH.'/demo/alino-customizer.dat',
	  	'import_preview_image_url'     => 'https://gossip-themes.com/alino/wp-content/uploads/2023/08/screenshot.png',
      'import_notice'                => __( 'This import maybe finish on 2-3 minutes', 'alino-extra' ),
	  	'preview_url'                  => 'https://gossip-themes.com/alino',

  ),    

);
}
add_filter( 'pt-ocdi/import_files', 'alino_import' );


add_action( 'pt-ocdi/after_import',  'alino_after_import' );

if(!function_exists( 'alino_after_import')):
function alino_after_import($selected_import) {
	
if ( 'Demo' === $selected_import['import_file_name'] ) {

	$main_menu = get_term_by('name', 'Main Menu', 'nav_menu');

    set_theme_mod( 'nav_menu_locations', array(
        'primary' => $main_menu->term_id,
     ) );

	//Set Front page

	$front_page_id = get_page_by_title( 'Home One' );
	$blog_page_id  = get_page_by_title( 'Blog' );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $front_page_id->ID );
	update_option( 'page_for_posts', $blog_page_id->ID );
	
}}
endif;
