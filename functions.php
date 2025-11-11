<?php
/**
 *His_he functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @packageHis_he
 */

if ( ! defined( 'HIS_HE_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'HIS_HE_VERSION', '1.0.0' );
}

add_theme_support( 'title-tag' );

if ( ! function_exists( 'his_he_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function his_he_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based onHis_he, use a find and replace
		 * to change 'his-he' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'his-he', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'menu-1' => esc_html__( 'Primary', 'his-he' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support('html5', array(
            'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
        ));

		// Set up the WordPress core custom background feature.
//		add_theme_support(
//			'custom-background',
//			apply_filters(
//				'his_he_custom_background_args',
//				array(
//					'default-color' => 'ffffff',
//					'default-image' => '',
//				)
//			)
//		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 46,
				'width'       => 111,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'his_he_setup' );



/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function his_he_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'his_he_content_width', 640 );
}
add_action( 'after_setup_theme', 'his_he_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function his_he_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Social Media', 'his-he' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Hier können Sie die Social Media Icons bearbeiten', 'his-he' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '',
			'after_title'   => '',
		)
	);
    register_sidebar(
        array(
            'name'          => esc_html__( 'Blog Sidebar', 'his-he' ),
            'id'            => 'sidebar-1',
            'description'   => esc_html__( 'Hier können Sie die Sitebar Ihres Blogs bearbeiten', 'his-he' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '',
            'after_title'   => '',
        )
    );
	register_sidebar(
        array(
            'name'          => esc_html__( 'Kontakte Menü', 'his-he' ),
            'id'            => 'contactmenu-1',
            'description'   => esc_html__( 'Hier werden die Kontakte für das Menü hinterlegt', 'his-he' ),
            'before_widget' => '',
            'after_widget'  => '',
            'before_title'  => '',
            'after_title'   => '',
        )
    );
}
add_action( 'widgets_init', 'his_he_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function his_he_scripts() {
    wp_enqueue_style( 'slick-style', get_template_directory_uri() . '/node_modules/slick-carousel/slick/slick.css');
    wp_style_add_data( 'slick-style', 'rtl', 'replace' );

    wp_enqueue_style( 'his-he-style', get_stylesheet_uri(), array(), HIS_HE_VERSION );
	wp_style_add_data( 'his-he-style', 'rtl', 'replace' );

    wp_enqueue_script( 'lozad', get_template_directory_uri() . '/js/lozad.min.js', array(), false, true );
    wp_enqueue_script( 'bootstrap', get_template_directory_uri() . '/node_modules/bootstrap/dist/js/bootstrap.min.js', array(), false, true );
    wp_enqueue_script( 'jquerymin', get_template_directory_uri() . '/node_modules/jquery/dist/jquery.min.js', array(), false, true );
    wp_enqueue_script( 'slick-slider', get_template_directory_uri() . '/node_modules/slick-carousel/slick/slick.min.js', array(), false, true );
    wp_enqueue_script( 'app', get_template_directory_uri() . '/js/app.js', array(),false , true );

    wp_enqueue_script( 'his-he-navigation', get_template_directory_uri() . '/js/navigation.js', array(), HIS_HE_VERSION, true );
    wp_enqueue_script( 'his-he-slick', get_template_directory_uri() . '/js/slick.js', array(),false , true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'his_he_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

///**
// * Load WooCommerce compatibility file.
// */
//if ( class_exists( 'WooCommerce' ) ) {
//	require get_template_directory() . '/inc/woocommerce.php';
//}


/** SVG Support */

function kb_ignore_upload_ext($checked, $file, $filename, $mimes){
    if(!$checked['type']) {
        $wp_filetype = wp_check_filetype( $filename, $mimes );
        $ext = $wp_filetype['ext'];
        $type = $wp_filetype['type'];
        $proper_filename = $filename;

        if($type && 0 === strpos($type, 'image/') && $ext !== 'svg'){
            $ext = $type = false;
        }

        $checked = compact('ext','type','proper_filename');
    }

    return $checked;
}

add_filter('wp_check_filetype_and_ext', 'kb_ignore_upload_ext', 10, 4);


//SVG IMPORT

function kb_svg ( $svg_mime ) {
    $svg_mime['svg'] = 'image/svg+xml';
    return $svg_mime;
}

add_filter( 'upload_mimes', 'kb_svg' );

// Callback function to insert 'styleselect' into the $buttons array
function styleselect_button( $buttons ) {
    array_unshift( $buttons, 'styleselect' );
    return $buttons;
}
// Register our callback to the appropriate filter
add_filter('mce_buttons_2', 'styleselect_button');

// Callback function to filter the MCE settings
function mce_custom_formats( $init_array ) {
    // Define the style_formats array
    $style_formats = array(
        // Each array child is a format with it's own settings
        array(
            'title' => 'Pfeil Link',
            'selector' => 'a',
            'classes' => 'arrow-link'
        ),
        array(
            'title' => 'Pfeil Aufzählung',
            'selector' => 'li',
            'classes' => 'arrow-link'
        ),
        array(
            'title' => 'Pfeil Absatz',
            'selector' => 'P',
            'classes' => 'arrow-link'
        )
    );
    // Insert the array, JSON ENCODED, into 'style_formats'
    $init_array['style_formats'] = json_encode( $style_formats );

    return $init_array;
}

// Attach callback to 'tiny_mce_before_init'
add_filter( 'tiny_mce_before_init', 'mce_custom_formats' );

add_action( 'after_setup_theme', function() {
    // Add support for editor styles.
    add_theme_support( 'editor-styles' );

    // Enqueue block editor stylesheet.
    add_editor_style( 'style-rtl.css' );
    add_editor_style( 'gutenberg.css' );

});

function the_dramatist_custom_login_css() {
    echo '<style type="text/css">.login h1 a{
    background-image: url("/wp-content/themes/his-he/logo.svg") !important;
} </style>';
}
add_action('login_head', 'the_dramatist_custom_login_css');

function modify_read_more_link() {
    return '<a class="read-more-button" href="' . get_permalink() . '">Mehr lesen</a>';
}
add_filter( 'the_content_more_link', 'modify_read_more_link' );

require get_template_directory() . '/inc/lazyblock-filter.php';
require get_template_directory() . '/inc/lazyblocks-employee.php';
require get_template_directory() . '/inc/lazyblocks-employee-show.php';
require get_template_directory() . '/inc/breadcrump.php';
require get_template_directory() . '/inc/multiside.php';
require get_template_directory() . '/inc/post-functions.php';
require get_template_directory() . '/inc/profile-functions.php';
require get_template_directory() . '/inc/menu-walker.php';
require get_template_directory() . '/inc/user-group.php';
require get_template_directory() . '/inc/remove-comments.php';

remove_role('E');



/**
 * E-Mail Lock Whitelist für WPDM Pro
 * 
 */
add_filter('wpdm_check_lock', 'wpdm_email_whitelist_bypass', 10, 2);
function wpdm_email_whitelist_bypass($lock, $package) {
    // Nur bei aktiviertem Email Lock greifen
    if ($lock === 'email') {
        
        $whitelist = array(
            'AlexDuesterbeck@gmail.com',
            'technik@klartxt.de'
        );
        
       
        if (isset($_POST['email']) && in_array(strtolower(trim($_POST['email'])), $whitelist)) {
            // Sperre aufheben
            return false;
        }
    }
    
    return $lock;
}

