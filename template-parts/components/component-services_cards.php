<?php
$background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';

$background_color = get_sub_field('background_color') ? 'background-color: ' . get_sub_field('background_color') . ';' : '';
$superheading = get_sub_field('superheading');
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section id="about" class="component--services-cards py-5 d-flex flex-column justify-content-center" style="<?php echo $background_image . ' ' . $background_color; ?>">

    <div class="container wrapper text-center">

        <p class="superheading"><?php echo $superheading; ?></p>
        <h2 class="m-0 pb-4"><?php echo $heading; ?></h2>
        <hr class="hr-short m-auto">
        <p class="pt-4 pb-5 w-75 m-auto"><?php echo $description; ?></p>
        <?php if (have_rows('card_repeater')) { ?>
            <div class="flexbox d-flex flex-wrap gap-4 justify-content-center align-items-center align-items-md-stretch">
                <?php while (have_rows('card_repeater')) {
                    the_row();
                    $image = get_sub_field('image') ? get_sub_field('image') : '';
                    $card_heading = get_sub_field('card_heading');
                    $card_description = get_sub_field('card_description');
                    $card_cta_button = get_sub_field('card_cta_button') ? get_sub_field('card_cta_button') : '';
                ?>
                    <div class="card border-0 d-flex flex-column align-items-center justify-content-stretch">
                        <img src="<?php echo $image['url']; ?>" class="card-img-top shadow" alt="<?php echo $image['alt']; ?>">
                        <div class="card-body py-4 d-flex flex-column justify-content-between">
                            <h5 class="card-title"><?php echo $card_heading; ?></h5>
                            <p class="card-text"><?php echo $card_description; ?></p>
                            <?php if ($card_cta_button) { ?>
                                <div class="button-container mx-auto">
                                    <a class="cta-btn-primary" href="<?php echo $card_cta_button['url']; ?>" target="<?php echo $card_cta_button['target']; ?>"><?php echo $card_cta_button['title']; ?></a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php $i++;
                } ?>
            </div>
        <?php } ?>
    </div>
</section>