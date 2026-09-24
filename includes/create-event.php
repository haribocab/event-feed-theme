<?php

add_action('init', 'create_event_post_type');
function create_event_post_type() {
    // Post type registration
    register_post_type('event',
        array(
            'labels' => array(
                'name' => esc_html__( 'Events', 'umm' ),
                'singular_name' => esc_html__( 'Event', 'umm' ),
                'all_items' => esc_html__('All Posts', 'umm'),
                'edit_item' => esc_html__('Edit Post', 'umm'),
                'add_new' => esc_html__('Add New Post', 'umm'),
                'add_new_item' => esc_html__('Add New Post', 'umm'),
            ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'events/%event_category%', 'with_front' => false),
            'menu_icon' => 'dashicons-calendar',
            'menu_position' => 20,
            'supports' => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments'),
            'show_in_rest' => true,
        )
    );

    // Taxonomy registration
    register_taxonomy('event_category', 'event', array(
        'hierarchical' => true,
        'labels' => array(
            'name' => __('Event Categories', 'umm'),
            'singular_name' => esc_html__(' Event Category', 'umm'),
            'search_items' => esc_html__('Search Categories', 'umm'),
            'all_items' => esc_html__('All Categories', 'umm'),
            'parent_item' => esc_html__('Parent Category'),
            'parent_item_colon' => esc_html__('Parent Category:', 'umm'),
            'edit_item' => esc_html__('Edit Category', 'umm'),
            'add_new_item' => esc_html__('Add New Category', 'umm'),
            'new_item_name' => esc_html__('New Category Name', 'umm'),
            'menu_name' => esc_html__('Categories', 'umm'),
        ),
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'events'),
        'show_in_rest' => true,
    ));

    add_rewrite_rule(
        'events/([^/]+)/?$',
        'index.php?event_category=$matches[1]',
        'top'
    );

    add_rewrite_rule(
        'events/page/([0-9]+)/?$',
        'index.php?pagename=events&paged=$matches[1]',
        'top'
    );

    add_rewrite_rule(
        'events/([^/]+)/page/([0-9]+)/?$',
        'index.php?event_category=$matches[1]&paged=$matches[2]',
        'top'
    );

    flush_rewrite_rules();
}

add_filter('post_type_link', 'event_post_type_link', 10, 2);
function event_post_type_link($post_link, $post) {
    if ($post->post_type === 'event') {
        $terms = get_the_terms($post->ID, 'event_category');
        if ($terms) {
            return str_replace('%event_category%', array_pop($terms)->slug, $post_link);
        } else {
            return str_replace('%event_category%', 'uncategorized', $post_link);
        }
    }
    return $post_link;
}