<?php
require_once(TEMPLATEPATH . '/inc/menus.php'); 
require_once(TEMPLATEPATH . '/inc/overrides.php'); 
require_once(TEMPLATEPATH . '/inc/styles_scripts.php');
require_once(TEMPLATEPATH . '/inc/blocks.php');
require_once(TEMPLATEPATH . '/inc/carbon-fields.php');
require_once(TEMPLATEPATH . '/inc/shortcodes.php');
require_once(TEMPLATEPATH . '/inc/comments.php');
require_once(TEMPLATEPATH . '/inc/login.php');


function remove_cssjs_ver( $src ) {
	if( strpos( $src, '?ver=' ) )
		$src = remove_query_arg( 'ver', $src );
	return $src;
}
add_filter( 'style_loader_src', 'remove_cssjs_ver', 10, 2 );
add_filter( 'script_loader_src', 'remove_cssjs_ver', 10, 2 );
add_filter( 'widget_text', 'shortcode_unautop');
add_filter( 'widget_text', 'do_shortcode');

add_action( 'init', 'reviews_init' );
function reviews_init() {
    $labels = array(
        'name' => 'Reviews',
        'singular_name' =>'Review',
        'add_new' => 'Add New', 'mythings',
        'add_new_item' => 'Add New Review',
        'edit_item' => 'Edit Review',
        'new_item' => 'New Review',
        'view_item' => 'View Review',
        'search_items' => 'Search Review',
        'not_found' => 'No Reviews found',
        'not_found_in_trash' => 'No Reviews found in Trash',
        'parent_item_colon' => ''
    );
    $args = array(
        'labels' => $labels,
        'public' => false,       
        'has_archive' => false,
        'publicly_queryable' => true,
        'show_ui' => true,
        'query_var' => true,
        'capability_type' => 'post',
        'hierarchical' => true,
        'rewrite' => array( 'slug' => 'review' ),
        'menu_position' => null,
        'show_in_rest' => true,
        'rest_base' => 'review',
        'supports' => array(
            'title',
            'editor',
            //'thumbnail'
        ),
    );
    register_post_type( 'review', $args );
    flush_rewrite_rules();
}

add_filter('wpseo_breadcrumb_links', 'replace_home_with_image');
function replace_home_with_image($links) {
    if (isset($links[0])) {
        $links[0]['text'] = '<img src="' . get_template_directory_uri() . '/assets/images/home-icon.webp" alt="Home">';
    }
    return $links;
}

function display_current_year() {
    return date('Y');
}
add_shortcode('current_year', 'display_current_year');

function normalize_phone($input) {
    // Remove all non-numeric characters
    $digits = preg_replace('/\D+/', '', $input);

    // Check for 10 digits, reformat as 206-552-8823
    if (strlen($digits) === 10) {
        return substr($digits, 0, 3) . '-' . substr($digits, 3, 3) . '-' . substr($digits, 6);
    }
    // Return as is if formatting is not possible
    return $input;
}

add_action('wp_ajax_nopriv_postsloadmore', 'postsloadmore');
add_action('wp_ajax_postsloadmore', 'postsloadmore');
function postsloadmore() {
    check_ajax_referer( 'nonce_name', 'nonce' );
    $pageCount = $_REQUEST['pageCount'];
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 6,
        'paged' => $pageCount
    );

    $query = new WP_Query($args);
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part('templates/template-parts/blog/blog', 'content');
        }
    } else {
        echo '';
    }
    wp_reset_postdata();
	die();
}
add_filter( 'carbon_fields_gravity_form_options', 'crb_my_gravity_form_options' );
function crb_my_gravity_form_options( $options ) {
    return $options;
}
/*
* [ctabox]
* [ctabox image="/wp-content/themes/privacy-law/assets/images/cmn-call-img.webp" alt="CTA Box Image" tel="206-552-8823" text="South Dakota trusts offer a unique legal advantage. Let us <br> help you access them, no matter where you live." link="/contact/" button="Get Started Today"]
*/
function cta_box($atts, $content = null) {
    extract(shortcode_atts(array(
		'image' => get_template_directory_uri().'/assets/images/cmn-call-img.webp',
        'alt' => 'CTA Box Image',
        'tel' => '206-552-8823',
		'text' => 'South Dakota trusts offer a unique legal advantage. Let us <br> help you access them, no matter where you live.',
		'link' => '/',
		'button' => 'Get Started Today',
	), $atts));
    $output = '';
   $output .= '<div class="inner-common-blk bg-secondary p-10 text-center my-10">';

        $output .= '<div class="inr-cmn-list flex md:flex-row flex-col items-center justify-center gap-5 lg:mb-8 mb-6">';
            $output .= '<div class="cmn-call-img"><img src="'.$image.'" alt="'.$alt.'" class="xl:max-w-[108px] max-w-[80px]"></div>';
            $output .= '<div class="inr-cmn-call-cont">';

            $output .= '<a href="tel:'.normalize_phone($tel).'" class="font-body 2xl:text-[75px] xl:text-[65px] lg:text-[55px] md:text-[45px] text-[32px] font-normal leading-[1.2] text-white m-0">'.$tel.'</a>';
            $output .= '</div></div><p>'.$text.'</p><div class="cmn-blk-btn"><a href="'.$link.'" class="inner-btn">'.$button.'</a></div></div>';
    return $output;
}
add_shortcode('ctabox', 'cta_box');
