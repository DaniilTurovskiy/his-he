<div id="modal-projects" class="publication-modal modal fade container mx-auto" tabindex="-1" aria-hidden="true">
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
                <br><h3 class="text-uppercase">Projekte</h3>

                <?php foreach($projects as $year => $project): ?>
                    <br><p class='year'><?php print($year); ?></p>

                    <?php foreach($project as $pro): ?>
                        <a href="<?php print($pro['slug']) ?>" class='arrow-link d-block'>
                            <?php print($pro['title']) ?>
                        </a>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
