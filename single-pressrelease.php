<?php get_header(); ?>
    <div class="post-thumbnail">
        <?php print wp_get_attachment_image(11707, 'large'); ?>
    </div>

    <section class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="breadcrumb">
                        <nav class="breadcrumb">
                            <a href="https://his-he.de">Start</a> 
                            <svg xmlns="http://www.w3.org/2000/svg" style="transform: rotateZ(270deg);" width="18.72" height="11.481" viewBox="0 0 18.72 11.481"><defs><style></style></defs><g transform="translate(17.659 1.061) rotate(90)"><path fill="none" stroke="#616096" stroke-width="3px" d="M0,0,8.3,8.3,16.6,0" transform="translate(0 16.599) rotate(-90)"></path></g></svg> 
                            <a href="<?php print(get_the_permalink(11639)) ?>">Pressemitteilungen</a> 
                            <svg xmlns="http://www.w3.org/2000/svg" style="transform: rotateZ(270deg);" width="18.72" height="11.481" viewBox="0 0 18.72 11.481"><defs><style></style></defs><g transform="translate(17.659 1.061) rotate(90)"><path fill="none" stroke="#616096" stroke-width="3px" d="M0,0,8.3,8.3,16.6,0" transform="translate(0 16.599) rotate(-90)"></path></g></svg> 
                            <span class="current-page"><?php print(get_the_title(get_the_ID())) ?></span>
                        </nav>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <main id="primary" class="site-main container ">
        <div class="row">
            <div class="col-12 col-lg-9">
                <?php while(have_posts()):
                    the_post();
                    get_template_part('template-parts/content', get_post_type());
                endwhile; ?>
            </div>
        </div>
    </main><!-- #main -->
<?php
get_footer();
