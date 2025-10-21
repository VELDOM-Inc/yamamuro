<?php

/**
 * 管理画面のカスタマイズ
 */

/**
 * 管理画面からメインメニューを非表示にする
 * @return void
 */
function remove_menus()
{
	// remove_menu_page('index.php'); // ダッシュボード
	remove_menu_page('edit.php'); // 投稿
	// remove_menu_page('edit.php?post_type=news'); //カスタム投稿タイプnews
	// remove_menu_page('upload.php'); // メディア
	// remove_menu_page('edit.php?post_type=page'); // 固定ページ
	remove_menu_page('edit-comments.php'); // コメント
	// remove_menu_page('themes.php'); // 外観
	// remove_menu_page('plugins.php'); // プラグイン
	// remove_menu_page('users.php'); // ユーザー
	// remove_menu_page('tools.php'); // ツール
	// remove_menu_page('options-general.php'); // 設定
}
add_action('admin_menu', 'remove_menus', 999);

/**
 * 管理画面からメインメニューを非表示にする
 * @return void
 */
function remove_sub_menus()
{
	// remove_submenu_page('index.php', 'index.php'); // ダッシュボード → ホーム
	// remove_submenu_page('index.php', 'update-core.php'); // ダッシュボード → 更新

	// remove_submenu_page('edit.php', 'edit.php'); // 投稿 → 投稿一覧
	// remove_submenu_page('edit.php', 'post-new.php'); // 投稿 → 新規追加
	// remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=category'); // 投稿 → カテゴリー
	remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=post_tag'); // 投稿 → タグ

	// remove_submenu_page('edit.php?post_type=news', 'post-new.php?post_type=news'); //カスタム投稿「news」 新規追加
	// remove_submenu_page('edit.php?post_type=news', 'edit-tags.php?taxonomy=news_cat&post_type=news'); //カスタム投稿newsのカスタムタクソノミーnews_cat

	// remove_submenu_page('upload.php', 'upload.php'); // メディア → ライブラリ
	// remove_submenu_page('upload.php', 'media-new.php'); // メディア → 新規追加

	// remove_submenu_page('edit.php?post_type=page', 'edit.php?post_type=page'); // 固定 → 固定ページ一
	// remove_submenu_page('edit.php?post_type=page', 'post-new.php?post_type=page'); // 固定 → 新規追加

	// remove_submenu_page('themes.php', 'themes.php'); // 外観 → テーマ
	// remove_submenu_page('themes.php', 'customize.php?return=' . rawurlencode($_SERVER['REQUEST_URI'])); // 外観 → カスタマイズ
	// remove_submenu_page('themes.php', 'nav-menus.php'); // 外観 → メニュー
	// remove_submenu_page('themes.php', 'widgets.php'); // 外観 → ウィジェット
	// remove_submenu_page('themes.php', 'theme-editor.php'); // 外観 → テーマエディタ

	// remove_submenu_page('plugins.php', 'plugins.php'); // プラグイン → インストール済みプラグイン
	// remove_submenu_page('plugins.php', 'plugin-install.php'); // プラグイン → 新規追加
	// remove_submenu_page('plugins.php', 'plugin-editor.php'); // プラグイン → プラグインエディタ

	// remove_submenu_page('users.php', 'users.php'); // ユーザー → ユーザー一覧
	// remove_submenu_page('users.php', 'user-new.php'); // ユーザー → 新規追加
	// remove_submenu_page('users.php', 'profile.php'); // ユーザー → あなたのプロフィール

	// remove_submenu_page('tools.php', 'tools.php'); // ツール → 利用可能なツール
	// remove_submenu_page('tools.php', 'import.php'); // ツール → インポート
	// remove_submenu_page('tools.php', 'export.php'); // ツール → エクスポート
	// remove_submenu_page('tools.php', 'site-health.php'); // ツール → サイトヘルス
	// remove_submenu_page('tools.php', 'export-personal-data.php'); // ツール → 個人データのエクスポート
	// remove_submenu_page('tools.php', 'erase-personal-data.php'); // ツール → 個人データの消去

	// remove_submenu_page('options-general.php', 'options-general.php'); // 設定 → 一般
	// remove_submenu_page('options-general.php', 'options-writing.php'); // 設定 → 投稿設定
	// remove_submenu_page('options-general.php', 'options-reading.php'); // 設定 → 表示設定
	// remove_submenu_page('options-general.php', 'options-discussion.php'); // 設定 → ディスカッション
	// remove_submenu_page('options-general.php', 'options-media.php'); // 設定 → メディア
	// remove_submenu_page('options-general.php', 'options-permalink.php'); // 設定 → パーマリンク
	// remove_submenu_page('options-general.php', 'privacy.php'); // 設定 → プライバシー
}
add_action('admin_menu', 'remove_sub_menus', 999);

/**
 * 管理画面からプラグインメニューを非表示にする
 * @return void
 */
function remove_plugins_menus()
{
	// remove_menu_page('wpcf7'); // Contact Form 7
	// remove_menu_page('cptui_main_menu'); // Custom Post Type UI
}
add_action('admin_menu', 'remove_plugins_menus');

/**
 * 管理画面からアドミンバーのメニューを非表示にする
 * @param WP_Admin_Bar $wp_admin_bar
 * @return void
 */
function remove_admin_bar_menus($wp_admin_bar)
{
	// $wp_admin_bar->remove_menu('wp-logo'); // ロゴ
	// $wp_admin_bar->remove_menu('about'); // ロゴ → WordPressについて
	// $wp_admin_bar->remove_menu('wporg'); // ロゴ → WordPress.org
	// $wp_admin_bar->remove_menu('documentation'); // ロゴ → ドキュメンテーション
	// $wp_admin_bar->remove_menu('support-forums'); // ロゴ → サポート
	// $wp_admin_bar->remove_menu('feedback'); // ロゴ → フィードバック
	// $wp_admin_bar->remove_menu('site-name'); // サイト名
	// $wp_admin_bar->remove_menu('comments'); // コメント
	// $wp_admin_bar->remove_menu('new-content'); // 新規
	// $wp_admin_bar->remove_menu('new-post'); // 新規 → 投稿
	// $wp_admin_bar->remove_menu('new-media'); // 新規 → メディア
	// $wp_admin_bar->remove_menu('new-page'); // 新規 → 固定
	// $wp_admin_bar->remove_menu('new-user'); // 新規 → ユーザー
	// $wp_admin_bar->remove_menu('customize'); // カスタマイズ
	// $wp_admin_bar->remove_menu('edit'); // 固定ページを編集
	// $wp_admin_bar->remove_menu('my-account'); //こんにちは、[ユーザー名]さん
	// $wp_admin_bar->remove_menu('user-info'); // ユーザー → [ユーザー名]
	// $wp_admin_bar->remove_menu('edit-profile'); //ユーザー → プロフィールを編集
	// $wp_admin_bar->remove_menu('logout'); //ユーザー → ログアウト
	// $wp_admin_bar->remove_menu('search'); //検索
}
add_action('admin_bar_menu', 'remove_admin_bar_menus', 999);

/**
 * 順番を変更する
 * @param array $menu_order
 * @return array
 */

function custom_menu_order($menu_order)
{
	if (!$menu_order) {
		return true;
	}

	return array(
		// 'index.php', // ダッシュボード
		// 'separator1', // 仕切り
		// 'edit.php', // 投稿
		// 'edit.php?post_type=blog', // カスタム投稿 ブログ
		// 'upload.php',
		// 'edit.php?post_type=page', // 固定ページ
		// 'edit-comments.php', // コメント
		// 'separator2', // 仕切り
		// 'themes.php', // 外観
		// 'plugins.php', // プラグイン
		// 'users.php', // ユーザー

		// 'tools.php', // ツール
		// 'options-general.php', // 設定
		// 'separator-last', // 仕切り
	);
}
add_filter('custom_menu_order', 'custom_menu_order');
add_filter('menu_order', 'custom_menu_order');

/**
 * 投稿・カテゴリのラベルを変更する
 * @return void
 */
function custom_post_menu_label()
{
	// global $menu;
	global $submenu;
	// $menu[5][0] = 'お知らせ';
	// $submenu['edit.php'][5][0] = 'お知らせ一覧';
	// $submenu['edit.php'][10][0] = '新規追加';
	// $submenu['edit.php'][15][0] = 'カテゴリ（メーカー）';
}
add_action('admin_menu', 'custom_post_menu_label');

// function custom_post_object_label()
// {
// 	global $wp_post_types;
// 	$labels = &$wp_post_types['post']->labels;
// 	$labels->name = 'お知らせ';
// 	$labels->singular_name = 'お知らせ';
// 	$labels->name_admin_bar = 'お知らせ';
// 	$labels->add_new = '新規追加';
// 	$labels->add_new_item = 'お知らせを追加';
// 	$labels->edit_item = 'お知らせの編集';
// 	$labels->new_item = '新規お知らせ';
// 	$labels->view_item = 'お知らせを表示';
// 	$labels->search_items = 'お知らせを検索';
// 	$labels->not_found = 'お知らせが見つかりませんでした';
// 	$labels->not_found_in_trash = 'ゴミ箱にお知らせは見つかりませんでした';
// }
// add_action('init', 'custom_post_object_label');

// メール通知停止
// add_filter( 'auto_plugin_update_send_email', '__return_false' ); // プラグインの自動更新通知メール
// add_filter( 'auto_theme_update_send_email', '__return_false' ); // テーマの自動更新通知メール
// add_filter('auto_core_update_send_email' , '__return_false'); // WordPress本体の自動更新通知メールを停止する

/**
 * ログイン画面のロゴを変更する
 * @return void
 */
function custom_login_logo()
{
?>
	<style type="text/css">
		#login h1 a {
			display: block;
			background-repeat: no-repeat;
			background-size: cover;
			background-image: url(<?php echo get_theme_file_uri('/assets/img/common/logo.jpg'); ?>);
			width: 231px;
			height: 83px;
		}
	</style>
<?php
}
add_action('login_head', 'custom_login_logo');

/**
 * ログイン画面のロゴのリンク先を変更する
 */
function custom_login_logo_url()
{
	return get_bloginfo('url');
}
add_filter('login_headerurl', 'custom_login_logo_url');

/**
 * product-works投稿タイプの管理画面一覧にtypeカラムを追加
 */
function add_product_works_type_column($columns) {
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['type'] = 'タイプ';
        }
    }
    return $new_columns;
}
add_filter('manage_product-works_posts_columns', 'add_product_works_type_column');

/**
 * product-works投稿タイプの管理画面一覧でtypeカラムの内容を表示
 */
function show_product_works_type_column($column, $post_id) {
    if ($column === 'type') {
        $type = function_exists('get_field') ? get_field('type', $post_id) : get_post_meta($post_id, 'type', true);
        if ($type === '製品') {
            echo '製品';
        } elseif ($type === '実績') {
            echo '実績';
        } else {
            echo '未設定';
        }
    }
}
add_action('manage_product-works_posts_custom_column', 'show_product_works_type_column', 10, 2);
