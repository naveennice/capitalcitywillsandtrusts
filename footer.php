<?php
/* Footer Contact */
$phone_number = carbon_get_theme_option('footer_phone');
$tagline = carbon_get_theme_option('footer_tagline');

/* Footer Branding */
$logo = carbon_get_theme_option('footer_logo');

/* Footer Social */
$social_text = carbon_get_theme_option('social_text');
$facebook = carbon_get_theme_option('facebook');
$instagram = carbon_get_theme_option('instagram');
$linkedin = carbon_get_theme_option('linkedin');

/* Footer Menus */
$footer_menu_1_headline = carbon_get_theme_option('footer_menu_1_headline');
$footer_menu_2_headline = carbon_get_theme_option('footer_menu_2_headline');
$footer_menu_3_headline = carbon_get_theme_option('footer_menu_3_headline');

/* Footer Background */
$use_bg_image = carbon_get_theme_option('use_background_image');
$bg_image = 'background-image: url(' . carbon_get_theme_option('footer_bg_image') . ');';
$use_bg_color = carbon_get_theme_option('use_background_color');
$bg_color = carbon_get_theme_option('background_color');
if ($use_bg_color === 'yes') {
	$bg_color = 'background-color:' . $bg_color . ';';
} else {
	$bg_color = '';
}
;

/* Legal */
$footer_legal = carbon_get_theme_option('footer_legal');
?>
</main>

</div>

<footer id="footer" role="contentinfo" class="footer-section 3xl:!pt-[62px] 2xl:!pt-[52px] lg:!pt-[45px] xs:!pt-[40px]">
	<div class="container">
		<div class="footer-inner">
			<div class="footer-top">
				<div class="site-logo">
					<a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/ftr-logo.webp"
							alt="ftr-logo" width="307" height="119px">
					</a>
				</div>
				<div class="ftr-call-blk"><a href="tel:+19162873337" class="ftr-call-btn"><img
							src="<?php echo get_template_directory_uri(); ?>/assets/images/ftr-call-icon.webp"
							alt="footer call icon" width="30px" height="30px"><span>(916) 287-3337</span></a>
				</div>
				<div class="ftr-map-blk"><a class="ftr-call-btn" href="https://maps.app.goo.gl/it8SzNfGtYtoixz1A" target="_blank"><img
							src="<?php echo get_template_directory_uri(); ?>/assets/images/ftr-location-icon.webp"
							alt="footer call icon" width="30px" height="30px"><span>5150 Fair Oaks Blvd #101-345,
							Carmichael, CA 95608</span></a>
				</div>
				<div class="footer-socials">
					<a href="#" class="facebook" target="_blank" title="facebook">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/ftr-facebook-icon.svg"
							alt="footer call icon" width="30px" height="30px">
					</a>
					<a href="#" class="x" target="_blank" title="x">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/ftr-x-icon.svg"
							alt="footer call icon" width="30px" height="30px">
					</a>
					<a href="#" class="linkedin" target="_blank" title="linkedin">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/ftr-linkedin-icon.svg"
							alt="footer call icon" width="30px" height="30px">
					</a>
					<a href="#" class="mail" target="_blank" title="mail">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/ftr-mail-icon.svg"
							alt="footer call icon" width="30px" height="30px">
					</a>
				</div>
			</div>
			<nav class="footer-menu">
				<?php wp_nav_menu(array(
					'container_id' => 'footer-menu',
					'container_class' => '',
					'menu_class' => 'flex justify-center items-center flex-wrap',
					'theme_location' => 'footer-menu-1',
					'li_class' => 'px-4 inline-block m-0',
					'fallback_cb' => false,
					'link_class' => 'nav-link text-darkgrey font-body text-base font-normal inline-block hover:text-primary transition md:block ',
				)); ?>
			</nav>
		</div>
		<div class="footer-disclaimer">
			<p>Disclaimer: This website is for informational purposes only and constitutes an
				attorney advertisement. The content on this site is not intended to provide legal advice or create an
				attorney-client relationship. Viewing or interacting with this website does not establish such a
				relationship between you and our firm. Do not send confidential or sensitive information through this
				website or its contact forms. Communications through the website are not secure and may not be protected
				under attorney-client privilege. If you require legal advice or representation, please contact our
				office directly to arrange a consultation. The information provided on this site is general in nature
				and may not apply to your specific situation. You should consult an attorney for advice tailored to your
				circumstances. Past outcomes or case results referenced on this site do not guarantee future results.
				Every legal matter is unique, and results depend on the specific facts and applicable law.
				Jurisdictional Limitation: Our firm is licensed to practice law in California. This website is not
				intended to solicit clients outside of this jurisdiction. Copyright Notice: All content on this site is
				copyrighted and may not be reproduced without permission.</p>
		</div>
	</div>
	<div class="copyrights">
		<div class="container">
			<div class="cpy-blk">
				<div class="cpy-inr">
					<p class="copy-para">&copy; <?php echo date("Y"); ?> <?php echo get_option('blogname') ?>.
						All
						Rights Reserved.</p>
				</div>
				<div class="juris-blk">
					<a href="https://juris.com/" target="_blank" rel="noindex nofollow">Website designed by:
						<img width="163" height="29"
							src="<?php echo get_template_directory_uri(); ?>/assets/images/juris-digital-logo.webp"
							alt="Juris Digital Seo">
					</a>
				</div>
			</div>
		</div>
	</div>

</footer>


</div> <!-- end #wrapper -->
<button onclick="scrollToTop()" class="scroll-top"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
		<path
			d="M201.4 137.4c12.5-12.5 32.8-12.5 45.3 0l160 160c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L224 205.3 86.6 342.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l160-160z" />
	</svg></button>
<script>
	function scrollToTop() {
		window.scroll({ top: 0, left: 0, behavior: 'smooth' });
	}
	function trackScroll() {
		let scroller = document.querySelector('.scroll-top');
		if (window.pageYOffset > 50) {
			scroller.style.visibility = 'visible';
		} else {
			scroller.style.visibility = 'hidden';
		}
	}
	window.addEventListener('scroll', trackScroll);
</script>
<?php wp_footer(); ?>
<script>
	setTimeout(function () {
		function launchLightbox(val) {
			var players = VidyardV4.api.getPlayersByUUID(val);
			var player = players[0];
			player.showLightbox();
		}
	}, 2500); 
</script>
<script>
	// Close main nav when mobile nav item is clicked. 

	document.addEventListener('DOMContentLoaded', function () {
		// Get all anchor links with an href attribute containing '#'
		const anchorLinks = document.querySelectorAll('a[href*="#"]');

		// Get the checkbox input with classname '.side-menu'
		const sideMenuCheckbox = document.querySelector('.side-menu');

		// Add a click event listener to each anchor link
		anchorLinks.forEach(link => {
			link.addEventListener('click', function (event) {
				// Check if the href attribute contains '#'
				if (link.href.includes('#')) {
					// Uncheck the checkbox
					sideMenuCheckbox.checked = false;
				}
			});
		});
	});
</script>
</body>

</html>