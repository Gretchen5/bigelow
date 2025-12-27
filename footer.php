<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package zb-boilerplate
 */

use WPForms\SmartTags\SmartTag\Date;

$container = get_theme_mod('understrap_container_type');
$footer_logo = get_field('footer_logo', 'option') ? get_field('footer_logo', 'option') : '';
$contact_info = get_field('contact_info', 'option');
?>

<footer id="colophon" class="site-footer bg-lt-green">
	<div class="footer-content container pt-5 d-flex flex-column justify-content-center align-items-center flex-md-row justify-content-md-between align-items-md-start">
		<div class="col-12 col-md-6 company-info text-white">
			<div class="footer-logo-container col-12 col-md-3 d-flex justify-content-center justify-content-md-start">
				<div class="logo pb-4">
					<a href="/"><img width="250" src="<?php echo $footer_logo['url']; ?>" alt="<?php echo $footer_logo['alt']; ?>" style="max-width: 250px;"></a>
				</div>
			</div>
			<div class="contact-information">
				<?php echo $contact_info; ?>
			</div>
			<div class="footer-menu-social-container col-12 col-md-4 d-flex flex-column pt-4 py-md-0">
				<div class="footer-social-media">
					<?php if (have_rows('social_media_repeater', 'option')) { ?>
						<ul class="footer-ss-repeater d-flex flex-row justify-content-center align-items-end justify-content-md-start ms-0 px-0 gap-md-2 gap-3">
							<?php while (have_rows('social_media_repeater', 'option')) {
								the_row();

								$sm_icon = get_sub_field('sm_icon') ? get_sub_field('sm_icon') : '';
								$sm_link = get_sub_field('sm_link') ? get_sub_field('sm_link') : '';
								$sm_size = get_sub_field('sm_size') ? get_sub_field('sm_size') : '';
							?>
								<li class="d-flex justify-content-md-end justify-content-center align-items-end px-1">
									<a class="footer-sm-links" href="<?php echo $sm_link['url']; ?>" target="<?php echo $sm_link['target']; ?>" title="<?php echo $sm_link['title']; ?>"><img width="<?php echo $sm_size; ?>" src="<?php echo $sm_icon['url']; ?>" alt="<?php echo $sm_icon['alt']; ?>"></a>
								</li>

							<?php } ?>

						</ul>
					<?php } ?>
				</div>

			</div>
		</div>
		<div class="col-12 col-md-6 footer-menu text-white d-flex flex-column align-items-md-end">
			<h2 class="h2-footer-basic text-white text-center text-md-start">QUICK LINKS</h2>
			<?php if (have_rows('footer_menu_repeater', 'option')) { ?>
				<ul class="footer-menu-repeater d-flex flex-column gap-3 ms-0 ps-0 align-items-center align-items-md-start">
					<?php while (have_rows('footer_menu_repeater', 'option')) {
						the_row();

						$menu_link = get_sub_field('menu_link') ? get_sub_field('menu_link') : '';
					?>
						<li class="">
							<a class="text-white menu-link text-center text-md-start" href="<?php echo $menu_link['url']; ?>" target="<?php echo $menu_link['target']; ?>"><?php echo $menu_link['title']; ?></a>
						</li>

					<?php } ?>

				</ul>
			<?php } ?>
		</div>

	</div>
	<div class="site-info text-white text-center pb-4">
		Copyright © The Bigelow Event Venue <?php echo date('Y'); ?>
	</div><!-- .site-info -->
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>