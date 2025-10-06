<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$alino_logo = alino_get_option( 'theme_logo' );
$alino_logo_id = isset($alino_logo['id']) && !empty($alino_logo['id']) ? $alino_logo['id'] : '';
$alino_logo_url = isset( $alino_logo[ 'url' ] ) ? $alino_logo[ 'url' ] : '';
$alino_logo_alt = get_post_meta($alino_logo_id,'_wp_attachment_image_alt',true);
$alino_header_top = alino_get_option('header_top_enable');
$alino_header_search = alino_get_option('search_bar_enable');
$alino_header_social = alino_get_option('header_social_enable');
$alino_social_icon = alino_get_option( 'social-icon' );
$header_date = alino_get_option('header_top_calender');
$top_nav = alino_get_option('top_bar_nav');
$header_btn_text = alino_get_option('header_btn_text');

?>

<header id="common-theme-header-two" class="header-area header-three-layout theme_header_design__two">
	<div class="top-header-area top-bar-three top-bar-two">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-md-8">
					<div class="htop_menu">
						<?php
						   if ( has_nav_menu( 'topmenu' ) ) {
						   
							  wp_nav_menu( array( 
								 'theme_location' => 'topmenu', 
								 'menu_class' => 'top-navv', 
								 'container' => '' 
							  ) );
						   }

						?>
					</div>
				</div>
				<div class="col-md-4 text-right top-right-box">
				
					<?php if($alino_header_social == true) :?>
					<div class="htop_social">
						<ul>
							
						<?php 
							if ( ! empty( $alino_social_icon ) ) : 
							foreach( $alino_social_icon as $item ) :
						?>
				
						<li class="social-list__item">
							<a href="<?php echo esc_url( $item['link'] ); ?>" target="_blank" class="social-list__link"><i class="<?php echo esc_attr( $item['icon'] ); ?>"></i></a>
						</li>
						<?php 
							endforeach; 
							endif; 
						?>
						</ul>
						
						
					</div>
					<?php endif; ?>
					
					<?php if($header_date == true) :?>
					<div class="header-date">
						<?php echo date(get_option('date_format')); ?>
					</div>
					<?php endif; ?>
					
				</div>
			</div>	
		</div>
	</div> 


	<div class="main-nav-area header-three-area header-two-area">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-2 col-md-12">
					
					<div class="logo theme-logo">
					<?php  
					if ( has_custom_logo() || !empty( $alino_logo_url ) ) {
						if( isset( $alino_logo['url'] ) && !empty( $alino_logo_url ) ) { 
							?>
								<a href="<?php echo esc_url( home_url('/')) ?>" class="logo">
									<img class="img-fluid" src="<?php echo esc_url( $alino_logo_url ); ?>" alt="<?php echo esc_attr( $alino_logo_alt  ) ?>">
								</a>
						    <?php 
						} else {
							 the_custom_logo();
						}

					} else {
						printf('<h1 class="text-logo"><a href="%1$s">%2$s</a></h1>',esc_url(home_url('/')),esc_html(get_bloginfo('name')));
					}
					?>
					</div>
					
				</div>
				
				<div class="col-lg-8 col-md-12 nav-design-twoo">
					<div class="nav-menu-wrapper">
						<div class="container nav-wrapp-two nav_wrap_two">
							<div class="alino-responsive-menu"></div>
							<div class="mainmenu">
								<?php
									wp_nav_menu( array(
										'theme_location' => 'primary',
										'menu_id'        => 'primary-menu',
									) );
								?>
							</div>
						</div>
					</div>	
				</div>
				
				<!-- Social Links -->
				<div class="col-lg-2 text-right header-two-right">
					
					<div class="search_box__Wrap header-search-box">
						<div class="theme-top-search">
							<?php get_search_form(); ?>
						</div>
					</div>
				
				</div>
			</div>
		</div>
	</div>	
</header>

