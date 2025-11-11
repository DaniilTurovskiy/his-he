<?php /* Template Name: Übersichtsseite: Veröffentlichungen */ ?>

<?php get_header(); ?>
    <main id="primary" class="site-main">
        <?php
            if(have_posts()):
                while(have_posts()):
                    the_post();
                    get_template_part('template-parts/content', get_post_type());
                endwhile;
            else:
                get_template_part('template-parts/content', 'none');
            endif;
        ?>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <section class="lazyblock-mediaoverview">
                        <?php get_template_part('template-parts/extra', 'publication'); ?>
                    </section>
                </div>
            </div>
        </div>
    </main><!-- #main -->
<?php
get_footer();
