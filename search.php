<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @packageHis_he
 */

get_header();
?>
    <div class="post-thumbnail">
        <?php echo the_custom_header_markup(); ?>
    </div>

	<main id="primary" class="site-main site-search container">
        <div class="row">
            <div class="col-lg-7">
                <?php if(get_search_query() != ''): ?>
                    <?php 
                        global $wp_query;
                        $results_counter = $wp_query->found_posts != 0 ? $wp_query->found_posts : 'Keine';
                        $results_frase = 'Ergebnisse für';
                        if($results_counter == 1) $results_frase = 'Ergebnis für'
                    ?>

                    <h1><?php print($results_frase); ?> <?php the_search_query(); ?></h1>
                    <p>Ihre Suche nach <?php the_search_query() ?> ergab <?php print($results_counter) ?> Treffer.</p>
                <?php else: ?>
                    <h1>Inhalte finden</h1>
                    <p>Suchen Sie nach Seiten, Autoren, Veröffentlichungen, Projekten, Vorträgen oder anderen Beiträgen.</p>
                <?php endif ?>

                <?php get_search_form([
                    'aria_label' => 'Suchen Sie nach Seiten, Autoren, Veröffentlichungen, Projekten, Vorträgen oder anderen Beiträgen.'
                ]) ?>

                <?php if(get_search_query() != ''): ?>
                    <?php 
                        if(have_posts()):
                            while(have_posts()):
                                the_post();
                                get_template_part('template-parts/content', 'search');
                            endwhile;

                            the_posts_pagination();
                        else:
                            print('<p style="margin-top:50px;">Es tut uns leid, aber Ihre Suchbegriffe wurden nicht gefunden. Bitte versuchen Sie es noch einmal mit anderen Suchbegriffen.</p>');
                        endif;
                    ?>
                <?php endif ?>
            </div>

            <div class="col-lg-4 offset-lg-1 sidebar-col">
                <?php if(is_active_sidebar('sidebar-1')): ?>
                    <?php dynamic_sidebar('sidebar-1'); ?>
                <?php endif ?>
            </div>
        </div>
	</main><!-- #main -->
<?php
get_sidebar();
get_footer();
