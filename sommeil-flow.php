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
  <title>FLATON</title>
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
        <a class="lp-header__mail" href="<?php echo esc_url(home_url('./new-sommeil-profond/#contact')); ?>">
          <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-header-mail-img.png')); ?>" alt="お問合せフォームへ">
        </a>

      </header>

      <section class="flow-top">
        <div class="flow-top__inner">
          <div class="flow-top__left-bottom-text">
            ご予約からご乗車まで
          </div>
          <div class="flow-top__right">
            <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/flow-top-logo.png')); ?>" alt="FLATONロゴ" class="flow-top__logo">
          </div>
        </div>
      </section>

      <section class="flow-bus">
        <div class="flow-bus__inner">
          <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/flow-bus.png')); ?>" alt="FLATONバスイラスト" class="flow-bus__image">
        </div>
      </section>

      <section class="flow-about">
        <div class="flow-about__inner">

          <!-- 左：テキストボックス -->
          <div class="flow-about__box">
            <h2 class="flow-about__title">FLATON -フラットン-　とは</h2>
            <p class="flow-about__text">
              フルフラットシートタイプの座席「ソメイユプロフォン」を搭載した<br>
              「高知・鳴門・東京」間を運行する<br>
              <span class="flow-about__highlight">高速夜行バス</span>の路線愛称名です
            </p>
          </div>

          <!-- 右：座席イラストのみ -->
          <div class="flow-about__img">
            <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/unit-illustration.png')); ?>" alt="座席構造イメージ" />
          </div>

        </div>
      </section>

      <!-- 夜行高速バス：画像のみのセクション 
      <section class="flow-nightbus" aria-label="夜行高速バスイメージ">
        <div class="flow-nightbus__inner">
          <picture>
            <img
              src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/night-bus-hero.png')); ?>"
              alt="" loading="lazy" decoding="async" class="flow-nightbus__image" />
          </picture>
        </div>
      </section> -->

      <section class="lp-news">
        <div class="lp-news__inner">
          <h2 class="lp-news__title">
            NEWS
          </h2>
          <p class="lp-news__sub-title">
            お知らせ
          </p>
          <ul class="lp-news__items">
            <?php
            // カスタムフィールドからタクソノミースラッグを取得
            $taxonomy_slugs = get_field("news-label", 585);

            // カンマ区切りのスラッグを配列に変換
            $taxonomy_slugs_array = explode(',', $taxonomy_slugs);

            // カスタムクエリを作成して、指定されたタクソノミーの投稿ページを取得する
            $args = array(
              'post_type' => 'sommeil-news', // カスタム投稿タイプを指定
              'posts_per_page' => 5, // 投稿数を指定
              'tax_query' => array(
                array(
                  'taxonomy' => 'sommeil-category', // タクソノミーを指定
                  'field'    => 'slug', // フィールドを指定（スラッグ）
                  'terms'    => $taxonomy_slugs_array // 配列を指定
                ),
              ),
            );

            $custom_query = new WP_Query($args);

            // カスタムクエリのループ
            if ($custom_query->have_posts()) :
              while ($custom_query->have_posts()) : $custom_query->the_post();
            ?>
                <li id="post-<?php the_ID(); ?>">
                  <a href="<?php the_permalink(); ?>" class="lp-news__item">
                    <div class="lp-news__item-box">
                      <div class="lp-news__date" datetime="<?php echo get_the_date('c'); ?>">
                        <?php echo get_the_date('Y.m.d'); ?>
                      </div>
                      <div class="lp-news__category">
                        <?php
                        $terms = get_the_terms(get_the_ID(), 'sommeil-category');
                        if (!empty($terms)) {
                          echo esc_html($terms[0]->name);
                        }
                        ?>
                      </div>
                      <?php the_title('<h3 class="lp-news__head">', '</h3>'); ?>
                    </div>
                  </a>
                </li>

            <?php endwhile;
            endif;

            // カスタムクエリをリセット
            wp_reset_postdata();
            ?>
          </ul>

          <!-- <div class="lp-news__link-box">
            <a href="<?php echo esc_url(home_url('./sommeil-news/')); ?>" class="lp-news__link">お知らせ一覧</a>
          </div> -->

        </div>
      </section>

      <section class="flow-caution">
        <div class="flow-caution__inner">
          <p class="flow-caution__title">－ ご注意 －</p>

          <p class="flow-caution__lead">
            <span class="flow-caution__lead--em">FLATON－フラットン－の<br>

              － ご予約・ご購入は【 発車オ～ライネット 】限定となります －
            </span>
          </p>

          <p class="flow-caution__note">※電話・窓口および上記サイト以外での販売はございません</p>
          <p class="flow-caution__note">※ご予約前に注意事項を必ずご確認の上、ご予約をお願いいたします</p>
        </div>
      </section>

      <!-- 追加：画像3枚縦並び -->
      <section class="flow-images">
        <div class="flow-images__inner">
          <div class="flow-images__item">
            <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/flow-image-1.jpg')); ?>"
              alt="画像1"
              class="flow-images__image"
              loading="lazy" />
          </div>

          <div class="flow-images__item">
            <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/flow-image-2.jpg')); ?>"
              alt="画像2"
              class="flow-images__image"
              loading="lazy" />
          </div>

          <div class="flow-images__item">
            <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/flow-image-3.jpg')); ?>"
              alt="画像3"
              class="flow-images__image"
              loading="lazy" />
          </div>
        </div>
      </section>



      <section class="flow-schedule">
        <div class="flow-schedule__inner">
          <h2 class="flow-schedule__title">～運行日スケジュール～</h2>

          <div class="flow-schedule__block">
            <p class="flow-schedule__term">（2026年1月〜2026年3月運行分）</p>
            <p class="flow-schedule__desc"><span class="yellow">週3往復</span>（高知発）毎週金 / 土 / 日曜（東京発）毎週土 / 日 / 月曜</p>
          </div>

          <div class="flow-schedule__line"></div>

          <div class="flow-schedule__block">
            <p class="flow-schedule__term">（2026年4月運行分〜）</p>
            <p class="flow-schedule__desc"><span class="yellow">週4往復(予定)</span> ※発着曜日は現在調整中</p>
          </div>
        </div>
      </section>

      <section class="flow-reserve-start">
        <div class="flow-reserve-start__inner">
          <!-- 白地に青の太枠・角丸カード -->
          <div class="flow-reserve-start__card">
            <h2 class="flow-reserve-start__title">～ 予約開始について ～</h2>

            <p class="flow-reserve-start__rule">
              基本、運行月の前月1日午前10:00より予約開始
            </p>
            <p class="flow-reserve-start__example">
              例）12月運行分のご予約 ➡ 11月1日午前10:00より予約可能
            </p>
          </div>
        </div>
      </section>

      <section class="flow-course">
        <div class="flow-course__inner">
          <!-- コース一覧：画像で表示 -->
          <img
            src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/flow-course-list.png')); ?>"
            alt="FLATON コース一覧（上り・下り）"
            class="flow-course__image"
            loading="lazy" />

          <!-- 赤文字注意文（コードで生成） -->
          <p class="flow-course__notice">
            ※4列シートタイプの「スマイルライナー」とは<u>路線内容が異なります。</u>ご注意ください
          </p>
        </div>
      </section>

      <!-- ========================================
        #accessories
        ======================================== -->

      <section class="lp-accessories">
        <h2 class="lp-accessories__title">
          Accessories
        </h2>
        <p class="lp-accessories__desc">
          アクセサリー
        </p>
        <!-- 追加部分 -->
        <div class="lp-accessories__full-img">
          <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-accessories-full-img.png')); ?>" alt="">
        </div>
        <div class="lp-accessories__img">
          <picture>
            <source srcset="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-accessories-img-sp.png'));  ?>" media="(max-width: 767px)">
            <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-accessories-img.png')); ?>" alt="">
          </picture>
        </div>
      </section>

      <section class="lp-top-flow">
        <div class="lp-top-flow__inner">
          <h2 class="lp-top-flow__ttl">
            Flow
          </h2>
          <p class="lp-top-flow__sub-ttl">
            予約手順
          </p>

          <div class="lp-top-flow__box">
            <div class="lp-top-flow__contents">
              <div class="lp-top-flow__content-box">
                <div class="lp-top-flow__number">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-flow-number.png')); ?>" alt="">
                </div>
                <div class="lp-top-flow__content">
                  「発車オーライネット」から予約<br>
                  <span class="lp-top-flow__content__small">※<span class="lp-top-flow__content__line">発車オーライネット以外ではご予約できません。</span></span>
                </div>
              </div>

              <div class="lp-top-flow__content-box">
                <div class="lp-top-flow__number">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-flow-number2.png')); ?>" alt="">
                </div>
                <div class="lp-top-flow__content">
                  予約確認<br>
                  <span class="lp-top-flow__content__small">※予約確認メールでご予約内容をご確認ください。</span>
                </div>
              </div>

              <div class="lp-top-flow__content-box">
                <div class="lp-top-flow__number">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-flow-number3.png')); ?>" alt="">
                </div>
                <div class="lp-top-flow__content">
                  お支払い<br>
                  <span class="lp-top-flow__content__small">クレジットカード、電子決済、コンビニ支払いが可能</span><br>
                </div>
              </div>

              <div class="lp-top-flow__content-box">
                <div class="lp-top-flow__number">
                  <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-flow-number4.png')); ?>" alt="">
                </div>
                <div class="lp-top-flow__content">
                  乗車地へ行く
                </div>
              </div>
            </div>
          </div>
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

      <div class="fixed-banner-container">
        <div class="fixed-banner">
          <a href="<?php echo esc_url(home_url('./new-sommeil-profond-lp-flow/')); ?>" class="vertical-btn">ソメイユプロフォン</a>
          <a href="https://secure.j-bus.co.jp/hon/RouteList/List?uncd=3905" target="_blank" rel="noopener noreferrer" class="vertical-btn">ご予約ページ</a>
        </div>
      </div>

      <!--呼び出したい場所に以下を記述-->
      <?php include(get_template_directory() . '/sommeil-profond-lp/sommil-footer.php'); ?>

    </div>
    <?php wp_footer(); ?>
  <?php else :  ?>
    <?php echo get_the_password_form(); ?>
  <?php endif;  ?>
</body>

</html>