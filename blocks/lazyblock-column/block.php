<?php
/**
 * Column Block Template.
 *
 * @var  array $attributes Block attributes.
 * @var  array $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */

?>
<div class="col-xl-<?php echo $attributes['col-xl'] ?> col-lg-<?php echo $attributes['col-lg'] ?> col-md-<?php echo $attributes['col-md'] ?> col-sm-<?php echo $attributes['col-sm'] ?> col-<?php echo $attributes['col'] ?>">
    <?php echo $attributes['content']; ?>
</div>