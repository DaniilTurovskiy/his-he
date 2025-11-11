<div class="content-container">
    <div class="employee-info w-100">
        <h3 class="w-100 text-center">
            <?php print($name) ?>
        </h3>

        <div class="mb-4">
            <?php if(isset($attributes['position'])): ?>
                <p class="position  text-center">
                    <?php echo $attributes['position'] ?>
                </p>
            <?php endif; ?>

            <?php if($attributes['email']): ?>
                <div class="w-100 text-center">
                    <strong class="contact-strong color-blue text-uppercase">E-Mail</strong>
                    <?php print($attributes['email']) ?><br>
                </div>
            <?php endif; ?>

            <?php if($attributes['phone']): ?>
                <div class="w-100 text-center">
                    <strong class="contact-strong color-blue text-uppercase">Telefon</strong>
                    <?php print($attributes['phone']) ?><br>
                </div>
            <?php endif; ?>

            <?php if($attributes['mobile']): ?>
                <div class="w-100 text-center">
                    <strong class="contact-strong color-blue text-uppercase">Mobil</strong>
                    <?php print($attributes['mobile']) ?><br>
                </div>
            <?php endif; ?>

            <?php if(isset($attributes['quote']) && $attributes['quote'] != ''): ?>
                <br>
                <h3 class="text-uppercase">Mein Arbeitsmotto</h3>
                <p><?php print($attributes['quote']) ?></p>
            <?php endif; ?>
        </div>

        <?php if(count($publications) > 0 || count($events) > 0): ?>
            <?php if(isset($attributes['focus']) && $attributes['focus'] != ''): ?>
                <h3 class="text-uppercase text-center">Schwerpunkte</h3>
                <div class="text-center">
                    <?php print($attributes['focus']) ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
