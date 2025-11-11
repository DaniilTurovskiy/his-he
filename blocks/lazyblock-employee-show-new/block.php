<?php require('get-contents.php'); ?>

<section class="lazyblock-employee-show">
    <div class="container">
        <div class="gap row">
            <div class="employee-show col-lg col-sm-12">
                <div class="content-wrapper">
                    <?php $name = trim($attributes['title'].' '.$attributes['firstname'].' '.$attributes['lastname']); ?>

                    <div class="image-container">
                        <?php
                            $image = null;
                            if(isset($attributes['image']['url'])) $image = $attributes['image']['url'];
                        ?>

                        <?php if(isset($image) && $image != ''): ?>
                            <img src="<?php print($image) ?>" alt="<?php print($name) ?>" width="536" height="430">
                        <?php else: ?>
                            <?php print(wp_get_attachment_image(5395, 'large')) ?>
                        <?php endif; ?>
                    </div>

                    <?php require('profile-data.php') ?>
                </div>
            </div>

            <div class="publication-col col-lg col-sm-12">
                <div class="content-wrapper">
                    <div class="content-container">
                        <?php if(count($projects) > 0): ?>
                            <h3 class="text-uppercase">Projekte</h3>

                            <?php $count = 1; ?>
                            <?php foreach($projects as $year => $project): ?>
                                <?php if($count < 6): ?>
                                    <strong><?php print($year); ?></strong>

                                    <?php foreach($project as $pro): ?>
                                        <?php if($count < 6): ?>
                                            <a href="<?php print($pro['slug']) ?>" class="title"><?php print($pro['title']) ?></a>
                                            <?php $count++; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <br>

                            <a id="employee-modal-button" class="arrow-link-after text-uppercase" data-bs-toggle="modal" data-bs-target="#modal-projects">
                                weitere Projekte
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="publication-col col-lg col-sm-12">
                <div class="content-wrapper">
                    <div class="content-container">
                        <?php if(count($publications) > 0 || count($events) > 0): ?>
                            <h3 class="text-uppercase">Publikationen und Vorträge</h3>

                            <?php $count = 1; ?>
                            <?php foreach($publications as $year => $publication): ?>
                                <?php if($count < 6): ?>
                                    <strong><?php print($year); ?></strong>

                                    <?php foreach($publication as $pub): ?>
                                        <?php if($count < 6): ?>
                                            <a href="<?php print($pub['slug']) ?>" class="title"><?php print($pub['title']) ?></a>
                                            <?php $count++; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <?php foreach($events as $year => $event): ?>
                                <?php if($count < 6): ?>
                                    <strong><?php print($year); ?></strong>

                                    <?php foreach($event as $ev): ?>
                                        <?php if($count < 6): ?>
                                            <p class="title"><?php print($ev['title']) ?></p>
                                            <?php $count++; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <br>

                            <a id="employee-modal-button" class="arrow-link-after text-uppercase" data-bs-toggle="modal" data-bs-target="#modal-publication">
                                weitere Publikationen und Vorträge
                            </a>
                        <?php elseif(count($publications) == 0 && count($events) == 0): ?>
                            <?php if(isset($attributes['focus']) && $attributes['focus'] != ''): ?>
                                <h3 class="text-uppercase text-center">Schwerpunkte</h3>
                                <div class="text-center">
                                    <?php print($attributes['focus']) ?>
                                </div>
                            <?php endif; ?>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require('modal-projects.php'); ?>
    <?php require('modal-publication.php'); ?>
</section>
