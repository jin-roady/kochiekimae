<?php get_header(); ?>
			<div id="content">
				<div id="slider">
					<div class="slick-box">
                                                <!-- <div><a target="_blank" rel="noopener noreferrer" href="./pdf/ryusoba.pdf"><img src="./images/ryusoba_2.jpg" alt="竜とそばかすの姫 聖地巡礼ツアー"/></a></div>
                                                <div><img src="./images/top-slider01.png" alt=""/></div>
						<div><a target="_blank" rel="noopener noreferrer" href="./pdf/ryusoba.pdf"><img src="./images/ryusoba_2.jpg" alt="竜とそばかすの姫 聖地巡礼ツアー"/></a></div>-->
						<div><img src="./images/top-slider02.png" alt=""/></div>
						<div><img src="./images/top-slider03.png" alt=""/></div>
						<!--<div><img src="./images/top-slider04.png" alt=""/></div>
                                                <div><img src="./images/top-slider06.png" alt=""/></div>-->
					</div>
					<div id="slide-nav">
					  <div id="slide-nav-inner"></div>
					</div>
				</div>
				<div id="inner-content" class="wrap cf">
						<div id="head-image"></div>
						<main id="main" class="m-all t-2of3 d-2col cf" role="main">
							<section id="section01" class="entry-content cf">
								<p class="top-title">高知の貸切バス、送迎バスは、安全と安心の高知駅前観光へ</p>
								<p>「高知で最も古いバス会社」のひとつとして、地元高知で創業70年以上の信頼と実績。<br />
									安全なバス運行はもちろん、お客様に安心と快適な接客サービスを提供いたします。
								</p>
							</section>
							<section id="section-news" class="entry-content cf">
								<h3 style="color:black;margin:0">最新情報</h3>
								<hr style="margin:0 0 15px">
								<div class="tab-control" style="height:263px">
								<?php
									$checked = 'checked';
									foreach($news_kinds as $kind => $kind_name){ ?>
									<label>
										<input name="tab" type="radio" <?= $checked ?>><span class="<?= $kind ?>"><?= $kind_name ?></span>
										<ol class="<?= $kind ?>" style="margin-top:0.5em">
											<?php
												$result = news_query($kind);
												if(!$result->have_posts()){	?>
													<li><p>新しいお知らせはありません</p></li>	<?php
												} else {
													$count = 3;
													while($count >0 && $result->have_posts()){
														$count--;
														$result->the_post();	?>
														<li>
															<div>
																<?= news_kind_html($post) ?>
																【<?php the_time( 'Y/m/d' ); ?>】
																<a href="<?= the_permalink(); ?>">
																	<?php the_title(); ?>
																</a>
															</div>
														</li>	<?php
													}
												}
											?>
										</ol>
									</label>
								<?php
										$checked = '';
									}
								?>
								</div>
							</section>
							<section id="section02" class="entry-content cf">
								<div id="top01">
									<a href="<?php echo esc_url( home_url('/reasons/') ); ?>"><img src="./images/top_01.png" alt="高知駅前観光バスが選ばれる理由" /></a>
									<a href="<?php echo esc_url( home_url('/flow/') ); ?>"><img src="./images/top_02.png" alt="ご利用の流れ" /></a>
								</div>
								<hr>
								<div class="flex f-between">
									<div class="top-flex">
										<div>
											<a href="<?php echo esc_url( home_url('/bus/') ); ?>"><img src="./images/top_03.png" alt="バス車両の案内／料金" /></a>
											<p>大型バス、中型バスなど貸切バスが充実。<br />内装、座席配置、各種装備もチェック！</p>
										</div>
									</div>
									<div class="top-flex">
										<div>
											<a href="<?php echo esc_url( home_url('/safety/') ); ?>"><img src="./images/top_04.png" alt="安全・安心の取り組み" /></a>
											<p>お客様の安全と安心を守るのが私たちの仕事。<br />安全を約束する当社の取り組みとは・・・</p>
										</div>
									</div>
								</div>
								<div class="flex f-between">
									<div class="top-flex">
										<div>
											<a href="<?php echo esc_url( home_url('/staff/') ); ?>"><img src="./images/top_05.png" alt="運転手・スタッフのご紹介" /></a>
											<p>安全運転と笑顔の接客サービスを大切に、<br />私たちが皆様のご利用をお待ちしています。</p>
										</div>
									</div>
									<div class="top-flex">
										<div>
											<a href="<?php echo esc_url( home_url('/airportbus/') ); ?>"><img src="./images/top_06.png" alt="高知駅～高知空港連絡バス" /></a>
											<p>高知駅と高知龍馬空港を結ぶ空港連絡バス。<br />時刻表、所要時間、バス乗り場はコチラ！</p>
										</div>
									</div>
								</div>
								<hr>
								<div>
									<a href="<?php echo esc_url( home_url('/smile-liner/') ); ?>"><img src="./images/top_07.png" alt="東京行き高速バススマイルライナー" /></a>
									<p>高知・徳島と東京間を高速路線バスで快適移動！<br />スマイルライナーのホームページで詳しくご案内します。</p>
								</div>
								<hr>
								<div>
									<a href="<?php echo esc_url( home_url('/sommeil-profond/') ); ?>"><img src="./images/top_12.png" alt="上下移動式の新型リクライニングシート" /></a>
									<p>バス専用新型フラットシート！</p>
								</div>
								
							</section> <?php // end article section ?>

						</main>

						<?php get_sidebar(); ?>

				</div>

			</div>
<?php get_footer(); ?>