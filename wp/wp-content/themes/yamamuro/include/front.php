<?php

/**
 * ユーザー画面関連の関数
 */

/**
 * 管理者のプロフィールページにアクセスした場合、トップページにリダイレクトする
 * @return void
 */
function redirect_author_page()
{
	if (is_author()) {
		$author_id = get_query_var('author');
		$user = get_userdata($author_id);

		// 管理者権限を持つユーザーの場合はリダイレクト
		if ($user && user_can($user->ID, 'administrator')) {
			wp_redirect(home_url());
			exit;
		}
	}
}
add_action('template_redirect', 'redirect_author_page');

/**
 * wp_nav_menuの第一階層liタグにclass追加
 * @param array $classes
 * @param object $item
 * @param object $args
 * @return array
 */
function add_additional_class_on_li($classes, $item, $args)
{
	if ($item->menu_item_parent == 0) {
		if (isset($args->add_li_class)) {
			$classes['class'] = $args->add_li_class;
		}
	}
	return $classes;
}
add_filter('nav_menu_css_class', 'add_additional_class_on_li', 1, 3);

/**
 * wp_nav_menuの第一階層liタグのaタグにclass追加
 * @param array $atts
 * @param object $item
 * @param object $args
 * @return array
 */
function add_additional_class_on_a($atts, $item, $args)
{
	if ($item->menu_item_parent == 0) {
		if (isset($args->add_a_class)) {
			$atts['class'] = isset($atts['class']) ? $atts['class'] . ' ' . $args->add_a_class : $args->add_a_class;
		}
	}
	return $atts;
}
add_filter('nav_menu_link_attributes', 'add_additional_class_on_a', 10, 3);

/**
 * メニューのカスタムリンクにサイトURLを追加
 */
function add_site_url_to_custom_links($items, $menu, $args)
{
	$site_url = get_site_url(); // サイトのURLを取得
	foreach ($items as $item) {
		if ($item->type === 'custom' && strpos($item->url, 'http') !== 0) { // カスタムリンクかつ http などがない場合
			$item->url = $site_url . $item->url; // URLの前にサイトのURLを追加
		}
	}
	return $items;
}
add_filter('wp_get_nav_menu_items', 'add_site_url_to_custom_links', 10, 3);


/**
 * 抜粋の最後の[...]を削除
 * @param string $more
 * @return string
 */
function remove_excerpt_more($more)
{
	return '...';
}
add_filter('excerpt_more', 'remove_excerpt_more');

/**
 * アーカイブページのタイトルから「アーカイブ：」を削除
 * @param string $title
 * @return string
 */
function change_archive_title($title)
{
	$titleArray = explode(': ', $title);
	if (isset($titleArray[1]) && !empty($titleArray[1])) {
			$title = $titleArray[1];
	}
	return $title;
}
add_filter('get_the_archive_title', 'change_archive_title');

/**
 * home.phpのときにog:typeをarticleに変更
 */
add_filter('ssp_output_og_type', 'custom_ssp_og_type', 10, 1);

function custom_ssp_og_type($og_type)
{
	if (is_home() || is_archive()) {
		return 'article';
	}
	return $og_type;
}

/**
 * Contact Form 7の改行やpタグを削除
 */
// Contact Form 7で自動挿入されるPタグ、brタグを削除
function wpcf7_autop_return_false()
{
	return false;
}
add_filter('wpcf7_autop_or_not', 'wpcf7_autop_return_false');

// ブラウザのズームによる画像サイズの変更を防ぐ
remove_action( 'wp_head', 'wp_print_auto_sizes_contain_css_fix', 1 );

/**
 * Yoast SEO でカスタム投稿newsのog:typeをarticleに変更
 */
add_filter('wpseo_opengraph_type', 'custom_wpseo_opengraph_type', 20, 1);

function custom_wpseo_opengraph_type($og_type)
{
	// newsの個別記事ページまたは一覧ページの場合
	if (is_singular('news') || is_post_type_archive('news') || is_post_type_archive('product-works') || is_singular('product-works') || is_post_type_archive('faq')) {
		return 'article';
	}
	return $og_type;
}

/**
 * Yoast SEOが出力するmetaタグの自己終了タグのスラッシュを削除
 */
add_action('wp_head', function() {
    ob_start();
}, 0);

add_action('wp_head', function() {
    $output = ob_get_clean();
    // Yoast SEOのmetaタグの自己終了タグのスラッシュを削除（末尾の空白も削除）
    $output = preg_replace('/<meta([^>]+?)\s*\/>/', '<meta$1>', $output);
    echo $output;
}, 9999);