<?php
/**
 * FAQ Block Template.
 *
 * @var  array $attributes Block attributes.
 * @var  array $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>


<div class="faq-block container-fluid my-5 py-5">
    <div class="container container-medium">
        <h3 class="pb-5"><?php echo $attributes['headline']; ?></h3>
        <div class="accordion accordion-flush ">
            <?php foreach ($attributes['faq'] as $key => $faq): ?>
                <div class="accordion-item ">

                    <button class="accordion-button text-uppercase collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#<?php echo sanitize_title($faq['question']) ?>-<?php echo $key; ?>" aria-expanded="true"
                            aria-controls="collapse-<?php echo $key; ?>"><h4><?php echo $faq['question']; ?></h4>
                    </button>
                    <div id="<?php echo sanitize_title($faq['question']) ?>-<?php echo $key; ?>" class="accordion-collapse collapse answer">
                        <?php echo $faq['answer']; ?>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>

    </div>
</div>




