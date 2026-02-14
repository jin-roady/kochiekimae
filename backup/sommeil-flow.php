<?php
/*
Template Name: new-Sommeil　profond　LP-flow
*/
?>


<!DOCTYPE html>
<html lang="ja" class="lp">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sommeil-flow</title>
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/css/custom-style.css">
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/smile-liner/css/style.css">

  <!-- Google font -->
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?> id="body">
<?php if (!false) : // ここを変更してパスワード制限を解除 ?>
    <div class="lp__wrapper">
      <div class="lp-top-line"></div>
      <!-- ========================================
        #header
        ======================================== -->
      <header class="lp-header">
        <h1 class="lp-header__logo">
          <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/logo.png')); ?>" alt="株式会社高知駅前観光">
        </h1>
        <a class="lp-header__mail" href="<?php echo esc_url(home_url('./new-sommeil-profond/#contact')); ?>">
          <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-header-mail-img.png')); ?>" alt="お問合せフォームへ">
        </a>

      </header>

      <section class="flow-top">
        <div class="flow-top__inner">
          <h2 class="flow-top__ttl">
            Sommeil profond
          </h2>
          <p class="flow-top__desc">
            予約から乗車まで
          </p>
        </div>
      </section>

      <section class="sp-flow-info reserve-info">
        <div class="sp-flow-info__inner">
          <h2 class="sp-flow-info__title">予約情報</h2>
          <div class="sp-flow-info__box">
            <h3 class="sp-flow-info__heading"><span class="sp-flow-info__highlight">～予約開始日～</span></h3>
            <h3 class="sp-flow-info__heading"><span class="sp-flow-info__highlight">2025年2月7日(金)12:00～</span></h3>
          </div>
          <div class="sp-flow-info__box">
          <h3 class="sp-flow-info__heading"><span class="sp-flow-info__highlight_blue">～販売価格～</span></h3>
          <h3 class="sp-flow-info__heading"><span class="sp-flow-info__highlight_blue">片道：7300円(高知⇔東京区間)</span></h3>
            <p class="sp-flow-info__note">価格は期間限定のものであり、予告なく変更となる場合があります。</p>
          </div>
          <div class="sp-flow-info__box">
            <h3 class="sp-flow-info__heading">～予約について～</h3>
            <p class="sp-flow-info__text">予約･購入は <a href="https://secure.j-bus.co.jp/hon" target="_blank">【発車オ～ライネット】</a> 限定となります。</p>
            <p class="sp-flow-info__note">※電話･窓口予約、上記以外でのネット販売は一切致しません。<br>※予約前に乗車する際の【注意事項】を必ずご確認の上ご予約をお願いします。</p>
          </div>
          <div class="sp-flow-info__box">
            <h3 class="sp-flow-info__heading">～運行日程(※週1回/往復便)～</h3>
            <ul class="sp-flow-info__list">
              <li>3月4日(火)高知発・3月5日(水)東京発</li>
              <li>3月11日(火)高知発・3月12日(水)東京発</li>
              <li>3月18日(火)高知発・3月19日(水)東京発</li>
              <li>3月25日(火)高知発・3月26日(水)東京発</li>
            </ul>
            <p class="sp-flow-info__note">※運行ルート：高知－徳島(経由)－東京(TDL)間</p>
            <p class="sp-flow-info__note">※詳細な各停留所･各発着時刻については予約時にご確認下さい。</p>
            <p class="sp-flow-info__note">※4月以降の運行日につきましては随時更新致します。</p>
          </div>
        </div>
      </section>
      
      <section class="sp-flow-info">
  <div class="sp-flow-info__inner">
    <h2 class="sp-flow-info__title">注意事項</h2>
    <p class="sp-flow-info__text">
      ソメイユプロフォンは今までにないカタチの座席です。
      必ず以下の各注意事項およびQ&Aをご確認の上、
      ご予約をお願いいたします。
    </p>
    <a class="sp-flow-info__link" 
       href="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/sommeil_profond_caution.pdf')); ?>" 
       target="_blank">
      ソメイユプロフォンの注意事項と避難経路（PDF）
    </a>
    <a class="sp-flow-info__link" 
       href="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/sommeil_profond_qa.pdf')); ?>" 
       target="_blank">
      ソメイユプロフォンのQ&A（PDF）
    </a>
  </div>
</section>


<section class="sp-flow-seat-info">
  <div class="sp-flow-seat-info__inner">
    <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/seat-size.png')); ?>" 
         alt="ソメイユプロフォンのシートサイズ" 
         class="sp-flow-seat-info__img">
  </div>
</section>


      <section class="flow-reserve">
        <div class="flow-reserve__inner">
          <div class="flow-reserve__net">
            <h2 class="flow-reserve__ttl">
              ネットからのご予約 ※店頭・電話でのご予約および販売はございませんのでご注意ください
            </h2>
            <h3 class="flow-reserve__head">
              ご予約の流れ
            </h3>
            <div class="flow-reserve__box">

              <div class="flow-reserve__contents">
                <div class="flow-reserve__number">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-flow-number.png')); ?>" alt="">
                </div>
                <div class="flow-reserve__content">
                  <h4 class="flow-reserve__top">
                    「発車オーライネット」から予約
                  </h4>
                  <p class="flow-reserve__text">
                    <span class="flow-reserve__line">
                      販売サイトは「発車オーライネット」のみとなります。<br>
                      その他の予約サイト（ 楽天トラベルや高速バスドットコム ）では購入いただけません。
                    </span>
                  </p>
                </div>
              </div>

              <div class="flow-reserve__contents">
                <div class="flow-reserve__number">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-flow-number2.png')); ?>" alt="">
                </div>
                <div class="flow-reserve__content">
                  <h4 class="flow-reserve__top">
                    予約確認
                  </h4>
                  <p class="flow-reserve__text">
                    予約確認メールが届いていない場合は、マイページの「予約一覧」よりメールの再送信が可能です。<br>
                    予約取得時とは異なるメールアドレスに送信することも可能ですのでご活用ください。
                  </p>
                </div>
              </div>

              <div class="flow-reserve__contents">
                <div class="flow-reserve__number">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-flow-number3.png')); ?>" alt="">
                </div>
                <div class="flow-reserve__content">
                  <h4 class="flow-reserve__top">
                    お支払い
                  </h4>
                  <p class="flow-reserve__text">
                    決済方法：クレジットカード・電子決済・コンビニ支払いが可能
                  </p>
                </div>
              </div>

              <div class="flow-reserve__contents">
                <div class="flow-reserve__number">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-flow-number4.png')); ?>" alt="">
                </div>
                <div class="flow-reserve__content">
                  <h4 class="flow-reserve__top">
                    乗車地へ行く
                  </h4>
                  <p class="flow-reserve__text">
                    ・ご乗車当日は出発時間に遅れないようにご乗車地までお越しください。<br>
                    ・バスは定刻で発車いたします。<br>
                    ・乗車時間（出発時間）を過ぎてしまいますと乗車券は無効となってしまいますのでご注意ください。<br>
                    ・乗車時に乗務員へ「ご予約時に登録された氏名」をお伝えください。<br>
                    ・事前のご連絡なく乗車されなかった場合の払い戻しは出来ませんのでご了承ください。
                  </p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

      <section class="flow-cancel">
        <div class="flow-cancel__inner">
          <h2 class="flow-cancel__title">
            キャンセルポリシー
          </h2>

          <div class="flow-cancel__box">
            <h3 class="flow-cancel__head">
              クレジットカード決済の場合
            </h3>
            <div class="flow-cancel__contents">
              <ul>
                <li class="flow-cancel__item">
                  ・発車オーライネットのマイページより手続きをお願い致します。<br>
                  　※クレジットカード会社様によって締め日が異なりますので、お知りになりたい場合は直接カード会社様へお問合せの上ご確認をお願いします。</li>
              </ul>
            </div>
          </div>

          <div class="flow-cancel__box02">
            <h3 class="flow-cancel__head">
              コンビニ支払いの場合
            </h3>
            <div class="flow-cancel__contents-grid">
              <div class="flow-cancel__content">
                <ul>
                  <li class="flow-cancel__item">
                    ・決済後の返金処理につきましてはウェルネット(収納代行サービス)での対応となります。
                  </li>
                  <li class="flow-cancel__item">
                    ・お電話での申請はウェルネット運営センターへお願いします。<br>
                    <span class="flow-cancel__item--span">TEL:0570-046-046(9:00～18:00）</span>
                  </li>
                  <li class="flow-cancel__item">
                    ・営業時間外の場合でもWebからの払い戻し申請も可能です。<br>
                    <span class="flow-cancel__item--span">（24時間いつでも可能）</span>
                  </li>
                </ul>
              </div>

              <div class="flow-cancel__link-box">
                <a href="https://support-receive-ticket.busmori-web.jp/hc/ja/articles/4406981587609-%E9%AB%98%E9%80%9F%E3%83%90%E3%82%B9%E4%B9%97%E8%BB%8A%E5%88%B8%E3%81%AE%E6%89%95%E6%88%BB%E5%B0%82%E7%94%A8%E3%83%9A%E3%83%BC%E3%82%B8Z" class="flow-cancel__link" target="_blank">
                  コンビニ支払いキャンセルはこちら
                </a>
                <p class="flow-cancel__text">
                  注1)乗車券面に「ウェルネット」と記載してある事をご確認下さい｡<br>

                  注2)取消料とは別に振込手数料として別途500円(税抜)が掛かります｡<br>

                  注3)店頭窓口での払戻しは行えません。
                </p>
              </div>
            </div>
          </div>

          <div class="flow-cancel__box03">
            <!-- <h3 class="flow-cancel__head">
              店頭支払いの場合
            </h3> -->
            <!-- <div class="flow-cancel__contents">
              <ul>
                <li class="flow-cancel__item">
                  ・払戻しは高知駅前観光本社でのみ可能です。<br>
                  　乗車券、又は領収書をお持ちになりお越しください。(事前にご連絡の上お越し頂けますとスムーズにご対応が出来ます)<br>
                  ※コンビニ支払い・クレジットカード決済のお客様は払い戻しは出来ません。ご注意下さい。

                </li>
                <li class="flow-cancel__item">
                  ・変更や取り消しは、高知駅前観光本社までお電話ください。<br>
                  　メールやファックスでの対応は致しませんので予めご了承下さい。<br>
                  　当社コールセンター受付終了の場合は、翌日営業日扱いの受付になります。
                </li>
                <li class="flow-cancel__item">
                  ・当日の変更は受け付けておりませんので、ご注意ください。
                </li>
              </ul>
            </div> -->

            <!-- <div class="flow-cancel__tel-box flow-reserve__tel-box">
              <a href="tel:088-831-8897" class="flow-reserve__tel">
                <i class="fas fa-phone-volume"></i>088-831-8897
              </a>
              <p class="flow-reserve__time">
                受付時間：(月～土/9:00~18:00)
              </p>
            </div> -->
            <div class="flow-cancel__point">
              ※日程のご変更につきましては一度取消し、再度ご予約という流れになっております。<br>
              ※乗降車地のご変更は<span class="flow-cancel__point--red">出発日の前日</span>までにお願いいたします。</div>
          </div>



          <div class="flow-cancel__box04">
            <h3 class="flow-cancel__head">
              取消料について
            </h3>
            <table>
              <tr>
                <th>取消日</th>
                <td>乗車日の<br>
                  8日前まで</td>
                <td>7日前〜<br>
                  2日前</td>
                <td>当日</td>
                <td>当日<br>
                  （出発前）</td>
                <td>当日<br>
                  （出発後）</td>
              </tr>
              <tr>
                <th>取消料</th>
                <td>無料</td>
                <td>30%</td>
                <td>40%</td>
                <td>50%</td>
                <td>100%</td>
              </tr>
            </table>
          </div>
        </div>
      </section>

      <section class="flow-other">
        <div class="flow-other__top-box">
          <h2 class="flow-other__top-ttl">
            当日の緊急連絡先について
          </h2>
          <p class="flow-other__top-desc">
            ※各出発30分前より繋がります
          </p>
          <div class="flow-other__tel-box">
            <div class="flow-other__departure">
              高知(徳島)発
            </div>
            <div class="flow-other__tel">
              <a href="tel:080-2990-7272">080-2990-7272</a>
            </div>
          </div>
          <div class="flow-other__tel-box">
            <div class="flow-other__departure">
              東京発
            </div>
            <div class="flow-other__tel">
              <a href="tel:090-5913-8200">090-5913-8200</a>
            </div>
          </div>
          <div class="flow-other__top-text-box">
            <p class="flow-other__top-text">
              ※出発当日のキャンセルや出発当日に関するお問い合わせダイヤルとなっております。<br>
              <span>　当日の集合場所についてのお問い合わせは出来かねます。</span><br>
              <span>　必ずご自身で事前にご確認の上、ご集合いただきますようお願い申し上げます。</span>

            </p>
            <p class="flow-other__top-text">
              ※尚、緊急連絡先は乗務員に直接繋がりますが、<br>
              　場合によっては接客中により繋がらない場合がございます。予めご了承願います。
            </p>

          </div>
        </div>
        <div class="flow-other__bottom-box">
          <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/flow-other-bottom-img.png')); ?>" alt="">
        </div>
      </section>


      <!--呼び出したい場所に以下を記述-->
      <?php include(get_template_directory() . '/sommeil-profond-lp/sommil-footer.php'); ?>

    </div>
    <?php wp_footer(); ?>
  <?php else :  ?>
    <?php echo get_the_password_form(); ?>
  <?php endif;  ?>
</body>

</html>