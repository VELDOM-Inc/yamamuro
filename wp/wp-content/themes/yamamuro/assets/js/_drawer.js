export function drawer() {
  // キーボードイベントの処理（先に定義）
  let onKeydown;

  // モーダルを閉じる関数
  const closeDrawer = (modal, openButton, focusTarget = openButton) => {
    modal.classList.remove("is-open");
    modal.classList.add("is-close");
    openButton.setAttribute("aria-expanded", "false");

    // キーボードイベントリスナーを削除
    if (onKeydown) {
      document.removeEventListener("keydown", onKeydown);
    }

    // アニメーションが終了したらモーダルを閉じる
    modal.addEventListener(
      "animationend",
      function () {
        modal.classList.remove("is-close");
        modal.close();
        // フォーカスを移動（デフォルトは開くボタン、ページ内リンクの場合は対象の要素）
        if (focusTarget) {
          focusTarget.focus();
        }
      },
      { once: true }
    );
  };

  // 768px以上の画面サイズかチェック
  const checkDesktopSize = () => {
    return window.innerWidth >= 1540;
  };

  // リサイズ時のアコーディオン状態調整
  const handleAccordionResize = () => {
    const accordionItems = document.querySelectorAll('.p-drawer__item:has(.p-drawer__subList)');

    accordionItems.forEach((item) => {
      const subList = item.querySelector('.p-drawer__subList');
      if (!subList) return;

      if (window.innerWidth > 1000) {
        // 1000px以上では通常表示
        subList.style.display = '';
        subList.style.height = '';
        item.classList.remove('is-open');
      } else {
        // 1000px以下では閉じた状態にリセット
        if (!item.classList.contains('is-open')) {
          subList.style.display = 'none';
          subList.style.height = '';
        }
      }
    });
  };

  // リサイズイベントのハンドラー
  const handleResize = () => {
    if (checkDesktopSize()) {
      // 768px以上の場合、開いているモーダルを閉じる
      const openModal = document.querySelector(".js-modal.is-open");
      if (openModal) {
        const openButton = document.querySelector(`[aria-controls="${openModal.id}"]`);
        if (openButton) {
          closeDrawer(openModal, openButton);
        }
      }
    }
    // アコーディオンの状態も調整
    handleAccordionResize();
  };

  // リサイズイベントを監視（デバウンス付き）
  let resizeTimer;
  window.addEventListener("resize", () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(handleResize, 250);
  });

  // アコーディオン機能のセットアップ（1000px以下のみ）
  const setupAccordion = () => {
    const accordionItems = document.querySelectorAll('.p-drawer__item:has(.p-drawer__subList)');

    accordionItems.forEach((item) => {
      const link = item.querySelector('.p-drawer__link');
      const plus = item.querySelector('.p-drawer__linkPlus');
      const subList = item.querySelector('.p-drawer__subList');

      if (!link || !plus || !subList) return;

      // 初期状態でサブリストを非表示にする
      if (window.innerWidth <= 1000) {
        subList.style.display = 'none';
        item.classList.remove('is-open');
      } else {
        subList.style.display = '';
        item.classList.remove('is-open');
      }

      // プラスボタンのクリックイベント
      plus.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopPropagation();

        // 1000px以下の場合のみアコーディオン動作
        if (window.innerWidth <= 1000) {
          const isOpen = item.classList.contains('is-open');

          if (isOpen) {
            // 閉じる
            subList.style.height = subList.scrollHeight + 'px';
            requestAnimationFrame(() => {
              subList.style.height = '0';
            });
            item.classList.remove('is-open');
          } else {
            // 開く
            subList.style.display = 'grid';
            subList.style.height = '0';
            requestAnimationFrame(() => {
              subList.style.height = subList.scrollHeight + 'px';
            });
            item.classList.add('is-open');
          }

          // アニメーション終了後の処理
          subList.addEventListener('transitionend', function handleTransition() {
            if (item.classList.contains('is-open')) {
              subList.style.height = 'auto';
            } else {
              subList.style.display = 'none';
            }
            subList.removeEventListener('transitionend', handleTransition);
          });
        }
      });

      // メインリンクのクリック処理（1000px以下ではアコーディオン、1000px以上では通常のリンク）
      link.addEventListener('click', (event) => {
        if (window.innerWidth <= 1000 && subList) {
          event.preventDefault();
          plus.click();
        }
      });
    });
  };


  // モーダルの設定
  const setupModal = (modal) => {
    const openButton = document.querySelector(`[aria-controls="${modal.id}"]`);
    const closeButton = modal.querySelector(".js-close-button");

    // モーダルの開閉ボタンがない場合は処理を終了
    if (!openButton) {
      return;
    }

    // モーダルの開くボタンがクリックされた場合の処理
    openButton.addEventListener("click", (event) => {
      event.preventDefault();
      if (modal.open) {
        closeDrawer(modal, openButton);
      } else {
        openDrawer(modal, openButton);
      }
    });

    // モーダルの閉じるボタンがクリックされた場合の処理
    if (closeButton) {
      closeButton.addEventListener("click", (event) => {
        event.preventDefault();
        closeDrawer(modal, openButton);
      });
    }

    // モーダルの背景がクリックされた場合の処理
    modal.addEventListener("click", (event) => {
      if (event.target === modal) {
        closeDrawer(modal, openButton);
      }
    });

    // モーダル内のリンクがクリックされた場合の処理
    modal.querySelectorAll('a[href^="#"]').forEach((anchor) => {
      anchor.addEventListener("click", (event) => {
        event.preventDefault();
        const targetId = anchor.getAttribute("href").slice(1);
        const targetElement = document.getElementById(targetId);
        closeDrawer(modal, openButton, null);
      });
    });
  };

  // フォーカストラップの実装
  const trapFocus = (modal) => {
    const focusableElements = modal.querySelectorAll('a[href], button, textarea, input[type="text"], input[type="radio"], input[type="checkbox"], select');
    const firstFocusableElement = focusableElements[0];
    const lastFocusableElement = focusableElements[focusableElements.length - 1];

    const handleTabKey = (event) => {
      if (event.key === "Tab") {
        if (event.shiftKey) {
          // Shift + Tab
          if (document.activeElement === firstFocusableElement) {
            lastFocusableElement.focus();
            event.preventDefault();
          }
        } else {
          // Tab
          if (document.activeElement === lastFocusableElement) {
            firstFocusableElement.focus();
            event.preventDefault();
          }
        }
      }
    };

    return handleTabKey;
  };

  // キーボードイベントの処理を定義
  onKeydown = (event) => {
    const openModal = document.querySelector(".js-modal.is-open");

    if (event.key === "Escape" && openModal) {
      // Escキーでモーダルを閉じる
      const openButton = document.querySelector(`[aria-controls="${openModal.id}"]`);
      event.preventDefault();
      closeDrawer(openModal, openButton);
    }

    // フォーカストラップ（モーダルが開いている場合のみ）
    if (openModal) {
      const handleTabKey = trapFocus(openModal);
      handleTabKey(event);
    }
  };

  // モーダルを開く関数
  const openDrawer = (modal, openButton) => {
    modal.show();
    openButton.setAttribute("aria-expanded", "true");
    modal.classList.add("is-open");
    document.addEventListener("keydown", onKeydown);

    // 最初のフォーカス可能な要素にフォーカスを移動
    const focusableElements = modal.querySelectorAll('a[href], button, textarea, input[type="text"], input[type="radio"], input[type="checkbox"], select');
    if (focusableElements.length > 0) {
      focusableElements[0].focus();
    }
  };

  const modals = document.querySelectorAll(".js-modal");
  // モーダルがない場合は処理を終了
  if (modals.length !== 0) {
    // モーダルの設定
    modals.forEach((modal) => {
      setupModal(modal);
    });
  }

  // アコーディオン機能をセットアップ
  setupAccordion();
}
