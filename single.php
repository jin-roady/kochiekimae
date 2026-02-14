<?php get_header(); ?>

	<main class="smile-liner-main">

		<section class="p-smile-liner__link">
			<ul class="p-link__list">
				<li class="p-link__item">
					<a href="#news">
						お知らせ
					</a>
				</li>
				<li class="p-link__item">
					<a href="<course">
						コース一覧
					</a>
				</li>
				<li class="p-link__item">
					<a href="#discount">
						各種割引について
					</a>
				</li>
				<li class="p-link__item">
					<a href="#origin-destination">
						発着地
					</a>
				</li>
				<li class="p-link__item">
					<a href="#bus">
						バスについて
					</a>
				</li>
				<li class="p-link__item">
					<a href="#flow">
						予約の流れ
					</a>
				</li>
				<li class="p-link__item">
					<a href="#cancel">
						キャンセルポリシー
					</a>
				</li>
				<li class="p-link__item">
					<a href="#emergency">
						<span>当日緊急連絡先</span>
					</a>
				</li>
			</ul>
		</section>

		<section class="p-smile-liner__news-detail">
			<figure class="p-news-detail__image">
				<img src="<?php echo get_template_directory_uri();?>/smile-liner/images/news-bg.png" alt="" decoding="async">
			</figure>
			<div class="p-news-detail__body">
				<?php if(have_posts()):?>
				<?php while(have_posts()):the_post();?>
				<span class="p-news-detail__date">
					<?php echo esc_html( get_the_date( '20y.m.d') ); ?>
				</span>
				<p class="p-news-detail__text">
					<?php echo esc_html( the_title() ); ?>
				</p>
				<div class="p-news-detail__content">
					<?php the_content(); ?>
				</div>
				<?php
				    endwhile;
				    endif;
				?>
				<a class="p-news-detail__link" href="<?php echo esc_url( home_url( '/smile-liner#news' ) ); ?>">
					戻る
				</a>
			</div>
		</section>

	</main>

<?php get_footer(); ?>
