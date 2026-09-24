<?php
/*
 * Show posts in custom post type category
 *
 * @package WordPress
*/

$current_term = get_queried_object();
$month_filter = false;
if($current_term->taxonomy == 'event_category') {
    $page_slug = 'events';
    $post_type = 'event';
    $month_filter = true;
} elseif ($current_term->taxonomy == 'news_category') {
    $page_slug = 'news';
    $post_type = 'news';
}

get_header(); ?>

<?php if (!empty($post_type)) : ?>
    <div id="blog-content">
        <div class="max-w-screen-md px-4 mx-auto px-12">
            <?php
            $current_page = get_page_by_path( $page_slug );
            get_template_part('templates/blog', 'content', [ 'current_page' => $current_page ]);
            ?>
        </div>
    </div><!-- #blog-content -->

    <?php
    $menu_name = $post_type . '-menu';
    $locations = get_nav_menu_locations();
    if (isset($locations[$menu_name])) {
        $menu = wp_get_nav_menu_object($locations[$menu_name]);
        if ($menu) { ?>
            <div id="blog-menu">
                <?php wp_nav_menu( array(
                    'theme_location' => $menu_name,
                    'container'      => false,
                    'menu_class' => 'category-menu'
                ) ); ?>
            </div><!-- #blog-menu -->
            <?php
        }
    }
    ?>

    <div id="blog-feed">
        <div class="max-w-screen-xl px-4 mx-auto py-12">
            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $args = array(
                'post_type' => $post_type,
                'tax_query' => array(
                    array(
                        'taxonomy' => $post_type . '_category',
                        'field' => 'term_id',
                        'terms' => $current_term->term_id,
                    ),
                ),
                'paged'          => $paged,
            );

            if ($month_filter) {
                $date_param = isset($_GET['date']) ? sanitize_text_field($_GET['date']) : '';
                $current_month = date('Ym');
                $month_navigation = get_month_navigation_links($date_param);
                ?>

                <nav class="pb-12">
                    <ul class="grid grid-cols-[1fr_auto_1fr] items-center gap-4">
                        <li class="text-center">
                            <a href="<?php echo esc_url(home_url() .'/' . $page_slug . '/' . $current_term->slug . '/' . $month_navigation['prev_month_link']); ?>"
                               class="text-lg underline underline-offset-4 hover:no-underline transition">
                                <?php echo esc_html_e( $month_navigation['prev_month_text'] ) ?>
                            </a>
                        </li>
                        <li>
                            <span class="font-bold text-2xl"><?php echo esc_html_e( $month_navigation['display_month_text'] ) ?></span>
                        </li>
                        <li class="text-center">
                            <a href="<?php echo esc_url(home_url() . '/' . $page_slug . '/' . $current_term->slug . '/' . $month_navigation['next_month_link']); ?>"
                               class="text-lg underline underline-offset-4 hover:no-underline transition">
                                <?php echo esc_html_e( $month_navigation['next_month_text'] ) ?>
                            </a>
                        </li>
                    </ul>
                </nav>

                <?php
                // Create an array to store the custom repeater field "dates"
                $preset_args = array(
                    'post_type'      => $post_type,
                    'posts_per_page' => -1
                );
                $date_array = array();
                $preset_query = new WP_Query($preset_args);
                if ($preset_query->have_posts()) {
                    while ($preset_query->have_posts()) {
                        $preset_query->the_post();
                        $date_group = function_exists('get_field') ? get_field('dates') : '';
                        if ($date_group) {
                            foreach ($date_group as $index => $date) {
                                if (!empty($date) && !in_array($index, $date_array)) {
                                    $date_array[] = $index;
                                }
                            }
                        }
                    }
                    wp_reset_postdata();
                }

                $meta_query = array('relation' => 'OR');
                if($date_array) {
                    foreach ($date_array as $index => $date) {
                        $meta_query[] = array(
                            'key'     => 'dates_' . $date,
                            'value'   => $date_param ?: $current_month,
                            'compare' => 'LIKE',
                            'type'    => 'CHAR'
                        );
                    }
                }
                $args['meta_query'] = $meta_query;
            }
            ?>

            <?php
            $query = new WP_Query($args);
            if ($query->have_posts()) :
                ?>
                <ul class="grid gap-x-8 gap-y-12 md:grid-cols-2 lg:grid-cols-3">
                    <?php
                    while ($query->have_posts()) : $query->the_post();
                        ?>
                        <li>
                            <?php get_template_part('templates/post-entry');  ?>
                        </li>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </ul>

                <?php get_template_part('templates/blog', 'below', ['query' => $query]); ?>
            <?php
            else :
                echo '<p>' . esc_html_e( 'Nothing Found', 'umm' ) .'</p>';
            endif;
            ?>
        </div>
    </div><!-- #blog-feed -->

<?php
else : ?>
    <div class="max-w-screen-xl px-4 mx-auto py-12">
        <p><?php echo esc_html_e( 'No matching custom post type found', 'umm' ) ?></p>
    </div>
<?php endif; ?>

<?php
get_footer(); ?>