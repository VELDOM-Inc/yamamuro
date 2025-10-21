import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
gsap.registerPlugin(ScrollTrigger);

export function animation() {
  animateElements(
    ".js-fade-in",
    {
      opacity: 0,
    },
    {
      opacity: 1,
      transform: "translateY(0)",
    }
  );
  animateElements(
    ".js-fade-up",
    {
      opacity: 0,
      transform: "translateY(60px)",
    },
    {
      opacity: 1,
      transform: "translateY(0)",
    }
  );
  animateElements(
    ".js-fade-in-left",
    {
      opacity: 0,
      transform: "translateX(-60px)",
    },
    {
      opacity: 1,
      transform: "translateX(0)",
    }
  );
  animateElements(
    ".js-fade-in-right",
    {
      opacity: 0,
      transform: "translateX(60px)",
    },
    {
      opacity: 1,
      transform: "translateX(0)",
    }
  );

  // loadしたら js-showを付与
  window.addEventListener("load", () => {
    const elements = document.querySelectorAll(".js-mv-show");
    elements.forEach((element) => {
      element.classList.add("is-show");
    });
  });

  // パララックスアニメーション
  const parallaxContainers = document.querySelectorAll(".js-parallax");
  if (parallaxContainers.length > 0) {
    parallaxContainers.forEach((container) => {
      const image = container.querySelector("img");
      if (!image) return;

      // 移動量を data-speed 属性から取得（デフォルトは -100px）
      const speed = container.getAttribute("data-speed") || -100;

      gsap.to(image, {
        y: speed,
        ease: "none",
        scrollTrigger: {
          trigger: container,
          start: "top bottom",
          end: "bottom top",
          scrub: 0.5, // スクロールに1.5秒の遅延で追従
        },
      });
    });
  }

  // c-headingのデフォルトアニメーション
  const headingElements = document.querySelectorAll(".c-heading");
  if (headingElements.length > 0) {
    headingElements.forEach((heading) => {
      const enElement = heading.querySelector(".c-heading__en");
      const jpElement = heading.querySelector(".c-heading__jp");

      if (!enElement || !jpElement) return;

      // テキストをspanで囲む
      if (!enElement.querySelector("span")) {
        const enText = enElement.innerHTML.trim();
        enElement.innerHTML = `<span>${enText}</span>`;
      }

      if (!jpElement.querySelector("span")) {
        const jpText = jpElement.textContent.trim();
        jpElement.innerHTML = `<span>${jpText}</span>`;
      }

      const enSpan = enElement.querySelector("span");
      const jpSpan = jpElement.querySelector("span");

      // 初期状態を設定
      gsap.set([enSpan, jpSpan], {
        y: "100%",
      });

      // ScrollTriggerでアニメーション
      gsap
        .timeline({
          scrollTrigger: {
            trigger: heading,
            start: "top 80%",
            toggleActions: "play none none none",
          },
        })
        .to(enSpan, {
          y: "0%",
          duration: 0.8,
          ease: "power2.out",
        })
        .to(
          jpSpan,
          {
            y: "0%",
            duration: 0.8,
            ease: "power2.out",
          },
          "-=0.5"
        );
    });
  }
}

/**
 * 要素をフェードインさせるアニメーション
 * @param {string} selector // 対象の要素のセレクタ
 * @param {object} initialStyle // アニメーション前のスタイル
 * @param {object} finalStyle // アニメーション後のスタイル
 */
function animateElements(selector, initialStyle, finalStyle) {
  const elements = document.querySelectorAll(selector);
  elements.forEach((element) => {
    Object.assign(element.style, initialStyle);
    let delay = element.getAttribute("data-delay") || 200;

    // 768px 以下の場合 delayを0にする
    if (window.matchMedia("(max-width: 768px)").matches) {
      delay = 0;
    }

    // 画面の高さの80%の位置で発火するようにrootMarginを設定
    const rootMarginValue = "0px 0px";

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              element.style.transition = `opacity 1.2s var(--transition-timing-function) ${delay}ms, transform 1.2s var(--transition-timing-function) ${delay}ms`;
              Object.assign(element.style, finalStyle);
              element.classList.add("is-show");
            }, delay);
          }
        });
      },
      {
        rootMargin: rootMarginValue,
        threshold: 0.2, // 要素が少しでも交差したら発火
      }
    );
    observer.observe(element);
  });
}

// p-top-mvのアニメーション
document.addEventListener("DOMContentLoaded", function () {
  const mvTextElements = document.querySelectorAll(".js-mv-text");

  if (mvTextElements.length > 0) {
    mvTextElements.forEach((element, index) => {
      const text = element.textContent.trim();
      element.innerHTML = "";

      for (let char of text) {
        const span = document.createElement("span");
        span.textContent = char;
        span.style.display = "inline-block";
        span.style.opacity = "1";
        // 半角スペースの場合は幅を確保
        if (char === " ") {
          span.style.width = "0.3em";
        }
        element.appendChild(span);
      }

      // 最初の要素は0.3秒遅れ、2番目の要素は0.8秒遅れて開始
      const delay = 0.3 + index * 0.5;

      gsap.fromTo(
        element.querySelectorAll("span"),
        {
          y: "100%",
        },
        {
          y: "0%",
          duration: 1,
          stagger: 0.03,
          ease: "power2.out",
          delay: delay,
          onComplete: function () {
            element.style.opacity = "1";
          },
        }
      );
    });
  }
});
