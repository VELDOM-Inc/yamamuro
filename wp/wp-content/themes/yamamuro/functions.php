<?php

/**
 * 定数
 */
// 開発中のフラグ（Vite開発サーバーの起動状況で自動切り替え）
function is_vite_dev_server_running() {
    // fsockopenでViteサーバーの生存確認（タイムアウト1秒）
    $socket = @fsockopen('localhost', 3000, $errno, $errstr, 1);
    
    if ($socket) {
        fclose($socket);
        return true;
    }
    
    return false;
}

define('VITE_DEV', is_vite_dev_server_running());

// distフォルダのディレクトリ定数
define('DIST_DIR', 'dist');
define('DIST_URI', get_theme_file_uri('/' . DIST_DIR));
define('DIST_PATH', get_theme_file_path('/' . DIST_DIR));

/**
 * 外部ファイルの読み込み
 */
// ブロック関連
require_once get_theme_file_path('include/block.php');
// Viteの設定
require_once get_theme_file_path('include/vite_settings.php');
// 初期設定
require_once get_theme_file_path('include/init.php');
// 管理画面関連
require_once get_theme_file_path('include/admin.php');
// ユーザー画面関連
require_once get_theme_file_path('include/front.php');
// 投稿関連
require_once get_theme_file_path('include/post.php');
