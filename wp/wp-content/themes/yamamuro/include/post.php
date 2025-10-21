<?php

/**
 * 投稿関連
 */

/**
 * newsカスタム投稿のページネーション設定（6件ずつ）
 */
function set_news_posts_per_page($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_post_type_archive('news')) {
            $query->set('posts_per_page', 6);
        }
    }
}
add_action('pre_get_posts', 'set_news_posts_per_page');


/**
 * Yoast SEOのサイトマップで、投稿やカスタム投稿の詳細を削除する
 */
function exclude_custom_posts_from_yoast_sitemap($url, $type, $post) {
    // カスタム投稿タイプ（news, faq, product-works）の個別記事をサイトマップから除外
    if (in_array($post->post_type, ['news', 'faq', 'product-works'])) {
        return false;
    }
    return $url;
}
add_filter('wpseo_sitemap_entry', 'exclude_custom_posts_from_yoast_sitemap', 10, 3);

/**
 * Yoast SEOのサイトマップでカスタム投稿のアーカイブページは表示する
 */
function include_custom_post_archives_in_sitemap($sitemap_index) {
    // カスタム投稿タイプのアーカイブページは表示を許可
    return $sitemap_index;
}
add_filter('wpseo_sitemap_index', 'include_custom_post_archives_in_sitemap');
