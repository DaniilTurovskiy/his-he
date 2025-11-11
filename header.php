<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @packageHis_he
 */
?>

<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="stylesheet" id="bootstrap" href="/wp-content/themes/his-he/bootstrap.css" media="all">

    <?php wp_head(); ?>
    <?php $page_title = the_title('', '', false); ?>
    <?php if($page_title != '' && $page_title != null): ?>
        <title><?php bloginfo('name'); ?>  -  <?php the_title(); ?></title>
    <?php else: ?>
        <title><?php bloginfo('name'); ?></title>
    <?php endif; ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#skip-to" aria-label="Direkt zum Hauptinhalt springen">
  Zum Inhalt springen
</a>
<div id="page" class="site ">
    <div id="navigation" class="position-fixed w-100 ">
        <div class=" d-flex justify-content-between container">
            <a href="https://his-he.de/" aria-label="Zur Startseite">
                <svg xmlns="http://www.w3.org/2000/svg" style="width: 106px" id="Ebene_1" data-name="Ebene 1" viewBox="0 0 313.96 139.07">
                    <defs><style>.cls-1{fill:#30296b;}.cls-2{fill:#616096;}</style></defs>
                    <path class="cls-1" d="M126.17,68.85H60.26v64.33H46.83V7H60.26V57.64h65.91V7h13.64V133.18H126.17Z"/>
                    <path class="cls-1" d="M150.4,7h65.76l6.53,11.2H163.82V57.64h39.92V68.85H163.82v52.93H241l-6.58,11.4h-84Z"/>
                    <polygon class="cls-2" points="227.16 6.95 244.21 36.47 253.4 31.17 245.54 17.56 288.88 17.56 267.21 55.09 259 40.88 249.81 46.18 267.21 76.31 307.26 6.95 227.16 6.95"/>
                    <path class="cls-2" d="M33.27,43.54H29V26.32H11V43.54H6.7V7H11V22.52H29V7h4.26Z"/>
                    <path class="cls-2" d="M17.86,86.91V50.31h4.25v36.6Z"/>
                    <path class="cls-2" d="M31.59,122.94a9,9,0,0,1-3.51,7.54q-3.49,2.7-9.51,2.7c-4.34,0-7.67-.56-10-1.67V127.4a26.87,26.87,0,0,0,4.91,1.5,25.52,25.52,0,0,0,5.25.55q4.26,0,6.41-1.62a5.27,5.27,0,0,0,2.15-4.49,5.79,5.79,0,0,0-.76-3.12A7.05,7.05,0,0,0,24,118a35.58,35.58,0,0,0-5.45-2.33q-5.1-1.83-7.3-4.33A9.57,9.57,0,0,1,9,104.8a8.14,8.14,0,0,1,3.18-6.74,13.22,13.22,0,0,1,8.41-2.5,24.86,24.86,0,0,1,10,2l-1.32,3.71a22.68,22.68,0,0,0-8.82-1.91,8.52,8.52,0,0,0-5.28,1.46,4.77,4.77,0,0,0-1.9,4A6.15,6.15,0,0,0,14,108a6.67,6.67,0,0,0,2.37,2.23,29.84,29.84,0,0,0,5.09,2.24q5.76,2.05,7.92,4.41A8.63,8.63,0,0,1,31.59,122.94Z"/>
                </svg>
            </a>

            <div class="d-flex">
                <div id="contact" class="d-flex align-items-center">
                    <a href="#" class="uppercase d-flex align-items-center">
                        <span class="icon-text">Kontakt</span>
                        <svg class="ml-1" id="contact-svg" xmlns="http://www.w3.org/2000/svg" width="23.498" height="23.027" viewBox="0 0 23.498 23.027">
                            <defs><style>.a{fill:none;stroke:#616096;stroke-miterlimit:10;stroke-width:3px}</style></defs>
                            <path class="a" d="M593.451,110.185h-20.5v17.906l3.665-3.665h16.832Z" transform="translate(-571.453 -108.685)"/>
                        </svg>
                        <svg  class="close-svg" xmlns="http://www.w3.org/2000/svg" width="22.894" height="22.894" viewBox="0 0 22.894 22.894"><defs><style>.a{fill:none;stroke:#616096;stroke-width:3px;}</style></defs><g transform="translate(-1742.742 -73.053)"><line class="a" x2="29.377" transform="translate(1743.802 74.114) rotate(45)"/><line class="a" x2="29.377" transform="translate(1743.802 94.886) rotate(-45)"/></g></svg>
                    </a>
                </div>

                <div id="search" class="d-flex align-items-center">
                    <a href="https://his-he.de/?s=" class="uppercase d-flex align-items-center">
                        <span class="icon-text">Suche</span>
                        <svg class="ml-1" xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#616096" stroke-width="3">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </a>
                </div>

                <div id="" class="d-flex align-items-center ml-4">
                    <span id="hamburger" class="uppercase d-flex align-items-center h-100">
                        <span class="icon-text">Menü</span>
                        <svg id="hamburger-svg" xmlns="http://www.w3.org/2000/svg" width="29.377" height="17.33" viewBox="0 0 29.377 17.33">
                            <defs><style>.a{fill:none;stroke:#616096;stroke-width:3px}</style></defs>
                            <g transform="translate(-1739.5 -76)">
                                <line class="a" x2="29.377" transform="translate(1739.5 77.5)"/>
                                <line class="a" x2="29.377" transform="translate(1739.5 84.665)"/>
                                <line class="a" x2="29.377" transform="translate(1739.5 91.83)"/>
                            </g>
                        </svg>
                        <svg class="close-svg" xmlns="http://www.w3.org/2000/svg" width="22.894" height="22.894" viewBox="0 0 22.894 22.894"><defs><style>.a{fill:none;stroke:#616096;stroke-width:3px;}</style></defs><g transform="translate(-1742.742 -73.053)"><line class="a" x2="29.377" transform="translate(1743.802 74.114) rotate(45)"/><line class="a" x2="29.377" transform="translate(1743.802 94.886) rotate(-45)"/></g></svg>
                    </span>

                    <nav id="site-navigation" class="main-navigation">
                        <div class="container">
                            <?php

                            global $blog_id;
                            $current_blog_id = $blog_id;
                            switch_to_blog(1);

                            wp_nav_menu(
                                array(
                                    'theme_location' => 'menu-1',
                                    'menu_id' => 'primary-menu',
                                    'walker' => new menu_walker_header(),
                                )
                            );
                            switch_to_blog($current_blog_id);
                            ?>
                        </div>
                    </nav><!-- #site-navigation -->
                </div>
            </div>
        </div>
    </div>

    <div id="contact-area" class="contact-wrapper">
        <?php
            //echo do_shortcode("[contact]");
            dynamic_sidebar('contactmenu-1');
        ?>
    </div>
