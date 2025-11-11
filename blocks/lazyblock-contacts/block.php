<div class="container-fluit d-flex flex-wrap justify-content-xxl-between justify-content-start contact-container">
    <?php foreach($attributes['contacts'] as $contact): ?>
        <div class="employee-col background-grey mx-xxl-0 m-3">
            <h3 class="text-uppercase color-light-blue">
                <?php print($contact['position']) ?>
            </h3>

            <a href="<?php print($contact['link']) ?>">
                <h4 class="employee-name"><?php print($contact['name']) ?></h4>
            </a><br>

            <p class="info">
                <?php if(isset($contact['mail']) && $contact['mail'] != ''): ?>
                    <span class="left-span">E-Mail</span>
                    <span><a href="mailto:<?php print($contact['mail']) ?>"><?php print($contact['mail']) ?></a></span>
                    <br>
                <?php endif; ?>

                <?php if(isset($contact['mobile']) && $contact['mobile'] != ''): ?>
                    <?php 
                        $mobile = $contact['mobile'];
                        $mobile = str_replace('/', '', $mobile);
                        $mobile = str_replace('-', '', $mobile);
                        $mobile = str_replace(' ', '', $mobile);
                    ?>

                    <span class="left-span">Mobil</span>
                    <span><a href="tel:<?php print($mobile) ?>"><?php print($contact['mobile']) ?></a></span>
                    <br>
                <?php endif; ?>

                <?php if(isset($contact['phone']) && $contact['phone'] != ''): ?>
                    <?php 
                        $phone = $contact['phone'];
                        $phone = str_replace('/', '', $phone);
                        $phone = str_replace('-', '', $phone);
                        $phone = str_replace(' ', '', $phone);
                    ?>

                    <span class="left-span">Telefon</span>
                    <span><a href="tel:<?php print($phone) ?>"><?php print($contact['phone']) ?></a></span>
                <?php endif; ?>
            </p>
        </div>
    <?php endforeach; ?>

    <div class="employee-col background-grey mx-xxl-0 m-3">
        <h3 class="text-uppercase color-light-blue">Allgemeine Anfragen</h3>

        <p class="info">
            <br>
            <span class="left-span">E-Mail</span>
            <span><a href="mailto:info@his-he.de">info@his-he.de</a></span>
            <br>
            <span class="left-span">Telefon</span>
            <span><a href="tel:+495111699290">+49 511 169929-0</a></span>
        </p>
    </div>
</div>
