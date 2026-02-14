<!doctype html>

<!--[if lt IE 7]><html <?php language_attributes(); ?> class="no-js lt-ie9 lt-ie8 lt-ie7"><![endif]-->
<!--[if (IE 7)&!(IEMobile)]><html <?php language_attributes(); ?> class="no-js lt-ie9 lt-ie8"><![endif]-->
<!--[if (IE 8)&!(IEMobile)]><html <?php language_attributes(); ?> class="no-js lt-ie9"><![endif]-->
<!--[if gt IE 8]><!-->
<html <?php language_attributes(); ?> class="no-js"><!--<![endif]-->

<head>
	<?php // drop Google Analytics Here 
	?>
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-110594363-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];

		function gtag() {
			dataLayer.push(arguments);
		}
		gtag('js', new Date());

		gtag('config', 'UA-110594363-1');
	</script>
	<?php // end analytics 
	?>

	<meta charset="utf-8">

	<?php // force Internet Explorer to use the latest rendering engine available 
	?>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">

	<?php // mobile meta (hooray!) 
	?>
	<meta name="HandheldFriendly" content="True">
	<meta name="MobileOptimized" content="320">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="format-detection" content="telephone=no">
	<?php my_description(); ?>

	<?php // icons & favicons (for more: http://www.jonathantneal.com/blog/understand-the-favicon/) 
	?>
	<link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/library/images/apple-touch-icon.png">
	<link rel="icon" href="<?php echo get_template_directory_uri(); ?>/favicon.png">
	<!--[if IE]>
			<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico">
		<![endif]-->
	<?php // or, set /favicon.ico for IE10 win 
	?>
	<meta name="msapplication-TileColor" content="#f01d4f">
	<meta name="msapplication-TileImage" content="<?php echo get_template_directory_uri(); ?>/library/images/win8-tile-icon.png">
	<meta name="theme-color" content="#121212">

	<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">

	<?php // wordpress head functions 
	?>
	<?php wp_head(); ?>
	<?php // end of wordpress head 
	?>

	<?php if (is_front_page()) { //TSP-ADD[S] 
	?>
		<base href="<?php echo get_template_directory_uri() . '/top/'; ?>" />
	<?php } elseif (is_page('smile-liner') || is_single()) { ?>
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/smile-liner/css/style.css">
		<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/smile-liner/js/script.js" />
		<script>
			(function(d) {
				var config = {
						kitId: 'dip4wxw',
						scriptTimeout: 3000,
						async: true
					},
					h = d.documentElement,
					t = setTimeout(function() {
						h.className = h.className.replace(/\bwf-loading\b/g, "") + " wf-inactive";
					}, config.scriptTimeout),
					tk = d.createElement("script"),
					f = false,
					s = d.getElementsByTagName("script")[0],
					a;
				h.className += " wf-loading";
				tk.src = 'https://use.typekit.net/' + config.kitId + '.js';
				tk.async = true;
				tk.onload = tk.onreadystatechange = function() {
					a = this.readyState;
					if (f || a && a != "complete" && a != "loaded") return;
					f = true;
					clearTimeout(t);
					try {
						Typekit.load(config)
					} catch (e) {}
				};
				s.parentNode.insertBefore(tk, s)
			})(document);
			(function(d) {
				var config = {
						kitId: 'dip4wxw',
						scriptTimeout: 3000,
						async: true
					},
					h = d.documentElement,
					t = setTimeout(function() {
						h.className = h.className.replace(/\bwf-loading\b/g, "") + " wf-inactive";
					}, config.scriptTimeout),
					tk = d.createElement("script"),
					f = false,
					s = d.getElementsByTagName("script")[0],
					a;
				h.className += " wf-loading";
				tk.src = 'https://use.typekit.net/' + config.kitId + '.js';
				tk.async = true;
				tk.onload = tk.onreadystatechange = function() {
					a = this.readyState;
					if (f || a && a != "complete" && a != "loaded") return;
					f = true;
					clearTimeout(t);
					try {
						Typekit.load(config)
					} catch (e) {}
				};
				s.parentNode.insertBefore(tk, s)
			})(document);
		</script>
	<?php } elseif (is_page()) { //TSP-ADD[S] 
	?>
		<base href="<?php echo get_template_directory_uri() . '/' . preg_replace('/(\/wp\/|page\/\d\/|\/wordpress\/)/', '', $_SERVER["REQUEST_URI"]); ?>" />
	<?php } //TSP-ADD[E] 
	?>
	<link rel="stylesheet" type="text/css" href="./css/style.css">

	<?php if ( ! is_page('airportbus') ) : ?>
  <script async defer src="//maps.googleapis.com/maps/api/js?key=AIzaSyBVOLYlMHAbHjideTpcaNlTlCIe8NTC1fo"></script>
  <script src="//rawgit.com/HPNeo/gmaps/master/gmaps.js"></script>
<?php endif; ?>

	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/library/js/slick/slick.min.js"></script>
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/library/js/slick/slick.css" />
	<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri(); ?>/library/js/slick/slick-theme.css" />
</head>

<body <?php body_class(); ?>>

	<div id="container">

		<header id="global-header" class="header" role="banner">

			<div id="inner-header" class="wrap cf">

				<?php // to use a image just replace the bloginfo('name') with your img src and remove the surrounding <p> 
				?>
				<div class="flex">
					<div id="logo"><a href="<?php echo home_url(); ?>"><img src="<?php echo get_template_directory_uri() . '/'; ?>library/images/header/h_logo.png" alt="株式会社高知駅前観光" /></a></div>
					<div id="header-info" class="header-actions">
						<div class="cta-grid-2x2">
							<!-- 上段 左：ご相談・お問い合わせ -->
							<a class="contact" href="<?php echo esc_url(home_url('/contact/')); ?>">
								<img src="<?php echo get_template_directory_uri(); ?>/library/images/header/h_02.png" alt="ご相談・お問い合わせ" />
							</a>

							<!-- 上段 右：営業時間 -->
							<span class="header-time">平日（月〜土）<br> 9:00–17:00</span>

							<!-- 下段（見積り＋求人） -->
							<div class="bottom-row">
								<!-- 下段 左：お見積り -->
								<a class="estimate" href="<?php echo esc_url(home_url('/contact_02/')); ?>">
									<img src="<?php echo get_template_directory_uri(); ?>/library/images/header/h_02_omitumori.png" alt="お見積り" />
								</a>
								<!-- 下段 右：求人・採用情報 -->
								<a class="recruit" href="<?php echo esc_url(home_url('/recruit/')); ?>">
									<img src="<?php echo get_template_directory_uri(); ?>/library/images/header/h_03.png" alt="求人・採用情報" />
								</a>
							</div>
						</div>
					</div>



				</div>

				<?php // if you'd like to use the site description you can un-comment it below 
				?>
				<?php // bloginfo('description'); 
				?>
			</div>
			<nav role="navigation" id="global-navi">
				<div id="normal-nav">
					<ul class="flex">
						<li><a href="<?php echo esc_url(home_url('/reasons/')); ?>"><img src="<?php echo get_template_directory_uri() . '/'; ?>library/images/header/navi_01.png" alt="当社が選ばれる理由" /></a></li>
						<li><a href="<?php echo esc_url(home_url('/flow/')); ?>"><img src="<?php echo get_template_directory_uri() . '/'; ?>library/images/header/navi_02.png" alt="ご利用の流れ" /></a></li>
						<li><a href="<?php echo esc_url(home_url('/bus/')); ?>"><img src="<?php echo get_template_directory_uri() . '/'; ?>library/images/header/navi_03.png" alt="車両・料金のご案内" /></a></li>
						<li><a href="<?php echo esc_url(home_url('/safety/')); ?>"><img src="<?php echo get_template_directory_uri() . '/'; ?>library/images/header/navi_04.png" alt="安全・安心の取り組み" /></a></li>
						<li><a href="<?php echo esc_url(home_url('/airportbus/')); ?>"><img src="<?php echo get_template_directory_uri() . '/'; ?>library/images/header/navi_05.png" alt="高知駅～高知空港連絡バス" /></a></li>
						<li>
							<a href="<?php echo esc_url(home_url('/smile-liner/')); ?>">
								<img src="<?php echo get_template_directory_uri(); ?>/library/images/header/navi_06.png" alt="スマイルライナー" />
							</a>
						</li>
					</ul>
				</div>
				<div id="sp-nav">
					<div class="nav__icon">
						<span></span>
						<span></span>
						<span></span>
					</div>
					<div class="logo-container">
						<img src="<?php echo get_template_directory_uri(); ?>/library/images/header/annai.png" alt="" />
					</div>
					<ul style="display:none;">
						<li><a href="<?php echo esc_url(home_url('/reasons/')); ?>">当社が選ばれる理由</a></li>
						<li><a href="<?php echo esc_url(home_url('/flow/')); ?>">ご利用の流れ</a></li>
						<li><a href="<?php echo esc_url(home_url('/bus/')); ?>">車両・料金のご案内</a></li>
						<li><a href="<?php echo esc_url(home_url('/safety/')); ?>">安全・安心の取り組み</a></li>
						<li><a href="<?php echo esc_url(home_url('/airportbus/')); ?>">高知駅～高知空港連絡バス</a></li>
						<li><a href="<?php echo esc_url(home_url('/smile-liner/')); ?>">スマイルライナー</a></li>
					</ul>
				</div>
			</nav>
		</header>