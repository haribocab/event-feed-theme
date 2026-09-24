<?php
/**
 * Template for displaying entries
 */
$custom_post_types = array(
    'event' => 'events',
    'news' => 'news',
);
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('h-full flex flex-col gap-3'); ?>>
    <?php if ( !is_front_page() ) : ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>" class="block">
                <?php if ( has_post_thumbnail() ) {
                    the_post_thumbnail( 'full', array('class' => 'object-cover w-full h-60') );
                } else {
                    echo '<img src="' . get_template_directory_uri() . '/dist/images/no-image.png" title="No Image" class="object-cover w-full h-60" />';
                } ?>
            </a>
        </div><!-- .post-thumbnail -->
    <?php endif; ?>

    <header class="entry-header flex-1 flex flex-col items-start gap-1">
        <?php
        if ( is_front_page() ) :
            $post_type = get_post_type();
            foreach ( $custom_post_types as $custom_post_type => $page_slug ) {
                if ($post_type === $custom_post_type) {
                    $post_type_link = get_page_by_path($page_slug)->ID;
                }
            }

            $taxonomies = get_object_taxonomies($post_type);
            if (!empty($taxonomies)) {
                foreach ($taxonomies as $taxonomy) {
                    $terms = wp_get_post_terms(get_the_ID(), $taxonomy);
                    if (!empty($terms) && !is_wp_error($terms)) {
                        foreach ($terms as $term) {
                            $term_link = get_term_link($term);
                        }
                    }
                }
            }

            if(!empty($post_type_link) && !empty($term_link)) : ?>
                <div class="entry-meta">
                    <?php
                    echo '<a href="'. esc_url(get_permalink($post_type_link)) .'" class="underline underline-offset-2 hover:no-underline transition">' . esc_html(get_the_title($post_type_link)) . '</a>';
                    echo ' - ';
                    echo '<a href="' . esc_url($term_link) . '" class="underline underline-offset-2 hover:no-underline transition">' . esc_html($term->name) . '</a> ';
                    ?>
                </div><!-- .entry-meta -->
            <?php
            endif;
        endif;
        ?>

        <?php
        $date_objects = [];
        $date_group = function_exists('get_field') ? get_field('dates') : '';
        if ($date_group) {
            foreach ($date_group as $date) {
                $date_object = DateTime::createFromFormat('d/m/Y', $date);
                if ( is_front_page() ) {
                    if ($date_object !== false) {
                        $date_objects[] = $date_object;
                    }
                } else {
                    $dateParam = isset($_GET['date']) ? sanitize_text_field($_GET['date']) : '';
                    $currentMonth = date('Ym');
                    $displayMonth = '202501';
                    $currentDate = new DateTime($dateParam ? $dateParam . '01' : $displayMonth . '01');

                    $date_object = DateTime::createFromFormat('d/m/Y', $date);
                    if ($date_object !== false && $date_object->format('Ym') === $currentDate->format('Ym')) {
                        $date_objects[] = $date_object;
                    }
                }

            }
        }
        if (!empty($date_objects)) {
            echo '<div>';
            $is_first = true;
            foreach ($date_objects as $date_object) {

                if (!$is_first) {
                    echo ' | ';
                }
                echo '<span>' . esc_html($date_object->format('d.m.Y')) . '</span>';
                $is_first = false;
            }
            echo '</div>';
        }
        ?>

        <h2 class="entry-title">
            <a href="<?php echo esc_url( get_permalink() ) ?>" class="text-lg"><?php echo the_title(); ?></a>
        </h2><!-- .entry-title -->
    </header><!-- .entry-header -->

    <?php if ( !is_front_page() ) : ?>
        <footer class="entry-footer flex">
            <a href="<?php the_permalink(); ?>" class="btn-primary">
                <?php esc_html_e( 'Read more', 'umm' ); ?>
            </a>
        </footer><!-- .entry-footer -->
    <?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->
