<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @packageHis_he
 */

get_header();
?>

    <div class="post-thumbnail">
        <?php
        echo the_custom_header_markup();
        ?>
        <div class="container headline-container">
            <?php
            the_archive_title( '<h1 class="page-title">', '</h1>' );
            the_archive_description( '<div class="archive-description">', '</div>' );
            ?>
        </div>
    </div>

	<main id="primary" class="site-main container ">




        <section class="breadcrumb">
            <div class="container">
                <div class="row">
                    <div class="col-12">

                        <?php function_exists('nav_breadcrumb') ?>
                        <?php if (function_exists('nav_breadcrumb')) nav_breadcrumb(); ?>

                        <?php
                        //                            the_archive_title( '<a>', '</a>' );
                        ?>

                    </div>
                </div>
            </div>
        </section>

        <div class="row justify-content-between">
            <div class="col-lg-7">
                <?php if ( have_posts() ) : ?>

                    <?php
                    /* Start the Loop */
                    while ( have_posts() ) :
                        the_post();

                        /*
                         * Include the Post-Type-specific template for the content.
                         * If you want to override this in a child theme, then include a file
                         * called content-___.php (where ___ is the Post Type name) and that will be used instead.
                         */
                        get_template_part( 'template-parts/content', get_post_type() );

                    endwhile;

                    the_posts_pagination(
                        array(
                            'mid_size'  => 2,
                            'prev_text' => __( 'Vorherige', 'textdomain' ),
                            'next_text' => __( 'Nächste', 'textdomain' ))
                    );

                    else :

                    get_template_part( 'template-parts/content', 'none' );

                endif;
                ?>

            </div>
            <div class="col-lg-4 offset-lg-1">
                <?php
                if(is_author()){


                    echo '<div class="text-center text-lg-start">';
                    get_hishe_author($authordata->ID);
                    echo '</div>';
                }
                ?>
                <?php if (is_active_sidebar('sidebar-1')): ?>
                    <?php dynamic_sidebar('sidebar-1'); ?>
                <?php endif ?>
            </div>
        </div>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
