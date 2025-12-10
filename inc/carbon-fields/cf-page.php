<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

// Default Page Custom Fields (page.php)

add_action( 'carbon_fields_register_fields', 'crb_attach_post_options' );
function crb_attach_post_options() {
    // For Recent Posts
    $all_categories = array('all' => 'All Categories');
    $categories = get_categories('orderby=name&hide_empty=0');
    foreach ($categories as $category):
        $catids = $category->term_id;
        $catname = $category->name;
        $all_categories[$catids] = $catname;
    endforeach;
   Container::make( 'post_meta', __( 'Home Page Sections', 'crbh' ) )
        ->where( 'post_type', '=', 'page' )
        ->where( 'post_id', '=', get_option( 'page_on_front' ))
        ->add_fields( array(
            Field::make( 'complex', 'crbh_sections', 'Sections' )
                ->set_collapsed( true )
                ->add_fields('home-banner', 'Home Banner Section', array(
                    Field::make('image', 'bg_image', 'Background Image')->set_value_type( 'url' ),
                    Field::make('text', 'bnrheading', 'Banner Heading'),
                    Field::make('rich_text', 'bnr_cnt', 'Banner Cotent'),
                    Field::make( 'text', 'bnr_button_text', 'Banner Button Text' ),
                    Field::make( 'text', 'bnr_button_url', 'Banner Button URL' ),
                    Field::make('image', 'bnr_attrny_image', 'Banner Attorney Image')->set_value_type( 'url' ),
                    Field::make('image', 'bnr_attrny_mobile_image', 'Mobile Banner Attorney Image')->set_value_type( 'url' ),
                ))
                ->add_fields('home-feeling-alone', 'Home Feeling Alone Section', array(
                    Field::make('text', 'heading', 'Heading'),
                    Field::make('rich_text', 'left_heading_content', 'Left Heading Cotent'),
                    Field::make('image', 'feeling_alone_right_bg_iamge', 'Right Block Background Image')->set_value_type( 'url' ),
                    Field::make( 'text', 'right_block_heading', 'Right Block Heading' ),
                    Field::make( 'text', 'button_text', 'Button Text' ),
                    Field::make( 'text', 'button_url', 'Button URL' ),
                ))
                ->add_fields('home-about', 'Home About Section', array(
                    Field::make('image', 'about_bg_iamge', 'About Background Image')->set_value_type( 'url' ),
                    Field::make('text', 'heading', 'About Heading'),
                    Field::make('rich_text', 'about_content', 'About Cotent'),
                ))
                ->add_fields('home-moving-strategy', 'Home Moving Strategy Section', array(
                    Field::make('text', 'heading', 'Heading'),
                    Field::make('rich_text', 'content', 'Content'),
                    Field::make('text', 'sub_heading', 'Sub Heading'),
                    Field::make( 'complex', 'crb_steps', 'Steps' )
                        ->set_collapsed( true )
                        ->add_fields('step', 'Steps', array(
                            Field::make( 'text', 'title', 'Step Title' ),
                            Field::make( 'textarea', 'description', 'Step Description' ),
                        )),
                ))
                ->add_fields('home-services', 'Home Services Section', array(
                    Field::make('text', 'heading', 'Heading'),
                    Field::make('textarea', 'content', 'Content'),
                    Field::make( 'complex', 'crb_items', 'Services Items' )
                        ->set_collapsed( true )
                        ->add_fields('item', 'Service Item', array(
                            Field::make( 'image', 'image', 'Service Item Image' )->set_value_type( 'url' ),
                            Field::make( 'image', 'hover_image', 'Service Item Hover Image' )->set_value_type( 'url' ),
                            Field::make( 'text', 'title', 'Service Title' ),
                            Field::make( 'textarea', 'description', 'Service Description' ),
                            Field::make( 'text', 'service_item_url', 'Service Item Url' ),
                        )),
                ))
                ->add_fields('home-attorney', 'Home Attorney Section', array(
                    Field::make('image', 'attorney_bg_iamge', 'Attorney Background Image')->set_value_type( 'url' ),
                    Field::make('image', 'attorney_iamge', 'Attorney Image')->set_value_type( 'url' ),
                    Field::make('text', 'heading', 'About Heading'),
                    Field::make('text', 'attorney_title', 'Attorney Title'),
                    Field::make('rich_text', 'attorney_content', 'Attorney Cotent'),
                    Field::make( 'text', 'button_text', 'Button Text' ),
                    Field::make( 'text', 'button_url', 'Button URL' )
                ))
                ->add_fields('home-testimonials', 'Home Testimonials Section', array(
                    Field::make( 'image', 'bg_image', 'Background Image' )->set_value_type( 'url' ),
                    Field::make('text', 'heading', 'Heading'),
                    Field::make( 'text', 'button_text', 'Button Text' ),
                    Field::make( 'text', 'button_url', 'Button URL' )
                ))
                ->add_fields('home-your-future', 'Home Your Future Section', array(
                    Field::make('text', 'heading', 'Heading'),
                    Field::make('rich_text', 'content', 'Content'),
                    Field::make( 'text', 'button_text', 'Button Text' ),
                    Field::make( 'text', 'button_url', 'Button URL' )
                ))
         ));

}