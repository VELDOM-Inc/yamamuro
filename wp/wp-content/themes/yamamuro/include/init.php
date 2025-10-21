<?php

/**
 * 初期設定
 * @return void
 */
function my_setup()
{
	add_theme_support('post-thumbnails'); // アイキャッチ画像を有効化
	add_theme_support('automatic-feed-links'); // 投稿とコメントのRSSフィードのリンクを有効化
	add_theme_support('title-tag'); // タイトルタグ自動生成
	add_theme_support(
		'html5',
		array( // HTML5でマークアップ
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		)
	);
	add_theme_support('wp-block-styles'); // ブロックエディタ用のスタイルを有効化

	// ナビゲーションメニューを登録
	register_nav_menus(array(
		'primary' => __('ヘッダーメニュー', 'header'),
		'footer' => __('フッターメニュー', 'footer'),
		'drawer' => __('ドロワーメニュー', 'drawer'),
	));
}
add_action('after_setup_theme', 'my_setup');

/**
 * CSSとJavaScriptの読み込み
 * @return void
 */
function my_script_init()
{
	// jQueryの読み込み
	wp_enqueue_script('jquery');
	// YubinBangoライブラリ
	if (is_page("contact")) {
		// wp_enqueue_script('yubinbango', 'https://yubinbango.github.io/yubinbango/yubinbango.js', array(), null, true);
	}
	// micromodal.js の読み込み
	// wp_enqueue_script('micromodal', get_theme_file_uri('/assets/lib/micromodal/micromodal.min.js'), array(), filemtime(get_theme_file_path('/assets/lib/micromodal/micromodal.min.js')), true);
	// splide.js の読み込み
	wp_enqueue_script('splide', 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js', array(), null, true);
	wp_enqueue_style('splide', 'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css', array(), null, 'all');
}
add_action('wp_enqueue_scripts', 'my_script_init');

/**
 * セキュリティヘッダーの追加
 */
function add_security_headers()
{
	header('X-Content-Type-Options: nosniff');
	header('X-Frame-Options: SAMEORIGIN');
	header('X-XSS-Protection: 1; mode=block');
	header('Referrer-Policy: strict-origin-when-cross-origin');
}
add_action('send_headers', 'add_security_headers');

/**
 * 不要なタグを削除
 */
remove_action('wp_head', 'wp_generator'); // WordPressのバージョン情報
remove_action('wp_head', 'wlwmanifest_link'); // Windows Live Writer用のタグ
remove_action('wp_head', 'rsd_link'); // 外部ツールからの投稿
remove_action('wp_head', 'wp_shortlink_wp_head');  // 短縮URL
remove_action('wp_head', 'feed_links_extra', 3); // コメントフィード
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head'); // 前後の記事リンク
// 絵文字関連
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');
remove_filter('the_content_feed', 'wp_staticize_emoji');
remove_filter('comment_text_rss', 'wp_staticize_emoji');
remove_filter('wp_mail', 'wp_staticizse_emoji_for_email');
