<?php
/*
Template Name:スマイルライナー
*/
?>
<?php get_header(); ?>

<main class="smile-liner-main">

	<section class="p-smile-liner__mainvisual">
		<figure class="p-mainvisual__image">
			<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/mainvisual.jpg" alt="東京～高知・徳島間のビジネスや観光にスマイルライナーで出掛けよう！" decoding="async">
		</figure>
	</section>

	<section class="p-smile-liner__link">
		<ul class="p-link__list">
			<li class="p-link__item">
				<a href="#news">
					お知らせ
				</a>
			</li>
			<li class="p-link__item">
				<a href="#course">
					コース一覧
				</a>
			</li>
			<li class="p-link__item">
				<a href="#discount">
					各種割引について
				</a>
			</li>
			<li class="p-link__item">
				<a href="#destination">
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

	<section id="news" class="p-smile-liner__news">
		<div class="p-news__head">
			<h2 class="p-news__title">
				お知らせ
			</h2>
		</div>
		<div class="p-news__body">
			<?php
			$paged = (int) get_query_var('paged');
			$args = array(
				'posts_per_page' => 5,
				'paged' => $paged,
				'orderby' => 'post_date',
				'order' => 'DESC',
				'post_type' => 'post',
				'post_status' => 'publish',
			);
			$the_query = new WP_Query($args);
			if ($the_query->have_posts()) :
				while ($the_query->have_posts()) : $the_query->the_post();
			?>
					<a class="p-news__link" href="<?php the_permalink(); ?>">
						<span class="p-news__date">
							【<?php echo esc_html(get_the_date('20y/m/d')); ?>】
						</span>
						<p class="p-news__text">
							<?php echo esc_html(the_title()); ?>
						</p>
					</a>
			<?php endwhile;
			endif; ?>
		</div>
	</section>

	<section id="course" class="p-smile-liner__course">
		<div class="p-course__body">
			<figure class="p-course__image">
				<img class="u-sp-none" src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/course.png" alt="コース一覧" decoding="async">
				<img class="u-pc-none" src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/course-sp.png" alt="コース一覧" decoding="async">
			</figure>
			<div class="p-course__box">
				<ul class="p-course__list">
					<li class="p-course__item">
						<span class="blue">4列シート</span>
						<p>通常の観光バスと同じシートタイプです。</p>
					</li>
					<li class="p-course__item">
						<span class="blue">トイレ付</span>
						<p>トイレ付きの車両となります。</p>
					</li>
				</ul>
				<ul class="p-course__list2">
					<li class="p-course__item">
						<span class="pink">女性安心</span>
						<p>女性のお隣は必ず女性としますのでご安心ください。<br><br>（通路を隔てたお隣が異性になることはございます）</p>
					</li>
					<li class="p-course__item">
						<span class="green">充電設備</span>
						<p>座席にコンセント(USBタイプ)がございます。(一部車両)<br><br>
							未設置車両でもモバイルバッテリーを貸し出します。<br>
							※貸し出しには保証料として２千円をお預かりします。<br>
							（返却時にお返し致します）</p>
					</li>
					<li class="p-course__item">
						<span class="orange">Wi-Fi</span>
						<p>車内でつながるフリーWi-Fiあります。<br><br>(基本、無制限で使用可能)</p>
					</li>
				</ul>
			</div>
		</div>
	</section>

	<section id="discount" class="p-smile-liner__discount">
		<h2 class="p-discount__title">各種割引について</h2>
		<div class="p-discount__body">
			<div class="p-note__box">
				<p class="p-note__title">
					<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/note-icon.png" alt="" decoding="async">
					ご注意
					<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/note-icon.png" alt="" decoding="async">
				</p>
				<p class="p-note__text">
					※一部割引(ｷｬｯｼｭﾚｽ決済割･学生割･障がい者割)につきましては<br class="u-sp-none"><span>「発車オーライネット」での予約のみ</span>の特別割引です！<br>
					それ以外(楽天トラベル・高速バスドットコム)でのご予約分につきましては適用外となりますのでご注意下さい。
				</p>
			</div>
			<div class="p-discount__box">
				<p class="p-discount__text">
					<span class="green">小児割</span>片道<br><span class="large">2000円引</span>
				</p>
				<p class="p-discount__text2">
					3歳～小学生以下のお子様に適用<br>※障がい者割、学生割との併用不可
				</p>
			</div>
			<div class="p-discount__inner">
				<div class="p-discount__exclusive-banner">
					<h3 class="p-discount__subtitle">発車オーライネット限定割引！！</h3>
				</div>
				<!-- <div class="p-discount__box">
					<p class="p-discount__text">
						<span class="green">往復割<br>(2024年7月運行分まで)</span><span class="large">1000円引</span>
					</p>
					<p class="p-discount__text2">
						同一路線の往復利用・同時予約の場合に適用<br>
						往路便乗車翌日より10日以内に復路便を利用する場合に適用
					</p>
				</div> -->

				<div class="p-discount__box">
					<p class="p-discount__text">
						<span class="green">ｷｬｯｼｭﾚｽ決済割</span>片道<br><span class="large">300円引</span>
					</p>
					<p class="p-discount__text2">
						2024年9月運行分より開始！<br>
						<span class="red-text">※往復割は2024年7月運行分にて終了いたしました
						<br>※ご登録のクレジットカード・PayPay・D払いでのお支払いのみ適用となります（現金・コンビニ払いは適用外です）</span>
					</p>
				</div>

				<div class="p-discount__box">
					<p class="p-discount__text">
						<span class="green">学生割</span>片道<br><span class="large">1000円引</span>
					</p>
					<p class="p-discount__text2">
						<span>乗車時に学生証または、在学証明書を必ずお持ちください。</span><br>
						（確認できない場合、通常の運賃をお支払いいただきます）<br>
						※障がい者割、小児割との併用不可
					</p>
				</div>

				<div class="p-discount__box">
					<p class="p-discount__text">
						<span class="green">障がい者割</span>片道<br><span class="large">2000円引</span>
					</p>
					<p class="p-discount__text2">
						障がい者の方（身体障がい者/知的障がい者/精神障がい者/<br>
						児童福祉法の適用を受ける方）に適用<br>
						乗車時に障害者手帳または療育手帳をご提示いただきます。<br><br>

						付添人（介護人）につきましては、同割引適用<br>
						（ご予約の際は、障がい者割を選択してください）<br>
						※ただし、当社において付添人を必要と認める場合に限ります<br>
						※小児割、学生割との併用不可
					</p>
				</div>
			</div>
		</div>
	</section>

	<section id="destination" class="p-smile-liner__destination">
		<h2 class="p-destination__title">発着地</h2>
		<div class="p-destination__body js-tab-menu c-tab__menu">
			<ul class="c-tab__list">
				<li id="js-menu" class="c-tab green js-tab is-active">桟橋（高知駅前観光本社）</li>
				<li class="c-tab green js-tab">はりまや橋観光バスターミナル(2番のりば)</li>
				<li class="c-tab green js-tab">高知駅バスターミナル(北口6番のりば)</li>
				<li class="c-tab green js-tab">徳島駅前(市バスターミナル1番のりば)</li>
				<li class="c-tab blue js-tab">バスタ新宿（新宿駅南口）<br>高速バスおりば(3階)/高速バスのりば(4階)</li>
				<li class="c-tab blue js-tab">バスターミナル東京八重洲(東京ミッドタウンB2F)</li>
				<li class="c-tab blue js-tab">東京ディズニーランド・バスターミナル・ウエスト</li>
			</ul>
			<div class="c-tab__body">
				<!-- 桟橋（高知駅前観光本社） -->
				<div id="menu" class="c-panel js-panel is-show">
					<div id="map_canvas1" class="map_canvas"></div>
				</div>
				<!-- はりまや橋観光バスターミナル -->
				<div class="c-panel js-panel">
					<div id="map_canvas2" class="map_canvas"></div>
				</div>
				<!-- JR高知駅北口バスターミナル6番乗り場 -->
				<div class="c-panel js-panel">
					<div id="map_canvas3" class="map_canvas"></div>
				</div>
				<!-- JR徳島駅 市バスターミナル1番乗り場 -->
				<div class="c-panel js-panel">
					<div id="map_canvas4" class="map_canvas"></div>
				</div>
				<!-- バスタ新宿　4F高速バス乗り場（新宿駅南口） -->
				<div class="c-panel js-panel">
					<div id="map_canvas5" class="map_canvas"></div>
				</div>
				<!-- バスターミナル東京八重洲 -->
				<div class="c-panel js-panel">
					<div id="map_canvas6" class="map_canvas"></div>
				</div>
				<!-- 東京ディズニーランド・バスターミナル・ウエスト -->
				<div class="c-panel js-panel">
					<div id="map_canvas7" class="map_canvas"></div>
				</div>
			</div>
		</div>
	</section>

	<section id="bus" class="p-smile-liner__bus">
		<img class="smile-liner" src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/smile-liner.png" alt="SMILE LINER" decoding="async">
		<img class="smile-liner2" src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/smile-liner2.png" alt="SMILE LINER" decoding="async">
		<div class="p-bus__box">
			<h2 class="p-bus__title">
				<span>高速バス車両について</span>
			</h2>
			<figure class="p-bus__image">
				<figcaption>4列ゆったりシート・トイレ付（後方トイレタイプ）</figcaption>
				<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/bus-image.jpg" alt="バス外観イメージ" decoding="async">
			</figure>
			<figure class="p-bus__image02">
				<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/bus-image02.png" alt="バス内装イメージ" decoding="async">
			</figure>
			<figure class="p-bus__image03">
				<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/bus-image03.png" alt="バス内装イメージ" decoding="async">
			</figure>
			<p class="p-bus__text">
				バス外観・内装・配置等のイメージは一例です。<br>
				実際とは異なる場合があります。<br class="u-pc-none">予めご了承ください。
			</p>
		</div>
		<div class="p-bus__box">
			<h2 class="p-bus__title">
				<span>アメニティ</span>
			</h2>
			<figure class="p-amenities__image">
				<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/amenities-image.png" alt="アメニティグッズ" decoding="async">
			</figure>
		</div>
		<div class="p-bus__box">
			<h2 class="p-bus__title seat">
				<span>座席表</span>
			</h2>
			<figure class="p-seat__image">
				<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/seat-image.png" alt="座席表" decoding="async">
			</figure>
		</div>
	</section>

	<section id="flow" class="p-smile-liner__flow">
		<h2 class="p-flow__title">予約の流れ<span>高速バス予約サイト「発車オ～ライネット」による<br>バスの予約から発券、乗車までの流れをご紹介します。</span></h2>
		<div class="p-flow__body">
			<div class="p-flow__box">
				<h3 class="p-flow__head">
					<span>1</span>バスの予約をする
				</h3>
				<div class="p-flow__inner">
					<p class="p-flow__text blue">
						ご乗車日時のお間違えのないようにご予約ください。
					</p>
				</div>
			</div>
			<div class="p-flow__box">
				<h3 class="p-flow__head">
					<span>2</span>予約内容の確認
				</h3>
				<div class="p-flow__inner">
					<p class="p-flow__text blue">
						予約確認メールでご予約内容をご確認ください。
					</p>
					<p class="p-flow__text">
						予約確認メールが届いていない場合は、<br>
						マイページの「予約一覧」よりメールの再送信が可能です。<br>
						予約取得時とは異なるメールアドレスに送信することも可能ですのでご活用ください。
					</p>
				</div>
			</div>
			<div class="p-flow__box">
				<h3 class="p-flow__head">
					<span>3</span>運賃のお支払い
				</h3>
				<div class="p-flow__inner">
					<p class="p-flow__text blue">
						購入期限までに決められた場所で乗車券を購入してください。
					</p>
					<p class="p-flow__text">
						発車オーライネットでは様々なバス会社の路線・便を取り扱っており、乗車券の購入方法も便によって異なります。<br>
						ご予約いただきました便がどの購入方法に対応しているかはご予約時に送信しております「予約確認メール」に詳しい記載があります。
					</p>
					<p class="p-flow__text red">
						ご購入履歴や受領書等はご乗車するまでお持ちください。
					</p>
				</div>
			</div>
			<div class="p-flow__box">
				<h3 class="p-flow__head">
					<span>4</span>乗車地へ行く
				</h3>
				<div class="p-flow__inner">
					<p class="p-flow__text blue">
						ご乗車当日は出発時間に遅れないようにご乗車地までお越しください。
					</p>
					<p class="p-flow__text">
						バスは定刻で発車いたします。<br>
						乗車時間（出発時間）を過ぎてしまいますと<br class="u-sp-none">
						乗車券は無効となってしまいますのでご注意ください。
					</p>
					<p class="p-flow__text">
						乗車時に乗務員へ<span class="red">「ご予約時に登録された氏名」</span>をお伝えください。
					</p>
					<p class="p-flow__text red">
						学生割引・障がい者割引をご利用のお客様は、<br class="u-sp-none">手帳等の証明出来るものを併せてご提示ください。

					</p>
					<p class="p-flow__text">
						事前のご連絡なく乗車されなかった場合の払い戻しは<br class="u-sp-none">出来ませんのでご了承ください。
					</p>
				</div>
			</div>
		</div>
	</section>

	<section id="cancel" class="p-smile-liner__cancel">
		<h2 class="p-cancel__title">キャンセルポリシー</h2>
		<div class="p-cancel__body">
			<div class="p-cancel__box">
				<span class="p-cancel__head">クレジットカード決済の場合</span>
				<p class="p-cancel__text">
					発車オーライネットのマイページより手続きをお願い致します。
				</p>
				<p class="p-cancel__text">
					※クレジットカード会社様によって締め日が異なりますので、<br class="u-sp-none">お知りになりたい場合は直接カード会社様へお問合せの上ご確認をお願いします。
				</p>
			</div>
			<div class="p-cancel__box">
				<span class="p-cancel__head">コンビニ支払いの場合</span>
				<p class="p-cancel__text">
					決済後の返金処理につきましてはウェルネット(収納代行サービス)での対応となります。<br>
					お電話での申請は0570-046-046(ウェルネット運営センター／9:00～18:00)へお願いします。<br>
					営業時間外の場合でもWebからの払い戻し申請も可能です。(24時間いつでも可能)
				</p>
				<p class="p-cancel__text">
					<a class="p-cancel_btn" href="https://support-receive-ticket.busmori-web.jp/hc/ja/articles/4406981587609-%E9%AB%98%E9%80%9F%E3%83%90%E3%82%B9%E4%B9%97%E8%BB%8A%E5%88%B8%E3%81%AE%E6%89%95%E6%88%BB%E5%B0%82%E7%94%A8%E3%83%9A%E3%83%BC%E3%82%B8" target="_blank"><span class="cancel">コンビニ支払いキャンセルはこちら</span></a>
				</p>

				<p class="p-cancel__text">
					注1)乗車券面に「ウェルネット」と記載してある事をご確認下さい｡<br>
					注2)取消料とは別に振込手数料として別途500円(税抜)が掛かります｡<br>
					注3)店頭窓口での払戻しは行えません。
				</p>
			</div>
			<div class="p-cancel__box">
				<span class="p-cancel__head white">取消料について</span>
				<table class="p-cancel__table">
					<tr>
						<th>取消日</th>
						<td>乗車日の<br>8日前まで</td>
						<td>7日前～<br>2日前</td>
						<td>前日</td>
						<td>当日<br>（出発前）</td>
						<td>当日<br>（出発後）</td>
					</tr>
					<tr>
						<th>取消料</th>
						<td>無料</td>
						<td>30％</td>
						<td>40％</td>
						<td>50％</td>
						<td>100％</td>
					</tr>
				</table>
			</div>
		</div>
	</section>

	<section id="emergency" class="p-smile-liner__emergency">
		<div class="p-emergency__body">
			<h2 class="p-emergency__title">
				当日の緊急連絡先について<span>※各出発30分前より繋がります</span>
			</h2>
			<table class="p-emergency__table">
				<tr>
					<th>高知(徳島)発</th>
					<td>080-2990-7272</td>
				</tr>
				<tr>
					<th>東京発</th>
					<td>090-5913-8200</td>
				</tr>
			</table>
			<p class="p-emergency__text">
				※出発当日のキャンセルや出発当日に関するお問い合わせダイヤルとなっております。<br>
				<span>(当日の集合場所についてのお問い合わせは出来かねます。必ずご自身で事前にご確認の上、<br class="u-sp-none">ご集合いただきますようお願い申し上げます。)</span>
			</p>
			<p class="p-emergency__text">
				※尚、緊急連絡先は乗務員に直接繋がりますが、<br class="u-sp-none">場合によっては接客中により繋がらない場合がございます。予めご了承願います。
			</p>
		</div>
	</section>

</main>

<?php get_footer(); ?>