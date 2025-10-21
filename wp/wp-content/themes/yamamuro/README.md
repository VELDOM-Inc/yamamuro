# Watanabe Electric WordPress Theme

## 概要

Viteを使用したモダンなWordPressテーマです。開発環境ではホットリロード、本番環境では最適化されたアセットを提供します。

## システム要件

- Node.js: 20.x 系
- Vite: 5.x
- WordPress環境
- EWWW Image Optimizer プラグイン（WebP変換用）

## 開発環境のセットアップ

1. リポジトリをクローンします。

```bash
git clone [リポジトリ URL]
```

2. 依存関係をインストールします。

```bash
npm install
```

3. 開発サーバーを起動します。

```bash
npm run dev
```

WordPressサイトが `localhost:3000` のVite開発サーバーに接続し、ホットリロードが有効になります。

## ビルドとデプロイ

### 本番用ビルド

```bash
npm run build
```

ビルド成果物は `/dist` ディレクトリに出力され、manifest.jsonベースでアセット管理されます。

### その他のコマンド

```bash
npm run preview          # 本番ビルドのプレビュー
npm run lint:style       # SCSS/CSSリント
npm run lint:style:fix   # SCSS/CSS自動修正
npm run lint             # JavaScriptリント
npm run lint:fix         # JavaScript自動修正
npm run lint:html        # HTMLリント
npm run lint:html:fix    # HTML自動修正
```

## アーキテクチャ

### Viteアセット管理

- **開発環境**: localhost:3000のVite開発サーバーから配信 + HMR
- **本番環境**: manifest.jsonを使用したハッシュベースのキャッシュバスティング

### 画像最適化

- **WebP変換**: EWWW Image Optimizerプラグインに委任
- **画像圧縮**: Vite Plugin Image Optimizerで自動最適化

### 画像のパスについて

- 画像ファイルは `/public/assets/images/` ディレクトリに配置
- PHP内で画像参照: `get_vite_assets_path("/images/your-image.jpg")`
- Sass内で画像参照: `background: url($baseDir + "/images/your-image.png");`

## CSS設計

### FLOCSS + BEM

プロジェクトはFLOCSS + BEM命名規則を採用しています。

```scss
// Foundation
@import "foundation/reset";

// Layout  
.l-header { /* レイアウト */ }

// Object
.c-button { /* コンポーネント */ }
.p-header { /* プロジェクト固有 */ }
.u-hidden-pc { /* ユーティリティ */ }
```

### レスポンシブ

```scss
@include mq() {          // デフォルト (md: 768px)
    /* タブレット・PC用スタイル */
}
@include mq(lg) {        // ラージ (1000px)
    /* PC用スタイル */
}
```

## ファイル構成

```
/
├── assets/
│   ├── js/                 # JavaScript
│   └── sass/              # SCSS
├── dist/                  # ビルド成果物
│   └── .vite/
│       └── manifest.json  # アセット管理用
├── include/               # PHP設定ファイル
│   ├── vite_settings.php  # Vite統合設定
│   ├── init.php          # テーマ初期設定
│   └── front.php         # フロントエンド関数
├── public/
│   └── assets/
│       └── images/        # 画像ファイル
├── template-parts/        # 再利用テンプレート
└── *.php                 # WordPressテンプレート
```

## 開発ガイドライン

### カラー定義
CSSカスタムプロパティを使用：

```css
:root {
  --color-primary: #0A3884;
  --color-text: #333;
}
```

### 画像形式
- 開発時: PNG/JPG
- 本番時: EWWW Image Optimizerが自動でWebP生成

詳細な開発情報は `CLAUDE.md` を参照してください。