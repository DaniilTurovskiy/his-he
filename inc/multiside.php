<?php

function wp_menu_route()
{
    $menuLocations = get_nav_menu_locations(); // Get nav locations set in theme, usually functions.php)
    return $menuLocations;
}

add_action('rest_api_init', function () {
    register_rest_route('custom', '/menu/', array(
        'methods' => 'GET',
        'callback' => 'wp_menu_route',
        'permission_callback' => '__return_true'

    ));
});

function wp_menu_single($data)
{
    $menuID = $data['id']; // Get the menu from the ID
    $primaryNav = wp_nav_menu(
        array(
            'menu' => $menuID,
            'walker' => new menu_walker_header(),
        )
    );
//    $primaryNav = wp_get_nav_menu_items($menuID); // Get the array of wp objects, the nav items for our queried location.
    return $primaryNav;
}

function wp_footer_nav()
{


    ?>
    <nav id="footer-nav">
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'footer-menu',
                'menu_id' => 'secondary-menu',
            )
        );
        ?>


    </nav>
    <div class="social-media-wrapper">
        <?php if (is_active_sidebar('footer-1')): ?>
            <?php dynamic_sidebar('footer-1'); ?>
        <?php endif ?>
    </div>
    <?php
}


add_action( 'rest_api_init', function () {
    register_rest_route( 'custom', '/menu/(?P<id>\d+)', array(
        'methods' => 'GET',
        'callback' => 'wp_menu_single',
        'permission_callback' => '__return_true'
    ) );
} );

add_action( 'rest_api_init', function () {
    register_rest_route( 'custom', '/footer/', array(
        'methods' => 'GET',
        'callback' => 'wp_footer_nav',
        'permission_callback' => '__return_true'
    ));
});



?>