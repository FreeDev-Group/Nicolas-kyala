<?php
/**
 * Alino functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package alino
 */


/**
 * define theme info
 * @since 1.0.0
 * */
 
 if (is_child_theme()){
	$theme = wp_get_theme();
	$parent_theme = $theme->Template;
	$theme_info = wp_get_theme($parent_theme);
}else{
	$theme_info = wp_get_theme();
}

define('ALINO_DEV_MODE',true);
$alino_version = ALINO_DEV_MODE ? time() : $theme_info->get('Version');
define('ALINO_NAME',$theme_info->get('Name'));
define('ALINO_VERSION',$alino_version);
define('ALINO_AUTHOR',$theme_info->get('Author'));
define('ALINO_AUTHOR_URI',$theme_info->get('AuthorURI'));


/**
 * Define Const for theme Dir
 * @since 1.0.0
 * */

define('ALINO_THEME_URI', get_template_directory_uri());
define('ALINO_IMG', ALINO_THEME_URI . '/assets/images');
define('ALINO_CSS', ALINO_THEME_URI . '/assets/css');
define('ALINO_JS', ALINO_THEME_URI . '/assets/js');
define('ALINO_THEME_DIR', get_template_directory());
define('ALINO_IMG_DIR', ALINO_THEME_DIR . '/assets/images');
define('ALINO_CSS_DIR', ALINO_THEME_DIR . '/assets/css');
define('ALINO_JS_DIR', ALINO_THEME_DIR . '/assets/js');
define('ALINO_INC', ALINO_THEME_DIR . '/inc');
define('ALINO_THEME_OPTIONS',ALINO_INC .'/theme-options');
define('ALINO_THEME_OPTIONS_IMG',ALINO_THEME_OPTIONS .'/img');

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
*/
	 
function alino_setup(){
	
	// make the theme available for translation
	load_theme_textdomain( 'alino', get_template_directory() . '/languages' );
	
	// add support for post formats
    add_theme_support('post-formats', [
        'standard', 'image', 'video', 'audio','gallery'
    ]);

    // add support for automatic feed links
    add_theme_support('automatic-feed-links');

    // let WordPress manage the document title
    add_theme_support('title-tag');
	
	// add editor style theme support
	function alino_theme_add_editor_styles() {
		add_editor_style( 'custom-style.css' );
	}
	add_action( 'admin_init', 'alino_theme_add_editor_styles' );

    // add support for post thumbnails
    add_theme_support('post-thumbnails');
	
	// hard crop center center
    set_post_thumbnail_size(770, 470, ['center', 'center']);
	add_image_size( 'alino-box-slider-small', 96, 96, true );
	
	
	// register navigation menus
    register_nav_menus(
        [
            'primary' => esc_html__('Primary Menu', 'alino'),
            'footermenu' => esc_html__('Footer Menu', 'alino'),
			'topmenu' => esc_html__('Top Bar Menu', 'alino'),
        ]
    );
	
	
	// HTML5 markup support for search form, comment form, and comments
    add_theme_support('html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption'
    ));
	

	// Set up the WordPress core custom header feature.
	add_theme_support( 'custom-header' );


	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'elitea_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	
	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support( 'custom-logo', array(
		'height'      => 150,
		'width'       => 300,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	// Add theme support for responsive embeds.
	add_theme_support( 'responsive-embeds' );
	
	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );
	
	
	/*
     * Enable support for wide alignment class for Gutenberg blocks.
     */
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'wp-block-styles' );
		
}

add_action('after_setup_theme', 'alino_setup');

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
*/
 
function alino_widget_init() {
	

        register_sidebar( array (
			'name' => esc_html__('Blog widget area', 'alino'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Blog Sidebar Widget.', 'alino'),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget' => '</div>',
			'before_title' => '<h3 class="widget-title">',
			'after_title' => '</h3>',
			
		) );
		
		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget Area One', 'alino' ),
			'id'            => 'footer-widget-1',
			'description'   => esc_html__( 'Add Footer  widgets here.', 'alino' ),
			'before_widget' => '<div id="%1$s" class="footer-widget widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		) );			

		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget Area Two', 'alino' ),
			'id'            => 'footer-widget-2',
			'description'   => esc_html__( 'Add Footer widgets here.', 'alino' ),
			'before_widget' => '<div id="%1$s" class="footer-widget widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		) );			

		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget Area Three', 'alino' ),
			'id'            => 'footer-widget-3',
			'description'   => esc_html__( 'Add Footer widgets here.', 'alino' ),
			'before_widget' => '<div id="%1$s" class="footer-widget widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		) );			

		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget Area Four', 'alino' ),
			'id'            => 'footer-widget-4',
			'description'   => esc_html__( 'Add Footer widgets here.', 'alino' ),
			'before_widget' => '<div id="%1$s" class="footer-widget widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		) );
		
		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget Area Five', 'alino' ),
			'id'            => 'footer-widget-5',
			'description'   => esc_html__( 'Add Footer widgets here.', 'alino' ),
			'before_widget' => '<div id="%1$s" class="footer-widget widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		) );
					
}

add_action('widgets_init', 'alino_widget_init');


/**
 * Enqueue scripts and styles.
 */
function alino_scripts() {

	wp_enqueue_style( 'font-awesome', ALINO_CSS . '/font-awesome.css');
	wp_enqueue_style( 'icon-font',  ALINO_CSS . '/icon-font.css' );
	wp_enqueue_style( 'remix-icon',  ALINO_CSS . '/remix-icon.css' );
	wp_enqueue_style( 'animate',  ALINO_CSS . '/animate.css' );
	wp_enqueue_style( 'magnific-popup',  ALINO_CSS . '/magnific-popup.css' );
	wp_enqueue_style( 'owl-carousel',  ALINO_CSS . '/owl.carousel.min.css' );
	wp_enqueue_style( 'owl-theme',  ALINO_CSS . '/owl.theme.min.css' );
	wp_enqueue_style( 'slick',  ALINO_CSS . '/slick.css' );
	wp_enqueue_style( 'slicknav',  ALINO_CSS . '/slicknav.css' );
	wp_enqueue_style( 'swiper',  ALINO_CSS . '/swiper.min.css' );
	wp_enqueue_style( 'flickity',  ALINO_CSS . '/flickity.min.css' );
	wp_enqueue_style( 'theme-fonts', ALINO_CSS . '/theme-fonts.css', array(), '1.0', 'all');

   // theme css
	

	if (is_rtl()) {
		wp_enqueue_style( 'bootstrap', ALINO_CSS . '/bootstrap.min.css', array(), '4.0', 'all');
		wp_enqueue_style( 'alino-main',  ALINO_CSS . '/main.css' );
		wp_enqueue_style( 'alino-rtl',  ALINO_CSS . '/rtl.css' );
		wp_enqueue_style( 'alino-responsive',  ALINO_CSS . '/responsive.css' );
		
	} else {
		wp_enqueue_style( 'bootstrap', ALINO_CSS . '/bootstrap.min.css', array(), '4.0', 'all');
		wp_enqueue_style( 'alino-main',  ALINO_CSS . '/main.css' );
		wp_enqueue_style( 'alino-responsive',  ALINO_CSS . '/responsive.css' );	
	}
	
	wp_enqueue_style( 'alino-style', get_stylesheet_uri() );

	
	wp_enqueue_script( 'bootstrap',  ALINO_JS . '/bootstrap.min.js', array( 'jquery' ),  '4.0', true );
	wp_enqueue_script( 'popper',  ALINO_JS . '/popper.min.js', array( 'jquery' ),  '1.0', true );
	wp_enqueue_script( 'jquery-magnific-popup',  ALINO_JS . '/jquery.magnific-popup.min.js', array( 'jquery' ),  '1.0', true );
	wp_enqueue_script( 'jquery-appear',  ALINO_JS . '/jquery.appear.min.js', array( 'jquery' ),  '1.0', true );
	wp_enqueue_script( 'owl-carousel',  ALINO_JS . '/owl.carousel.min.js', array( 'jquery' ),  '1.0', true );
	wp_enqueue_script( 'jquery-easypiechart', ALINO_JS . '/jquery.easypiechart.min.js', array( 'jquery' ), '1.0', true );
	wp_enqueue_script( 'slick', ALINO_JS . '/slick.js', array( 'jquery' ), '1.0', true );
	wp_enqueue_script( 'swiper', ALINO_JS . '/swiper.min.js', array( 'jquery' ), '1.0', true );
	wp_enqueue_script( 'jquery-slicknav', ALINO_JS . '/jquery.slicknav.min.js', array( 'jquery' ), '1.0', true );
	wp_enqueue_script( 'jquery-flickity', ALINO_JS . '/flickity.min.js', array( 'jquery' ), '1.0', true );
	
	// Custom JS Scripts
	
	wp_enqueue_script( 'alino-scripts',  ALINO_JS . '/scripts.js', array( 'jquery' ),  '1.0', true );

	

	wp_localize_script( 'alino-scripts', 'alino_ajax', array(
   
	'ajax_url' => admin_url( 'admin-ajax.php' ),

	) );

	
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
	

}

add_action( 'wp_enqueue_scripts', 'alino_scripts' );


/*
* Include codester helper functions
* @since 1.0.0
*/

if ( file_exists( ALINO_INC.'/cs-framework-functions.php' ) ) {
	require_once  ALINO_INC.'/cs-framework-functions.php';
}

/**
 * Theme option panel & Metaboxes.
*/
 if ( file_exists( ALINO_THEME_OPTIONS.'/theme-options.php' ) ) {
	require_once  ALINO_THEME_OPTIONS.'/theme-options.php';
}

if ( file_exists( ALINO_THEME_OPTIONS.'/theme-metabox.php' ) ) {
	require_once  ALINO_THEME_OPTIONS.'/theme-metabox.php';
}

if ( file_exists( ALINO_THEME_OPTIONS.'/theme-nav-options.php' ) ) {
	require_once  ALINO_THEME_OPTIONS.'/theme-nav-options.php';
}

if ( file_exists( ALINO_THEME_OPTIONS.'/theme-customizer.php' ) ) {
	require_once  ALINO_THEME_OPTIONS.'/theme-customizer.php';
}


if ( file_exists( ALINO_THEME_OPTIONS.'/theme-inline-styles.php' ) ) {
	require_once  ALINO_THEME_OPTIONS.'/theme-inline-styles.php';
}


/**
 * Required plugin installer 
*/
require get_template_directory() . '/inc/required-plugins.php';


/**
 * Custom template tags & functions for this theme.
*/
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';

/**
 * Nav walker class for this theme.
*/
require get_template_directory() . '/inc/theme-nav-walker.php';

/**
 * Load WooCommerce compatibility file.
 */
if ( class_exists( 'woocommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}


/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
*/
function alino_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'alino_content_width', 640 );
}

add_action( 'after_setup_theme', 'alino_content_width', 0 );

/**
 * Nav menu fallback function
*/

function alino_fallback_menu() {
	get_template_part( 'template-parts/default', 'menu' );
}


/**
 * Post List Load More Function
*/

function alino_post_ajax_loading_cb()
{   
    $settings =  $_POST['ajax_json_data'];
    //$show_gradient = (($settings['show_gradient']== 'yes') ? 'gradient-post' : '');
	
   $arg = [
      'post_type'   =>  'post',
      'post_status' => 'publish',
      'order'       => $settings['order'],
      'posts_per_page' => $settings['posts_per_page'],
      'paged'             => $_POST['paged'],
      'tag__in'           => $settings['tags'],
      'suppress_filters' => false,
    
  ];

  if(count($settings['terms'])){
   $arg['tax_query'] = array(
      array(
                'taxonomy' => 'category',
                'terms'    => $settings['terms'],
                'field' => 'id',
                'include_children' => true,
                'operator' => 'IN'
        ),
    );
  }

  switch($settings['post_sortby']){

	  case 'title':
           $arg['orderby'] = 'title';
      break;
			
		
      case 'mostdiscussed':
          $arg['orderby'] = 'comment_count';
      break;
      default:
          $arg['orderby'] = 'date';
      break;
  }
   
  $allpostloding = new WP_Query($arg);
  $index = 0;

  while($allpostloding->have_posts()){ $allpostloding->the_post(); ?>
     
		<div class="grid-item post-grid-wrapper-two-inner post-list-inner">
			<div class="post-grid-content-two post-list-medium-content">
			
				<?php if($settings['show_author'] == 'yes'): ?>

				<div class="author-name">
					<?php printf('<div class="post_grid_author_img">%1$s<a href="%2$s">%3$s</a></div>',
					get_avatar( get_the_author_meta( 'ID' ), 21 ), 
					esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ), 
					get_the_author()
					); ?>
				</div>
				<?php endif; ?>	

				<h3 class="post-title">
					<a href="<?php the_permalink(); ?>"><?php echo esc_html( wp_trim_words(get_the_title(), $settings['post_title_crop'],'') ); ?></a>
				</h3>

				<?php if($settings['show_desc'] == 'yes'): ?> 
				<div class="post-excerpt-box">
					<p><?php echo esc_html( wp_trim_words(get_the_excerpt(), $settings['desc_limit'] ,'') );?></p>
				</div>
				<?php endif; ?>		


				<div class="post-meta-items">

				<?php if($settings['show_cat'] == 'yes'): ?>	
					<div class="category-box">
					<?php require ALINO_THEME_DIR . '/template-parts/cat-color.php'; ?>
					</div>
				<?php endif; ?>	


				<?php if($settings['show_date'] == 'yes'): ?>
					<div class="date-box">
					<?php echo esc_html(get_the_date( 'F j' )); ?>
					</div>
				<?php endif; ?>	
				
			
				<?php if($settings['show_read_time'] == 'yes'): ?>
					<div class="read-time-box">
					<?php echo alino_reading_time(); ?>
					</div>
				<?php endif; ?>	
				
				</div>

			</div>
			
			<div class="grid-thumbnail-two-wrap">
				<a href="<?php the_permalink(); ?>" class="post-grid-thumbnail-two">
					<img src="<?php echo esc_attr(esc_url(get_the_post_thumbnail_url(null, 'full'))); ?>" alt="<?php the_title_attribute(); ?>">
				</a>
			</div>
		</div>

      
        <?php
     $index ++;
  }
  wp_reset_postdata();
  wp_die();
  
}

add_action( 'wp_ajax_nopriv_alino_post_ajax_loading', 'alino_post_ajax_loading_cb' );
add_action( 'wp_ajax_alino_post_ajax_loading', 'alino_post_ajax_loading_cb' );

