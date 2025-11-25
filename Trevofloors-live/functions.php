<?php

function trevo_floors_enqueue_styles()
{
    wp_enqueue_style('trevo-floors-style', get_template_directory_uri() . '/style.css', array(), filemtime(get_template_directory() . '/style.css'));

    wp_enqueue_script('trevo-floors-js', get_stylesheet_directory_uri() . '/assets/js/main.js', array('jquery'), filemtime(get_stylesheet_directory() . "/assets/js/main.js" ));
     // Enqueue Swiper CSS
    wp_enqueue_style('custom-swiper-css', 'https://unpkg.com/swiper/swiper-bundle.min.css', array(), null);

    // Enqueue Swiper JS
    wp_enqueue_script('custom-swiper-js', 'https://unpkg.com/swiper/swiper-bundle.min.js', array(), null, true);
    //Enqueue slick slider
    wp_enqueue_style( 'slick-theme', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.css' );
    wp_enqueue_style( 'slick-min', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css' );

    wp_enqueue_script('slick', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js', array('jquery'), '', true);
    wp_enqueue_script('custom-widgets-js',get_stylesheet_directory_uri().'/custom-widget/js/script.js', array('jquery'), rand(5,1500));

    wp_localize_script('trevo-floors-js', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('custom_ajax_nonce') // Optional for security
    ));
}
add_action('wp_enqueue_scripts', 'trevo_floors_enqueue_styles');

function enqueue_font_awesome() {
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', array(), '6.5.0' );
}
add_action( 'wp_enqueue_scripts', 'enqueue_font_awesome' );


function trevofloors_enqueue_scripts() {
    wp_add_inline_script('jquery', '
        var trevofloorsL10n = {
            load_more_text: "' . esc_js(__('Carregar mais', 'trevofloors')) . '",
            loading_text: "' . esc_js(__('A carregar...', 'trevofloors')) . '"
        };
    ');
}
add_action('wp_enqueue_scripts', 'trevofloors_enqueue_scripts');

// Enable support for featured images, menus, etc.
function trevo_floors_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('elementor');
    add_theme_support('menus');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    // Enable full-width templates and Elementor compatibility
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_editor_style('style-editor.css');
    register_nav_menus(
        array(
            'primary' => __('Menu Principal', 'trevofloors'),
            'footer' => __('Menu de rodapé', 'trevofloors')
        )
    );
}
add_action('after_setup_theme', 'trevo_floors_theme_setup');

// include necessary files
require get_stylesheet_directory() . "/inc/shortcodes/archive-blog.php";
require get_stylesheet_directory() . "/inc/shortcodes/archive-product-shortcode.php";
require get_stylesheet_directory() . "/inc/shortcodes/home-blog-shortcode.php";
require get_stylesheet_directory() . "/inc/shortcodes/product-image-slider-shortcode.php";
require get_stylesheet_directory() . "/inc/shortcodes/archive-document-shortcode.php";
require get_stylesheet_directory() . "/inc/shortcodes/favourite-shortcode.php";
require get_stylesheet_directory() . "/custom-widget/custom-widgets.php";

require get_stylesheet_directory() . "/inc/custom-post-type/custom-post-type.php";

function currentYear( $atts ){
    return date('Y');
}
add_shortcode( 'year', 'currentYear' );

// search result ajax function
function custom_search_query($query) {
    if ($query->is_search && !is_admin()) {
        $query->set('post_type', array('post', 'page', 'products')); // Add custom post types if needed
    }
    return $query;
}
add_filter('pre_get_posts', 'custom_search_query');


function load_more_search_results() {
    $page = intval($_POST['page']);
    $search_query = sanitize_text_field($_POST['query']);

    $args = array(
        's' => $search_query,
        'posts_per_page' => 9,
        'paged' => $page + 1,
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            get_template_part('template-parts/content', 'search');
        endwhile;
    endif;

    wp_reset_postdata();

    wp_die();
}
add_action('wp_ajax_load_more_search', 'load_more_search_results');
add_action('wp_ajax_nopriv_load_more_search', 'load_more_search_results');