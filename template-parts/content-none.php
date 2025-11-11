<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @packageHis_he
 */

?>

<section class="no-results not-found">
    <div class="post-thumbnail">
        <?php dynamic_sidebar( 'header' ); ?>
        <h1 class="page-title"><?php esc_html_e( 'Nichts gefunden', 'his-he' ); ?></h1>

    </div>



	<div class="page-content">
		<?php
		if ( is_home() && current_user_can( 'publish_posts' ) ) :

			printf(
				'<p>' . wp_kses(
					/* translators: 1: link to WP admin new post page. */
					__( 'Sind Sie bereit, Ihren ersten Beitrag zu veröffentlichen? <a href="%1$s">Hier geht es los</a>.', 'his-he' ),
					array(
						'a' => array(
							'href' => array(),
						),
					)
				) . '</p>',
				esc_url( admin_url( 'post-new.php' ) )
			);

		elseif ( is_search() ) :
			?>

			<p><?php esc_html_e( 'Es tut uns leid, aber Ihre Suchbegriffe wurden nicht gefunden. Bitte versuchen Sie es noch einmal mit anderen Suchbegriffen.', 'his-he' ); ?></p>
			<?php
			get_search_form();

		else :
			?>

			<p><?php esc_html_e( 'Hier gibt es im Moment noch keine Artikel. Schau doch später nochmal rein', 'his-he' ); ?></p>
			<?php
			get_search_form();

		endif;
		?>
	</div><!-- .page-content -->
</section><!-- .no-results -->
