<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @packageHis_he
 */

get_header();
?>



	<main id="primary" class="site-main ">

		<section class="error-404 not-found ">
            <div class="post-thumbnail">

                <?php

                echo  the_custom_header_markup();

                ?>
                <div class="container headline-container">

                </div>
            </div>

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

			<div class=" container">
                <h1>Fehler 404 - Die angeforderte Seite wurde nicht gefunden</h1>
				<p><?php esc_html_e( 'Die von Ihnen angeforderte Seite existiert nicht (mehr). Möglicherweise sind Sie einem alten oder falschen Link gefolgt.', 'his-he' ); ?></p>






			</div><!-- .page-content -->
		</section><!-- .error-404 -->

	</main><!-- #main -->

<?php
get_footer();
