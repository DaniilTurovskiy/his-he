<?php

class menu_walker_header extends Walker_Nav_Menu
{
    function start_el(&$output, $item, $depth = 0, $args = [], $id = 0)
    {
        $output .= '<li class="' . implode(" ", $item->classes) . '">';

        $output .= '<span class="icon-flex-inline">';

        if ($item->url && $item->url != '#') $output .= '<a href="' . $item->url . '">';
        else $output .= '<span>';

        $output .= $item->title;

        if ($item->url && $item->url != '#') $output .= '</a>';
        else $output .= '</span>';

        if ($args->walker->has_children) {
            $output .= '<span class="toggle_menu_sub"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-down lozad paulmann_ui_navigationSubIcon"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg></span>';
        }

        $output .= '</span>';
    }

    function end_el(&$output, $item, $depth = 0, $args = [], $id = 0)
    {
        $output .= "</li>";
    }

    function start_lvl(&$output, $depth = 0, $args = null)
    {

        $output .= '<ul class="sub-menu">';
    }

    function end_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '</ul>';

    }
}
