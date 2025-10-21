import Lenis from "@studio-freight/lenis";

export function lenis() {
  let lenis = null;
  let breakpoint = 768;

  // Lenisを無効化したいページのパスを配列で指定
  const excludedPaths = [
    '/contact',
  ];

  // パスをチェックしてLenisを無効化すべきか判定
  function shouldDisableLenis() {
    // 末尾のスラッシュを削除して正規化
    const currentPath = window.location.pathname.replace(/\/$/, '');

    // 除外パスのいずれかに一致するかチェック
    return excludedPaths.some(path => {
      const normalizedExcludePath = path.replace(/\/$/, '');
      return currentPath === normalizedExcludePath;
    });
  }

  function initializeLenis() {
    // 除外パスの場合は初期化せず、既存のインスタンスがあれば破棄
    if (shouldDisableLenis()) {
      destroyLenis();
      return;
    }

    if (window.innerWidth >= breakpoint && !lenis) {
      lenis = new Lenis({
        // Lenisの設定
      });
      function raf(time) {
        if (lenis) {
          lenis.raf(time);
        }
        requestAnimationFrame(raf);
      }
      requestAnimationFrame(raf);
    }
  }

  function destroyLenis() {
    if (lenis) {
      lenis.destroy();
      lenis = null;
    }
  }

  // ウィンドウのリサイズ時にもLenisのインスタンスを再初期化
  window.addEventListener("resize", function () {
    // 除外パスの場合は何もしない
    if (shouldDisableLenis()) {
      destroyLenis();
      return;
    }

    if (window.innerWidth >= breakpoint) {
      initializeLenis();
    } else {
      destroyLenis();
    }
  });

  // 初期化
  initializeLenis();
}
