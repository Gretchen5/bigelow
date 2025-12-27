<?php

$heading = get_sub_field('heading');
$subheading = get_sub_field('subheading');
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image')  . ');' : '';
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section class="component--masthead">

    <?php if (is_front_page()) { ?>
        <div class="masthead-image overlay" style="<?php echo $background_image; ?>">
        <?php } else { ?>
            <div class="masthead-image pages-masthead-height overlay" style="<?php echo $background_image; ?>">
            <?php } ?>
            <?php if (is_front_page()) { ?>
                <div class="masthead-content-container container wrapper homepage-masthead-height">
                <?php } else { ?>
                    <div class="masthead-content-container container wrapper pages-masthead-height">
                    <?php } ?>
                    <div class="content-flex d-flex flex-column justify-content-center align-items-start
                    text-white h-100">
                        <div class="masthead-content content-col col-12 text-center text-md-start">
                            <h1 class="text-white mb-0 text-center text-md-start"><?php echo $heading; ?></h1>
                            <p class="text-white"><?php echo $subheading; ?></p>
                            <p class="text-white py-4 col-12 col-md-8"><?php echo $description; ?></p>
                            <?php if ($cta_button) { ?>
                                <a class="cta-btn-white align-items-center" href="<?php echo $cta_button['url']; ?>" target="<?php echo $cta_button['target']; ?>"><?php echo $cta_button['title']; ?></a>
                            <?php } ?>
                        </div>

                    </div>

                    </div>
                </div>
</section>