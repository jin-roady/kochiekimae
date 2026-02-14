<?php get_header(); ?>

			<div id="content">
				<div id="head-image">
					<h1><img src="<?= get_template_directory_uri() ?>/news/images/topics_top.jpg" alt="最新情報" /></h1>
				</div>
				<div id="inner-content" class="wrap cf">
					<main id="main" class="m-all t-2of3 d-2col cf" role="main">
						<section id="section01" class="entry-content cf news">
						<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

							<div class="date"><?php the_time( 'Y/m/d' ); ?></div>
							<h3 style="color:black;margin:0"><?php the_title() ?></h3>
							<hr style="margin:0 0 5px">
							<?= news_kind_html($post) ?>
							<div class="mce-content-body" style="margin-top:3em;"><?php the_field('text')?></div>
							<hr>
							<div class="page-navi flex">
								<div class="prev" style="text-align:left"><?php previous_post_link('%link', '＜ 前のお知らせ'); ?></div>
								<div class="return" style="text-align:center"><a href="<?= home_url() ?>"><span style="color:white">戻 る</span></a></div>
								<div class="next" style="text-align:right"><?php next_post_link('%link', '次のお知らせ ＞'); ?></div>
							</div>
						<?php endwhile; ?>

						<?php else : ?>
							<p>記事がありません</p>
						<?php endif; ?>

						</section>
						<div id="contact-banner">
							<a href="<?php echo esc_url( home_url('/contact/') ); ?>"><img src="<?php echo get_template_directory_uri().'/'; ?>library/images/banner.png" alt="お気軽にお問い合わせください" /></a>
						</div>
					</main>

					<?php get_sidebar(); ?>

				</div>
			</div>

<?php get_footer(); ?>
