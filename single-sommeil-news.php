<!DOCTYPE html>
<html lang="ja" class="lp">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sommeil</title>
  <link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/css/custom-style.css">
  <!-- Google font -->
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?> id="body">

  <div class="lp__wrapper">
    <div class="lp-top-line"></div>
    <!-- ========================================
        #header
        ======================================== -->
    <header class="lp-header">
      <h1 class="lp-header__logo">
        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/logo.png')); ?>" alt="株式会社高知駅前観光">
      </h1>
      <!-- <a class="lp-header__mail" href="#contact">
        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/images/lp-header-mail-img.png')); ?>" alt="お問合せフォームへ">
      </a> -->

    </header>

    <section class="p-smile-liner__news-detail">

      <div class="p-news-detail__body">
        <?php if (have_posts()) : ?>
          <?php while (have_posts()) : the_post(); ?>
            <span class="p-news-detail__date">
              <?php echo esc_html(get_the_date('20y.m.d')); ?>
            </span>
            <p class="p-news-detail__text">
              <?php echo esc_html(the_title()); ?>
            </p>
            <div class="p-news-detail__content">
              <?php the_content(); ?>
            </div>
        <?php
          endwhile;
        endif;
        ?>
        <a class="p-news-detail__link" href="<?php echo esc_url(home_url('/new-sommeil-profond')); ?>">
          戻る
        </a>
      </div>
    </section>

    <!--呼び出したい場所に以下を記述-->
    <?php include(get_template_directory() . '/sommeil-profond-lp/sommil-footer.php'); ?>


  </div>
  <?php wp_footer(); ?>
</body>

</html>