<?php
/**
 * Text & Bild Block Template.
 *
 * @var  array $attributes Block attributes.
 * @var  array $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */

?>
<div class="text-image-block container-fluid my-5  <?php echo $attributes['image-position'] ?>">




    <div class="row">
        <div class="col-md-auto image-col p-0 <?php if($attributes['image-position']=='image-right'){echo 'order-last text-end';}   ?> ">
            <?php
            if (isset($attributes['image']['id'])) {
                echo wp_get_attachment_image($attributes['image']['id'], 'large');
            }
            ?>
        </div>
        <div class="col-lg text-col">
            <h2><?php echo $attributes['headline']; ?></h2>
            <?php
            $teile = explode("<!--more-->", $attributes['text'], 2);
            echo "<div>".$teile[0]."</div>"; // Teil1
            if(isset($teile[1])){
                echo "<a class='read-more-button'>Mehr lesen</a><div class='readmore-text'>".$teile[1]."<br>";

                if($attributes['link']!=''): ?>
                    <div class="link-container">
                        <a href="<?php echo esc_url( $attributes['link'] ); ?>" class="arrow-link-after text-uppercase">ALLE SEHEN</a>
                    </div>

                <?php endif;

                echo "<br><a class='read-less-button'>Weniger lesen</a><div class='readmore-text'>";
                echo "</div>";
            }
            else{
            if($attributes['link']!=''): ?>
            <div class="link-container">
                <a href="<?php echo esc_url( $attributes['link'] ); ?>" class="arrow-link-after text-uppercase">ALLE SEHEN</a>
            </div>
            <?php endif;
            }

            ?>






        </div>

    </div>

</div>