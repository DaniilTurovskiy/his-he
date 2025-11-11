<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @packageHis_he
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

    <?php his_he_post_thumbnail(); ?>

    <header class="entry-header">
        <?php
        if ('post' === get_post_type()) {
            echo '<br>';

            /* translators: used between list items, there is a space after the comma */
            $categories_list = get_the_category_list(esc_html__(', ', 'his-he'));
            if ($categories_list) {
                /* translators: 1: list of categories. */
                printf('<span class="cat-links">' . esc_html__('%1$s', 'his-he') . '</span>', $categories_list); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }

            /* translators: used between list items, there is a space after the comma */
            $tags_list = get_the_tag_list('', esc_html_x(', ', 'list item separator', 'his-he'));
            if ($tags_list) {
                /* translators: 1: list of tags. */
                printf('<span class="tags-links">' . esc_html__('%1$s', 'his-he') . '</span>', $tags_list); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }
        }
        ?>

        <?php
        if (is_singular()) :

            the_title('<h1 class="entry-title">', '</h1>');
        else :
            the_title('<a href="' . esc_url(get_permalink()) . '" rel="bookmark"><h2 class="entry-title">', '</h2></a>');
        endif;



        if ('post' === get_post_type()) :
            ?>
            <div class="entry-meta">
                <?php
                his_he_posted_on();
                echo ' | ';
                if ( function_exists( 'coauthors_posts_links' ) ) {
                    coauthors_posts_links(' , ',' und ');
                } else {
                    the_author_posts_link();
                }
                ?>
            </div><!-- .entry-meta -->
        <?php endif; ?>
    </header><!-- .entry-header -->

    <div class="entry-content">
        <?php
        if (is_singular()) :

            the_content(
                sprintf(
                    wp_kses(
                    /* translators: %s: Name of current post. Only visible to screen readers */
                        __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'his-he'),
                        array(
                            'span' => array(
                                'class' => array(),
                            ),
                        )
                    ),
                    wp_kses_post(get_the_title())
                )
            );
        else:

            the_excerpt();
            echo '<a href="' . esc_url(get_permalink()) . '" rel="bookmark"><strong>Mehr lesen</strong></a>';


        endif;

        //        wp_link_pages(
        //            array(
        //                'before' => '<div class="page-links">' . esc_html__('Pages:', 'his-he'),
        //                'after' => '</div>',
        //            )
        //        );
        ?>
    </div><!-- .entry-content -->
    <hr>
<!--    <footer class="entry-footer">-->
<!--        --><?php //his_he_entry_footer(); ?>
<!--    </footer>-->
    <!-- .entry-footer -->


</article><!-- #post-<?php the_ID(); ?> -->
