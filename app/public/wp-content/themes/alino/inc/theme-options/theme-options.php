<?php
/*
 * Theme Options
 * @package Alino
 * @since 1.0.0
 * */

if ( !defined('ABSPATH') ){
    exit(); // exit if access directly
}

if( class_exists( 'CSF' ) ) {

  //
  // Set a unique slug-like ID
  $prefix = 'alino';

  //
  // Create options
  CSF::createOptions( $prefix.'_theme_options', array(
    'menu_title' => esc_html__('Theme Option','alino'),
    'menu_slug'  => 'alino-theme-option',
    'menu_type' => 'menu',
    'enqueue_webfont'         => true,
    'show_footer' => false,
    'framework_title'      => esc_html__('Alino Theme Options','alino'),
  ) );

  //
  // Create a section
  CSF::createSection( $prefix.'_theme_options', array(
    'title'  => esc_html__('General','alino'),
    'icon'  => 'fa fa-wrench',
    'fields' => array(

		array(
			'type' => 'subheading',
			'content' => '<h3>' . esc_html__('Site Logo', 'alino') . '</h3>',
		) ,
			
		array(
			'id' => 'theme_logo',
			'title' => esc_html__('Main Logo','alino'),
			'type' => 'media',
			'library' => 'image',
			'desc' => esc_html__('Upload Your Static Logo Image on Header Static', 'alino')
		), 
		
		
		array(
			'id' => 'logo_width',
			'type' => 'slider',
			'title' => esc_html__('Set Logo Width','alino'),
			'min' => 0,
			'max' => 300,
			'step' => 1,
			'unit' => 'px',
			'default' => 102,
			'desc' => esc_html__('Set Logo Width in px. Default Width 184px.', 'alino') ,
		) ,
		
	  
      array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Preloader','alino').'</h3>'
      ),
	  
	  
      array(
        'id' => 'preloader_enable',
        'title' => esc_html__('Enable Preloader','alino'),
        'type' => 'switcher',
        'desc' => esc_html__('Enable or Disable Preloader', 'alino') ,
        'default' => true,
      ),
	  
      array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Back Top Options','alino').'</h3>'
      ),
	  
	  
      array(
        'id' => 'back_top_enable',
        'title' => esc_html__('Scroll Top Button','alino'),
        'type' => 'switcher',
        'desc' => esc_html__('Enable or Disable scroll button', 'alino') ,
        'default' => true,
      ),
	  
	array(
		'type' => 'subheading',
		'content' =>'<h3>'.esc_html__('Theme Layout Options','alino').'</h3>'
	),


	array(
	  'id'          => 'theme_border_type',
	  'type'        => 'select',
	  'title'       => 'Select Theme Border Style Type for Blocks',
	  'options'     => array(
		'rounded'  => 'Rounded Design',
		'solid'  => 'Flat Design',
	  ),
	  'default'     => 'rounded'
	),
		

    )
  ) );

  /*-------------------------------------------------------
     ** Entire Site Header  Options
   --------------------------------------------------------*/
  
    CSF::createSection( $prefix.'_theme_options', array(
    'title'  => esc_html__('Header','alino'),
    'id' => 'header_options',
    'icon' => 'fa fa-header',
    'fields' => array(
      array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Header Layout','alino').'</h3>'
      ),
        //
        // nav select
       array(
            'id' => 'nav_menu',
            'type' => 'image_select',
            'title' => esc_html__('Select Header Navigation Style','alino'),
            'options' => array(
                'nav-style-one' => ALINO_IMG . '/admin/header-style/style1.png',
                'nav-style-two' => ALINO_IMG . '/admin/header-style/style2.png',
				'nav-style-three' => ALINO_IMG . '/admin/header-style/style2.png',
            ),
			
            'default' => 'nav-style-three'
        ),
	
	
     array(
            'id' => 'theme_header_sticky',
            'title' => esc_html__('Sticky Header', 'alino') ,
            'type' => 'switcher',
            'desc' => esc_html__('Enable Sticky Header', 'alino') ,
            'default' => true,
    ) ,

 
	array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Header Top Bar','alino').'</h3>'
      ),


   array(
        'id' => 'header_bg_enable',
        'title' => esc_html__('Enable Header Top Background','alino'),
        'type' => 'switcher',
        'desc' => esc_html__('Enable or Disable Top bar background', 'alino') ,
        'default' => false,
    ),


    array(
        'id' => 'topbar_bg_img',
        'title' => esc_html__('Set Top bar Background Image', 'alino'),
        'type' => 'background',
        'desc' => esc_html__('Set Hedaer top bar background image.', 'alino') ,
        'default' => array(
            'background-size' => 'cover',
            'background-position' => 'center center',
            'background-repeat' => 'no-repeat',
        ),
        'background_color' => false,
        'dependency' => array('header_bg_enable', '==', 'true')
    ),
    
    array(
        'id' => 'topbar_bg_color',
        'title' => esc_html__('Set Background Color', 'alino'),
        'type' => 'color',
        'default' => 'rgba(255,53,36,1)',
        'desc' => esc_html__('Set color for Top bar background.', 'alino') ,
        'dependency' => array('header_bg_enable', '==', 'true')
    ),


	  
	array(
        'id' => 'header_top_promo',
        'title' => esc_html__('Show Header Top Promotion Text','alino'),
        'type' => 'switcher',
        'default' => true,
		'desc' => esc_html__('Enable Header Promotion', 'alino') ,
    ),

	array(
		'id'         => 'promo_title',
		'type'       => 'text',
		'title'      => esc_html__('Promo Highlighted Title','alino'),
		'default'    => esc_html__('New','alino'),
		'desc'       => esc_html__('Type Title','alino'),
		'dependency' => array( 'header_top_promo', '==', 'true' ),
	),
	
	array(
		'id'         => 'promo_text',
		'type'       => 'text',
		'title'      => esc_html__('Promo Text','alino'),
		'default'    => esc_html__('Incredible offer for our exclusive subscribers!','alino'),
		'desc'       => esc_html__('Type Promotion offer text','alino'),
		'dependency' => array( 'header_top_promo', '==', 'true' ),
	),
	
	array(
		'id'         => 'promo_text_btn',
		'type'       => 'text',
		'title'      => esc_html__('Promo Button Text','alino'),
		'default'    => esc_html__('Read More','alino'),
		'desc'       => esc_html__('Type Promotion Button text','alino'),
		'dependency' => array( 'header_top_promo', '==', 'true' ),
	),
	
	array(
		'id'         => 'promo_btn_link',
		'type'       => 'text',
		'title'      => esc_html__('Promo Button Link','alino'),
		'default'    => esc_html__('#','alino'),
		'desc'       => esc_html__('Type Promotion Button Link','alino'),
		'dependency' => array( 'header_top_promo', '==', 'true' ),
	),
	  
	  
	array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Header Top Bar','alino').'</h3>'
      ),
	  
      array(
        'id' => 'header_top_enable',
        'title' => esc_html__('Show Header Top','alino'),
        'type' => 'switcher',
        'default' => true,
		'desc' => esc_html__('Enable Header Top', 'alino') ,
      ),

		
		array(
			'id' => 'header_top_weather',
			'title' => esc_html__('Show weather box', 'alino') ,
			'type' => 'switcher',
			'desc' => esc_html__('Enable Header weather box', 'alino') ,
			'dependency' => array(
				'header_top_enable',
				'==',
				'true'
			) ,
			'default' => true,
		) ,
		
		array(
		'id'         => 'waether_text',
		'type'       => 'text',
		'title'      => esc_html__('Header Weather Text','alino'),
		'default'    => esc_html__('38°C','alino'),
		'desc'       => esc_html__('Type Header Weather Text','alino'),
		'dependency' => array( 'header_top_enable', '==', 'true' ),
	),
		
		
		array(
			'id' => 'header_top_calender',
			'title' => esc_html__('Show Current Date', 'alino') ,
			'type' => 'switcher',
			'desc' => esc_html__('Enable Header Current Date', 'alino') ,
			'dependency' => array(
				'header_top_enable',
				'==',
				'true'
			) ,
			'default' => true,
		) ,
		
		array(
			'id' => 'top_text_btn_enable',
			'title' => esc_html__('Show Header Top Button', 'alino') ,
			'type' => 'switcher',
			'desc' => esc_html__('Enable Header Top Button', 'alino') ,
			'dependency' => array(
				'header_top_enable',
				'==',
				'true'
			) ,
			'default' => true,
		) ,
		
	
		array(
			'id'         => 'top_text_btn',
			'type'       => 'text',
			'title'      => esc_html__('Top Button Text', 'alino') ,
			'default'    => esc_html__('Buy Theme', 'alino') ,
			'desc'       => esc_html__('Type text', 'alino') ,
			'dependency' => array( 'header_top_enable', '==', 'true' ),
		),
			
		array(
		'id'         => 'top_text_btn_link',
		'type'       => 'text',
		'title'      => esc_html__('Top Button Link', 'alino') ,
		'default'    => esc_html__('#', 'alino') ,
		'desc'       => esc_html__('Type Button Link', 'alino') ,
		'dependency' => array( 'header_top_enable', '==', 'true' ),
	),
	
	
	array(
		'id' => 'top_bar_nav',
		'title' => esc_html__('Top Bar Menu','alino'),
		'type' => 'switcher',
		'desc' => esc_html__('You can set menu on Top bar in Header Style 4','alino'),
		'default' => false,
	),

	  
	       	
		
	array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Search Bar & Login Option','alino').'</h3>'
      ),
	  
      array(
        'id' => 'search_bar_enable',
        'title' => esc_html__('Search Bar Display In Header','alino'),
        'type' => 'switcher',
		'desc' => esc_html__('Enable or Disable Search Bar', 'alino') ,
        'default' => true,
      ),
	  
	  array(
        'id' => 'login_btn_enable',
        'title' => esc_html__('Show Login Button','alino'),
        'type' => 'switcher',
		'desc' => esc_html__('Enable or Disable Login Button', 'alino') ,
        'default' => true,
      ), 
	  
	  array(
        'id' => 'register_btn_enable',
        'title' => esc_html__('Show Register Button','alino'),
        'type' => 'switcher',
		'desc' => esc_html__('Enable or Disable Register Button', 'alino') ,
        'default' => true,
      ),
	  
	  
		
	array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Social Options','alino').'</h3>'
     ),	
	
      array(
        'id' => 'header_social_enable',
        'title' => esc_html__('Do You want to Show Header Social Icons','alino'),
        'type' => 'switcher',
		'desc' => esc_html__('Enable or Disable Social Bar', 'alino') ,
        'default' => false,
      ),
	  
		
	array(
        'id'     => 'social-icon',
        'type'   => 'repeater',
        'title'  => esc_html__('Repeater','alino'),
        'dependency' => array('header_social_enable','==','true'),
        'fields' => array(
          array(
            'id'    => 'icon',
            'type'  => 'icon',
            'title' => esc_html__('Pick Up Your Social Icon','alino'),
          ),
          array(
            'id'    => 'link',
            'type'  => 'text',
            'title' => esc_html__('Inter Social Url','alino'),
          ),

        ),
      ),	
		
		

    )
  ));
  
   
    /*-------------------------------------
     ** Typography Options
     -------------------------------------*/
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Typography', 'alino') ,
		'id' => 'typography_options',
		'icon' => 'fa fa-font',
        'fields' => array(

            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Body', 'alino') . '</h3>'
            ) ,

            array(
                'id' => 'body-typography',
                'type' => 'typography',
                'output' => 'body',
                'default' => array(
					'color' => '#555555',
                    'font-family' => 'Red Hat Display',
                    'font-weight' => '500',
                    'font-size' => '17',
                    'line-height' => '26',
					'letter-spacing' => false,
                    'subset' => 'latin-ext',
                    'type' => 'google',
                    'unit' => 'px',
                ) ,

            ) ,

            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Heading h1', 'alino') . '</h3>'
            ) ,

            array(
                'id' => 'heading-one-typo',
                'type' => 'typography',

                'output' => 'h1',
                'default' => array(
                    'color' => '#272727',
                    'font-family' => 'Red Hat Display',
                    'font-weight' => '700',
					'font-size' => '42',
                    'line-height' => '50',
                    'subset' => 'latin-ext',
                    'text-align' => 'left',
                    'type' => 'google',
                    'unit' => 'px',
                    'letter-spacing' => false,
                ) ,
                'extra-styles' => array(
                    '300',
                    '400',
                    '500',
                    '600',
                    '800',
                    '900'
                ) ,
            ) ,

            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Heading h2', 'alino') . '</h3>'
            ) ,

            array(
                'id' => 'heading-two-typo',
                'type' => 'typography',

                'output' => 'h2',
                'default' => array(
                    'color' => '#272727',
                    'font-family' => 'Red Hat Display',
                    'font-weight' => '700',
					'font-size' => '28',
                    'line-height' => '36',
                    'subset' => 'latin-ext',
                    'text-align' => 'left',
                    'type' => 'google',
                    'unit' => 'px',
                    'letter-spacing' => false,
                ) ,
                'extra-styles' => array(
                    '300',
                    '400',
                    '500',
                    '600',
                    '800',
                    '900'
                ) ,
            ) ,

            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Heading h3', 'alino') . '</h3>'
            ) ,

            array(
                'id' => 'heading-three-typo',
                'type' => 'typography',

                'output' => 'h3',
                'default' => array(
                    'color' => '#272727',
                    'font-family' => 'Red Hat Display',
                    'font-weight' => '700',
					'font-size' => '24',
                    'line-height' => '28',
                    'subset' => 'latin-ext',
                    'text-align' => 'left',
                    'type' => 'google',
                    'unit' => 'px',
                    'letter-spacing' => false,
                ) ,
                'extra-styles' => array(
                    '300',
                    '400',
                    '500',
                    '600',
                    '800',
                    '900'
                ) ,
            ) ,

            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Heading h4', 'alino') . '</h3>'
            ) ,

            array(
                'id' => 'heading-four-typo',
                'type' => 'typography',

                'output' => 'h4',
                'default' => array(
                    'color' => '#272727',
                    'font-family' => 'Red Hat Display',
                    'font-weight' => '700',
					'font-size' => '18',
                    'line-height' => '28',
                    'subset' => 'latin-ext',
                    'text-align' => 'left',
                    'type' => 'google',
                    'unit' => 'px',
                    'letter-spacing' => false,
                ) ,
                'extra-styles' => array(
                    '300',
                    '400',
                    '500',
                    '600',
                    '800',
                    '900'
                ) ,
            ) ,

            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Heading h5', 'alino') . '</h3>'
            ) ,

            array(
                'id' => 'heading-five-typo',
                'type' => 'typography',

                'output' => 'h5',
                'default' => array(
                    'color' => '#272727',
                    'font-family' => 'Red Hat Display',
                    'font-weight' => '700',
					'font-size' => '14',
                    'line-height' => '24',
                    'subset' => 'latin-ext',
                    'text-align' => 'left',
                    'type' => 'google',
                    'unit' => 'px',
                    'letter-spacing' => false,
                ) ,
                'extra-styles' => array(
                    '300',
                    '400',
                    '500',
                    '600',
                    '800',
                    '900'
                ) ,
            ) ,

            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Heading h6', 'alino') . '</h3>'
            ) ,

            array(
                'id' => 'heading-six-typo',
                'type' => 'typography',
                'output' => 'h6',
                'default' => array(
                    'color' => '#272727',
                    'font-family' => 'Red Hat Display',
                    'font-weight' => '700',
					'font-size' => '14',
                    'line-height' => '28',
                    'subset' => 'latin-ext',
                    'text-align' => 'left',
                    'type' => 'google',
                    'unit' => 'px',
                    'letter-spacing' => false,
                ) ,
                'extra-styles' => array(
                    '300',
                    '400',
                    '500',
                    '600',
                    '800',
                    '900'
                ) ,
            ) ,

        )
    ));
  
  
  
  

  /*-------------------------------------------------------
     ** Pages and Template
   --------------------------------------------------------*/

   // blog optoins
    CSF::createSection( $prefix.'_theme_options', array(
    'title'  => esc_html__('Blog','alino'),
    'id' => 'blog_page',
    'icon' => 'fa fa-bookmark',
    'fields' => array(
      array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Blog Options','alino').'</h3>'
      ),
	  
	  	array(
			'id'         => 'blog_title',
			'type'       => 'text',
			'title'      => esc_html__('Blog Page Title','alino'),
			'default'    => esc_html__('Blog Page','alino'),
			'desc'       => esc_html__('Type Blog Page Title','alino'),
		),
		
		array(
			'id' => 'page-spacing-blog',
			'type' => 'spacing',
			'title' => esc_html__('Blog Page Spacing','alino'),
			'output' => '.main-container.blog-spacing',
			'output_mode' => 'padding', // or margin, relative
			'default' => array(
				'top' => '80',
				'right' => '0',
				'bottom' => '80',
				'left' => '0',
				'unit' => 'px',
			) ,
		) ,
		
		array(
			'id' => 'blog_breadcrumb_enable',
			'title' => esc_html__('Breadcrumb', 'alino') ,
			'type' => 'switcher',
			'desc' => esc_html__('Enable Breadcrumb', 'alino') ,
			'default' => true,
		) ,
			
		

	 
    )
  ));
  
  
    // category 
	
  CSF::createSection( $prefix.'_theme_options', array(
    'title'  => esc_html__('Category','alino'),
    'id' => 'cat_page',
    'icon' => 'fa fa-list-ul',
    'fields' => array(
      array(
        'type' => 'subheading',
        'content' => '<h3>' . esc_html__('Theme Category Options. You can Customize Each Catgeory by Editing Individually.', 'alino') . '</h3>'
      ),
       array(
			'id' => 'alino_cat_layout',
            'type' => 'image_select',
            'title' => esc_html__('Select Category Layout','alino'),
            'options' => array(
                'catt-one' => ALINO_IMG . '/admin/page/style1.png',
                'catt-two' => ALINO_IMG . '/admin/page/style2.png',
            ),
            'default' => 'catt-one'
        ),
		
		array(
			'id' => 'page-spacing-category',
			'type' => 'spacing',
			'title' => esc_html__('Category Page Spacing','alino'),
			'output' => '.main-container.cat-page-spacing',
			'output_mode' => 'padding', // or margin, relative
			'default' => array(
				'top' => '80',
				'right' => '0',
				'bottom' => '80',
				'left' => '0',
				'unit' => 'px',
			) ,
		) ,


    )
  ));
  
  

  // blog single optoins
    CSF::createSection( $prefix.'_theme_options', array(
    'title'  => esc_html__('Single','alino'),
    'id' => 'single_page',
    'icon' => 'fa fa-pencil-square-o',
    'fields' => array(
      array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Blog Single Page Option','alino').'</h3>'
      ),
	  
       array(
            'id' => 'alino_single_blog_layout',
            'type' => 'image_select',
            'title' => esc_html__('Select Single Blog Style','alino'),
            'options' => array(
                'single-one' => ALINO_IMG . '/admin/page/blog-1.png',
                'single-two' => ALINO_IMG . '/admin/page/blog-2.png',
            ),
            'default' => 'single-one'
        ),
		
		array(
			'id' => 'page-spacing-single',
			'type' => 'spacing',
			'title' => esc_html__('Single Blog Spacing','alino'),
			'output' => '.single-one-bwrap',
			'output_mode' => 'padding', // or margin, relative
			'default' => array(
				'top' => '40',
				'right' => '0',
				'bottom' => '80',
				'left' => '0',
				'unit' => 'px',
			) ,
		) ,
		
		array(
			'id'         => 'blog_prev_title',
			'type'       => 'text',
			'title'      => esc_html__('Previous Post Text','alino'),
			'default'    => esc_html__('Previous Post','alino'),
			'desc'       => esc_html__('Type Previous Post Link Title','alino'),
		),
		
		array(
			'id'         => 'blog_next_title',
			'type'       => 'text',
			'title'      => esc_html__('Next Post Text','alino'),
			'default'    => esc_html__('Next Post','alino'),
			'desc'       => esc_html__('Type Next Post Link Title','alino'),
		),
			
		array(
			'id' => 'blog_single_cat',
			'title' => esc_html__('Show Catgeory','alino'),
			'type' => 'switcher',
			'desc' => esc_html__('Show Category Name','alino'),
			'default' => true,
		),
		
		array(
			'id' => 'blog_single_author',
			'title' => esc_html__('Show Author','alino'),
			'type' => 'switcher',
			'desc' => esc_html__('Single Post Author','alino'),
			'default' => true,
		),

		array(
			'id' => 'blog_nav',
			'title' => esc_html__('Show Navigation','alino'),
			'type' => 'switcher',
			'desc' => esc_html__('Post Navigation','alino'),
			'default' => true,
		),
		
		array(
			'id' => 'blog_tags',
			'title' => esc_html__('Show Tags','alino'),
			'type' => 'switcher',
			'desc' => esc_html__('Show Post Tags','alino'),
			'default' => true,
		),
		
		array(
			'id' => 'blog_related',
			'title' => esc_html__('Show Related Posts','alino'),
			'type' => 'switcher',
			'desc' => esc_html__('Related Posts','alino'),
			'default' => true,
		),
		
		array(
			'id' => 'blog_views',
			'title' => esc_html__('Show Post Views','alino'),
			'type' => 'switcher',
			'desc' => esc_html__('Post views','alino'),
			'default' => false,
		),


    )
  ));


  /*-------------------------------------------------------
       ** Woocommerce  Options
  --------------------------------------------------------*/
    
  CSF::createSection( $prefix.'_theme_options', array(
    'title'  => esc_html__('Shop','alino'),
    'id' => 'cat_page',
    'icon' => 'fa fa-pencil-square-o',
    'fields' => array(
      array(
        'type' => 'subheading',
        'content' => '<h3>' . esc_html__('Shop Layout', 'alino') . '</h3>'
      ),
      
      
        array(
            'id' => 'shop_layout',
            'type' => 'image_select',
            'title' => esc_html__('Shop Layout','alino'),
            'options' => array(
             
                'right-sidebar' => ALINO_IMG . '/admin/header-style/right-sidebar.png',
                'left-sidebar' => ALINO_IMG . '/admin/header-style/left-sidebar.png',
                'no-sidebar' => ALINO_IMG . '/admin/header-style/default.png',
            ),
            
            'default' => 'right-sidebar'
        ),
        
        
        array(
            'id' => 'single_shop_layout',
            'type' => 'image_select',
            'title' => esc_html__('Single Product Layout','alino'),
            'options' => array(
             
                'right-sidebar' => ALINO_IMG . '/admin/header-style/right-sidebar.png',
                'left-sidebar' => ALINO_IMG . '/admin/header-style/left-sidebar.png',
                'no-sidebar' => ALINO_IMG . '/admin/header-style/default.png',
            ),
            
            'default' => 'right-sidebar'
        ),

        array(
            'id'         => 'product_page_title',
            'type'       => 'text',
            'title'      => esc_html__('Poduct Page Title Text','alino'),
            'default'    => esc_html__('Product Details','alino'),
            'desc'       => esc_html__('Give Product Page Title Text','alino'),
        ),


        array(
            'id' => 'related_product_show',
            'title' => esc_html__('Show or Hide Related Products', 'alino') ,
            'type' => 'switcher',
            'desc' => esc_html__('Related Product Show or Hide', 'alino') ,
            'default' => true,
        ) ,




    )
  )); 



  /*-------------------------------------------------------
       ** Footer  Options
  --------------------------------------------------------*/
  CSF::createSection( $prefix.'_theme_options', array(
    'title'  => esc_html__('Footer','alino'),
    'id' => 'footer_options',
    'icon' => 'fa fa-copyright',
    'fields' => array(
      array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Footer Options','alino').'</h3>'
      ),
	  
	array(
        'id' => 'footer_nav',
        'title' => esc_html__('Footer Right Menu','alino'),
        'type' => 'switcher',
		'desc' => esc_html__('You can set Yes or No to show Footer menu','alino'),
        'default' => false,
      ),
	  
	  
      array(
        'type' => 'subheading',
        'content' =>'<h3>'.esc_html__('Footer Copyright Area Options','alino').'</h3>'
      ),

      array(
        'id' => 'copyright_text',
        'title' => esc_html__('Copyright Area Text','alino'),
        'type' => 'textarea',
        'desc' => esc_html__('Footer Copyright Text','alino'),
      ),


	  
    )
  ));


  // Backup section
  CSF::createSection( $prefix.'_theme_options', array(
    'title'  => esc_html__('Backup','alino'),
    'id'    => 'backup_options',
    'icon'  => 'fa fa-window-restore',
    'fields' => array(
        array(
            'type' => 'backup',
        ),   
    )
  ) );
  

}