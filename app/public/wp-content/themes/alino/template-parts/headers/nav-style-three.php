<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$alino_logo = alino_get_option( 'theme_logo' );
$alino_logo_id = isset($alino_logo['id']) && !empty($alino_logo['id']) ? $alino_logo['id'] : '';
$alino_logo_url = isset( $alino_logo[ 'url' ] ) ? $alino_logo[ 'url' ] : '';
$alino_logo_alt = get_post_meta($alino_logo_id,'_wp_attachment_image_alt',true);


$header_top_promo = alino_get_option('header_top_promo', false);
$promo_title = alino_get_option('promo_title');
$promo_text = alino_get_option('promo_text');
$promo_text_btn = alino_get_option('promo_text_btn');
$promo_btn_link = alino_get_option('promo_btn_link');


$alino_header_top = alino_get_option('header_top_enable', false);
$header_date = alino_get_option('header_top_calender');
$header_weather = alino_get_option('header_top_weather');
$waether_text = alino_get_option('waether_text');

$alino_header_search = alino_get_option('search_bar_enable', true);
$login_btn_enable = alino_get_option('login_btn_enable');
$register_btn_enable = alino_get_option('register_btn_enable');


$alino_header_social = alino_get_option('header_social_enable');
$alino_social_icon = alino_get_option( 'social-icon' );

$top_text_btn_enable = alino_get_option('top_text_btn_enable');
$top_text_btn = alino_get_option('top_text_btn');
$top_text_btn_link = alino_get_option('top_text_btn_link');

$theme_header_sticky = alino_get_option('theme_header_sticky');

?>


<header id="theme-header-three" class="theme_header__Top header-area breaking_header_Top header-three-wrapperr <?php if( $theme_header_sticky == true ) { echo "stick-top"; } else { echo "stick-disable"; } ?>">
	
	<?php if($header_top_promo == true) :?>
	<div class="top-promo-area">
		<div class="container">
			<div class="row align-items-center">
				<div class="promo-text"><span><?php echo esc_html($promo_title); ?></span><?php echo esc_html($promo_text); ?><a href="<?php echo esc_url($promo_btn_link); ?>"><?php echo esc_html($promo_text_btn); ?></a></div>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<?php if($alino_header_top == true) :?>
	<div class="top-header-area">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-md-6 col-sm-6 header-topleft-box">
				
					<?php if($header_weather == true) :?>
					<div class="header-weather">
						<?php echo esc_html($waether_text); ?>
					</div>
					<?php endif; ?>
					
					<?php if($header_date == true) :?>
					<div class="header-date">
						<?php echo date(get_option('date_format')); ?>
					</div>
					<?php endif; ?>
					
				</div>
				<div class="col-md-6 col-sm-6 text-right header-top-right-box">
					
					<?php if($top_text_btn_enable == true) :?>
					<div class="header-top-btn">
						<a href="<?php echo esc_url($top_text_btn_link); ?>"><?php echo esc_html($top_text_btn); ?></a>
					</div>
					<?php endif; ?>
					
					<?php if($alino_header_social == true) : ?>
					
					<div class="htop_social">
					
					<?php 
						if ( ! empty( $alino_social_icon ) ) : 
						foreach( $alino_social_icon as $item ) :
					?>
					
					
						<a href="<?php echo esc_url( $item['link'] ); ?>" target="_blank" class="social-list__link"><i class="<?php echo esc_attr( $item['icon'] ); ?>"></i></a>
						
						
					<?php 
						endforeach; 
						endif; 
					?>

					
					</div>
					
					<?php endif; ?>
					
					
				</div>
			</div>
		</div>	
	</div>



	
	<?php endif; ?>
	
	<div class="header-divider-three <?php if($alino_header_top == false ) { echo "divider-extra-wrap"; } else { echo "divider-hidden"; } ?>"></div> 
	
	<div class="theme-header-wrap-main logo-area">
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
				
				<div class="<?php if($register_btn_enable == false ) { echo "col-lg-9"; } else { echo "col-lg-7"; } ?> col-md-12 nav-design-twoo megamenu-col-wrapper">
					<div class="nav-menu-wrapper">
						<div class="container nav-wrapp-two nav_wrap_two nav_wrap_three">
							<div class="alino-responsive-menu"></div>
							<div class="mainmenu">
								<?php
									wp_nav_menu( array(
										'theme_location' => 'primary',
										'container' => 'nav',
										'container_class' => 'nav-main-wrap',
										'menu_class' => 'theme-main-menu',
										'menu_id'        => 'primary-menu',
										'fallback_cb' => false,
										'walker' => new AlinoNavWalker(),
									) );
								?>
							</div>
						</div>
					</div>	
				</div>
				
				
				<div class="<?php if($register_btn_enable == false ) { echo "col-lg-1"; } else { echo "col-lg-3"; } ?>">
					<div class="header-right-content text-right">

						<?php if ( class_exists( 'woocommerce' ) ) : ?>

						<div class="header-custom-cart">
						<?php
							if ( function_exists( 'alino_woocommerce_header_cart' ) ) {
								alino_woocommerce_header_cart();
							}
						?>
						</div>

						<?php endif; ?>
					
						<?php if($alino_header_search == true) :?>

						<div class="header_search_wrap">
							<div class="search_main">
								<i class="icofont-search-1" style=""></i>
								<span style="display: none;"><i class="icofont-close-line"></i></span>
							</div>
							<div class="search_form_main">
								<?php get_search_form(); ?>
							</div>
						</div>

						<?php endif; ?>
						
						<?php if($register_btn_enable == true) :?>
						<div class="header-subscribe-btn">
							<a href="<?php echo esc_url( wp_registration_url() ); ?>" target="_blank"><?php esc_html_e( 'Register Now', 'alino' ); ?></a>
						</div>
						
						<?php endif; ?>
						

						
						
						
					</div>
				</div>
			</div>
		</div>
	</div>
	
	
	
</header>




