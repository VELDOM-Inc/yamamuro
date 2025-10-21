export function slide() {
  const splides = document.querySelectorAll(".splide01");
  splides.forEach((el) => {
    new Splide(el, {
      type: "loop",
      perPage: 3,
      perMove: 1,
      autoplay: true,
      interval: 3000,
      pauseOnHover: false,
      pagination: true,
      arrows: false,
      gap: "30px",
      focus: 0,
      breakpoints: {
        768: {
          perPage: 1,
          // fixedWidth: "calc(240 / 375 * 100vw)",
          gap: "24px",
          padding: {
            right: "20%",
            left: "20%",
          }
        },
      },
    }).mount();
  });

  // TOP 製品紹介スライダー
  const productSliders = document.querySelectorAll(".js-product-slider");
  let productSplideInstances = [];

  function initProductSliders() {
    // 既存のインスタンスを破棄
    productSplideInstances.forEach(instance => {
      if (instance) {
        instance.destroy();
      }
    });
    productSplideInstances = [];

    productSliders.forEach((el) => {
      const instance = new Splide(el, {
        type: "loop",
        perPage: 3,
        perMove: 1,
        // autoplay: true,
        interval: 4000,
        speed: 2000,
        pauseOnHover: false,
        pagination: true,
        arrows: false,
        gap: "calc(40 / 16 * 1rem)",
        focus: 0,
        padding: {
          right: "20%",
        },
        breakpoints: {
          768: {
            perPage: 1,
            gap: "calc(24 / 16 * 1rem)",
            padding: {
              right: "0",
            },
          },
        },
      }).mount();
      productSplideInstances.push(instance);
    });
  }

  // 初期化
  initProductSliders();

  // リサイズ時の再初期化
  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      initProductSliders();
    }, 300); // 300msのデバウンス
  });

  // TOP サービススライダー
  const serviceSliders = document.querySelectorAll(".js-service-slider");
  serviceSliders.forEach((el) => {
    new Splide(el, {
      type: "loop",
      perPage: 1,
      perMove: 1,
      autoplay: true,
      interval: 4000,
      speed: 2000,
      pauseOnHover: false,
      pagination: true,
      arrows: false,
      direction: "rtl",
      gap: "calc(20 / 16 * 1rem)",
      focus: 0,
      padding: {
        left: "20%",
      },
      breakpoints: {
        768: {
          perPage: 1,
          gap: "calc(16 / 16 * 1rem)",
        },
      },
    }).mount();
  });
}
