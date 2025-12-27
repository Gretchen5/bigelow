<?php

$heading = get_sub_field('heading');
$description = get_sub_field('description');

$phone_heading = get_sub_field('phone_heading');
$phone_number = get_sub_field('phone_number') ? get_sub_field('phone_number') : '';
$email_heading = get_sub_field('email_heading');
$email_link = get_sub_field('email_link') ? get_sub_field('email_link') : '';
$google_map = get_sub_field('google_map');

$footer_form = get_sub_field('footer_form');
$decorative_image = get_sub_field('decorative_image') ? get_sub_field('decorative_image') : '';
$decorative_image_2 = get_sub_field('decorative_image_2') ? get_sub_field('decorative_image_2') : '';

?>

<div id="contact-us" class="section contact-section py-5">

    <div class="container">
        <h2 class="title text-center text-md-start"><?php echo $heading; ?></h2>
        <div class="row row-cols-lg-2 row-cols-1 align-items-center justify-content-stretch position-relative footer-form-content">
            <div class="col">
                <div class="contact-Information me-xl-7 pb-5">
                    <div class="section-title-two color-light pt-3 text-center text-md-start">
                        <p><?php echo $description; ?></p>
                    </div>
                    <div class="contact-info info-light" data-vivus-hover>
                        <div class="icon">
                            <img width="30" class="svgInject" src="<?php echo get_stylesheet_directory_uri(); ?>/images/cellphone.svg" alt="smartphone">
                        </div>
                        <div class="info">
                            <h4 class="title"><?php echo $phone_heading; ?></h4>
                            <span class="info-text"><a class="link-hover" href="<?php echo $phone_number['url']; ?>"><?php echo $phone_number['title']; ?></a></span>
                        </div>
                    </div>
                    <div class="contact-info info-light" data-vivus-hover>
                        <div class="icon">
                            <img width="50" class="svgInject" src="<?php echo get_stylesheet_directory_uri(); ?>/images/linea-basic-mail-multiple.svg" alt="mail">
                        </div>
                        <div class="info">
                            <h4 class="title"><?php echo $email_heading; ?></h4>
                            <span class="info-text">
                                <a class="link-hover" href="<?php echo $email_link['url']; ?>" target="<?php echo $email_link['target']; ?>"><?php echo $email_link['title']; ?></a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="google-map">
                    <?php echo $google_map; ?>
                </div>
            </div>
            <div class="col mt-lg-0 mt-md-10 mt-8 px-4">
                <div class="contact-form-area mt-0 shadow p-4 h-100">
                    <div class="form-container">
                        <?php echo $footer_form; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>