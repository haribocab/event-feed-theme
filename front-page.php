<?php
get_header();

if (have_posts()) :
    while (have_posts()) : the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <?php if (has_post_thumbnail()) : ?>
                <div id="front-page-top">
                    <div class="max-w-screen-xl mx-auto">
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail('full'); ?>
                        </div><!-- .post-thumbnail -->
                    </div>
                </div><!-- #front-page-head -->
            <?php endif; ?>

            <div id="front-page-content">
                <div class="max-w-screen-lg px-4 mx-auto py-12">
                    <div class="text-center text-lg lg:text-2xl text-white">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div><!-- #front-page-content -->
        </article><!-- #post-<?php the_ID(); ?> -->
    <?php
    endwhile;
endif;
?>

    <div id="front-page-feed">
        <div class="max-w-screen-xl px-4 mx-auto py-12">
            <?php
            $feed_group = function_exists('get_field') ? get_field('feed') : '';
            if ($feed_group) { ?>
                <ul class="flex flex-wrap -m-4">
                    <?php
                    foreach ($feed_group as $feed) :
                        if ($feed['post']) :
                            $entry_post = is_array($feed) ? $feed['post'] : $feed;
                            $entry_col = (is_array($feed) ? $feed['size'] : '1') === '1' ? 'w-full lg:w-1/3' : 'w-full lg:w-2/3';
                            $entry_bg_class = $feed['highlight'] ? 'bg-amber-400' : 'bg-transparent';
                            $entry_btn_class = $feed['highlight'] ? 'btn-white' : 'btn-primary';
                            if (is_object($entry_post)) {
                                $postId = $entry_post->ID;
                            } else {
                                $postId = intval($entry_post);
                            }
                            $post = get_post($postId);
//                            $post_type = get_post_type($postId);
                            if ($post) :
                                ?>
                                <li class="<?php echo esc_attr($entry_col); ?> grid">
                                    <div class="<?php echo esc_attr($entry_bg_class); ?> flex flex-col mx-4 my-6 gap-3">
                                        <?php
                                        setup_postdata($post); ?>
                                        <div class="post-thumbnail">
                                            <a href="<?php the_permalink(); ?>" class="block">
                                                <?php if ( has_post_thumbnail() ) {
                                                    the_post_thumbnail( 'full', array('class' => 'object-cover w-full h-60') );
                                                } else {
                                                    echo '<img src="' . get_template_directory_uri() . '/dist/images/no-image.png" title="No Image" class="object-cover w-full h-60" />';
                                                } ?>
                                            </a>
                                        </div>
                                        <div class="flex-1 <?php if ($feed['highlight']) { echo 'mx-4 text-white'; } ?>">
                                            <?php
                                            get_template_part('templates/post-entry'); ?>
                                        </div>
                                        <div class="pb-4 <?php if ($feed['highlight']) { echo 'mx-4'; } ?>">
                                            <a href="<?php the_permalink(); ?>" class="<?php echo esc_attr($entry_btn_class); ?>">
                                                <?php esc_html_e( 'Read more', 'umm' ); ?>
                                            </a>
                                        </div>
                                        <?php
                                        wp_reset_postdata(); ?>
                                    </div>
                                </li>
                            <?php
                            endif;
                        endif;
                    endforeach;
                    ?>
                </ul>
                <?php
            } else {
                echo '<p>' . esc_html_e('Nothing Found', 'umm') . '</p>';
            }
            ?>
        </div>
    </div><!-- #front-page-feed -->
<?php
get_footer();
?>
<script type="text/javascript">
    // Convert PHP array to JSON and assign it to a JavaScript variable
    var jsArray = <?php echo json_encode($feed_group); ?>;
    // Log the array to the console
    console.log(jsArray);
</script>

