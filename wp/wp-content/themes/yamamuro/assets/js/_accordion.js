export function accordion() {
  /**
   * アコーディオンのアニメーション
   */
  // 高さを強制的に再計算させるヘルパー関数
  const forceReflow = (element) => {
    // offsetHeight を読み取ることでリフローを強制
    return element.offsetHeight;
  };

  // アコーディオンが開くときのWeb Animations APIアニメーション
  const openAnimation = (editor, accordion) => {
    // 現在の高さ（2行制限時）を取得
    accordion.classList.remove('is-open');
    editor.style.height = ''; // 既存の高さ設定をクリア
    forceReflow(editor); // リフローを強制
    const currentHeight = editor.offsetHeight;
    
    // フル高さを取得
    accordion.classList.add('is-open');
    forceReflow(editor); // リフローを強制
    const fullHeight = editor.offsetHeight;
    
    // 高さが同じ場合（既に展開済み）はアニメーションをスキップ
    if (currentHeight >= fullHeight) {
      return;
    }
    
    // 明示的に開始高さを設定
    editor.style.height = `${currentHeight}px`;
    
    // アニメーション実行
    const animation = editor.animate([
      { height: `${currentHeight}px` }, 
      { height: `${fullHeight}px` }
    ], {
      duration: 300,
      easing: "ease-out",
    });

    animation.onfinish = () => {
      // アニメーション完了後、height を auto に戻す
      editor.style.height = '';
    };
  };

  // アコーディオンが閉じるときのWeb Animations APIアニメーション
  const closeAnimation = (editor, accordion) => {
    // 現在の高さを取得（展開時）
    const fullHeight = editor.offsetHeight;
    
    // is-openクラスを削除して2行高さを取得
    accordion.classList.remove('is-open');
    forceReflow(editor); // リフローを強制
    const collapsedHeight = editor.offsetHeight;
    
    // 高さが同じ場合（既に縮小済み）はアニメーションをスキップ
    if (fullHeight <= collapsedHeight) {
      return;
    }
    
    // 明示的に開始高さを設定
    editor.style.height = `${fullHeight}px`;
    
    // アニメーション実行
    const animation = editor.animate([
      { height: `${fullHeight}px` }, 
      { height: `${collapsedHeight}px` }
    ], {
      duration: 300,
      easing: "ease-out",
    });

    animation.onfinish = () => {
      // アニメーション完了後、height を auto に戻す
      editor.style.height = '';
    };
  };

  // タブレット・モバイル判定
  const isMobile = () => {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
  };

  // アコーディオンの開閉アニメーションの設定
  const accordionWebAPI = () => {
    const accordions = document.querySelectorAll(".js-accordion");
    const isOpen = "is-open"; // アイコンの切り替え用クラス

    accordions.forEach((accordion) => {
      const summary = accordion.querySelector(".js-accordion-summary");
      const editor = accordion.querySelector(".p-accordion__editor");

      summary.addEventListener("click", (event) => {
        event.preventDefault(); // クリックイベントのキャンセル
        
        // タブレット・モバイルでは少し遅延を入れる
        const delay = isMobile() ? 50 : 0;
        
        setTimeout(() => {
          if (accordion.classList.contains(isOpen)) {
            summary.textContent = "more"; // テキストを"more"に変更
            closeAnimation(editor, accordion);
          } else {
            summary.textContent = "close"; // テキストを"close"に変更
            openAnimation(editor, accordion);
          }
        }, delay);
      });
    });
  };

  accordionWebAPI();
}
