<?php
/**
 * Template for displaying pages
 */
?>

<article class="pb-12 pt-8" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="pb-8">
            <?php the_post_thumbnail( 'full', array('class' => 'w-full') ); ?>
        </div><!-- .post-thumbnail -->
    <?php endif; ?>

    <header class="px-4">
        <?php
        if ( is_singular() ) :
            the_title( '<h1 class="text-lg md:text-4xl font-bold mb-8">', '</h1>' );
        else :
            the_title( '<h2 class="text-4xl font-bold mt-4 mb-8"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );
        endif;
        ?>
    </header><!-- .entry-header -->

    <div class="px-4">
        <div class="pb-8 grid gap-6 lg:text-xl">
            <?php
            the_content();
            ?>
        </div>
    </div><!-- .entry-content -->
</article><!-- #post-<?php the_ID(); ?> -->
