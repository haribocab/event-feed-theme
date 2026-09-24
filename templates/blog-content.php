<?php
$page = isset($args['current_page']) ? $args['current_page'] : '';
if ($page) { ?>
    <article id="post-<?php echo $page->ID; ?>">
        <h1 class="text-2xl lg:text-4xl font-bold text-center mt-14 mb-8"><?php echo get_the_title($page->ID); ?></h1>
        <div class="lg:text-xl text-center mb-10"><?php echo apply_filters('the_content', $page->post_content) ?></div>
    </article><!-- #post-<?php echo $page->ID; ?> -->
    <?php
} else {
    echo '<p>' . esc_html_e( 'Nothing Found', 'umm' ) .'</p>';
} ?>
