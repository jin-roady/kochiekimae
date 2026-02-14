<!DOCTYPE html>
<html lang="ja" class="lp">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sommeil</title>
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
    <div class="content">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <h2 class="page-title"><?php post_type_archive_title(); ?></h2>

            <?php if (have_posts()) : ?>
              <ul class="archive-list">
                <?php while (have_posts()) : the_post(); ?>
                  <li id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                      <?php if (has_post_thumbnail()) : ?>
                        <div class="archive-thumbnail">
                          <?php the_post_thumbnail('thumbnail'); ?>
                        </div>
                      <?php endif; ?>
                      <div class="archive-content">
                        <h2 class="archive-title"><?php the_title(); ?></h2>
                        <div class="archive-date">
                          <?php echo get_the_date('Y.m.d'); // 投稿日時を表示
                          ?>
                        </div>
                        <div class="archive-excerpt">
                          <?php the_excerpt(); ?>
                        </div>
                      </div>
                    </a>
                  </li>
                <?php endwhile; ?>
              </ul>

              <div class="pagination">
                <?php
                // ページネーションの表示
                the_posts_pagination(array(
                  'mid_size'  => 2,
                  'prev_text' => __('« Previous', 'textdomain'),
                  'next_text' => __('Next »', 'textdomain'),
                ));
                ?>
              </div>

            <?php else : ?>
              <p><?php _e('No posts found', 'textdomain'); ?></p>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>


    <!--呼び出したい場所に以下を記述-->
    <?php include(get_template_directory() . '/sommeil-profond-lp/sommil-footer.php'); ?>


  </div>
  <?php wp_footer(); ?>
</body>

</html>