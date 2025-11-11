<div id="modal-publication" class="publication-modal modal fade container mx-auto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <span type="button" class="close-button" data-bs-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22.894" height="22.894" viewBox="0 0 22.894 22.894" fill="none" stroke="#616096" stroke-width="3px">
                        <g transform="translate(-1742.742 -73.053)">
                            <line x2="29.377" transform="translate(1743.802 74.114) rotate(45)"/>
                            <line x2="29.377" transform="translate(1743.802 94.886) rotate(-45)"/>
                        </g>
                    </svg>
                </span>
            </div>

            <div class="modal-body container-small mx-auto">
                <h2><?php print($name); ?></h2>
                <?php if(count($publications) > 0): ?>
                    <br><h3 class="text-uppercase">Publikationen</h3>
                    <?php foreach($publications as $year => $publication): ?>
                        <br><p class='year'><?php print($year); ?></p>
                        <?php foreach($publication as $pub): ?>
                            <a href="<?php print($pub['slug']) ?>" class='arrow-link d-block'>
                                <?php print($pub['title']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    <br>
                <?php endif; ?>

                <?php if(count($events) > 0): ?>
                    <br><h3 class="text-uppercase">Veranstaltungen</h3>
                    <?php foreach($events as $year => $event): ?>
                        <br><p class='year'><?php print($year); ?></p>
                        <?php foreach($event as $ev): ?>
                            <span class='arrow-link d-block'>
                                <?php print($ev['title']) ?>
                            </span>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- <?php if(count($events) > 0): ?>
                    <br><h3 class="text-uppercase">Vorträge</h3>
                    <?php foreach($events as $year => $event): ?>
                        <br><p class='year'><?php print($year); ?></p>
                        <?php foreach($event as $ev): ?>
                            <a href="<?php print($ev['slug']) ?>" class='arrow-link d-block'>
                                <?php print($ev['title']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php endif; ?> -->
            </div>
        </div>
    </div>
</div>
