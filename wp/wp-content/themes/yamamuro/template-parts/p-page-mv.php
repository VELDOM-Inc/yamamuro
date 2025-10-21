<?php
$title = "";
$slug = "";
$tag = "h1";

// 汎用的なタイトルとスラッグ取得
if (is_page()) {
	// 固定ページの場合
	$title = get_the_title();
	$slug = get_post_field('post_name', get_post());
} elseif (is_post_type_archive()) {
	// カスタム投稿タイプアーカイブの場合
	//$post_type_obj = get_post_type_object(get_post_type());
	//if ($post_type_obj) {
	//	$title = $post_type_obj->label;
	//}
	//$slug = get_post_type();

	//0件でnullになるため変更
	$post_type = get_query_var('post_type');
	if (is_array($post_type)) {
		$post_type = reset($post_type);
	}
	$post_type_obj = get_post_type_object($post_type);
	if ($post_type_obj) {
		$title = $post_type_obj->label;
	}
	$slug = $post_type;
} elseif (is_singular() && !is_page()) {
	// カスタム投稿タイプ詳細ページの場合
	$title = get_the_title(); // 個別投稿のタイトルを取得
	$slug = get_post_field('post_name', get_post());
} elseif (is_tax()) {
	// カスタムタクソノミーアーカイブの場合
	$title = single_term_title('', false);
	$term = get_queried_object();
	if ($term && isset($term->taxonomy)) {
		// news_categoryタクソノミーの場合はnewsに統一
		if ($term->taxonomy === 'news_category') {
			$slug = 'news';
		} else {
			$slug = $term->taxonomy;
		}
	}
} elseif (is_404()) {
	$title = '';
	$slug = '404 Not Found';
}

// スラッグをタイトルケースに変換（例: privacy-policy → Privacy Policy）
$subtitle = ucwords(str_replace('-', ' ', $slug));

// about-usの場合のみ「About us」に調整
if ($slug === 'about-us') {
	$subtitle = 'About us';
} elseif ($slug === 'faq') {
	$subtitle = 'FAQ';
} elseif ($slug === 'product-works') {
	$subtitle = 'Product & Works';
}

?>

<div class="p-page-mv js-mv">
	<div class="p-page-mv__inner l-inner">
		<div class="p-page-mv__heading">
			<hgroup class="c-heading _row _large _firstLetter">
				<p class="c-heading__en"><?php echo esc_html($subtitle); ?></p>
				<h1 class="c-heading__jp"><?php echo esc_html($title); ?></h1>
			</hgroup>
			<div class="p-page-mv__breadcrumbs u-hidden-sp">
				<div class="c-breadcrumb">
					<?php
					if (function_exists('yoast_breadcrumb')) {
						yoast_breadcrumb('<p id="breadcrumbs">', '</p>');
					}
					?>
				</div>
			</div>
		</div>
	</div>
</div>