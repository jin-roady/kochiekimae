<?php
/*
 Template Name:ご相談・お見積り
 */
?>

<?php get_header(); ?>

			<div id="content">
				<div id="head-image">
					<h1><img src="./images/08_contact_top.jpg" alt="ご相談・お見積り" /></h1>
				</div>
				<div id="inner-content" class="wrap cf">
					<main id="main" class="m-all t-2of3 d-2col cf" role="main">
						<section id="section01" class="entry-content cf">
							<img src="./images/08_banner.png" alt="初めての方でもお気軽にご相談ください" />
						</section>
						<section id="section02" class="entry-content cf">
							<h2>ご相談の方はこちらから</h2>
							<?php echo do_shortcode( '[contact-form-7 id="55" title="soudan"]' ); ?>
						</section>
						<hr>
						<section id="section03" class="entry-content cf">
							<h2>お見積もりのご依頼はこちらから</h2>
							<?php echo do_shortcode( '[contact-form-7 id="56" title="mitsumori"]' ); ?>
						</section>
						<hr>
						<div id="contact-banner">
							<a href="<?php echo esc_url( home_url('/contact/') ); ?>"><img src="<?php echo get_template_directory_uri().'/'; ?>library/images/banner.png" alt="お気軽にお問い合わせください" /></a>
						</div>
					</main>

					<?php get_sidebar(); ?>
				</div>

			</div>

<?php get_footer(); ?>
