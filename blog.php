<?php
/*
 * Template Name: Blog
 *
 * @package WordPress
*/

$pageSlug = get_post_field('post_name', get_post());
$month_filter = false;
if ($pageSlug == 'events') {
    $post_type = 'event';
    $month_filter = true;
} elseif ($pageSlug == 'news') {
    $post_type = 'news';
}

get_header(); ?>

<?php if (!empty($post_type)) : ?>
    <div id="blog-content">
        <div class="max-w-screen-md px-4 mx-auto px-12">
            <?php
            $current_page = get_page_by_path( $pageSlug );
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
        <?php }
    }
    ?>

    <div id="blog-feed">
        <div class="max-w-screen-xl px-4 mx-auto py-12">

            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $args = array(
                'post_type' => $post_type,
                'paged'     => $paged,
            );
            if ($month_filter) {
                $dateParam = isset($_GET['date']) ? sanitize_text_field($_GET['date']) : '';

                $currentMonth = date('Ym');

                $displayMonth = '202501';

                $monthNavigation = get_month_navigation_links($dateParam);
                ?>

                <nav class="pb-12">
                    <ul class="flex justify-center items-center gap-8 text-primary">
                        <li class="w-1/3 md:w-40 text-center">
                            <?php if($monthNavigation['prev_month_link']) { ?>
                                <a href="<?php echo esc_url(home_url("/$pageSlug/{$monthNavigation['prev_month_link']}")); ?>"
                                    class="text-lg md:text-xl lg:text-2xl underline underline-offset-4 hover:no-underline transition">
                                    <?php echo substr(esc_html__($monthNavigation['prev_month_text'], 'umm'), 0, 3); ?>
                                </a>
                            <?php } ?>
                        </li>
                        <li class="w-1/3 md:w-40 text-center">
                            <span class="font-bold text-4xl md:text-6xl lg:text-4xl"><?php echo substr(esc_html__($monthNavigation['display_month_text'], 'umm'), 0, 3); ?></span>
                        </li>
                        <li class="w-1/3 md:w-40 text-center">
                            <?php if($monthNavigation['next_month_link']) { ?>
                                <a href="<?php echo esc_url(home_url("/$pageSlug/{$monthNavigation['next_month_link']}")); ?>"
                                    class="text-lg md:text-xl lg:text-2xl underline underline-offset-4 hover:no-underline transition">
                                    <?php echo substr(esc_html__( $monthNavigation['next_month_text'], 'umm' ), 0, 3); ?>
                                </a>
                            <?php } ?>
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
                    foreach ($date_array as $date) {
                        $meta_query[] = array(
                            'key'     => 'dates_' . $date,
                            'value'   => $dateParam ?: $displayMonth,
                            'compare' => 'LIKE',
                            'type'    => 'CHAR'
                        );
                    }
                }
                $args['meta_query'] = $meta_query;
            } ?>

            <?php
            $query = new WP_Query($args);
            if ($query->have_posts()) :
                ?>
                <ul class="grid gap-x-8 gap-y-12 md:grid-cols-2 lg:grid-cols-3">
                    <?php
                    while ($query->have_posts()) : $query->the_post();
                        ?>
                        <li>
                            <?php get_template_part('templates/post', 'entry'); ?>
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
            wp_reset_postdata();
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
get_footer();
?>
<script type="text/javascript">
    // Convert PHP array to JSON and assign it to a JavaScript variable
    var jsArray = <?php echo json_encode($date_array); ?>;
    // Log the array to the console
    console.log(jsArray);
</script>
