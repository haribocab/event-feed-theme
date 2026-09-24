</main><!-- #content -->

<?php if ( has_nav_menu( 'footer-menu' ) ) : ?>
<footer id="footer">
    <div class="max-w-screen-xl px-4 mx-auto">
        <div class="py-4">
            <ul class="flex justify-center gap-4">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer-menu',
                    'container'      => false,
                    'items_wrap'     => '%3$s',
                ) );
                ?>
            </ul>
        </div>
    </div>
</footer>
<?php endif; ?>

</div><!-- #container -->
<?php wp_footer(); ?>
</body>
</html>