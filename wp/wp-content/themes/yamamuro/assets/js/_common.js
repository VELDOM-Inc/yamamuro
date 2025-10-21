export function common() {
  /**
   * 360px以下はviewportを固定
   */

  const switchViewport = () => {
    const viewport = document.querySelector('meta[name="viewport"]');
    const value = window.outerWidth > 360 ? "width=device-width,initial-scale=1" : "width=360";
    if (viewport.getAttribute("content") !== value) {
      viewport.setAttribute("content", value);
    }
  };

  window.addEventListener("resize", debounce(switchViewport, 250), false);
  switchViewport();

  /**
   * ヘッダーがスクロールしたらクラスを付与
   * ヘッダーがMVより下に来たらクラスを付与
   */

  const header = document.getElementById("js-header");
  const mvElement = document.querySelector(".js-mv");

  if (header) {
    const headerScroll = () => {
      window.addEventListener("scroll", () => {

        // ヘッダーがMVより下に来た時のクラス付与
        if (mvElement) {
          const mvBottom = mvElement.getBoundingClientRect().bottom;
          if (mvBottom < 0) {
            header.classList.add("is-below-mv");
          } else {
            header.classList.remove("is-below-mv");
          }
        }
      });
    };

    headerScroll();
  }

  /**
   * スクロールバーの幅をCSSに格納
   */
  // スクロールバーの幅をCSSに格納する関数
  const updateScrollBarWidth = () => {
    const scrollBarWidth = window.innerWidth - document.documentElement.clientWidth;
    document.documentElement.style.setProperty("--scrollbar-width", `${scrollBarWidth}px`);
  };

  window.addEventListener("load", updateScrollBarWidth);
  window.addEventListener("resize", debounce(updateScrollBarWidth, 250));

  /**
   * スムーズスクロール
   */
  const smoothScroll = () => {
    // 固定ヘッダー（固定しない場合は = 0）
    const headerHeight = document.querySelector("header").offsetHeight + 20;

    // イージング関数（easeOutExpo）
    function scrollToPos(position) {
      const startPos = window.scrollY;
      const distance = Math.min(position - startPos, document.documentElement.scrollHeight - window.innerHeight - startPos);
      const duration = 800; // スクロールにかかる時間（ミリ秒）

      let startTime;

      function easeOutExpo(t, b, c, d) {
        return (c * (-Math.pow(2, (-10 * t) / d) + 1) * 1024) / 1023 + b;
      }

      function animation(currentTime) {
        if (startTime === undefined) {
          startTime = currentTime;
        }
        const timeElapsed = currentTime - startTime;
        const scrollPos = easeOutExpo(timeElapsed, startPos, distance, duration);
        window.scrollTo(0, scrollPos);
        if (timeElapsed < duration) {
          requestAnimationFrame(animation);
        } else {
          window.scrollTo(0, position);
        }
      }

      requestAnimationFrame(animation);
    }

    // ページ内のスムーススクロール
    for (const link of document.querySelectorAll('a[href*="#"]')) {
      link.addEventListener("click", (e) => {
        const hash = e.currentTarget.hash;
        const target = document.getElementById(hash.slice(1));

        // 現在のページ内リンクかどうかを確認
        if (e.currentTarget.host === window.location.host && e.currentTarget.pathname === window.location.pathname) {
          // ページトップへ("#"と"#top"）
          if (!hash || hash === "#top") {
            e.preventDefault();
            scrollToPos(1); // iOSのChromeで固定ヘッダーが動くバグがあるため0ではなく1に

            // アンカーへ
          } else if (target) {
            e.preventDefault();
            const position = target.getBoundingClientRect().top + window.scrollY - headerHeight;
            scrollToPos(position);

            // URLにハッシュを含める
            history.pushState(null, "", hash);
          }
        }
      });
    }

    // 別ページ遷移後のスムーススクロール
    const urlHash = window.location.hash;
    if (urlHash) {
      const target = document.getElementById(urlHash.slice(1));
      if (target) {
        // ページトップから開始（ブラウザ差異を考慮して併用）
        history.replaceState(null, "", window.location.pathname);
        window.scrollTo(0, 0);

        window.addEventListener("load", () => {
          const position = target.getBoundingClientRect().top + window.scrollY - headerHeight;
          scrollToPos(position);

          // ハッシュを再設定
          history.replaceState(null, "", window.location.pathname + urlHash);
        });
      }
    }
  };

  smoothScroll();

  /**
   * ヘッダーの高さを取得してCSS変数に格納する関数
   */
  const setHeaderHeight = () => {
    const header = document.querySelector("header");
    if (!header) return; // ヘッダーが見つからない場合は何もせず終了

    const height = header.offsetHeight;
    document.documentElement.style.setProperty("--header-height", `${height}px`);
  };

  // リサイズ時にヘッダーの高さを再設定
  window.addEventListener("resize", debounce(setHeaderHeight, 300));
  setHeaderHeight();


  /**
   * ページトップボタンの表示をページ上から400px以上スクロールしたら表示
   */
  const initPageTop = () => {
    const pageTop = document.querySelector(".js-pagetop");
    if (!pageTop) return;

    window.addEventListener("scroll", () => {
      if (window.scrollY > 400) {
        pageTop.classList.add("is-show");
      } else {
        pageTop.classList.remove("is-show");
      }
    });
  };

  initPageTop();

  /**
   * フッターアコーディオン
   */
  const initFooterAccordion = () => {
    const accordionItems = document.querySelectorAll(".p-footer__item:has(.p-footer__subList)");

    accordionItems.forEach((item) => {
      const link = item.querySelector(".p-footer__itemLink");
      const plus = item.querySelector(".p-footer__itemPlus");
      const subList = item.querySelector(".p-footer__subList");

      if (!link || !plus || !subList) return;

      // 初期状態の設定
      const handleResize = () => {
        if (window.innerWidth <= 1000) {
          subList.style.display = "none";
          subList.style.height = "0";
          subList.style.overflow = "hidden";
          subList.style.transition = "height 0.3s ease";
          item.classList.remove("is-open");
        } else {
          subList.style.display = "";
          subList.style.height = "";
          subList.style.overflow = "";
          subList.style.transition = "";
          item.classList.remove("is-open");
        }
      };

      // 初期化
      handleResize();

      // リサイズイベント
      window.addEventListener(
        "resize",
        debounce(() => {
          const wasOpen = item.classList.contains("is-open");
          handleResize();
          // 画面幅が1000px以上になった時にアコーディオンを初期化
          if (window.innerWidth > 1000 && wasOpen) {
            item.classList.remove("is-open");
          }
        }, 250)
      );

      // プラスボタンのクリックイベント
      plus.addEventListener("click", (event) => {
        event.preventDefault();
        event.stopPropagation();

        // 1000px以下の場合のみアコーディオン動作
        if (window.innerWidth <= 1000) {
          const isOpen = item.classList.contains("is-open");

          if (isOpen) {
            // 閉じる
            subList.style.height = subList.scrollHeight + "px";
            subList.offsetHeight; // reflow を強制
            subList.style.height = "0";
            item.classList.remove("is-open");
          } else {
            // 開く
            subList.style.display = "grid";
            subList.style.overflow = "hidden";
            subList.style.height = "0";
            const height = subList.scrollHeight;
            subList.style.height = height + "px";
            item.classList.add("is-open");
          }

          // アニメーション終了後の処理
          subList.addEventListener("transitionend", function handleTransition() {
            if (item.classList.contains("is-open")) {
              subList.style.height = "auto";
            } else {
              subList.style.display = "none";
            }
            subList.removeEventListener("transitionend", handleTransition);
          });
        }
      });

      // メインリンクのクリック処理（1000px以下ではアコーディオン、1000px以上では通常のリンク）
      link.addEventListener("click", (event) => {
        if (window.innerWidth <= 1000 && subList) {
          event.preventDefault();
          plus.click();
        }
      });
    });
  };

  initFooterAccordion();
}

export function debounce(callback, delay) {
  let timer = null;
  return (...args) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
      callback.apply(this, args);
    }, delay);
  };
}
