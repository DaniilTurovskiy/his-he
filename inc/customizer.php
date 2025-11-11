<?php
/**
 *His_he Theme Customizer
 *
 * @packageHis_he
 */

// Adds support for editor color palette.
add_theme_support( 'editor-color-palette', array(
    array(
        'name'  => __( 'Dark blue', 'his-he' ),
        'slug'  => 'dark-blue',
        'color'	=> '#1C296B',
    ),
    array(
        'name'  => __( 'Light blue', 'his-he' ),
        'slug'  => 'light-blue',
        'color' => '#616096',
    ),
    array(
        'name'  => __( 'Dark gray', 'his-he' ),
        'slug'  => 'dark-gray',
        'color' => '#292929',
    )
) );




/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function his_he_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'his_he_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'his_he_customize_partial_blogdescription',
			)
		);
	}
}
add_action( 'customize_register', 'his_he_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function his_he_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function his_he_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function his_he_customize_preview_js() {
	wp_enqueue_script( 'his-he-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), HIS_HE_VERSION, true );
}
add_action( 'customize_preview_init', 'his_he_customize_preview_js' );
