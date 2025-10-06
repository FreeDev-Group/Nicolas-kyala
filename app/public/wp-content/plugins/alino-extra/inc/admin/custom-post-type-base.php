<?php

class Alino_Register_Custom_Post_Type
{
    public $post_type_name;
    public $post_type_args;
    public $post_type_labels;
    public $post_type_taxos;
    public $post_type_taxos_exits;
    public $post_type_meta_boxes;

    /* Class constructor */
    public function __construct($name, $plural,  $args = array(), $labels = array())
    {
        // Set some important variables self::beautify( $string )
        $this->post_type_name 		= self::uglify($name);
        $this->post_type_plural 	= self::uglify($plural);
        $this->post_type_args 		= $args;
        $this->post_type_labels 	= $labels;
        $this->post_type_taxos		= array();
        $this->post_type_taxos_exits= array();
        $this->post_type_meta_boxes = array();

        // Add action to register the post type, if the post type does not already exist
        if(! post_type_exists($this->post_type_name))
        {
            add_action('init',array(&$this,'register_post_type'));
            add_action('init',array(&$this,'push_taxonomy'));
        }
    }

    /* Method which registers the post type */
    public function register_post_type()
    {
        // Capitilize the words and make it plural
        $name 	= self::beautify($this->post_type_name);
        $plural = self::beautify($this->post_type_plural);

        // We set the default labels based on the post type name and plural. We overwrite them with the given labels.
        $labels = array_merge(
        //Default
            array(
                'name'                  => _x( $plural, 'Post Type General Name', 'alino' ),
                'singular_name'         => _x( $name, 'Post Type Singular Name', 'alino' ),
                'menu_name'             => __( $plural, 'alino' ),
                'name_admin_bar'        => __( $name, 'alino' ),
                'archives'              => __( 'Item Archives', 'alino' ),
                'parent_item_colon'     => __( 'Parent Item:', 'alino' ),
                'all_items'             => __( 'All Megamenus', 'alino' ),
                'add_new_item'          => __( 'Add New Mega Menu', 'alino' ),
                'add_new'               => __( 'Add New Mega Menu', 'alino' ),
                'new_item'              => __( 'New Mega Menu', 'alino' ),
                'edit_item'             => __( 'Edit Item', 'alino' ),
                'update_item'           => __( 'Update Item', 'alino' ),
                'view_item'             => __( 'View Item', 'alino' ),
                'search_items'          => __( 'Search Item', 'alino' ),
                'not_found'             => __( 'Not found', 'alino' ),
                'not_found_in_trash'    => __( 'Not found in Trash', 'alino' ),
                'featured_image'        => __( 'Featured Image', 'alino' ),
                'set_featured_image'    => __( 'Set featured image', 'alino' ),
                'remove_featured_image' => __( 'Remove featured image', 'alino' ),
                'use_featured_image'    => __( 'Use as featured image', 'alino' ),
                'insert_into_item'      => __( 'Insert into item', 'alino' ),
                'uploaded_to_this_item' => __( 'Uploaded to this item', 'alino' ),
                'items_list'            => __( 'Items list', 'alino' ),
                'items_list_navigation' => __( 'Items list navigation', 'alino' ),
                'filter_items_list'     => __( 'Filter items list', 'alino' ),
            ),
            // Given labels
            $this->post_type_labels
        );

        // Same principle as the labels. We set some defaults and overwrite them with the given arguments.
        $args = array_merge(
        // Default
            array(
                'label'                 => $plural,
                'labels'                => $labels,
                'supports'              => array( 'title', 'editor', 'excerpt', 'thumbnail'),
                'hierarchical'          => false,
                'public'                => true,
                'show_ui'               => true,
                'show_in_menu'          => true,
                'menu_position'         => 5,
                'menu_icon'   			=> 'dashicons-index-card',
                'show_in_admin_bar'     => true,
                'show_in_nav_menus'     => true,
                'can_export'            => true,
                'has_archive'           => true,
                'exclude_from_search'   => false,
                'publicly_queryable'    => true,
                'capability_type'       => 'page',
            ),
            // Given args
            $this->post_type_args
        );

        // Register the post type
        register_post_type($this->post_type_name,$args);
    }

    /* Method to attach the taxonomy to the post type */
    public function add_taxonomy( $name, $plural, $slug, $args = array(),$labels = array())
    {
        if(! empty($slug))
        {
            // We need to know the post type name, so the new taxonomy can be attached to it.
            $post_type_name = $this->post_type_name;

            // Taxonomy properties
            $taxonomy_name		= $slug;
            $taxonomy_labels	= $labels;
            $taxonomy_args		= $args;

            if(! taxonomy_exists($taxonomy_name))
            {
                /* Create taxonomy and attach to the post type */
                $name 	= self::beautify($name);
                $plural = self::beautify($plural);

                // Default labels, overwrite them with the given labels.
                $labels = array_merge(
                //Default
                    array(
                        'name'                       => _x( $plural, 'Taxonomy General Name', 'alino' ),
                        'singular_name'              => _x( $name, 'Taxonomy Singular Name', 'alino' ),
                        'menu_name'                  => __( $plural, 'alino' ),
                        'all_items'                  => __( 'All ' . $name, 'alino' ),
                        'parent_item'                => __( 'Parent Item', 'alino' ),
                        'parent_item_colon'          => __( 'Parent Item:', 'alino' ),
                        'new_item_name'              => __( 'New '. $name .' Name', 'alino' ),
                        'add_new_item'               => __( 'Add New ' . $name, 'alino' ),
                        'edit_item'                  => __( 'Edit ' . $name, 'alino' ),
                        'update_item'                => __( 'Update ' . $name, 'alino' ),
                        'view_item'                  => __( 'View ' . $name, 'alino' ),
                        'separate_items_with_commas' => __( 'Separate items with commas', 'alino' ),
                        'add_or_remove_items'        => __( 'Add or remove items', 'alino' ),
                        'choose_from_most_used'      => __( 'Choose from the most used', 'alino' ),
                        'popular_items'              => __( 'Popular ' . $name, 'alino' ),
                        'search_items'               => __( 'Search ' . $name, 'alino' ),
                        'not_found'                  => __( 'Not Found', 'alino' ),
                        'no_terms'                   => __( 'No ' . $name, 'alino' ),
                        'items_list'                 => __( $name .' list', 'alino' ),
                        'items_list_navigation'      => __( $name .' list navigation', 'alino' ),

                    ),
                    $taxonomy_labels
                );

                // Default arguments, overwritten with the given arguments
                $args = array_merge(
                // Default
                    array(
                        'label'				=> $plural,
                        'labels'			=> $labels,
                        'public'			=> true,
                        'show_ui'			=> true,
                        'show_in_nav_menus'	=> true,
                        '_builtin'			=> false,
                        'hierarchical'      => true,
                        'show_admin_column' => true,
                        'show_tagcloud'     => true
                    ),
                    // Given
                    $taxonomy_args
                );

                $temp = array(
                    'name' 			=> $taxonomy_name,
                    'object_type'	=> $post_type_name,
                    'args' 			=> $args
                );
                array_push($this->post_type_taxos,$temp);

            }else{
                $temp = array(
                    'name' 			=> $taxonomy_name,
                    'object_type'	=> $post_type_name
                );
                array_push($this->post_type_taxos_exits,$temp);
            }
        }
    }

    /* only for under php 5.3 */
    public function push_taxonomy()
    {
        if(NULL != $this->post_type_taxos)
        {
            foreach($this->post_type_taxos as $taxo)
            {
                register_taxonomy($taxo['name'],$taxo['object_type'],$taxo['args']);
            }
        }

        if(NULL != $this->post_type_taxos_exits)
        {
            foreach($this->post_type_taxos_exits as $taxo)
            {
                register_taxonomy_for_object_type($taxo['name'],$taxo['object_type']);
            }
        }
    }

    public static function beautify($string)
    {
        return ucwords(str_replace('-',' ',$string));
    }
    public static function uglify($string)
    {
        return strtolower(str_replace(' ','-',$string));
    }
}

