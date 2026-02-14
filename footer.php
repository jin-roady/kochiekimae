			<footer class="footer" role="contentinfo">
				<div class="outer-footer">
					<div id="inner-footer" class="wrap cf flex">
						<div class="footer-info">
							<div><a href="<?php echo home_url(); ?>"><img src="<?php echo get_template_directory_uri() . '/'; ?>library/images/f_logo.png" alt="" /></a></div>
							<div>
								<p>〒781-8010<br />高知県高知市桟橋通5丁目1番57号</p>
							</div>
						</div>
						<div>
							<ul>
								<li><a href="<?php echo esc_url(home_url('/reasons/')); ?>">選ばれる理由</a></li>
								<li><a href="<?php echo esc_url(home_url('/flow/')); ?>">ご利用の流れ</a></li>
								<li><a href="<?php echo esc_url(home_url('/bus/')); ?>">バス車両の案内</a></li>
								<li><a href="<?php echo esc_url(home_url('/safety/')); ?>">安全・安心の取り組み</a>
									<ul>
										<li><a href="<?php echo esc_url(home_url('/safetypolicy/')); ?>">安全方針</a></li>
									</ul>
								</li>
								<li><a href="<?php echo esc_url(home_url('/airportbus/')); ?>">空港連絡バス(高知駅⇔高知龍馬空港)</a>
									<ul>
										<li><?php footer_disp_timetable(); ?></li>
									</ul>
								</li>
							</ul>
						</div>
						<div>
							<ul>
								<li><a href="<?php echo esc_url(home_url('/staff/')); ?>">運転手・スタッフの紹介</a></li>
								<li><a href="<?php echo esc_url(home_url('/contact/')); ?>">ご相談・お問い合わせ</a></li>
								<li><a href="<?php echo esc_url(home_url('/contact_02/')); ?>">お見積り</a></li>
								<li><a href="<?php echo esc_url(home_url('/recruit/')); ?>">求人・採用情報</a></li>
								<li><a href="<?php echo esc_url(home_url('/company/')); ?>">会社紹介</a></li>
							</ul>
						</div>
					</div>
				</div>

			</footer>

			</div>

			<?php if (is_page('smile-liner') || is_single()) : ?>
				<a href="https://secure.j-bus.co.jp/hon/RouteList/List?uncd=3905&name=%E9%AB%98%E7%9F%A5%E9%A7%85%E5%89%8D%E8%A6%B3%E5%85%89" target="_blank" class="smile-liner-contactBtn">
					<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/contactBtn.png" alt="ご予約はこちら" decoding="async">
				</a>
				<a href="#" class="smile-liner-topBtn">
					<img src="<?php echo get_template_directory_uri(); ?>/smile-liner/images/topBtn.png" alt="TOPに戻る" decoding="async">
				</a>
				<a href="#" class="topBtn" id="topBtn" style="display: none;">TOP</a>
			<?php else : ?>
				<a href="#" class="topBtn" id="topBtn" style="display: none;">TOP</a>
			<?php endif; ?>

			<?php // all js scripts are loaded in library/bones.php 
			?>
			<?php wp_footer(); ?>
			</body>

			<?php if (is_page('smile-liner')) : ?>
				<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCAZOJpIXcJiHdh29zWMACPKxaqYqkAwgE&callback=initMap" async defer></script>
				<script>
					jQuery(function($) {
						$('.js-tab').click(function() {
							// クリックした要素の先祖要素の中で、classの値がgroupの要素を取得
							const group = $(this).parents('.js-tab-menu');
							group.find('.is-active').removeClass('is-active');
							$(this).addClass('is-active');
							group.find('.is-show').removeClass('is-show');
							// クリックしたタブからインデックス番号を取得
							const index = $(this).index();
							// クリックしたタブと同じインデックス番号をもつコンテンツを表示
							group.find(".js-panel").eq(index).addClass('is-show');
						});
					});

					function initMap() {
						// 桟橋（高知駅前観光本社）
						var loc1 = {
							lat: 33.53948489482475,
							lng: 133.54896117472143
						};
						// はりまや橋観光バスターミナル
						var loc2 = {
							lat: 33.55924075790412,
							lng: 133.54559951087586
						};
						// JR高知駅北口バスターミナル6番乗り場
						var loc3 = {
							lat: 33.56752654567284,
							lng: 133.54438436399664
						};
						// JR徳島駅 市バスターミナル1番乗り場
						var loc4 = {
							lat: 34.07363189663493,
							lng: 134.5509017841823
						};
						// バスタ新宿　4F高速バス乗り場（新宿駅南口）
						var loc5 = {
							lat: 35.68848874745245,
							lng: 139.7005844293048
						};
						// バスターミナル東京八重洲
						var loc6 = {
							lat: 35.67910871461342,
							lng: 139.7687192968802
						};
						// 東京ディズニーランド・バスターミナル・ウエスト
						var loc7 = {
							lat: 35.633277106113994,
							lng: 139.87678601169452
						};
						//アイコンの画像パス
						var path = "<?php echo get_template_directory_uri(); ?>";

						// 桟橋（高知駅前観光本社）
						var map1 = new google.maps.Map(document.getElementById('map_canvas1'), {
							zoom: 18,
							center: loc1,
							mapTypeId: 'roadmap'
						});
						var marker = new google.maps.Marker({
							position: loc1,
							map: map1,
							icon: new google.maps.MarkerImage(
								'<?php echo esc_url(get_theme_file_uri('/smile-liner/images/map-icon.png')); ?>', //マーカー画像URL
								new google.maps.Size(80, 88), //マーカー画像のサイズ
								new google.maps.Point(0, 0), //マーカー画像表示の起点（変更しない）
								new google.maps.Point(37, 90) //マーカー位置の調整
							),
						});

						// はりまや橋観光バスターミナル
						var map2 = new google.maps.Map(document.getElementById('map_canvas2'), {
							zoom: 18,
							center: loc2,
							mapTypeId: 'roadmap'
						});
						var marker2 = new google.maps.Marker({
							position: loc2,
							map: map2,
							icon: new google.maps.MarkerImage(
								'<?php echo esc_url(get_theme_file_uri('/smile-liner/images/map-icon.png')); ?>', //マーカー画像URL
								new google.maps.Size(80, 88), //マーカー画像のサイズ
								new google.maps.Point(0, 0), //マーカー画像表示の起点（変更しない）
								new google.maps.Point(33, 86) //マーカー位置の調整
							),
						});

						// JR高知駅北口バスターミナル6番乗り場
						var map3 = new google.maps.Map(document.getElementById('map_canvas3'), {
							zoom: 18,
							center: loc3,
							mapTypeId: 'roadmap'
						});
						var marker3 = new google.maps.Marker({
							position: loc3,
							map: map3,
							icon: new google.maps.MarkerImage(
								'<?php echo esc_url(get_theme_file_uri('/smile-liner/images/map-icon.png')); ?>', //マーカー画像URL
								new google.maps.Size(80, 88), //マーカー画像のサイズ
								new google.maps.Point(0, 0), //マーカー画像表示の起点（変更しない）
								new google.maps.Point(33, 86) //マーカー位置の調整
							),
						});

						// JR徳島駅 市バスターミナル1番乗り場
						var map4 = new google.maps.Map(document.getElementById('map_canvas4'), {
							zoom: 18,
							center: loc4,
							mapTypeId: 'roadmap'
						});
						var marker4 = new google.maps.Marker({
							position: loc4,
							map: map4,
							icon: new google.maps.MarkerImage(
								'<?php echo esc_url(get_theme_file_uri('/smile-liner/images/map-icon.png')); ?>', //マーカー画像URL
								new google.maps.Size(80, 88), //マーカー画像のサイズ
								new google.maps.Point(0, 0), //マーカー画像表示の起点（変更しない）
								new google.maps.Point(33, 86) //マーカー位置の調整
							),
						});

						// バスタ新宿　4F高速バス乗り場（新宿駅南口）
						var map5 = new google.maps.Map(document.getElementById('map_canvas5'), {
							zoom: 18,
							center: loc5,
							mapTypeId: 'roadmap'
						});
						var marker5 = new google.maps.Marker({
							position: loc5,
							map: map5,
							icon: new google.maps.MarkerImage(
								'<?php echo esc_url(get_theme_file_uri('/smile-liner/images/map-icon.png')); ?>', //マーカー画像URL
								new google.maps.Size(80, 88), //マーカー画像のサイズ
								new google.maps.Point(0, 0), //マーカー画像表示の起点（変更しない）
								new google.maps.Point(33, 86) //マーカー位置の調整
							),
						});

						// バスターミナル東京八重洲
						var map6 = new google.maps.Map(document.getElementById('map_canvas6'), {
							zoom: 18,
							center: loc6,
							mapTypeId: 'roadmap'
						});
						var marker6 = new google.maps.Marker({
							position: loc6,
							map: map6,
							icon: new google.maps.MarkerImage(
								'<?php echo esc_url(get_theme_file_uri('/smile-liner/images/map-icon.png')); ?>', //マーカー画像URL
								new google.maps.Size(80, 88), //マーカー画像のサイズ
								new google.maps.Point(0, 0), //マーカー画像表示の起点（変更しない）
								new google.maps.Point(33, 86) //マーカー位置の調整
							),
						});

						// 東京ディズニーランド・バスターミナル・ウエスト
						var map7 = new google.maps.Map(document.getElementById('map_canvas7'), {
							zoom: 18,
							center: loc7,
							mapTypeId: 'roadmap'
						});
						var marker7 = new google.maps.Marker({
							position: loc7,
							map: map7,
							icon: new google.maps.MarkerImage(
								'<?php echo esc_url(get_theme_file_uri('/smile-liner/images/map-icon.png')); ?>', //マーカー画像URL
								new google.maps.Size(80, 88), //マーカー画像のサイズ
								new google.maps.Point(0, 0), //マーカー画像表示の起点（変更しない）
								new google.maps.Point(33, 86) //マーカー位置の調整
							),
						});

					}
				</script>

			<?php else : ?>
			<?php endif; ?>

			</html> <!-- end of site. what a ride! -->