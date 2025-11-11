<?php
/**
 * FAQ Block Template.
 *
 * @var  array $attributes Block attributes.
 * @var  array $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>


<div class="header-slider-block w-100 m-0 p-0">
    <div class="slick-slider" data-slick='{
"slidesToShow": 1,
"fade": true,
"autoplay": true,
"dots": true,
"arrows": true,
"autoplaySpeed": 6000,
"pauseOnHover": false,
"dotsClass": "slick-dots container",
"responsive": [{"breakpoint":900,"settings":{"arrows" : false}}]

}'>
        <?php foreach ($attributes['slides'] as $key => $slide): ?>
            <div class="header-slide p-0">



                <?php
                if (isset($slide['image']['id'])): ?>
                    <img src="<?php echo esc_url($slide['image']['url']); ?>"
                         alt="<?php echo esc_attr($slide['image']['alt']); ?>">
                <?php endif;

                ?>
                <?php if (trim($slide['headline'])!=''||trim($slide['content'])!='<p></p>'): ?>

                <div class="content-container container">
                    <script><?php echo "console.log(".json_encode($slide).")" ?></script>
                    <div class="content-slide <?php echo (isset($slide['container-size'])) ?  $slide['container-size']: 'size-default' ?>"
                    <?php  if(isset($slide['no-hyphens'])):?>
                        style="hyphens: manual;"
                    <?php endif; ?>
                    >
                        <?php
                        if (!empty($slide['link'])): ?>
                        <a href="<?php echo esc_url($slide['link']); ?>">
                            <?php endif;
                            $headlineSize = (isset($slide['font-size'])) ? $slide['font-size'] : 'h1-class';
                            if (isset($slide['headline'])) {
                                echo "<h2 class='$headlineSize mt-0 mb-3'>" . $slide['headline'] . "</h2>";
                            }
                            if (isset($slide['content'])) {
                                echo $slide['content'];
                            }
                            ?>
                            <?php
                            if (isset($slide['link'])): ?>
                        </a>
                    <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>


            </div>

        <?php endforeach; ?>
    </div>
    <div class="arrow-container">

    </div>
</div>
