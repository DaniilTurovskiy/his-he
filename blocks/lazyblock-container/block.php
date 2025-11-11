<?php
/**
 * Container Block Template.
 *
 * @var  array $attributes Block attributes.
 * @var  array $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<div class="<?php echo $attributes['container-size'] ?> ">
    <div class="row">
        <?php echo $attributes['content']; ?>
    </div>
</div>