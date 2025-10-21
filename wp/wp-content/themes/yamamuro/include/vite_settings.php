<?php

// 開発中の定数
define('VITE_DEV_SERVER', 'http://localhost:3000');

//viteで開発中の画像パスを get_theme_file_uri() で取得するための関数
// 本番と開発で画像のパスを変える
function get_vite_assets_path($path)
{
	if (VITE_DEV) {
		return VITE_DEV_SERVER . "/assets" . $path;
	} else {
		// 本番環境では画像拡張子をWebPに変換
		$webp_path = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);
		return DIST_URI . "/assets" . $webp_path;
	}
}

/**
 * Viteのmanifest.jsonを読み込む
 * @return array|null
 */
function get_vite_manifest()
{
	static $manifest = null;
	if ($manifest === null) {
		$manifest_path = DIST_PATH . '/.vite/manifest.json';
		if (file_exists($manifest_path)) {
			$content = file_get_contents($manifest_path);
			if ($content !== false) {
				$manifest = json_decode($content, true);
				if (json_last_error() !== JSON_ERROR_NONE) {
					error_log('Vite manifest JSON decode error: ' . json_last_error_msg());
					$manifest = [];
				}
			} else {
				error_log('Failed to read Vite manifest file: ' . $manifest_path);
				$manifest = [];
			}
		} else {
			$manifest = [];
		}
	}
	return $manifest;
}

/**
 * manifest.jsonからアセットパスを取得
 * @param string $entry
 * @return string
 */
function get_vite_asset($entry)
{
	if (VITE_DEV) {
		return VITE_DEV_SERVER . '/' . $entry;
	}

	$manifest = get_vite_manifest();
	if (isset($manifest[$entry])) {
		return DIST_URI . '/' . $manifest[$entry]['file'];
	}

	// フォールバック
	return DIST_URI . '/' . $entry;
}



// Viteでの開発をしていない場合のみ実行
if (!VITE_DEV) {
	/**
	 * Gutenberg用のCSSを追加
	 * @return void
	 */
	function vite_enqueue_block_assets()
	{
		$manifest = get_vite_manifest();

		// manifest.jsonがある場合
		if (isset($manifest['assets/js/editor_style.js']['css'])) {
			foreach ($manifest['assets/js/editor_style.js']['css'] as $css_file) {
				$css_path = DIST_PATH . '/' . $css_file;
				$version = file_exists($css_path) ? filemtime($css_path) : null;
				wp_enqueue_style('block-style', DIST_URI . '/' . $css_file, array(), $version);
			}
		} else {
			// フォールバック: manifest.jsonがない場合
			$css_path = DIST_PATH . '/assets/css/editor_style.css';
			if (file_exists($css_path)) {
				wp_enqueue_style('block-style', DIST_URI . '/assets/css/editor_style.css', array(), filemtime($css_path));
			}
		}
	}
	add_action('admin_enqueue_scripts', 'vite_enqueue_block_assets');

	/**
	 * CSSとJavaScriptの読み込み
	 * @return void
	 */
	function vite_script_init()
	{
		// manifest.jsonを使ったアセット読み込み
		$manifest = get_vite_manifest();

		// JSの読み込み
		if (isset($manifest['assets/js/main.js'])) {
			$js_file = $manifest['assets/js/main.js']['file'];
			$js_path = DIST_PATH . '/' . $js_file;
			$version = file_exists($js_path) ? filemtime($js_path) : null;
			wp_enqueue_script('theme-js', DIST_URI . '/' . $js_file, array(), $version, true);
		} else {
			// フォールバック: manifest.jsonがない場合
			$js_path = DIST_PATH . '/assets/js/main.js';
			if (file_exists($js_path)) {
				wp_enqueue_script('theme-js', DIST_URI . '/assets/js/main.js', array(), filemtime($js_path), true);
			}
		}

		// CSSの読み込み
		if (isset($manifest['assets/js/main.js']['css'])) {
			foreach ($manifest['assets/js/main.js']['css'] as $css_file) {
				$css_path = DIST_PATH . '/' . $css_file;
				$version = file_exists($css_path) ? filemtime($css_path) : null;
				wp_enqueue_style('theme-css', DIST_URI . '/' . $css_file, array(), $version);
			}
		} else {
			// フォールバック: manifest.jsonがない場合
			$css_path = DIST_PATH . '/assets/css/main.css';
			if (file_exists($css_path)) {
				wp_enqueue_style('theme-css', DIST_URI . '/assets/css/main.css', array(), filemtime($css_path));
			}
		}
	}
	add_action('wp_enqueue_scripts', 'vite_script_init');
} else {
	function vite_head_module_hook()
	{
		// Vite開発サーバーのHMR用スクリプト
		echo '<script type="module" src="' . VITE_DEV_SERVER . '/@vite/client"></script>';
		echo '<script type="module" crossorigin src="' . VITE_DEV_SERVER . '/assets/js/main.js"></script>';
	}
	add_action('wp_footer', 'vite_head_module_hook');

	function cors_http_header()
	{
		header("Access-Control-Allow-Origin: http://localhost:3000");
	}
	add_action('send_headers', 'cors_http_header');

	//管理画面用スタイル（開発時）
	function vite_enqueue_block_assets()
	{
		echo "<link rel='stylesheet' id='block-style' href='" . VITE_DEV_SERVER . "/assets/sass/editor_style.scss' type='text/css' media='all' />";
	}
	add_action('admin_enqueue_scripts', 'vite_enqueue_block_assets');
}
