<?php
get_header(); ?>

<div class="max-w-screen-md mx-auto">
    <?php
    if ( have_posts() ) :

        while ( have_posts() ) :
            the_post();

            get_template_part( 'templates/page', 'content');

        endwhile;

    else :

        echo '<p>' . esc_html_e( 'Nothing Found', 'umm' ) .'</p>';

    endif;
    ?>
</div>

<?php
get_footer();
?>