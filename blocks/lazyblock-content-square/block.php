<?php

/**
 * Kästchen mit Bild Block Template.
 *
 * @var  array $attributes Block attributes.
 * @var  array $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>

<div class="content-square-block  <?php if ($attributes['content'] != '') echo 'bottom-position';
                                    else echo 'top-position';
                                    if ($attributes['background-grey']) echo ' background-grey'; ?>">

    <div class="image-container">
        <?php if (isset($attributes['image']['id'])): ?>
            <img src="<?php echo esc_url($attributes['image']['url']); ?>" alt="<?php echo esc_attr($attributes['image']['alt']); ?>">
        <?php endif; ?>
    </div>

    <div class="content-container">
        <div class="headline-container">
            <?php
            if ($attributes['link'] != '' && $attributes['content'] == '') {
                echo '
    <a aria-label="' . esc_attr($attributes['headline']) . '" href="' . esc_url($attributes['link']) . '" class="d-flex justify-content-between w-100">
        <h3>' . esc_html($attributes['headline']) . '</h3>
        <div class="link-container">
            <span class="arrow-link-after"></span>
        </div>
    </a>
';
            } elseif ($attributes['link'] != '' && $attributes['content'] != '') {
                echo '
                        <h3>' . $attributes['headline'] . '</h3>
                        <div class="link-container">
                            <a href="' . esc_url($attributes['link']) . '" class="arrow-link-after" aria-label="' . $attributes['headline'] . '"></a>
                        </div>
                    ';
            } else {
                echo "<h3>" . $attributes['headline'] . "</h3>";
            }
            ?>
        </div>

        <?php if ($attributes['content'] != ''): ?>
            <div class="mt-4 mb-4">
                <?php echo $attributes['content']; ?>
            </div>
        <?php endif; ?>
    </div>
</div>