<?php
/*
 Template Name:ご相談
 */
?>

<?php get_header(); ?>

<div id="content">
	<div id="head-image">
		<h1><img src="./images/08_01_contact_top.jpg" alt="ご相談" /></h1>
	</div>

	<div id="inner-content" class="wrap cf">
		<main id="main" class="m-all t-2of3 d-2col cf" role="main">

			<!-- ▼ 電話問い合わせ（画像デザイン再現） -->
			<section id="contact-phones" class="contact-phones">
				<h2 class="contact-phones__title">お問い合わせ電話番号</h2>

				<!-- 貸切バス -->
				<section class="contact-section">
					<h3 class="contact-section__ttl">貸切バス</h3>
					<div class="ribbon ribbon--thin"></div>

					<div class="contact-card">
						<div class="contact-card__left">
							<ul class="contact-list">
								<li>貸切バスのご予約・照会のお問い合わせ</li>
								<li>貸切バスの忘れ物</li>
								<li>その他ご意見等</li>
							</ul>
						</div>
						<div class="contact-card__right">
							<p class="tel">088-831-7287　「貸切営業課」</p>
							<p class="time">営業時間 9:00〜17:00</p>
							<p class="fax">FAX 088-831-8899</p>
							<p class="link"><a href="<?php echo esc_url(home_url('/contact_02/')); ?>">▷ お見積り</a></p>
						</div>
					</div>
				</section>

				<!-- 路線バス・高速バス -->
				<section class="contact-section">
					<h3 class="contact-section__ttl">路線バス・高速バス</h3>
					<div class="ribbon ribbon--thin"></div>

					<div class="contact-card">
						<div class="contact-card__left">
							<ul class="contact-list">
								<li>時刻・運賃・運行状況・忘れ物のお問い合わせ</li>
								<li>その他ご意見等</li>
							</ul>
						</div>
						<div class="contact-card__right">
							<p class="tel"><span>088-831-7289</span>　「運行管理課」</p>
							<p class="time">営業時間 9:00〜17:00</p>
							<p class="link">ご予約はこちらから</p>
							<p class="link"><a href="<?php echo esc_url(home_url('/smile-liner/')); ?>">▷ 高速バス</a></p>
						</div>
					</div>
				</section>

				<!-- ソメイユプロフォン（上段） -->
				<section class="contact-section">
					<h3 class="contact-section__ttl">ソメイユプロフォン</h3>
					<div class="ribbon ribbon--thin"></div>

					<div class="contact-card">
						<div class="contact-card__left">
							<ul class="contact-list">
								<li>バス会社様・メディア関連・取材依頼のお問い合わせ</li>
							</ul>
						</div>
						<div class="contact-card__right">
							<p class="tel">088-831-7290</p>
							<p class="time">営業日　月〜土 / 日祝祭日休業</p>
							<p class="time">営業時間 9:00〜17:00</p>
						</div>
					</div>

					<!-- ソメイユプロフォン（下段） -->
					<div class="contact-card">
						<div class="contact-card__left">
							<ul class="contact-list">
								<li>座席予約・運行内容についてのお問い合わせ</li>
							</ul>
						</div>
						<div class="contact-card__right">
							<p class="tel">088-831-7289　「運行管理課」</p>
							<p class="time">営業時間 9:00〜17:00</p>
							<p class="link">ご予約はこちらから</p>
							<p class="link"><a href="<?php echo esc_url(home_url('/sommeil-profond-lp/')); ?>">▷ 高速バス</a></p>
						</div>
					</div>
				</section>

				<!-- その他のお問い合わせ -->
				<section class="contact-section">
					<h3 class="contact-section__ttl">その他のお問い合わせ</h3>
					<div class="ribbon ribbon--thin"></div>

					<div class="contact-card">
						<div class="contact-card__left">
							<p class="caption">代表番号</p>
						</div>
						<div class="contact-card__right">
							<p class="tel">088-831-7272　「総務課」</p>
							<p class="fax">FAX 088-831-8899</p>
							<p class="time">営業時間 9:00〜17:00</p>
						</div>
					</div>

					<div class="contact-card">
						<div class="contact-card__left">
							<p class="caption">バスの運行に関する 緊急連絡先</p>
						</div>
						<div class="contact-card__right">
							<p class="tel">090-2528-2558</p>
						</div>
					</div>
				</section>
			</section>
			<!-- ▲ 電話問い合わせ -->

			<!-- 既存フォーム -->
			<section id="section02" class="entry-content cf">
				<h2>ご相談の方はこちらから</h2>
				<?php echo do_shortcode('[contact-form-7 id="55" title="soudan"]'); ?>
			</section>
		</main>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php get_footer(); ?>