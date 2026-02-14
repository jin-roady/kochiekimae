<?php
/*
Template Name: Sommeil　profond　LP
*/
?>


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
                <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/logo.png')); ?>" alt="株式会社高知駅前観光">
            </h1>
            <a class="lp-header__mail" href="#contact">
                <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-header-mail-img.png')); ?>" alt="お問合せフォームへ">
            </a>
            <div class="lp-header__scroll">
                <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-header-scroll.png')); ?>" alt="SCROLL">
            </div>
        </header>

        <!-- ========================================
        #fv
        ======================================== -->
        <section class="lp-fv">
            <div class="lp-fv__inner">
                <div class="lp-fv__img">
                    <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/fv-img.png')); ?>" alt="FV画像">
                </div>
                <div class="lp-fv__contents">
                    <h2 class="lp-fv__ttl">
                        Sommeil
                    </h2>
                    <h2 class="lp-fv__ttl">
                        profond
                    </h2>
                    <p class="lp-fv__text">
                        This sheet invites you to a "deep sleep".Please enjoy the new seats and their performance that have never been seen before.
                    </p>
                    <p class="lp-fv__name">
                        KOCHI EKIMAE KANKO
                    </p>
                </div>
            </div>
        </section>

        <div class="lp-video">
        <iframe src="https://www.youtube.com/embed/evsgAY1VgdY?si=W7jzaETOjyhTy6fl" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        </div>

        <!-- ========================================
        #about
        ======================================== -->
        <section class="lp-about">
            <div class="lp-about__inner">
                <div class="lp-about__top">
                    <div class="lp-about__top-ttl">
                        <p>Sommeil profond</p>
                        <p>ソメイユプロフォン</p>
                    </div>
                    <div class="lp-about__top-text">
                        フランス語で「熟睡」を意味します。<br>
                        長距離の乗車でも、夜はぐっすり熟睡できるように<br>
                        “Sommeil profond”は皆様の移動をより快適にします。
                    </div>
                </div>
                <div class="lp-about__top-box">
                    <div class="lp-about__top-box-ttl">
                        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-about-ttl.png')); ?>" alt="２つのカタチを切り替え可能">
                    </div>
                    <div class="lp-about__top-box-text">
                        「Sommeil profond」は昼と夜で<br class="sp_only">カタチを変えます。<br>
                        昼はバスシートとして、夜はフラットシートとしてご利用ください。
                    </div>
                </div>

                <div class="lp-about__mid">
                    <div class="lp-about__mid-box">
                        <div class="lp-about__mid-contents">
                            <div class="lp-about__mid-ttl-box">
                                <div class="lp-about__mid-ttl-number">
                                    1
                                </div>
                                <div class="lp-about__mid-ttl">
                                    <p>Daytime</p>
                                    <p>日中は快適なバスシートとして</p>
                                </div>
                            </div>
                            <div class="lp-about__mid-text">
                                昼はスタンダードな”SEATFORM”。<br>
                                座席は前後2席を併せて「1ユニット」<br>
                                大きさは、大型バス1台に対して12ユニットが入るサイズとなっています。<br>
                                <span>※バスのタイプや組み合わせにより設置可能数は異なります</span>
                            </div>
                            <div class="lp-about__mid-content">
                                SEAT <br>
                                FORM
                            </div>
                        </div>
                        <div class="lp-about__mid-img">
                            <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-about-mid-img.png')); ?>" alt="日中は快適なバスシートとして画像">
                        </div>
                    </div>

                    <div class="lp-about__mid-space"> </div>

                    <div class="lp-about__mid-box lp-about__mid-box--rev">
                        <div class="lp-about__mid-contents lp-about__mid-contents--rev">
                            <div class="lp-about__mid-ttl-box ">
                                <div class="lp-about__mid-ttl-number">
                                    2
                                </div>
                                <div class="lp-about__mid-ttl">
                                    <p>Nighttime</p>
                                    <p>夜間は横になれるフラットシートとして</p>
                                </div>
                            </div>
                            <div class="lp-about__mid-text lp-about__mid-text--rev">
                                夜は手動でシートを変形させて”FLATFORM”に。<br>
                                前後で並んでいた座席を上下に展開させることで、有効に活用する事ができます。また、カーテンを使用することで隣との空間を遮断。プライベートを確保することが可能です。<br>
                                フラットリクライニングによる完全な横向きを実現することで、移動の疲れを癒します。
                            </div>
                            <div class="lp-about__mid-content lp-about__mid-content--rev">
                                FLAT <br>
                                FORM
                            </div>
                        </div>
                        <div class="lp-about__mid-img lp-about__mid-img--rev">
                            <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-about-mid-img2.png')); ?>" alt="夜間は横になれるフラットシートとして画像">
                        </div>
                    </div>
                </div>

                <!-- ========================================
                #bottom
                ======================================== -->
                <div class="lp-about__bottom">
                    <div class="lp-about__bottom-ttl">
                        “Sommeil profond”の特徴
                    </div>

                    <div class="lp-about__bottom-inner">
                        <div class="lp-about__bottom-box">
                            <p class="lp-about__bottom-head">
                                フラットリクライニングで<br>
                                <span>快適な姿勢を実現</span>
                            </p>
                            <div class="lp-about__bottom-img">
                                <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-about__bottom-img.png')); ?>" alt="フラットリクライニングで
完全な横向きを実現">
                            </div>
                        </div>
                        <div class="lp-about__bottom-box">
                            <p class="lp-about__bottom-head">
                                上下の展開で、<br>
                                <span>空間を有効活用</span>
                            </p>
                            <div class="lp-about__bottom-img lp-about__bottom-img2">
                                <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-about__bottom-img2.png')); ?>" alt="上下の展開で、
空間を有効活用">
                            </div>
                        </div>
                        <div class="lp-about__bottom-box">
                            <p class="lp-about__bottom-head">
                                付属の「ヘッドガード」で<br>
                                <span>安全性を確保</span>
                            </p>
                            <div class="lp-about__bottom-img lp-about__bottom-img3">
                                <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-about__bottom-img3.png')); ?>" alt="付属の「フード」で
プライベートを確保">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <div class="lp__spacer"></div>

        <section class="lp-deployment">
            <div class="lp-deployment__ttl">
                “Sommeil profond”の展開方法
            </div>
            <div class="lp-deployment__box">
                <div class="lp-deployment__contents">
                    <p class="lp-deployment__head">
                        <span>STEP1</span>
                        <span>シートのロックを外します。</span>
                    </p>
                    <div class="lp-deployment__img">
                        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-deployment-img.png')); ?>" alt="STEP1画像">
                    </div>
                </div>
                <div class="lp-deployment__contents lp-deployment__contents--before">
                    <p class="lp-deployment__head">
                        <span>STEP2</span>
                        <span>シートがストッパーにあたるまでリフトアップします。</span>
                    </p>
                    <div class="lp-deployment__img lp-deployment__img2">
                        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-deployment-img2.png')); ?>" alt="STEP2画像">
                    </div>
                </div>
                <div class="lp-deployment__contents">
                    <p class="lp-deployment__head">
                        <span>STEP3</span>
                        <span>上下共に少し倒しスライドさせます。</span>
                    </p>
                    <div class="lp-deployment__img lp-deployment__img3">
                        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-deployment-img3.png')); ?>" alt="STEP3画像">
                    </div>
                </div>
                <div class="lp-deployment__contents lp-deployment__contents--before">
                    <p class="lp-deployment__head">
                        <span>STEP4</span>
                        <span>上下のリクライニングを完全に倒しロックします。</span>
                    </p>
                    <div class="lp-deployment__img lp-deployment__img4">
                        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-deployment-img4.png')); ?>" alt="STEP4画像">
                    </div>
                </div>

            </div>

        </section>

        <div class="lp__spacer"></div>

        <section class="lp-size">
            <div class="lp-size__ttl">
                “Sommeil profond”のサイズ
            </div>
            <div class="lp-size__box">
                <div class="lp-size__contents">
                    <div class="lp-size__contents-ttl">
                        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-size__contents-ttl.png')); ?>" alt="SEAT FORM">
                    </div>
                    <div class="lp-size__contents-img">
                        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-size-img.png')); ?>" alt="SEAT FORM説明画像">
                    </div>
                    <ul class="lp-size__contents-text">
                        <li>※シートは1ユニット(前後2座席)から提供予定。</li>
                        <li>※最大12ユニット（24シート）設置可能。（車両タイプにより異なります）</li>
                    </ul>
                </div>
                <div class="lp-size__contents">
                    <div class="lp-size__contents-ttl">
                        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-size__contents-ttl2.png')); ?>" alt="FLAT FORM">
                    </div>
                    <div class="lp-size__contents-img">
                        <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-size-img2.png')); ?>" alt="FLAT FORM説明画像">
                    </div>
                    <ul class="lp-size__contents-text">
                        <li>・特許第6884120号（特許取得済）</li>
                        <li>・車両保管基準に適合</li>
                    </ul>
                </div>
            </div>
            <p class="lp-size__text">今後サービス展開予定<br class="sp_only">（随時発表致します）</p>
        </section>


        <section class="lp-contact">
            <div class="lp-contact__ttl">
                お問い合わせ
            </div>
            <div class="lp-contact__tel-inner">
                <div class="lp-contact__tel-ttl">
                    お電話でのお問い合わせ
                </div>
                <div class="lp-contact__tel-box">
                    <p class="lp-contact__tel-time">
                        平日 9:00~17:00
                    </p>
                    <a class="lp-contact__tel" href="tel:0808317272">
                        088-831-7272
                    </a>
                    <p class="lp-contact__tel-text">
                        新規事業部 担当まで
                    </p>

                </div>
            </div>
            <div class="lp-contact__form-ttl">
                メールフォームでのお問い合わせ
            </div>
            <div class="lp-contact__form-text">
            お問合せに対するご返信は5営業日以内に行います。
            </div>
            <div class="lp-contact__form-inner">
                <?php echo do_shortcode('[contact-form-7 id="538" title="lp-contact-form"]'); ?>
            </div>

        </section>

        <footer class="lp-footer" id="contact">
            <div class="lp-footer__inner">
                <a class="lp-footer__logo" href="https://kochiekimaekanko.jp">
                    <img src="<?php echo esc_url(get_theme_file_uri('./sommeil-profond-lp/img/lp-footer-logo.png')); ?>" alt="株式会社高知駅前観光">
                </a>

                <div class="lp-footer__address">
                    〒781-8010<br>
                    高知県高知市桟橋通5丁目1番57号
                </div>

                <a class="lp-footer__link" href="https://kochiekimaekanko.jp">
                    企業サイトはこちら
                </a>
                <a class="lp-return__btn" href="#body">
                    TOP
                </a>
            </div>
        </footer>

    </div>
    <?php wp_footer(); ?>
</body>

</html>