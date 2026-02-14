<?php
/*
Template Name: new-Sommeil　profond　LP
*/
?>


<!DOCTYPE html>
<html lang="ja" class="lp">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sommeil profond</title>
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/smile-liner/css/style.css">
  <!-- Google font -->
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Serif:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?> id="body">
  <?php if (!false) : // ここを変更してパスワード制限を解除 
  ?>
    <div class="lp__wrapper">
      <div class="lp-top-line"></div>
      <!-- ========================================
        #header
        ======================================== -->
      <header class="lp-header">
        <h1 class="lp-header__logo">
          <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/logo.png')); ?>" alt="株式会社高知駅前観光">
        </h1>
        <a class="lp-header__mail" href="#contact">
          <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-header-mail-img.png')); ?>" alt="お問合せフォームへ">
        </a>

      </header>

      <!-- ========================================
        #fv
        ======================================== -->
      <section class="lp-fv">
        <div class="lp-fv__inner">
          <div class="lp-fv__img">
            <picture>
              <!-- 767px以下の画面幅時に拡大画像を適用 -->
              <source srcset="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-fv-img-large.png')); ?>" media="(max-width: 767px)">
              <!-- 通常表示用画像 -->
              <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-fv-img.png')); ?>" alt="">
            </picture>
          </div>
          <div class="lp-fv__text-box">
            <h2 class="lp-fv__head">
              "ソメイユプロフォン" とは
            </h2>
            <div class="lp-fv__text">
              フランス語で <span>「 熟睡 」</span> を意味します<br>
              高速夜行バス利用者の長年の夢であった<br>
              “フルフラットシート”での快適な移動サービスがついに実現します！<br>
              さあ、新たな移動スタイルで可能性を広げましょう。
            </div>
          </div>
        </div>
      </section>

      <div class="lp-video">
        <div class="lp-video__wrapper">
          <iframe width="560" height="315" src="https://www.youtube.com/embed/dyve_9Lcicw?si=7a6q7VRW24782wDN" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
      </div>

      <!-- ========================================
        #facility
        ======================================== -->
      <section class="lp-facility">
        <div class="lp-facility__inner">
          <h2 class="lp__facility-ttl">
            Overview
          </h2>
          <p class="lp__facility-seb-ttl">
            概要
          </p>

          <div class="lp-facility__mid">
            <!-- Point 01 -->
            <div class="lp-facility__mid-box">
              <div class="lp-facility__mid-contents">
                <div class="lp-facility__mid-ttl-box">
                  <div class="lp-facility__mid-ttl-number">
                    1
                  </div>
                  <div class="lp-facility__mid-ttl">
                    <p>Point01</p>
                    <p>シンプル・リーズナブル</p>
                  </div>
                </div>
                <div class="lp-facility__mid-text">
                  １ユニット＝２座席で<br>
                  乗車数を最大限まで確保できます。<br>
                  （車内最大設置数１２ユニット＝２４座席）<br>
                  座席数を確保する事で、座席価格を抑えてご提供が可能になります。
                </div>
              </div>
              <div class="lp-facility__mid-img">
                <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-facility-mid-img.png')); ?>" alt="">
              </div>
            </div>

            <!-- Point 02 -->
            <div class="lp-facility__mid-box lp-facility__mid-box--rev">
              <div class="lp-facility__mid-contents lp-facility__mid-contents--rev">
                <div class="lp-facility__mid-ttl-box">
                  <div class="lp-facility__mid-ttl-number">
                    2
                  </div>
                  <div class="lp-facility__mid-ttl">
                    <p>Point02</p>
                    <p>新しい安全基準に適合</p>
                  </div>
                </div>
                <div class="lp-facility__mid-text lp-facility__mid-text--rev">
                  国交省による<br>
                  「フルフラット座席を備える高速バスの安全性に関するガイドライン」の<br>
                  ガイドラインにも適合しており<br>
                  日本の夜行バス利用者待望のフルフラットシートでの<br>
                  運行が実現可能になりました。<br><br>
                  ソメイユプロフォンは<br>
                  新たな移動スタイルと可能性を生み出す特別なシートです。
                </div>
              </div>
            </div>
          </div>



          <!-- ========================================
                #bottom
                ======================================== -->
          <div class="lp-facility__bottom">
            <div class="lp-facility__bottom-ttl">
              “Sommeil profond”の特徴
            </div>

            <div class="lp-facility__bottom-inner">
              <div class="lp-facility__bottom-box">
                <p class="lp-facility__bottom-head">
                  フラットリクライニングで<br>
                  <span>快適な姿勢を実現</span>
                </p>
                <div class="lp-facility__bottom-img">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-facility__bottom-img.png')); ?>" alt="フラットリクライニングで
完全な横向きを実現">
                </div>
              </div>
              <div class="lp-facility__bottom-box">
                <p class="lp-facility__bottom-head">
                  上下の展開で、<br>
                  <span>空間を有効活用</span>
                </p>
                <div class="lp-facility__bottom-img lp-facility__bottom-img2">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-facility__bottom-img2.png')); ?>" alt="上下の展開で、
空間を有効活用">
                </div>
              </div>
              <div class="lp-facility__bottom-box">
                <p class="lp-facility__bottom-head">
                  「ガード」と「ベルト」の<br>
                  <span>ダブル保護で安全性を確保</span>
                </p>
                <div class="lp-facility__bottom-img lp-facility__bottom-img3">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-facility__bottom-img3.png')); ?>" alt="付属の「フード」で
プライベートを確保">
                </div>
              </div>
            </div>
          </div>
        </div>

      </section>


      <!-- ========================================
        #size
        ======================================== -->
      <section class="lp-size">
        <div class="lp-size__ttl">
          “Sommeil profond”のサイズ
        </div>
        <div class="lp-size__box">
          <div class="lp-size__contents-img">
            <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-size-information.jpg')); ?>" alt="SEAT FORM説明画像">
            <div class="lp-size__pdf-link">
              <a href="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-size-information.pdf')); ?>" target="_blank" rel="noopener noreferrer">
                サイズを確認する (PDF)
              </a>
            </div>
          </div>
          <ul class="lp-size__contents-text">
            <li>・1ユニット(前後2座席)から販売予定</li>
            <li>・バス1両に最大12ユニット（24座席）設置可能（車両タイプやレイアウトにより異なります）</li>
            <li>・特許第6884120号（特許取得済）</li>
            <li>・車両保安基準に準拠、国交省「フルフラット座席を備える高速バスの安全性に関するガイドライン」に適合</li>
          </ul>
        </div>
      </section>

      <section class="made-in-kochi">
        <div class="made-in-kochi__inner">
          <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/made-in-kochi-title.png')); ?>" alt="メイドインこうち" class="made-in-kochi__title-image">
          <p class="made-in-kochi__description">
            高知駅前観光の会長は、幼い頃から飛行機模型作りなどに親しみ、
            ものづくりに長けていました。
          </p>
          <p class="made-in-kochi__description">
            長年バス事業を行っていく中で、
            長距離夜行バスの乗客が長年感じていた乗車時の着座による疲労を解消するため、
            会長のものづくりのアイデアをもとにこの“上下移動式フラットシート”が生まれました。
          </p>
          <p class="made-in-kochi__description">
            バス会社が未経験の製造業を自力で行うことは不可能なため、
            会長の友人が経営する地元模型製造会社の「サーマル工房」に設計を依頼。<br>
            製造は地元大手製造会社の「垣内」が担当することで、
            高知の企業によるコラボレーション「メイドインこうち」が誕生しました。
          </p>

          <div class="made-in-kochi__images">
            <div class="image-group">
              <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/upper-image1.jpg')); ?>" alt="製品画像1">
              <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/thermal.jpg')); ?>" alt="サーマル工房">
            </div>
            <div class="image-group">
              <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/upper-image2.jpg')); ?>" alt="製品画像2">
              <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/kochiekimae.jpg')); ?>" alt="高知駅前観光">
            </div>
            <div class="image-group">
              <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/upper-image3.jpg')); ?>" alt="製品画像3">
              <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/kakiuchi.jpg')); ?>" alt="垣内製造">
            </div>
          </div>
        </div>
      </section>




      <section class="lp-contact">
        <div class="lp-contact__ttl">
          お問い合わせ
        </div>
        <div class="lp-contact__form-ttl">
          メールフォームでのお問い合わせ（事業者様向け）
        </div>
        <div class="lp-contact__form-text">
          お問合せに対するご返信は5営業日以内に行います。
        </div>
        <div class="lp-contact__form-inner">
          <?php echo do_shortcode('[contact-form-7 id="538" title="lp-contact-form"]'); ?>
        </div>

      </section>
      <div class="lp-contact__info-box">
        <p>
          ・バス会社様、メディア関連、取材依頼のお問合せ<br>
          <span class="lp-contact__info-indent">☎ 088-831-7290</span><br>
          <span class="lp-contact__info-indent">営業日（月〜土／日祝祭日休業）、営業時間（9:00〜17:00）</span>
        </p>
        <br>
        <p>
          ・座席予約に関して、運行内容についてのお問合せ<br>
          <span class="lp-contact__info-indent">☎ 088-831-7289</span><br>
          <span class="lp-contact__info-indent">営業日（月〜土／日祝祭日休業）、営業時間（9:00〜17:00）</span>
        </p>
      </div>


      <!--呼び出したい場所に以下を記述-->
      <?php include(get_template_directory() . '/sommeil-profond-lp/sommil-footer.php'); ?>

    </div>
    <div class="fixed-banner-container">
      <div class="fixed-banner">
        <a href="<?php echo esc_url(home_url('./sommeil-profond-lp/')); ?>" class="vertical-btn">フラットン</a>
        <!-- <a href="https://secure.j-bus.co.jp/hon/RouteList/List?uncd=3905" target="_blank" rel="noopener noreferrer" class="vertical-btn">ご予約ページ</a> -->
      </div>
    </div>


    <?php wp_footer(); ?>
  <?php else:  ?>
    <?php echo get_the_password_form(); ?>
  <?php endif;  ?>
</body>

</html>