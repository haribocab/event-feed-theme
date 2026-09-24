<?php
/*** Remove Default Post Type ***/
add_action( 'wp_dashboard_setup', 'remove_draft_widget', 999 );
function remove_draft_widget(){
    remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
}
add_action( 'admin_bar_menu', 'remove_default_post_type_menu_bar', 999 );
function remove_default_post_type_menu_bar( $wp_admin_bar ) {
    $wp_admin_bar->remove_node( 'new-post' );
}
add_action( 'admin_menu', 'remove_default_post_type' );
function remove_default_post_type() {
    remove_menu_page( 'edit.php' );
}
/*** /Remove Default Post Type ***/
/*** Remove Comment ***/
add_action('admin_init', function () {
    global $pagenow;
    if ($pagenow === 'edit-comments.php') {
        wp_safe_redirect(admin_url());
        exit;
    }
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);
add_filter('comments_array', '__return_empty_array', 10, 2);
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});
/*** /Remove Comment ***/


add_action( 'after_setup_theme', 'umm_setup' );
function umm_setup() {
    load_theme_textdomain( 'umm', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', array( 'search-form', 'navigation-widgets' ) );
    add_theme_support( 'woocommerce' );
    global $content_width;
    if ( !isset( $content_width ) ) { $content_width = 1920; }
    register_nav_menus( array(
        'main-menu' => esc_html__( 'Main Menu', 'umm' ),
        'footer-menu' => esc_html__( 'Footer Menu', 'umm' ),
        'switch-menu' => esc_html__( 'Switch Menu', 'umm' ),
        'event-menu' => esc_html__( 'Event Category Menu', 'umm' ),
        'news-menu' => esc_html__( 'News Category Menu', 'umm' ),
    ) );
}

add_action( 'wp_enqueue_scripts', 'umm_enqueue' );
function umm_enqueue() {
    wp_enqueue_style( 'base', get_template_directory_uri() . '/dist/css/base.css');
    wp_enqueue_style( 'all', get_template_directory_uri() . '/dist/css/all.css', array('base') );
    wp_enqueue_style( 'umm-style', get_stylesheet_uri(), array('base', 'all') );

    wp_enqueue_script( 'main', get_template_directory_uri() . '/dist/js/main.js');

    wp_enqueue_script( 'jquery' );
}

// Create Custom Post Types and Taxonomies, Change Custom Post Type Links
require_once( __DIR__ . '/includes/create-event.php');
require_once( __DIR__ . '/includes/create-news.php');

class Mega_Menu_Top_Level_Walker extends Walker_Nav_Menu {

    // Start Element
    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        if ( $depth === 0 ) { // Top-level menu items only
            $indent = ($depth) ? str_repeat("\t", $depth) : '';

            $classes = empty( $item->classes ) ? array() : (array) $item->classes;
            $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item));

            $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

            // Include menu item ID in the li element
            $id = !empty($item->ID) ? ' id="menu-item-' . $item->ID . '"' : '';

            $output .= $indent . '<li' . $id . $class_names .'>';

            $atts = array();
            $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
            $atts['target'] = ! empty( $item->target ) ? $item->target : '';
            $atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
            $atts['href']   = ! empty( $item->url ) ? $item->url : '';

            $attributes = '';
            foreach ( $atts as $attr => $value ) {
                if ( ! empty( $value ) ) {
                    $value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                    $attributes .= ' ' . $attr . '="' . $value . '"';
                }
            }

            $title = apply_filters( 'the_title', $item->title, $item->ID );
            $item_output = $args->before;
            $item_output .= '<a' . $attributes . '>';
            $item_output .= $args->link_before . $title . $args->link_after;
            $item_output .= '</a>';
            $item_output .= $args->after;

            $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args, $id );
        }
    }
}

class Mega_Menu_Bottom_Level_Walker extends Walker_Nav_Menu {
    // Start Level
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $classes = array('sub-menu');
        $class_names = join(' ', apply_filters('nav_menu_submenu_css_class', $classes, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
        $output .= "\n$indent<ul$class_names>\n";
    }

    // Start Element
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));

        // Check if item has the class 'menu-item-has-children'
        $has_children = in_array('menu-item-has-children', $classes);

        // If the item does not have children and is a top-level item, skip rendering
        if (!$has_children && $depth === 0) {
            return;
        }

        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $id = !empty($item->ID) ? ' id="menu-item-' . $item->ID . '"' : '';

        $output .= $indent . '<li' . $id . $class_names .'>';

        // Link attributes
        $attributes = array();
        $attributes['title']  = !empty($item->attr_title) ? esc_attr($item->attr_title) : '';
        $attributes['target'] = !empty($item->target) ? esc_attr($item->target) : '';
        $attributes['rel']    = !empty($item->xfn) ? esc_attr($item->xfn) : '';
        $attributes['href']   = !empty($item->url) ? esc_url($item->url) : '';

        $attributes['class'] = $args->link_before;

        $attributes = apply_filters('nav_menu_link_attributes', $attributes, $item, $args, $depth);
        $attributes_str = '';

        foreach ($attributes as $attr => $value) {
            if (!empty($value)) {
                $value = esc_attr($value);
                $attributes_str .= ' ' . $attr . '="' . $value . '"';
            }
        }

        // Link output
        $title = apply_filters('the_title', $item->title, $item->ID);
        $item_output = $args->before;
        $item_output .= '<a' . $attributes_str . '>';
        $item_output .= $args->link_before . $title . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        // Append to output
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);

        // Add opening <ul> for submenu if item has children
        if ($has_children) {
            $output .= "<ul class='sub-menu'>\n";
        }
    }

    // End Element
    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "</li>\n";

        // Close <ul> tag if this item has children and is a top-level item
        if ($depth === 0 && in_array('menu-item-has-children', $item->classes)) {
            $output .= "</ul>\n";
        }
    }
}


function my_acf_json_save_point( $path ) {
    return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'my_acf_json_save_point' );

function get_month_navigation_links($dateParam) {
    $currentMonth = date('Ym');

    if($dateParam) {
        $displayMonth = $dateParam;
    } else {
        $displayMonth = '202501';
    }

    // Create DateTime objects for display, previous, and next months
    $displayMonthDate = new DateTime($displayMonth . '01');

    $nextMonthDate = clone $displayMonthDate;
    $nextMonthDate->modify('+1 month');
    $nextMonthLink = '?date=' . $nextMonthDate->format('Ym');
    $nextMonthText = $nextMonthDate->format('F');

    $prevMonthDate = clone $displayMonthDate;
    $prevMonthDate->modify('-1 month');
    $prevMonthLink = '?date=' . $prevMonthDate->format('Ym');
    $prevMonthText = $prevMonthDate->format('F');

    if ($displayMonth <= '202501') {
        $hasPrevMonth = false;
        $hasNextMonth = true;
    } elseif ($displayMonth >= '202510') {
        $hasPrevMonth = true;
        $hasNextMonth = false;
    } else {
        $hasPrevMonth = true;
        $hasNextMonth = true;
    }

    // Display month
    $displayMonthText = $displayMonthDate->format('F');

    return array(
        'prev_month_link' => $hasPrevMonth ? $prevMonthLink : '',
        'prev_month_text' => $hasPrevMonth ? $prevMonthText : '',
        'next_month_link' => $hasNextMonth ? $nextMonthLink : '',
        'next_month_text' => $hasNextMonth ? $nextMonthText : '',
        'display_month_text' => $displayMonthText,
    );
}
