<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package alino
 */
 
$alino_preloader = alino_get_option('preloader_enable', true);
 
 
?>
<!DOCTYPE html>
  <html <?php language_attributes(); ?>> 
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
		<?php wp_head(); ?>
    </head>
	
	
    <body <?php body_class(); ?> >
		
		<?php wp_body_open(); ?>

		<!-- Theme Preloader -->
		<?php if($alino_preloader == true) :?>
		<div id="preloader">
			<div class="loader loader-1">
			  <div class="loader-outter"></div>
			  <div class="loader-inner"></div>
			</div>
		</div>
		<?php endif; ?>

		<!-- Post Progressbar -->
		<div class="alino-progress-container">
			<div class="alino-progress-bar" id="alinoBar"></div>
		</div>



		<div class="body-inner-content">
      
		<?php
		
		// Select Header Style
		
		$alino_nav_global = alino_get_option( 'nav_menu' ); // Global
		$alino_nav_style =  get_post_meta( get_the_ID(), 'alino_post_meta', true ); // Post Metabox

		if( is_page() && !empty( $alino_nav_style  ) ) {
		 
			get_template_part( 'template-parts/headers/'.$alino_nav_style['nav_menu'].'' ); 
		
		} elseif ( class_exists( 'CSF' ) && !empty( $alino_nav_global ) ) {
			
			get_template_part( 'template-parts/headers/'.$alino_nav_global.'' ); 
			
		} else {
			
			get_template_part( 'template-parts/headers/nav-style-three' ); 
			
		}
	
		?>
		