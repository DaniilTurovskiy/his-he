<?php
    $years = array();
    $authors = array();
    $entries = array();
    $categories = array();

    $query = get_posts(array(
        'post_type' => 'publication', 
        'showposts' => -1
    ));

    foreach($query as $post) {
        $post_date = strtotime($post->post_date);
        $post_authors = array();
        $visible_authors = array();
        $post_categories = array();

        if(!in_array(date('Y', $post_date), $years)) $years[] = date('Y', $post_date);

        $terms = get_the_terms($post->ID, 'typoauthor');
        if($terms != false) {
            foreach($terms as $term) {
                if(!in_array($term->name, $authors)) $authors[] = $term->name;
                if(count($visible_authors) < 5) $visible_authors[] = $term->name;
                $post_authors[] = $term->name;
            }
        }

        $cats = wp_get_post_terms($post->ID, 'publication-cat');
        if($cats != false) foreach($cats as $cat) {
            $post_categories[] = $cat->name;
            if(!in_array($cat->name, $categories)) $categories[] = $cat->name;
        }

        if(count($post_authors) >= 5) $visible_authors[] = '...';

        $entries[] = array(
            'title' => $post->post_title,
            'authors' => $post_authors,
            'visible_authors' => $visible_authors,
            'categories' => $post_categories,
            'year' => date('Y', $post_date),
            'date' => date('m/Y', $post_date),
            'link' => get_the_permalink($post->ID)
        );
    }

    rsort($years);
    rsort($authors);
?>

<section class="lazyblock-mediaoverview">
    <div class="row search">
        <!-- <div class="col-lg-3">
            <input type="text" name="author" id="authorInputFilter" placeholder="Autor:In">
        </div> -->

        <div class="col-lg-3">
            <div class="selectContainer">
                <select name="category" id="categoryInputFilter" class="placeholder" placeholder="Publikationsart">
                    <option value="">Publikationsart</option>
                    <option value="Alle HIS-HE Publikationen">Alle HIS-HE Publikationen</option>
                    <option value="HIS-HE:Forum">HIS-HE:Forum</option>
                    <option value="HIS-HE:Medium">HIS-HE:Fokus / HIS-HE:Medium</option>
                    <option value="HIS-HE:Magazin">HIS-HE:Magazin</option>
                    <option value="HIS-HE:Mitteilungsblatt">HIS-HE:Mitteilungsblatt</option>
                    <option value="Weitere Publikationen von HIS-HE">Weitere Publikationen von HIS-HE</option>
                    <option value="Vorträge">Vorträge</option>
                    <option value="Externe Publikationen">Externe Publikationen</option>
                </select>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="selectContainer">
                <select name="year" id="yearInputFilter" class="placeholder" placeholder="Veröffentlichungsjahr">
                    <option value="">Veröffentlichungsjahr</option>
                    <?php foreach($years as $year): ?>
                        <option value="<?php print($year) ?>"><?php print($year) ?></option>
                    <?php endforeach; ?>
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
                <div class="col-lg-4" data-year="<?php print($entry['year']) ?>" data-authors="<?php print(implode(',', $entry['authors'])) ?>" data-search="<?php print($entry['title']) ?>" data-categories="<?php print(implode(',', $entry['categories'])) ?>">
                    <a href="<?php print($entry['link']) ?>">
                        <div class="entry">
                            <?php 
                                $title = $entry['title'];
                                if(strlen($title) > 65) $title = substr($title, 0, 65).'...';
                            ?>

                            <p><strong><?php print($title) ?></strong></p>
                            <!-- <p class="authors"><?php print(implode(', ', $entry['visible_authors'])) ?></p> -->
                            <p><?php print($entry['date']) ?></p>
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
                if (filter == '' || entry.getAttribute('data-year') == filter) entry.style.display = 'block';
                else entry.style.display = 'none'
            })
        });

        document.getElementById('categoryInputFilter').addEventListener('change', function() {
            let filter = this.value;

            entries.forEach(entry => {entry.style.display = 'block'});
            entries.forEach(entry => {
                let authors = entry.getAttribute('data-categories');

                if(filter == '' || authors.includes(filter)) entry.style.display = 'block';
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
