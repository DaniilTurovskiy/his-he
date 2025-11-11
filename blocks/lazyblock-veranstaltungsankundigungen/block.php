<section class="lazyblock-event-list">
    <div class="event-list-view">
        <table class="table table-hover">
            <tbody>
                <?php foreach($attributes['events'] as $event): ?>
                    <tr>
                        <td>
                            <a href="<?php print($event['link']) ?>">
                                <span><?php print($event['title']) ?></span><br>
                                <span class="teaser"><?php print($event['info']) ?></span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
