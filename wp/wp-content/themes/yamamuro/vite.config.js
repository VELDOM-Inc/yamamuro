import { defineConfig } from "vite";
import { resolve } from "path";
// css
import autoprefixer from "autoprefixer";
import sassGlobImports from "vite-plugin-sass-glob-import";
import postcssSortMediaQueries from "postcss-sort-media-queries";
import postcssPresetEnv from "postcss-preset-env";
import cssDeclarationSorter from "css-declaration-sorter";
import cssnano from "cssnano";
// images
import { ViteImageOptimizer } from "vite-plugin-image-optimizer";
import liveReload from "vite-plugin-live-reload";
import VitePluginWebpAndPath from 'vite-plugin-webp-and-path';

const wpThemeName = "yamamuro";
const wpThemePath = "/wp-content/themes/" + wpThemeName;
const assetsPath = process.env.NODE_ENV === "development" ? `${wpThemePath}/public/assets` : `../`;

export default defineConfig({
  root: "", //開発ディレクトリ設定
  publicDir: "public",
  base: "./",
  optimizeDeps: {
    // package.jsonのdependenciesから自動検出
    auto: true
  },
  build: {
    outDir: resolve(__dirname, "dist"),
    emptyOutDir: true,
    manifest: true,
    write: true,
    rollupOptions: {
      input: {
        main: resolve(__dirname, "/assets/js/main.js"),
        editor_style: resolve(__dirname, "/assets/js/editor_style.js"),
      },
      output: {
        assetFileNames: (assetInfo) => {
          let extType = assetInfo.name.split(".").pop();
          if (/ttf|otf|eot|woff|woff2/i.test(extType)) {
            extType = "fonts";
          }
          if (/png|jpe?g|svg|gif|tiff|bmp|ico/i.test(extType)) {
            return `assets/images/[name].[extname]`;
          }
          if (extType === "css") {
            return `assets/css/[name].css`;
          }
          return `assets/[ext]/[name][extname]`;
        },
        chunkFileNames: `assets/js/[name].js`,
        entryFileNames: `assets/js/[name].js`,
      },
    },
  },
  css: {
    preprocessorOptions: {
      scss: {
        additionalData: `$baseDir: "${assetsPath}";`,
      },
    },
    devSourcemap: true,
    postcss: {
      plugins: [
        autoprefixer(),
        postcssSortMediaQueries({
          sort: "mobile-first",
        }),
        postcssPresetEnv({
          stage: 3,
          features: {
            "nesting-rules": true,
            "custom-media-queries": true,
            "color-functional-notation": true,
          },
        }),
        cssDeclarationSorter({
          order: "smacss",
        }),
        cssnano(),
      ],
    },
  },
  server: {
    strictPort: true,
    open: false,
    port: 3000,
    https: false,
    hmr: {
      host: "localhost",
    },
    // 開発サーバー用の追加設定
    cors: true,
    fs: {
      allow: ['..']
    },
    watch: {
      // Sassファイルの監視を強化
      include: [
        'assets/**/*.scss',
        'assets/**/*.sass',
        'assets/**/*.css',
        'assets/**/*.js',
        '**/*.php'
      ],
      ignored: [
        'node_modules/**',
        'dist/**',
        '.git/**'
      ],
      // ポーリング有効化（ファイル変更の確実な検知）
      usePolling: true,
      interval: 300
    }
  },
  plugins: [
    sassGlobImports({
      // glob importの監視を強化
      watchOptions: {
        ignored: ['node_modules/**', 'dist/**']
      }
    }),
    // ViteEjsPlugin(json),
    liveReload([
      "**/*.php",
      "template-parts/**/*.php",
      "include/**/*.php"
    ]),
    ViteImageOptimizer({
      png: {
        quality: 75,
      },
      jpeg: {
        quality: 75,
      },
      jpg: {
        quality: 75,
      },
      webp: {
        quality: 75,
        lossless: true,
      },
      avif: {
        quality: 75,
        lossless: true,
      },
    }),
    VitePluginWebpAndPath(),

  ],
});
