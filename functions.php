<?php
/*
Author: Eddie Machado
URL: http://themble.com/bones/

This is where you can drop your custom functions or
just edit things like thumbnail sizes, header images,
sidebars, comments, etc.
*/

// LOAD BONES CORE (if you remove this, the theme will break)
require_once( 'library/bones.php' );

// CUSTOMIZE THE WORDPRESS ADMIN (off by default)
// require_once( 'library/admin.php' );

/*********************
LAUNCH BONES
Let's get everything up and running.
*********************/

function bones_ahoy() {

  //Allow editor style.
  add_editor_style( get_stylesheet_directory_uri() . '/library/css/editor-style.css' );

  // let's get language support going, if you need it
  load_theme_textdomain( 'bonestheme', get_template_directory() . '/library/translation' );

  // USE THIS TEMPLATE TO CREATE CUSTOM POST TYPES EASILY
  //TSP-CHG[S]
  //require_once( 'library/custom-post-type.php' );
  require_once( 'library/my-custom-post-type.php' );
  //TSP-CHG[E]

  // launching operation cleanup
  add_action( 'init', 'bones_head_cleanup' );
  // A better title
  add_filter( 'wp_title', 'rw_title', 10, 3 );
  // remove WP version from RSS
  add_filter( 'the_generator', 'bones_rss_version' );
  // remove pesky injected css for recent comments widget
  add_filter( 'wp_head', 'bones_remove_wp_widget_recent_comments_style', 1 );
  // clean up comment styles in the head
  add_action( 'wp_head', 'bones_remove_recent_comments_style', 1 );
  // clean up gallery output in wp
  add_filter( 'gallery_style', 'bones_gallery_style' );

  // enqueue base scripts and styles
  add_action( 'wp_enqueue_scripts', 'bones_scripts_and_styles', 999 );
  // ie conditional wrapper

  // launching this stuff after theme setup
  bones_theme_support();

  // adding sidebars to Wordpress (these are created in functions.php)
  add_action( 'widgets_init', 'bones_register_sidebars' );

  // cleaning up random code around images
  add_filter( 'the_content', 'bones_filter_ptags_on_images' );
  // cleaning up excerpt
  add_filter( 'excerpt_more', 'bones_excerpt_more' );

} /* end bones ahoy */

// let's get this party started
add_action( 'after_setup_theme', 'bones_ahoy' );


/************* OEMBED SIZE OPTIONS *************/

if ( ! isset( $content_width ) ) {
	$content_width = 680;
}

/************* THUMBNAIL SIZE OPTIONS *************/

// Thumbnail sizes
add_image_size( 'bones-thumb-600', 600, 150, true );
add_image_size( 'bones-thumb-300', 300, 100, true );

/*
to add more sizes, simply copy a line from above
and change the dimensions & name. As long as you
upload a "featured image" as large as the biggest
set width or height, all the other sizes will be
auto-cropped.

To call a different size, simply change the text
inside the thumbnail function.

For example, to call the 300 x 100 sized image,
we would use the function:
<?php the_post_thumbnail( 'bones-thumb-300' ); ?>
for the 600 x 150 image:
<?php the_post_thumbnail( 'bones-thumb-600' ); ?>

You can change the names and dimensions to whatever
you like. Enjoy!
*/

add_filter( 'image_size_names_choose', 'bones_custom_image_sizes' );

function bones_custom_image_sizes( $sizes ) {
    return array_merge( $sizes, array(
        'bones-thumb-600' => __('600px by 150px'),
        'bones-thumb-300' => __('300px by 100px'),
    ) );
}

/*
The function above adds the ability to use the dropdown menu to select
the new images sizes you have just created from within the media manager
when you add media to your content blocks. If you add more image sizes,
duplicate one of the lines in the array and name it according to your
new image size.
*/

/************* THEME CUSTOMIZE *********************/

/*
  A good tutorial for creating your own Sections, Controls and Settings:
  http://code.tutsplus.com/series/a-guide-to-the-wordpress-theme-customizer--wp-33722

  Good articles on modifying the default options:
  http://natko.com/changing-default-wordpress-theme-customization-api-sections/
  http://code.tutsplus.com/tutorials/digging-into-the-theme-customizer-components--wp-27162

  To do:
  - Create a js for the postmessage transport method
  - Create some sanitize functions to sanitize inputs
  - Create some boilerplate Sections, Controls and Settings
*/

function bones_theme_customizer($wp_customize) {
  // $wp_customize calls go here.
  //
  // Uncomment the below lines to remove the default customize sections

  // $wp_customize->remove_section('title_tagline');
  // $wp_customize->remove_section('colors');
  // $wp_customize->remove_section('background_image');
  // $wp_customize->remove_section('static_front_page');
  // $wp_customize->remove_section('nav');

  // Uncomment the below lines to remove the default controls
  // $wp_customize->remove_control('blogdescription');

  // Uncomment the following to change the default section titles
  // $wp_customize->get_section('colors')->title = __( 'Theme Colors' );
  // $wp_customize->get_section('background_image')->title = __( 'Images' );
}

add_action( 'customize_register', 'bones_theme_customizer' );

/************* ACTIVE SIDEBARS ********************/

// Sidebars & Widgetizes Areas
function bones_register_sidebars() {
	register_sidebar(array(
		'id' => 'sidebar1',
		'name' => __( 'Sidebar 1', 'bonestheme' ),
		'description' => __( 'The first (primary) sidebar.', 'bonestheme' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget' => '</div>',
		'before_title' => '<h4 class="widgettitle">',
		'after_title' => '</h4>',
	));

	/*
	to add more sidebars or widgetized areas, just copy
	and edit the above sidebar code. In order to call
	your new sidebar just use the following code:

	Just change the name to whatever your new
	sidebar's id is, for example:

	register_sidebar(array(
		'id' => 'sidebar2',
		'name' => __( 'Sidebar 2', 'bonestheme' ),
		'description' => __( 'The second (secondary) sidebar.', 'bonestheme' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget' => '</div>',
		'before_title' => '<h4 class="widgettitle">',
		'after_title' => '</h4>',
	));

	To call the sidebar in your template, you can just copy
	the sidebar.php file and rename it to your sidebar's name.
	So using the above example, it would be:
	sidebar-sidebar2.php

	*/
} // don't remove this bracket!


/************* COMMENT LAYOUT *********************/

// Comment Layout
function bones_comments( $comment, $args, $depth ) {
   $GLOBALS['comment'] = $comment; ?>
  <div id="comment-<?php comment_ID(); ?>" <?php comment_class('cf'); ?>>
    <article  class="cf">
      <header class="comment-author vcard">
        <?php
        /*
          this is the new responsive optimized comment image. It used the new HTML5 data-attribute to display comment gravatars on larger screens only. What this means is that on larger posts, mobile sites don't have a ton of requests for comment images. This makes load time incredibly fast! If you'd like to change it back, just replace it with the regular wordpress gravatar call:
          echo get_avatar($comment,$size='32',$default='<path_to_url>' );
        */
        ?>
        <?php // custom gravatar call ?>
        <?php
          // create variable
          $bgauthemail = get_comment_author_email();
        ?>
        <img data-gravatar="http://www.gravatar.com/avatar/<?php echo md5( $bgauthemail ); ?>?s=40" class="load-gravatar avatar avatar-48 photo" height="40" width="40" src="<?php echo get_template_directory_uri(); ?>/library/images/nothing.gif" />
        <?php // end custom gravatar call ?>
        <?php printf(__( '<cite class="fn">%1$s</cite> %2$s', 'bonestheme' ), get_comment_author_link(), edit_comment_link(__( '(Edit)', 'bonestheme' ),'  ','') ) ?>
        <time datetime="<?php echo comment_time('Y-m-j'); ?>"><a href="<?php echo htmlspecialchars( get_comment_link( $comment->comment_ID ) ) ?>"><?php comment_time(__( 'F jS, Y', 'bonestheme' )); ?> </a></time>

      </header>
      <?php if ($comment->comment_approved == '0') : ?>
        <div class="alert alert-info">
          <p><?php _e( 'Your comment is awaiting moderation.', 'bonestheme' ) ?></p>
        </div>
      <?php endif; ?>
      <section class="comment_content cf">
        <?php comment_text() ?>
      </section>
      <?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?>
    </article>
  <?php // </li> is added by WordPress automatically ?>
<?php
} // don't remove this bracket!


/*
This is a modification of a function found in the
twentythirteen theme where we can declare some
external fonts. If you're using Google Fonts, you
can replace these fonts, change it in your scss files
and be up and running in seconds.
*/
function bones_fonts() {
  wp_enqueue_style('googleFonts', '//fonts.googleapis.com/css?family=Lato:400,700,400italic,700italic');
}

add_action('wp_enqueue_scripts', 'bones_fonts');


//TSP-ADD[S]
// タイトル変更
function titles(){
  add_theme_support('title-tag');
}
add_action( 'after_setup_theme', 'titles' );
// タイトル内のセパレートを「-」を「|」に変更する
function nendebcom_title_separator( $sep ){
  if ( is_page('airportbus') ) {
    $sep = '|時刻表・時間・乗り場|';
  } else {
    $sep = '|高知の貸切バス・送迎バス|';
  }

  return $sep;
}
add_filter( 'document_title_separator', 'nendebcom_title_separator' );

add_filter( 'pre_get_document_title', 'my_pre_get_document_title' );
function my_pre_get_document_title( $title ) {
  if ( is_front_page() ) {
    $title = '高知の貸切バス・送迎バス【信頼と実績のバス会社】高知駅前観光';
  }
  return $title;
}

function my_description() {
  // カスタムフィールドの値を読み込む
  $description = get_field('description');

  if( is_front_page() ) {
    $description = "「竜とそばかすの姫」聖地巡礼ツアー開催中！ 竜そばの舞台となった高知県をめぐるフリープラン 高知県・高知市の貸切バス、送迎バスは、株式会社高知駅前観光へ。創業70年を超えた「高知で最も古いバス会社」のひとつです。安全運転、きれいなバス、笑顔の接客サービスを大切に、運転手付きの大型バス、中型バス、小型バスを提供します。";
  }

  if (empty($description)) {
    return;
  }
?>
<meta name="description" content="<?php echo esc_html($description); ?>">
<?php
}

//「メディア」の初期タブを変更する
function change_media_uploader_default_router() {
?>
<script type="text/javascript">
jQuery(function($) {
  // 「メディアを挿入」の初期表示タブを「ファイルをアップロード」に
  wp.media.controller.Library.prototype.defaults.contentUserSetting = false;
  // 「アイキャッチ画像」の初期表示タブを「ファイルをアップロード」に
  wp.media.controller.FeaturedImage.prototype.defaults.contentUserSetting = false;
});
</script>
<?php
}
add_action( 'admin_footer-post-new.php', 'change_media_uploader_default_router' );
add_action( 'admin_footer-post.php', 'change_media_uploader_default_router' );


//確認用メールアドレスチェック
function wpcf7_main_validation_filter( $result, $tag ) {
  $type = $tag['type'];
  $name = $tag['name'];
  $_POST[$name] = trim( strtr( (string) $_POST[$name], "\n", " " ) );
  if ( 'email' == $type || 'email*' == $type ) {
    if (preg_match('/(.*)_confirm$/', $name, $matches)){
      $target_name = $matches[1];
      if ($_POST[$name] != $_POST[$target_name]) {
        if (method_exists($result, 'invalidate')) {
          $result->invalidate( $tag,"確認用のメールアドレスが一致していません");
      } else {
          $result['valid'] = false;
          $result['reason'][$name] = '確認用のメールアドレスが一致していません';
        }
      }
    }
  }
  return $result;
}

add_filter( 'wpcf7_validate_email', 'wpcf7_main_validation_filter', 11, 2 );
add_filter( 'wpcf7_validate_email*', 'wpcf7_main_validation_filter', 11, 2 );

///contact form7 のラジオボタン必須化
add_action( 'wpcf7_init', 'wpcf7_add_shortcode_radio_required' );
function wpcf7_add_shortcode_radio_required() {
  wpcf7_add_shortcode( array('radio*'), 'wpcf7_checkbox_form_tag_handler', true );
}
add_filter( 'wpcf7_validate_radio*', 'wpcf7_checkbox_validation_filter', 10, 2 );

// スパム対策2023.06.13
add_filter( 'wpcf7_validate_text', 'wpcf7_validate_kana', 11, 2);
add_filter( 'wpcf7_validate_text*', 'wpcf7_validate_kana', 11, 2);

function wpcf7_validate_kana ( $result, $tag ) {

  $tag = new WPCF7_Shortcode($tag);
  $name = $tag->name;
  $value = isset($_POST[$name]) ? trim( wp_unslash( strtr( (string) $_POST[$name], "\n", " " ) ) ) : "";

  // 入力項目名が、'furigana' の場合に実行
  if ( $name === "furigana" ) {
    // カタカナ以外だった場合
    if( !preg_match( "/^[ァ-ヾ]+$/u", $value ) ) {
      $result->invalidate($tag, "全角カタカナで入力してください。");
    }
  }
  return $result;
}

//時刻表PDFリンク出力
function disp_timetable() {
  //最新の時刻表を最大2つ取得する
  $args =	array(
      'posts_per_page'   => 2,
      'orderby'          => 'date',
      'order'            => 'DESC',
      'post_type'        => 'timetable',
      'post_status'      => 'publish',
      'caller_get_posts' => 1,
  );
  $st_query = new WP_Query( $args );

  date_default_timezone_set('Asia/Tokyo');
  $today = new DateTime();

  if ( $st_query->have_posts() ) {
    while ( $st_query->have_posts() )  {
      $st_query->the_post();

      $time_tables[] = array(
        'startdate' => get_field('startdate'),
        'pdf' => get_field('pdffile'),
        'content' => get_the_content(),
      );
    }

    $date = new DateTime($time_tables[0]['startdate']); //時刻表改正日取得
    if ($today >= $date) {
      //最新の時刻表改正日が過去日の場合
      ?>
        <div>
          <a href="<?php echo $time_tables[0]['pdf']; ?>" target="_blank"><img src="./images/09_rosen_time.png" alt="空港連絡バス時刻表" /></a><br />
          <p><?php echo $time_tables[0]['content']; ?></p>
        </div>
      <?php
    } else {
      //最新の時刻表改正日が未来日の場合
      ?>
        <div>
          <a href="<?php echo $time_tables[1]['pdf']; ?>" target="_blank"><img src="./images/09_rosen_time.png" alt="空港連絡バス時刻表" /></a><br />
          <p><?php echo $time_tables[1]['content']; ?></p>
        </div>
        <div>
          <a href="<?php echo $time_tables[0]['pdf']; ?>" target="_blank"><img src="./images/kochist_next.gif" alt="次回時刻表" /></a><br />
        </div>
      <?php
    }
  } else {
    echo '<p>時刻表はありません</p>';
  }
}

//フッタ用時刻表PDFリンク出力
function footer_disp_timetable() {
  //最新の時刻表を最大2つ取得する
  $args =	array(
      'posts_per_page'   => 2,
      'orderby'          => 'date',
      'order'            => 'DESC',
      'post_type'        => 'timetable',
      'post_status'      => 'publish',
      'caller_get_posts' => 1,
  );
  $st_query = new WP_Query( $args );

  date_default_timezone_set('Asia/Tokyo');
  $today = new DateTime();

  if ( $st_query->have_posts() ) {
    while ( $st_query->have_posts() )  {
      $st_query->the_post();

      $time_tables[] = array(
        'startdate' => get_field('startdate'),
        'pdf' => get_field('pdffile'),
        'content' => get_the_content(),
      );
    }

    $date = new DateTime($time_tables[0]['startdate']); //時刻表改正日取得
    if ($today >= $date) {
      //最新の時刻表改正日が過去日の場合
      $file=$time_tables[0]['pdf'];
    } else {
      //最新の時刻表改正日が未来日の場合
      $file=$time_tables[1]['pdf'];
    }
    echo '<a href="'.$file.'" target="_blank">時刻表PDF</a>';
  }
}

$news_kinds = [
	'important' => '重要なお知らせ',
	'airport' => '空港連絡バス',
	'highway' => '高速バス',
	'reserved' => '貸切バス',
	'recruit' => '採用情報'
];

function news_query($kind){
	$args =	array(
			'posts_per_page'   => 3,
			'paged'            => 1,
			'orderby'          => 'date',
			'order'            => 'DESC',
			'post_type'        => 'news',
			'post_status'      => 'publish',
			'caller_get_posts' => 1,

			'meta_query'       => [
					[
						'key'        => 'kind',
						'value'      => $kind,
						'compare'    => 'LIKE',
					],
				],
	);
	return new WP_Query( $args );
}


function news_kind_html($news){
	global $news_kinds;
	$kinds = get_field('kind',$news);
	foreach($kinds as $kind){
		echo '<span class="'.$kind,' mark">'.$news_kinds[$kind].'</span>';
	}
}

//メールフォーム　行先作成
function my_special_mail_tags( $output , $name) {

  $ikisaki = true;
  $days = '';
  switch($name) {
    case 'day1-ikisaki':
      $days = '1';
      break;
    case 'day2-ikisaki':
      $days = '2';
      break;
    case 'day3-ikisaki':
      $days = '3';
      break;
    case 'day4-ikisaki':
      $days = '4';
      break;
    case 'day5-ikisaki':
      $days = '5';
      break;
    default:
      $ikisaki = false;
      break;
  }

  if ($ikisaki == true) {
    $submission = WPCF7_Submission::get_instance();
    $data = $submission->get_posted_data();
    $output = '';

    for ($i = 1; $i <= 10; $i++){
      $target = $days.strval($i);
      if($data['mokuteki-name'.$target]) {
        $output = $output.'行き先['.strval($i). '] 名称：'.$data['mokuteki-name'.$target]."\n";
        $output = $output.'　　　　　住所：'.$data['mokuteki-address'.$target]."\n\n";
      }
    }
  }
  return $output;
}

add_filter('wpcf7_special_mail_tags', 'my_special_mail_tags', 10 ,3);

/* --------------------------------------------------
  デフォルト投稿のアーカイブ用スラッグを設定
-------------------------------------------------- */
//例）デフォルト投稿に任意のスラッグ名（information）を設定
function post_has_archive( $args, $post_type ) {
    if ( 'post' == $post_type ) {
        $args['rewrite'] = true;
        $args['has_archive'] = 'information';// スラッグ名
    }
    return $args;
}
add_filter( 'register_post_type_args', 'post_has_archive', 10, 2 );

function load_custom_css_for_specific_pages() {
  if (is_page(array('new-sommeil-profond', 'new-sommeil-profond-flow')) || is_single('sommeil-news') || is_archive('sommeil-news')) {
    wp_enqueue_style('custom-style', get_template_directory_uri() . '/css/custom-style.css');

  } elseif (is_page('sommeil-profond-lp')) {
      wp_enqueue_style('custom-style-2', get_template_directory_uri() . '/css/custom-style-2.css');
  }
}
add_action('wp_enqueue_scripts', 'load_custom_css_for_specific_pages');


// カスタム投稿タイプとカスタムタクソノミーの登録
function create_custom_post_type() {
  // カスタム投稿タイプの登録
  register_post_type('sommeil-news',
    array(
      'labels' => array(
        'name' => 'ソメプロNews',
        'singular_name' => 'ソメプロNews',
        'add_new' => '新規追加',
        'add_new_item' => '新規ソメプロNewsを追加',
        'edit_item' => 'ソメプロNewsを編集',
        'new_item' => '新規ソメプロNews',
        'view_item' => 'ソメプロNewsを見る',
        'search_items' => 'ソメプロNewsを検索',
        'not_found' => 'ソメプロNewsが見つかりませんでした',
        'not_found_in_trash' => 'ゴミ箱にソメプロNewsはありません',
        'all_items' => 'すべてのソメプロNews',
        'menu_name' => 'ソメプロNews',
        'name_admin_bar' => 'ソメプロNews'
      ),
      'public' => true,
      'has_archive' => true,
      'menu_position' => 5,
      'supports' => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments'),
      'taxonomies' => array('sommeil-category'),
      'show_in_rest' => true,
      'rewrite' => array('slug' => 'sommeil-news'),
    )
  );

  // カスタムタクソノミーの登録
  register_taxonomy(
    'sommeil-category',
    'sommeil-news',
    array(
      'labels' => array(
        'name' => 'ソメプロカテゴリー',
        'singular_name' => 'ソメプロカテゴリー',
        'search_items' => 'ソメプロカテゴリーを検索',
        'all_items' => 'すべてのソメプロカテゴリー',
        'parent_item' => '親ソメプロカテゴリー',
        'parent_item_colon' => '親ソメプロカテゴリー:',
        'edit_item' => 'ソメプロカテゴリーを編集',
        'update_item' => 'ソメプロカテゴリーを更新',
        'add_new_item' => '新規ソメプロカテゴリーを追加',
        'new_item_name' => '新規ソメプロカテゴリー名',
        'menu_name' => 'ソメプロカテゴリー',
      ),
      'rewrite' => array('slug' => 'sommeil-category'),
      'hierarchical' => true,
      'show_in_rest' => true,
    )
  );
}
add_action('init', 'create_custom_post_type');

function redirect_sommeil_profond_lp() {
  if (is_page_template('sommeil-profond-lp.php')) {
      wp_redirect(home_url('/new-sommeil-profond.php'), 301);
      exit;
  }
}
add_action('template_redirect', 'redirect_sommeil_profond_lp');






/* DON'T DELETE THIS CLOSING TAG */ ?>