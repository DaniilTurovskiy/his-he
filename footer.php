<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @packageHis_he
 */

?>

	<footer id="colophon" class="site-footer ">
        <div class="container footer-container">
            <nav id="footer-nav">

                <?php

                global $blog_id;
                $current_blog_id = $blog_id;
                switch_to_blog(1);

                wp_nav_menu(
                    array(
                        'theme_location' => 'footer-menu',
                        'menu_id' => 'secondary-menu',
                    )
                );
                switch_to_blog($current_blog_id);
                ?>


            </nav>
            <div class="social-media-wrapper">

                <?php if ( is_active_sidebar('footer-1')): ?>
                    <?php dynamic_sidebar( 'footer-1' ); ?>
                <?php endif ?>
            </div>
        </div>


	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
