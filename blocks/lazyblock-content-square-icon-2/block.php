<?php
/**
 * Kasten mit Icon Block Template.
 *
 * @var  array $attributes Block attributes.
 * @var  array $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */

?>


<?php if ($attributes['link'] != ''): ?>
    <div class="content-icon-link-container">
    <a href="<?php echo esc_url($attributes['link']); ?>" >

<?php endif; ?>

    <div class="content-square-block content-square-icon-block

<?php
    if ($attributes['background-grey'] == true) : echo ' background-grey'; endif ?>">
        <div class="image-container">
            <?php if (isset($attributes['image']['url'])) : ?>
                <img src="<?php echo esc_url($attributes['image']['url']); ?>"
                     alt="<?php echo esc_attr($attributes['image']['alt']); ?>">
            <?php endif; ?>
        </div>
        <div class="content-container">
            <div class="headline-container">


                <h3 class="text-center"><?php echo $attributes['headline']; ?></h3>


            </div>
            <?php echo $attributes['content']; ?>

        </div>

    </div>
<?php if ($attributes['link'] != ''): ?>
    </a></div>

<?php endif; ?>