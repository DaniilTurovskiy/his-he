<?php

$authorID = $attributes['auther'];

$projects = [];
$publications = [];
$events = [];



function SortProjects($arr) {
    $curr = isset($arr['Laufende Projekte']) ? ['Laufende Projekte' => $arr['Laufende Projekte']] : [];
    if(isset($arr['Laufende Projekte'])) unset($arr['Laufende Projekte']);

    krsort($arr, SORT_NUMERIC);

    $sortedArray = $curr + $arr;
    return $sortedArray;
}

$query = new WP_Query(array(
    'post_type' => 'project',
    'showposts' => -1,
    'tax_query' => array(
        array(
            'taxonomy' => 'typoauthor',
            'field' => 'term_id',
            'terms' => $authorID
        )
    )
));

if($query->have_posts()) {
    while($query->have_posts()) {
        $query->the_post();
        $current = (int) get_post_meta(get_the_ID(), 'current', true);
        $date = get_post_meta(get_the_ID(), 'date_to', true);

        if($date != null && $date != '') $date = date('Y', strtotime($date));
        else $current = 1;

        if($current == 1) $projects['Laufende Projekte'][] = [
            'title' => get_the_title(),
            'slug' => get_the_permalink(),
            'current' => $current
        ];

        else $projects[$date][] = [
            'title' => get_the_title(),
            'slug' => get_the_permalink(),
            'current' => $current
        ];
    }

    $projects = SortProjects($projects);

    wp_reset_postdata();
}



$query = new WP_Query(array(
    'post_type' => 'publication',
    'showposts' => -1,
    'tax_query' => array(
        array(
            'taxonomy' => 'typoauthor',
            'field' => 'term_id',
            'terms' => $authorID
        )
    )
));

if($query->have_posts()) {
    while($query->have_posts()) {
        $query->the_post();
        $date = get_the_date('Y');

        $publications[$date][] = [
            'title' => get_the_title(),
            'slug' => get_the_permalink()
        ];
    }

    wp_reset_postdata();
}



$query = new WP_Query(array(
    'post_type' => 'event',
    'showposts' => -1,
    'tax_query' => array(
        array(
            'taxonomy' => 'typoauthor',
            'field' => 'term_id',
            'terms' => $authorID
        )
    )
));

if($query->have_posts()) {
    while($query->have_posts()) {
        $query->the_post();
        $date = get_the_date('Y');

        $events[$date][] = [
            'title' => get_the_title(),
            'slug' => get_the_permalink()
        ];
    }

    wp_reset_postdata();
}
