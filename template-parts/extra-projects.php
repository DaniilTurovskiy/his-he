<?php
    $years = array();
    $authors = array();
    $entries = array();

    $query = get_posts(array(
        'post_type' => 'project', 
        'showposts' => -1
    ));

    foreach($query as $post) {
        $date_from = strtotime($post->post_date);
        $post_authors = array();
        $visible_authors = array();
        $current = (int) get_post_meta($post->ID, 'current', true);
        $date_to = get_post_meta($post->ID, 'date_to', true);
        $tstamp = 0;

        if(isset($date_from) && $date_from != null && $date_from != '') {
            if(!in_array(date('Y', $date_from), $years)) $years[] = date('Y', $date_from);
        } elseif(isset($date_to) && $date_to != null && $date_to != '') {
            if(!in_array(date('Y', strtotime($date_to)), $years)) $years[] = date('Y', strtotime($date_to));
        }

        if(isset($date_to) && $date_to != null && $date_to != '') $tstamp = strtotime($date_to);
        elseif(isset($date_from) && date('Y', $date_from) > 1970) $tstamp = $date_from;
        else $tstamp = 0;

        $terms = get_the_terms($post->ID, 'typoauthor');
        if($terms != false) {
            foreach($terms as $term) {
                if(!in_array($term->name, $authors)) $authors[] = $term->name;
                if(count($visible_authors) < 5) $visible_authors[] = $term->name;
                $post_authors[] = $term->name;
            }
        }

        if(count($post_authors) >= 5) $visible_authors[] = '...';

        if($date_to == null || !isset($date_to) || $date_to == '') {
            $entries[] = array(
                'title' => $post->post_title,
                'authors' => $post_authors,
                'visible_authors' => $visible_authors,
                'from_date' => $date_from,
                'to_date' => null,
                'sorting' => $tstamp,
                'current' => 1,
                'link' => get_the_permalink($post->ID)
            );
        } else {
            $entries[] = array(
                'title' => $post->post_title,
                'authors' => $post_authors,
                'visible_authors' => $visible_authors,
                'from_date' => $date_from,
                'to_date' => strtotime($date_to),
                'sorting' => $tstamp,
                'current' => $current,
                'link' => get_the_permalink($post->ID)
            );
        }
    }

    rsort($years);
    rsort($authors);

    /*function sortProjekts($arr) {
        usort($arr, function($a, $b) {
            if((isset($a['current']) && $a['current'] == 1) || !isset($a['to_date'])) return -1;
            if((isset($b['current']) && $b['current'] == 1) || !isset($b['to_date'])) return 1;

            $adate = $a['to_date'];
            $bdate = $b['to_date'];

            if($adate == null || $adate == '') $adate = $a['from_date'];
            if($bdate == null || $bdate == '') $bdate = $a['from_date'];

            if($adate == $bdate) return 0;
            return ($adate > $bdate) ? -1 : 1;
        });

        return $arr;
    }*/
    function sortProjects($arr) {
        usort($arr, function($a, $b) {
            $adate = $a['sorting'];
            $bdate = $b['sorting'];

            if($adate == $bdate) return 0;
            return ($adate > $bdate) ? -1 : 1;
        });

        return $arr;
    }

    $entries = sortProjects($entries);
?>

<section class="lazyblock-mediaoverview">
    <div class="row search">
        <!-- <div class="col-lg-3">
            <input type="text" name="author" id="authorInputFilter" placeholder="Autor:In">
        </div> -->

        <div class="col-lg-3">
            <div class="selectContainer">
                <select name="year" id="yearInputFilter" class="placeholder" placeholder="Jahr">
                    <option value="">Jahr</option>
                    <?php foreach($years as $year): ?>
                        <option value="<?php print($year) ?>"><?php print($year) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="selectContainer">
                <select name="year" id="currentInputFilter" class="placeholder" placeholder="Aktuell">
                    <option value="">Alle Projekte</option>
                    <option value="1">Laufende Projekte</option>
                    <option value="0">Abgeschlossene Projekte</option>
                </select>
            </div>
        </div>

        <div class="col-lg-3">
            <?php get_search_form([
                'aria_label' => 'Suchen Sie nach Seiten, Autoren, Veröffentlichungen, Projekten, Vorträgen oder anderen Beiträgen.'
            ]) ?>
        </div>
    </div>

    <div class="entries">
        <div class="row">
            <?php foreach($entries as $entry): ?>
                <?php 
                    $current = 0;
                    if($entry['current'] == 1 || $entry['to_date'] == null || date('Y', $entry['to_date']) < 1971) {
                        $current = 1;
                    }
                ?>

                <div class="col-lg-4" data-time="<?php print($entry['sorting']) ?>" data-current="<?php print($current); ?>" data-year="<?php print(htmlentities(date('Y', $entry['from_date']).'-'.date('Y', $entry['to_date']))) ?>" data-authors="<?php print(htmlentities(implode(',', $entry['authors']))) ?>" data-search="<?php print(htmlentities($entry['title'])) ?>">
                    <a href="<?php print($entry['link']) ?>">
                        <div class="entry">
                            <?php 
                                $title = $entry['title'];
                                if(strlen($title) > 65) $title = substr($title, 0, 65).'...';
                            ?>

                            <p><strong><?php print($title) ?></strong></p>
                            <!-- <p class="authors"><?php print(implode(', ', $entry['visible_authors'])) ?></p> -->
                            <p>
                                <?php if($entry['current'] == 1 || $entry['to_date'] == null || date('Y', $entry['to_date']) < 1971): ?>
                                    <?php if(isset($entry['from_date']) && !is_null($entry['from_date'])): ?>
                                        <?php print('seit '.date('m/Y', $entry['from_date'])); ?>
                                    <?php else: ?>
                                        aktuelles Projekt
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php if(date('m/Y', $entry['from_date']) == date('m/Y', $entry['to_date'])): ?>
                                        <?php print('bis '.date('m/Y', $entry['to_date'])); ?>
                                    <?php else: ?>
                                        <?php print(date('m/Y', $entry['from_date']).' - '.date('m/Y', $entry['to_date'])); ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        let entries = document.querySelectorAll('.entries .row .col-lg-4');

        document.getElementById('yearInputFilter').addEventListener('change', function() {
            let filter = this.value;

            entries.forEach(entry => {entry.style.display = 'block'});
            entries.forEach(entry => {
                if(filter == '' || entry.getAttribute('data-year').includes(filter)) entry.style.display = 'block';
                else entry.style.display = 'none'
            })
        });

        document.getElementById('currentInputFilter').addEventListener('change', function() {
            let filter = this.value;

            entries.forEach(entry => {entry.style.display = 'block'});
            entries.forEach(entry => {
                if(filter == '' || entry.getAttribute('data-current').includes(filter)) entry.style.display = 'block';
                else entry.style.display = 'none'
            })
        });

        // document.getElementById('searchInputFilter').addEventListener('change', function() {
        //     let filter = this.value.toLowerCase();

        //     entries.forEach(entry => {entry.style.display = 'block'});
        //     entries.forEach(entry => {
        //         let authors = entry.getAttribute('data-search').toLowerCase();

        //         if(filter == '' || authors.includes(filter)) entry.style.display = 'block';
        //         else entry.style.display = 'none'
        //     })
        // });

        // document.getElementById('authorInputFilter').addEventListener('change', function() {
        //     let filter = this.value.toLowerCase();

        //     entries.forEach(entry => {entry.style.display = 'block'});
        //     entries.forEach(entry => {
        //         let authors = entry.getAttribute('data-authors').toLowerCase();

        //         if(filter == '' || authors.includes(filter)) entry.style.display = 'block';
        //         else entry.style.display = 'none'
        //     })
        // });
    </script>
</section>
