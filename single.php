<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @packageHis_he
 */

get_header();
?>
    <div class="post-thumbnail">
        <?php
        echo the_custom_header_markup();
        ?>
    </div>
    <section class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="breadcrumb">

                        <?php if (function_exists('nav_breadcrumb')) nav_breadcrumb(); ?>


                    </nav>
                </div>
            </div>
        </div>
    </section>

    <main id="primary" class="site-main container ">

        <div class="row">
            <div class="col-lg-7">
                <?php
                while (have_posts()) :
                    the_post();

                    get_template_part('template-parts/content', get_post_type());
                    ?>
                    <div class="container">
                    <?php
                    the_post_navigation(
                        array(
                            'prev_text' => '<span class="nav-subtitle">' . esc_html__('Vorheriger Beitrag:', 'his-he') . '</span> <span class="nav-title">%title</span>',
                            'next_text' => '<span class="nav-subtitle">' . esc_html__('Nächster Beitrag:', 'his-he') . '</span> <span class="nav-title">%title</span>',
                        )
                    );
                    ?></div><?php
                    // If comments are open or we have at least one comment, load up the comment template.
//			if ( comments_open() || get_comments_number() ) :
//				comments_template();
//			endif;

                endwhile; // End of the loop.
                ?>

            </div>
            <div class="col-lg-4 text-center text-lg-left offset-lg-1">



                <?php

                if ( function_exists( 'get_coauthors' ) ) {
                   $authors = get_coauthors();



                    foreach ($authors as $author){
                        get_hishe_author($author->ID);

                        }
                }else{
                    get_hishe_author($post->post_author); }?>


            </div>
        </div>

    </main><!-- #main -->

<?php
get_sidebar();
get_footer();
