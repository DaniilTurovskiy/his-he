<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @packageHis_he
 */

get_header();
?>
    <main id="primary" class="site-main">
        <div class="post-thumbnail">

            <?php

            echo  the_custom_header_markup();

            ?>
            <div class="container headline-container">
                <h1><?php echo get_bloginfo('name') ?></h1>

            </div>
        </div>

        <section class="breadcrumb">
            <div id="skip-to" class="container">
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
        <div class="container">
            <div class="row">
                <div class="col-lg-7">


                    <?php
                    if (have_posts()) :

                        if (is_home() && !is_front_page()) :
                            ?>
                            <header>



                                <h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
                            </header>
                        <?php
                        endif;


                        /* Start the Loop */
                        while (have_posts()) :
                            the_post();

                            /*
                             * Include the Post-Type-specific template for the content.
                             * If you want to override this in a child theme, then include a file
                             * called content-___.php (where ___ is the Post Type name) and that will be used instead.
                             */

                            get_template_part('template-parts/content', get_post_type());

                        endwhile;

                        the_posts_pagination(
                                array(
                                    'mid_size'  => 2,
                                    'prev_text' => __( 'Vorherige', 'textdomain' ),
                                    'next_text' => __( 'Nächste', 'textdomain' ))
                        );
                    else :

                        get_template_part('template-parts/content', 'none');

                    endif;
                    ?>

                </div>
                <div class="col-lg-4 offset-lg-1 sidebar-col">
                    <?php if (is_active_sidebar('sidebar-1')): ?>
                        <?php dynamic_sidebar('sidebar-1'); ?>
                    <?php endif ?>

                </div>
            </div>


        </div>

    </main><!-- #main -->

<?php
get_sidebar();
get_footer();
