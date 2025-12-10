<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Service_Fusion_2022
 */
get_header() ?>

<div class="page_bnr">
	<div class="container">
		<div class="page_title">
			<h1><?php the_title(); ?></h1>
			<div class="inrpg-breadcrumbs" typeof="BreadcrumbList" vocab="https://schema.org/">
				<?php if (function_exists('yoast_breadcrumb')) {
					yoast_breadcrumb();
				} ?>
			</div>
		</div>
	</div>
</div>

<section id="gutenberg-content" class="in-page_content">
	<div class="page-content">
		<div class="gnpg-rite">

			<h1>What is Lorem Ipsum?</h1>
			<h2>What is Lorem Ipsum?</h2>
			<h3>What is Lorem Ipsum?</h3>
			<h4>What is Lorem Ipsum?</h4>
			<h5>What is Lorem Ipsum?</h5>
			<h6>What is Lorem Ipsum?</h6>
			<p><strong>Lorem Ipsum</strong> is simply dummy text of the printing and typesetting industry. Lorem Ipsum
				has been the industry's standard dummy text ever since the 1500s, when an unknown <a href="#">printer
					took a galley </a>of type and scrambled it to make a type specimen book. It has survived not only
				five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was
				popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more
				recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</p>
			<div>type and scrambled it to make a type specimen book. It has survived not only five centuries, but also
				the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s
				with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop
				publishing software like Aldus PageMaker including versions of Lorem Ipsum</div>
			<ul>
				<li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
				<li>Lorem Ipsum is <a href="#">simply dummy</a> of the printing and typesetting industry.</li>
				<li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
				<li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.
					<ul>
						<li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
						<li>Lorem Ipsum is <a href="#">simply dummy</a> of the printing and typesetting industry.</li>
						<li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
						<li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
					</ul>
				</li>
			</ul>
			<ol>
				<li>Lorem Ipsum is <a href="#">simply dummy</a> text of the printing and typesetting industry.</li>
				<li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
				<li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
				<li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
			</ol>
			<h1><a href="#">What is Lorem Ipsum?</a></h1>
			<h2><a href="#">What is Lorem Ipsum?</a></h2>
			<h3><a href="#">What is Lorem Ipsum?</a></h3>
			<h4><a href="#">What is Lorem Ipsum?</a></h4>
			<h5><a href="#">What is Lorem Ipsum?</a></h5>
			<h6><a href="#">What is Lorem Ipsum?</a></h6>

		</div>
		<div class="gnpg-lft">

		</div>
	</div>
</section>

<?php
get_sidebar();
get_footer();
