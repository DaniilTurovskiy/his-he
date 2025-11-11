<?php
/**
 * Kasten mit Slider Container Block Template.
 *
 * @var  array $attributes Block attributes.
 * @var  array $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */

?>
<style>
    .slick-track >*{
        padding-left: 8px;
        padding-right: 8px;
    }


</style>
<div class="position-relative w-100" >

    <div class="slick-slider container" style="" data-slick='{
"slidesToShow": <?php echo $attributes['slidesToShow'];?>,
"dots": <?php echo ($attributes['dots-desktop'] ? 'true' :  'false')?>,
"responsive": [{"breakpoint":1200,"settings":{"slidesToShow": <?php echo $attributes['slidesToShow-tablet'];?>,"dots": <?php echo ($attributes['dots-tablet'] ? 'true' :  'false')?>}},{"breakpoint":761,"settings":{"slidesToShow": <?php echo $attributes['slidesToShow-mobil'];?>, "dots": <?php echo ($attributes['dots-mobil'] ? 'true' :  'false')?>}}],
"autoplay": <?php echo ($attributes['autoplay'] ? 'true' :  'false')?>,
"autoplaySpeed": <?php echo $attributes['autoplaySpeed'];?>,
"swipeToSlide": true,
"touchThreshold": 8
}'>
        <?php echo $attributes['content']; ?>

    </div>
    <div class=" container arrow-container">

    </div>
</div>


