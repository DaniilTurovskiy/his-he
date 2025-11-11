<?php
/**
 * Kasten mit Icon Block Template.
 *
 * @var  array $attributes Block attributes.
 * @var  array $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */

?>
<div class="content-square-noimage-block">
    <div class="image-container">
        <?php
        if (isset($attributes['image'][0]['id'])) {
            echo wp_get_attachment_image($attributes['image'][0]['id'], 'large');
        }
        ?>
    </div>
    <div class="content-container">
        <div class="headline-container">
            <h3 ><?php echo $attributes['headline']; ?></h3>
            <div class="link-container">
                <a href="<?php echo esc_url($attributes['link']); ?>" class="arrow-link-after"></a>
            </div>
        </div>
        <?php echo $attributes['content']; ?>

    </div>
</div>