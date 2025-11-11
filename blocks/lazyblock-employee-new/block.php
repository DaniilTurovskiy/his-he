<div class="container">
    <h3 class="wp-block-heading <?php echo !empty( $attributes['slider_active'] ) ? 'has-text-align-center' : ''; ?>">
        <?php print($attributes['headline']) ?>
    </h3>

    <div class="row" <?php echo !empty( $attributes['slider_active2'] ) ? 'style="flex-direction: column;"' : ''; ?>>
        <?php foreach ($attributes['employees'] as $employee): ?>
            <div class="col-12 col-md-6 col-xl-4">
                <a class="employee-link" href="<?php print($employee['link']) ?>">
                    <?php $name = trim($employee['title'].' '.$employee['firstname'].' '.$employee['lastname']); ?>

                    <div class="employee-block">
                        <div class="image-container">
                            <img src="<?php print($employee['image']['url']) ?>" alt="<?php print($name) ?>" width="536" height="430">
                        </div>

                        <div class="content-container">
                            <div class="content w-100">
                                <h3 class="w-100 text-center"><?php print($name); ?></h3>

                                <?php if(isset($employee['position']) && $employee['position'] != ''): ?>
                                    <p class="position w-100 text-center"><?php echo $employee['position'] ?></p>
                                <?php endif; ?>

                                <?php if(isset($employee['email']) && $employee['email'] != ''): ?>
                                    <div class="spacer w-100 text-center">
                                        <strong class="contact-strong text-uppercase">E-Mail</strong>
                                        <?php print($employee['email']) ?><br>
                                    </div>
                                <?php endif; ?>

                                <?php if(isset($employee['phone']) && $employee['phone'] != ''): ?>
                                    <div class="w-100 text-center">
                                        <strong class="contact-strong text-uppercase">Telefon</strong>
                                        <?php print($employee['phone']) ?><br>
                                    </div>
                                <?php endif; ?>

                                <?php if(isset($employee['mobile']) && $employee['mobile'] != ''): ?>
                                    <div class="w-100 text-center">
                                        <strong class="contact-strong text-uppercase">Mobil</strong>
                                        <?php print($employee['mobile']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
