<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @packageHis_he
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

    <!--    HEADER -->


    <?php
    his_he_post_thumbnail();?>


    <section class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php if (function_exists('nav_breadcrumb')) nav_breadcrumb(); ?>
                </div>
            </div>
        </div>
    </section>

    <div id="skip-to" class=" container mt-5">
        <?php
        the_content();

        wp_link_pages(
            array(
                'before' => '<div class="page-links">' . esc_html__('Pages:', 'his-he'),
                'after' => '</div>',
            )
        );
        ?>
    </div><!-- .entry-content -->

    <?php if (get_edit_post_link()) : ?>
        <footer class="entry-footer container">
            <?php
            edit_post_link(
                sprintf(
                    wp_kses(
                    /* translators: %s: Name of current post. Only visible to screen readers */
                        __('Edit <span class="screen-reader-text">%s</span>', 'his-he'),
                        array(
                            'span' => array(
                                'class' => array(),
                            ),
                        )
                    ),
                    wp_kses_post(get_the_title())
                ),
                '<span class="edit-link">',
                '</span>'
            );
            ?>
        </footer><!-- .entry-footer -->
    <?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->
