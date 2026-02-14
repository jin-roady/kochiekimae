<?php
/*
 Template Name:ご利用の流れ
 */
?>

<?php get_header(); ?>

			<div id="content">
				<div id="head-image">
					<h1><img src="./images/02_flow_top.jpg" alt="ご利用の流れ" /></h1>
				</div>
				<div id="inner-content" class="wrap cf">
					<main id="main" class="m-all t-2of3 d-2col cf" role="main">
						<section id="section01" class="entry-content cf">
							<h2>高知駅前観光のバスをご利用いただく皆様へ<br />ご利用の流れを説明します</h2>
							<div id="all-flow" class="flex f-between">
								<div><a href="#step1"><img src="./images/flow-step1.png" alt="お問合せ・お見積り依頼" /></a></div>
								<div><a href="#step2"><img src="./images/flow-step2.png" alt="行程・見積書の作成" /></a></div>
								<div><a href="#step3"><img src="./images/flow-step3.png" alt="ご予約・ご注文" /></a></div>
								<div><a href="#step4"><img src="./images/flow-step4.png" alt="準備・変更に対応" /></a></div>
								<div><a href="#step5"><img src="./images/flow-step5.png" alt="ご出発" /></a></div>
								<div><a href="#step6"><img src="./images/flow-step6.png" alt="ご帰着" /></a></div>
								<div><a href="#step7"><img src="./images/flow-step7.png" alt="お支払い" /></a></div>
							</div>
							<div id="flow-steps">
								<div id="step1" class="flex item">
									<div class="flex">
										<div>
											<div>
												<img src="./images/step1-icon.png" alt="お問合せ・お見積り依頼" />
												<p>お問合せ<br />お見積り依頼</p>
											</div>
										</div>
										<div><img src="./images/step1-photo.png" alt="photo1" /></div>
									</div>
									<div>
										<h4>ご相談、ご要望を承ります。まずは安心してご連絡ください</h4>
										<p>
											「初めてバスを借りる方」、「いろいろと相談したい方」、「まだ予定が決まらない方」も、まずは一度、お電話又はメールでご連絡ください。貸切バスの料金は、バスの種類（大型バス、中型バスなど）、走行距離、ご利用時間、ご利用日によって異なります。お客様のご希望を十分に伺って、「最適な提案（行程・見積）」をさせていただきます。事前にご連絡いただければ、ご来社いただいての細かいご相談も承ります。
										</p>
										<div class="contact flex">
											<div><img src="./images/contact-tel.png" alt="お電話" /></div>
											<div><a href="<?php echo esc_url( home_url('/contact/') ); ?>"><img src="./images/contact-mail.png" alt="メール" /></a></div>
										</div>
										<div class="contact flex">
											<div><a href="./images/unchin_ryoukin.pdf"><img src="./images/unchin_ryoukin.png" alt="貸切バス運賃・料金表" /></a></div>
										</div>
										
									</div>
								</div>
								<div id="step2" class="flex item">
									<div class="flex">
										<div>
											<div>
												<img src="./images/step2-icon.png" alt="行程・見積書の作成" />
												<p>行程<br />見積書の作成</p>
											</div>
										</div>
										<div><img src="./images/step2-photo.png" alt="photo2" /></div>
									</div>
									<div>
										<h4>バスの運行ルートも料金も、私たちプロにお任せください</h4>
										<p>
											日帰りや宿泊のバス旅行、短距離・短時間の送迎バスなど、お客様のご要望に沿って、行程と見積書を作成します。行きたい場所」、「食べたいお食事」、「泊まりたい宿」など、何なりとご希望をお伝えください。高知駅前観光と高知駅前トラベル（旅行業）の経験と企画力で、お客様のご期待に応えます。
										</p>
									</div>
								</div>
								<div id="step3" class="flex item">
									<div class="flex">
										<div>
											<div>
												<img src="./images/step3-icon.png" alt="ご予約・ご注文" />
												<p>ご予約<br />ご注文</p>
											</div>
										</div>
										<div><img src="./images/step3-photo.png" alt="photo3" /></div>
									</div>
									<div>
										<h4>ご予約前には、納得できるまでご確認いただけます</h4>
										<p>
											行程とお見積書をご覧いただき、ご満足いただけましたら、正式にご予約（ご注文）をお願いします。もし疑問点やご質問があれば、わかりやすく丁寧に説明いたします。ご予約確定後、「運送引受書」の取り交わしをさせていただきます。ご予約内容の変更はいつでも可能ですが、走行距離やご利用時間の増加によって追加料金が発生することがあります。また、予約取り消しの場合はキャンセル料金をいただくこともございます。
										</p>
										＜キャンセル料金について＞
										<div class="table">
											<div class="table-row th">
												<div class="table-cell">配車日</div>
												<div class="table-cell">14日前〜8日前まで</div>
												<div class="table-cell">7日前〜24時間前まで</div>
												<div class="table-cell">24時間前以降</div>
											</div>
											<div class="table-row">
												<div class="table-cell"></div>
												<div class="table-cell per20">所定の運賃及び料金の<br /><span>20%</span> に相当する金額</div>
												<div class="table-cell"></div>
												<div class="table-cell"></div>
											</div>
											<div class="table-row">
												<div class="table-cell"><span class="title">キャンセル料金</span></div>
												<div class="table-cell"></div>
												<div class="table-cell per30">所定の運賃及び料金の<br /><span>30%</span> に相当する金額</div>
												<div class="table-cell"></div>
											</div>
											<div class="table-row">
												<div class="table-cell"></div>
												<div class="table-cell"></div>
												<div class="table-cell"></div>
												<div class="table-cell per50">所定の運賃及び料金の<br /><span>50%</span> に相当する金額</div>
											</div>
										</div>
									</div>
								</div>
								<div id="step4" class="flex item">
									<div class="flex">
										<div>
											<div>
												<img src="./images/step4-icon.png" alt="準備・変更に対応" />
												<p>準備<br />変更に対応</p>
											</div>
										</div>
										<div><img src="./images/step4-photo.png" alt="photo4" /></div>
									</div>
									<div>
										<h4>お客様のご利用日に向けて、私たちが準備に動きます</h4>
										<p>
											「事前の準備を万全に！」との思いで、お客様とお約束した様々な手配と確認を行います。何か変更のご希望があった場合もご遠慮なくご連絡ください。お客様のご利用が、より安全で快適なものとなるように、担当スタッフと運転手は、しっかりと打ち合わせをいたします。
										</p>
									</div>
								</div>
								<div id="step5" class="flex item">
									<div class="flex">
										<div>
											<div>
												<img src="./images/step5-icon.png" alt="ご出発" />
												<p>ご出発<br />いってらっしゃい！</p>
											</div>
										</div>
										<div><img src="./images/step5-photo.png" alt="photo5" /></div>
									</div>
									<div>
										<h4>高知駅前観光に任せたら、安心して当日を迎えられます</h4>
										<p>
											出発日を迎えたら、予定時刻に合わせて、高知駅前観光のバスがご指定場所に参ります。きれいに洗車したバス、「おはようございます！」の元気なご挨拶でお客様をお迎えします。代表者様（幹事様など）との最終の確認や打ち合わせもさせていただきます。皆さん、笑顔でご出発いただけます。
										</p>
									</div>
								</div>
								<div id="step6" class="flex item">
									<div class="flex">
										<div>
											<div>
												<img src="./images/step6-icon.png" alt="ご帰着" />
												<p>ご帰着<br />おかえりなさい！</p>
											</div>
										</div>
										<div><img src="./images/step6-photo.png" alt="photo6" /></div>
									</div>
									<div>
										<h4>皆様にご満足いただけるバスのご利用となりました</h4>
										<p>
											安全と安心のバス運行で、ご指定場所に帰って参ります。高知駅前観光は、最後のお客様をお見送りするまで、気持ちを緩めることなく、責任を持って対応いたしますので、どうぞご安心ください。いつの日か、またご利用いただけることが、私たちの願いであり、一番の喜びです。
										</p>
									</div>
								</div>
								<div id="step7" class="flex item">
									<div class="flex">
										<div>
											<div>
												<img src="./images/step7-icon.png" alt="お支払い" />
												<p>お支払い</p>
											</div>
										</div>
										<div><img src="./images/step7-photo.png" alt="photo7" /></div>
									</div>
									<div>
										<h4>これからも高知駅前観光をどうぞご指名ください</h4>
										<p>
											バスのご利用が終わりましたら、ご請求書をお送りします。所定のお支払い期日までに、銀行振り込みにてお支払いをお願いいたします。ご利用いただきありがとうございました。
										</p>
									</div>
								</div>
							</div>
						</section>
						
					</main>

					<?php get_sidebar(); ?>

				</div>
			</div>

<?php get_footer(); ?>
