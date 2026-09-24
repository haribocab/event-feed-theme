<?php
/**
 * Template for displaying posts
 */
?>

<article class="grid grid-flow-row auto-rows-max grid-cols-2 lg:grid-flow-col gap-x-6 lg:gap-x-12 pb-12" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="col-span-2 lg:row-start-2 lg:col-start-2 lg:pe-4">
            <?php the_post_thumbnail( 'full', array('class' => 'w-full') ); ?>
        </div><!-- .post-thumbnail -->
    <?php endif; ?>

    <header class="col-span-2 lg:col-start-1 lg:col-end-3 lg:row-start-1 px-4 py-8 lg:py-12">
        <?php
        if ( is_singular() ) :
            the_title( '<h1 class="text-2xl lg:text-4xl font-bold">', '</h1>' );
        else :
            the_title( '<h2 class="text-2xl lg:text-4xl font-bold"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );
        endif;
        ?>
    </header><!-- .entry-header -->

    <div class="col-span-2 lg:col-span-1 lg:row-start-2 lg:col-start-1 lg:col-end-2 px-4 lg:pe-0 pb">
        <div class="pb-8 grid gap-6 lg:text-xl">
            <?php
            the_content();
            ?>
        </div>

        <?php
        $date_group = function_exists('get_field') ? get_field('dates') : '';
        $time_field = function_exists('get_field') ? get_field('time') : '';

        if( $date_group || $time_field ) { ?>
            <ul class="grid gap-1 pb-8">
                <?php
                if( $date_group ) {
                    echo '<li>';
                    echo '<span class="font-bold me-1">' . esc_html__( 'Dates', 'umm' ) . ':</span>';
                    $is_first = true;
                    foreach ( $date_group as $date ) {
                        if ( !empty($date) ) {
                            $date_object = DateTime::createFromFormat('d/m/Y', $date);
                            $formatted_date = $date_object ? $date_object->format('d.m.Y') : $date;
                            if( !$is_first ) {
                                echo ' | ';
                            }
                            echo '<span>' . esc_html( $formatted_date ) . '</span>';
                            $is_first = false;
                        }
                    }
                    echo '</li>';
                }
                if( $time_field ) {
                    echo '<li>';
                    echo '<span class="font-bold me-1">' . esc_html__( 'Time', 'umm' ) . ':</span>';
                    echo '<span>' . esc_html( $time_field ) . '</span>';
                    echo '</li>';
                }
                ?>
            </ul>
            <?php
        }
        ?>
        <button class="btn-primary"><?php echo esc_html__( 'Register now', 'umm' ) ?></button>
    </div><!-- .entry-content -->
</article><!-- #post-<?php the_ID(); ?> -->
<script type="text/javascript">
    // Convert PHP array to JSON and assign it to a JavaScript variable
    //var jsArray = <?php //echo json_encode($time_repeater); ?>//;
    // Log the array to the console
    console.log(jsArray);
</script>