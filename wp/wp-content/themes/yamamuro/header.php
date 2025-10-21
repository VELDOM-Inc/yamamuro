<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-XBBK5G6DVT"></script>
  <script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-XBBK5G6DVT');
  </script>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MVBFWQPP');</script>
  <!-- End Google Tag Manager -->

  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no,email=no,address=no">

  <?php if (is_404()) : ?>
    <meta name="robots" content="noindex">
  <?php endif; ?>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Roboto+Flex:opsz,slnt,wght,GRAD@8..144,-10..0,100..1000,-200..150&family=Shippori+Antique+B1&display=swap" rel="stylesheet">

  <?php if (is_page("contact")) : ?>
    <script type="text/javascript" src="https://yubinbango.github.io/yubinbango/yubinbango.js" id="yubinbango-js" defer></script>
  <?php endif; ?>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MVBFWQPP"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->

  <?php wp_body_open(); ?>
  <header class="p-header l-header " id="js-header">
    <div class="p-header__inner">
      <?php $tag = is_front_page() ? 'h1' : 'p'; ?>
      <<?php echo $tag; ?> class="p-header__logo">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="p-header__logo">
          <img src='<?php echo get_vite_assets_path('/images/common/logo@2x.png'); ?>' alt='株式会社山室製作所' width='527' height='42' loading='lazy' decoding='async'>
        </a>
      </<?php echo $tag; ?>>
      <nav class="p-header__nav">
        <ul class="p-header__list">
          <li class="p-header__item">
            <a href="<?php echo esc_url(home_url('/about-us')); ?>" class="p-header__link<?php echo is_page('about-us') ? ' is-active' : ''; ?>">
              <span class="p-header__linkJp">私たちについて</span>
              <span class="p-header__linkEn">About us</span>
            </a>
          </li>
          <li class="p-header__item">
            <a href="<?php echo esc_url(home_url('/product-works#product')); ?>" class="p-header__link<?php echo is_page('product') ? ' is-active' : ''; ?>">
              <span class="p-header__linkJp">製品紹介</span>
              <span class="p-header__linkEn">Product</span>
            </a>
          </li>
          <li class="p-header__item">
            <a href="<?php echo esc_url(home_url('/service')); ?>" class="p-header__link<?php echo is_page('service') ? ' is-active' : ''; ?>">
              <span class="p-header__linkJp">事業案内</span>
              <span class="p-header__linkEn">Service</span>
            </a>
          </li>
          <li class="p-header__item">
            <a href="<?php echo esc_url(home_url('/product-works#works')); ?>" class="p-header__link<?php echo is_page('works') ? ' is-active' : ''; ?>">
              <span class="p-header__linkJp">実績紹介</span>
              <span class="p-header__linkEn">Works</span>
            </a>
          </li>
          <li class="p-header__item">
            <a href="<?php echo esc_url(home_url('/faq')); ?>" class="p-header__link<?php echo is_page('faq') ? ' is-active' : ''; ?>">
              <span class="p-header__linkJp">よくある質問</span>
              <span class="p-header__linkEn">FAQ</span>
            </a>
          </li>
          <li class="p-header__item">
            <a href="<?php echo esc_url(home_url('/news')); ?>" class="p-header__link<?php echo is_page('news') || is_singular('news') ? ' is-active' : ''; ?>">
              <span class="p-header__linkJp">お知らせ</span>
              <span class="p-header__linkEn">News</span>
            </a>
          </li>
          <li class="p-header__item">
            <a href="<?php echo esc_url(home_url('/recruit')); ?>" class="p-header__link<?php echo is_page('recruit') ? ' is-active' : ''; ?>">
              <span class="p-header__linkJp">採用情報</span>
              <span class="p-header__linkEn">Recruit</span>
            </a>
          </li>
        </ul>
        <div class="p-header__contact<?php echo is_front_page() ? ' is-home' : ''; ?>">
          <a href="<?php echo esc_url(home_url('/contact')); ?>" class="c-button02">
            <span class="c-button02__text">お問い合わせ</span>
          </a>
        </div>
      </nav>
    </div>
    <div class="p-header__drawer p-drawer">
      <button type="button" class="p-drawer__button" aria-controls="js-modal1" aria-expanded="false" aria-label="メニューを開く">
        <span class="p-drawer__line"></span>
        <span class="u-visually-hidden">メニューを開く</span>
      </button>
      <dialog id="js-modal1" class="p-drawer__dialog js-modal">
        <div class="p-drawer__container">
          <div class="p-drawer__inner l-inner">
            <nav class="p-drawer__nav" role="navigation" aria-label="メインメニュー">
              <ul class="p-drawer__list">
                <li class="p-drawer__item">
                  <a href="<?php echo esc_url(home_url('')); ?>" class="p-drawer__link">
                    <span class="p-drawer__linkEn">TOP</span>
                  </a>
                </li>
                <li class="p-drawer__item">
                  <a href="<?php echo esc_url(home_url('/about-us')); ?>" class="p-drawer__link">
                    <span class="p-drawer__linkEn">About us</span>
                    <span class="p-drawer__linkJp">私たちについて</span>
                    <span class="p-drawer__linkPlus"></span>
                  </a>
                  <ul class="p-drawer__subList">
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/about-us#message')); ?>" class="p-drawer__subLink">ご挨拶</a></li>
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/about-us#overview')); ?>" class="p-drawer__subLink">会社概要</a></li>
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/about-us#access')); ?>" class="p-drawer__subLink">アクセス</a></li>
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/about-us#history')); ?>" class="p-drawer__subLink">沿革</a></li>
                  </ul>
                </li>
                <li class="p-drawer__item">
                  <a href="<?php echo esc_url(home_url('/product-works#product')); ?>" class="p-drawer__link">
                    <span class="p-drawer__linkEn">Product</span>
                    <span class="p-drawer__linkJp">製品紹介</span>
                  </a>
                </li>
                <li class="p-drawer__item">
                  <a href="<?php echo esc_url(home_url('/service')); ?>" class="p-drawer__link">
                    <span class="p-drawer__linkEn">Service</span>
                    <span class="p-drawer__linkJp">事業内容</span>
                    <span class="p-drawer__linkPlus"></span>
                  </a>
                  <ul class="p-drawer__subList">
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/service#service')); ?>" class="p-drawer__subLink">設計</a></li>
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/service#production')); ?>" class="p-drawer__subLink">製造</a></li>
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/service#construction')); ?>" class="p-drawer__subLink">工事</a></li>
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/service#maintenance')); ?>" class="p-drawer__subLink">保守</a></li>
                  </ul>
                </li>
                <li class="p-drawer__item">
                  <a href="<?php echo esc_url(home_url('/product-works#works')); ?>" class="p-drawer__link">
                    <span class="p-drawer__linkEn">Works</span>
                    <span class="p-drawer__linkJp">実績紹介</span>
                  </a>
                </li>
                <li class="p-drawer__item">
                  <a href="<?php echo esc_url(home_url('/faq')); ?>" class="p-drawer__link">
                    <span class="p-drawer__linkEn">FAQ</span>
                    <span class="p-drawer__linkJp">よくある質問</span>
                  </a>
                </li>
                <li class="p-drawer__item">
                  <a href="<?php echo esc_url(home_url('/news')); ?>" class="p-drawer__link">
                    <span class="p-drawer__linkEn">News</span>
                    <span class="p-drawer__linkJp">お知らせ</span>
                  </a>
                </li>
                <li class="p-drawer__item">
                  <a href="<?php echo esc_url(home_url('/recruit')); ?>" class="p-drawer__link">
                    <span class="p-drawer__linkEn">Recruit</span>
                    <span class="p-drawer__linkJp">採用情報</span>
                    <span class="p-drawer__linkPlus"></span>
                  </a>
                  <ul class="p-drawer__subList">
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/recruit#message')); ?>" class="p-drawer__subLink">採用メッセージ</a></li>
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/recruit#interview')); ?>" class="p-drawer__subLink">インタビュー</a></li>
                    <li class="p-drawer__subItem"><a href="<?php echo esc_url(home_url('/recruit#schedule')); ?>" class="p-drawer__subLink">スケジュール</a></li>
                  </ul>
                </li>
              </ul>
              <ul class="p-drawer__contact">
                <li class="p-drawer__contactItem">
                  <a href="<?php echo esc_url(home_url('/contact')); ?>" class="p-drawer__contactLink c-button02 _open">
                    <span class="c-button02__text">お問い合わせ</span>
                  </a>
                </li>
                <li class="p-drawer__contactItem">
                  <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>" class="p-drawer__contactPrivacy">
                    プライバシーポリシー
                  </a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </dialog>
    </div>
  </header>