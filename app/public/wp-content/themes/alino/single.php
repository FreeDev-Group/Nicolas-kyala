<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package alino
 */

get_header();

?>


	<?php 

	//Single Blog Template
	
	$alino_singleb_global = alino_get_option( 'alino_single_blog_layout' ); //for globally	
	$alino_single_post_style = get_post_meta( get_the_ID(),'alino_blog_post_meta', true );

	$theme_post_meta_single = isset($alino_single_post_style['alino_single_blog_layout']) && !empty($alino_single_post_style['alino_single_blog_layout']) ? $alino_single_post_style['alino_single_blog_layout'] : '';
	
	if( is_single() && !empty( $alino_single_post_style  ) ) {
	 
		get_template_part( 'template-parts/single/'.$theme_post_meta_single.'' ); 
	
	} elseif ( class_exists( 'CSF' ) && !empty( $alino_singleb_global ) ) {
		
		get_template_part( 'template-parts/single/'.$alino_singleb_global.'' );  
		
	} else {
		
		get_template_part( 'template-parts/single/single-one' );  
	}
		
	?>


<?php get_footer(); ?>
