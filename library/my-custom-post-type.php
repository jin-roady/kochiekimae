<?php
register_post_type(
    'news', //投稿タイプ名
    array(
        'label'=> '最新情報', //ラベル名
        'labels' => array(
            'name' => '最新情報' //管理画面のメニュー名
            ),
        'menu_position' => 4,
        'description'=> '最新情報登録',
        'public' => true, //公開状態
        'query_var' => true, // スラッグでURLをリクエストできる
        'hierarchical' => false, //固定ページのように親ページを指定するならtrue
        'rewrite' => array('slug' => 'news'), //スラッグ名
        'has_archive' => true, //パーマリンクがデフォルト以外、アーカイブページを表示する場合はtrue
        'supports' => array(
            'title',
            'editor',
        )
    )
);
register_post_type(
    'timetable', //投稿タイプ名
    array(
        'label'=> '時刻表', //ラベル名
        'labels' => array(
            'name' => '時刻表' //管理画面のメニュー名
            ),
        'menu_position' => 5,
        'description'=> '時刻表PDF登録',
        'public' => true, //公開状態
        'query_var' => true, // スラッグでURLをリクエストできる
        'hierarchical' => false, //固定ページのように親ページを指定するならtrue
        'rewrite' => array('slug' => 'timetable'), //スラッグ名
        'has_archive' => true, //パーマリンクがデフォルト以外、アーカイブページを表示する場合はtrue
        'supports' => array(
            'title',
            'editor',
        )
    )
);
?>
