<?php

/**
 * Template Name: 採用情報
 */

?>
<?php get_header(); ?>
<main class="l-main">
  <?php get_template_part('template-parts/p-page-mv'); ?>
  <div class="l-section p-page p-page-service">
    <div class="p-page-service__inner">
      <div class="p-page-service__head">
        <div class="p-page-service__headInner l-inner">
          <p class="p-page-service__title">重さを支え、未来を動かす。</p>
          <div class="p-page-service__texts">
            <p class="p-page-service__text">
              山室製作所はクレーン製造のプロフェッショナルとして、産業の基盤を支えてきました。
            </p>
            <p class="p-page-service__text">
              私たちの技術と信頼は、あらゆる現場での安全と効率を実現し、未来への架け橋となっています。
            </p>
          </div>
        </div>
      </div>
      <div class="p-page-service__heading" id="service">
        <hgroup class="c-heading _row">
          <p class="c-heading__en">service</p>
          <h2 class="c-heading__jp">事業内容</h2>
        </hgroup>
      </div>
      <div class="p-page-service__contents">
        <div class="p-page-service__design">
          <section class="p-service">
            <div class="p-service__inner l-inner">
              <div class="p-service__contents">
                <div class="p-service__content">
                  <div class="p-service__titles">
                    <p class="p-service__number">01</p>
                    <h3 class="p-service__title">設計</h3>
                  </div>
                  <h4 class="p-service__subTitle">ニーズを形にする、現場発想の設計力</h4>
                  <div class="p-service__texts">
                    <p class="p-service__text">
                      お客様の用途や設置環境に応じて、一台一台カスタム設計。
                    </p>
                    <p class="p-service__text">
                      豊富な実績と経験をもとに、安全性と操作性を兼ね備えた最適解を導き出します。
                    </p>
                  </div>
                </div>
                <div class="p-service__imageBlock">
                  <div class="p-service__image " data-speed="-50">
                    <img src='<?php echo get_vite_assets_path("/images/service/design01@2x.jpg"); ?>'
                      alt='黒い背景に緑と黄色の線で描かれた機械設計図面' width='1000' height='667' decoding='async' loading='lazy'>
                  </div>
                </div>
              </div>
            </div>
            <div class="p-service__itemsBlock">
              <div class="p-service__inner l-inner u-hidden-sp">
                <ul class="p-service__items">
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/design02@2x.jpg"); ?>'
                        alt='設計図と書類を確認しながら打ち合わせする3人の男性' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      打合せ
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/design03@2x.jpg"); ?>'
                        alt='工場内クレーンの上で点検作業を行う作業員' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      調査
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/design04@2x.jpg"); ?>'
                        alt='大型構造物の製作図面が映し出されたコンピュータ画面' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      検討
                    </h5>
                  </li>
                </ul>
              </div>
              <div class="p-service__slide u-hidden-pc">
                <div class="c-slide">
                  <div class="splide splide01" aria-label="スマホサイズの設計のスライダー">
                    <div class="splide__track">
                      <ul class="splide__list">
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/design02@2x.jpg"); ?>'
                              alt='設計図と書類を確認しながら打ち合わせする3人の男性' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            打合せ
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/design03@2x.jpg"); ?>'
                              alt='工場内クレーンの上で点検作業を行う作業員' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            調査
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/design04@2x.jpg"); ?>'
                              alt='大型構造物の製作図面が映し出されたコンピュータ画面' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            検討
                          </h5>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>

        <div class="p-page-service__production" id="production">
          <section class="p-service">
            <div class="p-service__inner l-inner">
              <div class="p-service__contents">
                <div class="p-service__content">
                  <div class="p-service__titles">
                    <p class="p-service__number">02</p>
                    <h3 class="p-service__title">製造</h3>
                  </div>
                  <h4 class="p-service__subTitle">熟練の技術と品質管理が支える安心のものづくり</h4>
                  <div class="p-service__texts">
                    <p class="p-service__text">
                      設計から製造まで一貫対応。社内の職人による高精度な加工・組立に加え、厳格な検査体制で、信頼性の高い製品を安定して供給しています。
                    </p>
                  </div>
                </div>
                <div class="p-service__imageBlock">
                  <div class="p-service__image " data-speed="-50">
                    <img src='<?php echo get_vite_assets_path("/images/service/production01@2x.jpg"); ?>'
                      alt='オレンジ色の大型機械に制御装置を取り付け中の様子' width='1000' height='667' decoding='async' loading='lazy'>
                  </div>
                </div>
              </div>
            </div>
            <div class="p-service__itemsBlock">
              <div class="p-service__inner l-inner u-hidden-sp">
                <ul class="p-service__items">
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/production02@2x.jpg"); ?>'
                        alt='火花を散らして溶接作業を行うスタッフ' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      溶接
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/production03@2x.jpg"); ?>'
                        alt='鉄製の部品を削る加工機のクローズアップ' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      機械加工
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/production04@2x.jpg"); ?>'
                        alt='作業服を着たスタッフが部品に塗料を塗っている場面' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      塗装
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/production05@2x.jpg"); ?>'
                        alt='緑と青の構造部品で構成された機械装置' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      工場組立・検査
                    </h5>
                  </li>
                </ul>
              </div>
              <div class="p-service__slide u-hidden-pc">
                <div class="c-slide">
                  <div class="splide splide01" aria-label="スマホサイズの製造のスライダー">
                    <div class="splide__track">
                      <ul class="splide__list">
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/production02@2x.jpg"); ?>'
                              alt='火花を散らして溶接作業を行うスタッフ' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            溶接
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/production03@2x.jpg"); ?>'
                              alt='鉄製の部品を削る加工機のクローズアップ' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            機械加工
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/production04@2x.jpg"); ?>'
                              alt='作業服を着たスタッフが部品に塗料を塗っている場面' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            塗装
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/production05@2x.jpg"); ?>'
                              alt='緑と青の構造部品で構成された機械装置' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            塗装
                          </h5>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>

        <div class="p-page-service__construction" id="construction">
          <section class="p-service">
            <div class="p-service__inner l-inner">
              <div class="p-service__contents">
                <div class="p-service__content">
                  <div class="p-service__titles">
                    <p class="p-service__number">03</p>
                    <h3 class="p-service__title">工事</h3>
                  </div>
                  <h4 class="p-service__subTitle">スムーズかつ確実な現場施工</h4>
                  <div class="p-service__texts">
                    <p class="p-service__text">
                      据付工事も自社スタッフが対応し、納期遵守と現場安全を徹底。経験豊富な技術者が、現地条件に柔軟に対応し、確実な施工を実現します。
                    </p>
                  </div>
                </div>
                <div class="p-service__imageBlock">
                  <div class="p-service__image " data-speed="-50">
                    <img src='<?php echo get_vite_assets_path("/images/service/construction01@2x.jpg"); ?>'
                      alt='工場内で大型装置のメンテナンス作業を行う作業員' width='1000' height='667' decoding='async' loading='lazy'>
                  </div>
                </div>
              </div>
            </div>
            <div class="p-service__itemsBlock">
              <div class="p-service__inner l-inner u-hidden-sp">
                <ul class="p-service__items">
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/construction02@2x.jpg"); ?>'
                        alt='外でクレーン構造物を組み立てる作業の様子' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      橋形クレーン工事
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/construction03@2x.jpg"); ?>'
                        alt='工場内でクレーンのパーツを調整する作業員' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      天井クレーン工事
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/construction04@2x.jpg"); ?>'
                        alt='電気制御パネルに細かく配線を施す様子' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      官庁検査
                    </h5>
                  </li>
                </ul>
              </div>
              <div class="p-service__slide u-hidden-pc">
                <div class="c-slide">
                  <div class="splide splide01" aria-label="スマホサイズの工事のスライダー">
                    <div class="splide__track">
                      <ul class="splide__list">
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/construction02@2x.jpg"); ?>'
                              alt='外でクレーン構造物を組み立てる作業の様子' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            橋形クレーン工事
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/construction03@2x.jpg"); ?>'
                              alt='工場内でクレーンのパーツを調整する作業員' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            天井クレーン工事
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/construction04@2x.jpg"); ?>'
                              alt='電気制御パネルに細かく配線を施す様子' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            官庁検査
                          </h5>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>

        <div class="p-page-service__maintenance" id="maintenance">
          <section class="p-service">
            <div class="p-service__inner l-inner">
              <div class="p-service__contents">
                <div class="p-service__content">
                  <div class="p-service__titles">
                    <p class="p-service__number">04</p>
                    <h3 class="p-service__title">保守</h3>
                  </div>
                  <h4 class="p-service__subTitle">長く、安全に使っていただくために</h4>
                  <div class="p-service__texts">
                    <p class="p-service__text">
                      定期点検や各種検査立会、緊急時の対応など、保守サービスも万全。
                    </p>
                    <p class="p-service__text">
                      異常の早期発見・故障予防により、トラブルのない安定稼働を支えます。
                    </p>
                  </div>
                </div>
                <div class="p-service__imageBlock">
                  <div class="p-service__image " data-speed="-50">
                    <img src='<?php echo get_vite_assets_path("/images/service/maintenance01@2x.jpg"); ?>'
                      alt='「2T」と書かれた重量物の前で計測作業を行う作業員' width='1000' height='667' decoding='async' loading='lazy'>
                  </div>
                </div>
              </div>
            </div>
            <div class="p-service__itemsBlock">
              <div class="p-service__inner l-inner u-hidden-sp">
                <ul class="p-service__items">
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/maintenance02@2x.jpg"); ?>'
                        alt='ワイヤーロープをライトで照らして点検する作業員' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      ワイヤー等点検
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/maintenance03@2x.jpg"); ?>'
                        alt='吊り下げられた「2T」ブロックの荷重試験の様子' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      電流値測定等・荷重試験
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/maintenance04@2x.jpg"); ?>'
                        alt='工場内で機械のギア部分をライトで照らして確認' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      ブレーキ等点検
                    </h5>
                  </li>
                  <li class="p-service__item">
                    <div class="p-service__itemImage " data-speed="-50">
                      <img src='<?php echo get_vite_assets_path("/images/service/maintenance05@2x.jpg"); ?>'
                        alt='粉塵が積もったレールの上に設置された点検用カメラ' width='290' height='193' decoding='async' loading='lazy'>
                    </div>
                    <h5 class="p-service__itemTitle">
                      絶縁抵抗値等測定
                    </h5>
                  </li>
                </ul>
              </div>
              <div class="p-service__slide u-hidden-pc">
                <div class="c-slide">
                  <div class="splide splide01" aria-label="スマホサイズの保守のスライダー">
                    <div class="splide__track">
                      <ul class="splide__list">
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/maintenance02@2x.jpg"); ?>'
                              alt='ワイヤーロープをライトで照らして点検する作業員' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            ワイヤー等点検
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/maintenance03@2x.jpg"); ?>'
                              alt='吊り下げられた「2T」ブロックの荷重試験の様子' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            電流値測定等・荷重試験
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/maintenance04@2x.jpg"); ?>'
                              alt='工場内で機械のギア部分をライトで照らして確認' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            ブレーキ等点検
                          </h5>
                        </li>
                        <li class="splide__slide">
                          <div class="p-service__itemImage " data-speed="-50">
                            <img src='<?php echo get_vite_assets_path("/images/service/maintenance05@2x.jpg"); ?>'
                              alt='粉塵が積もったレールの上に設置された点検用カメラ' width='290' height='193' decoding='async' loading='lazy'>
                          </div>
                          <h5 class="p-service__itemTitle">
                            絶縁抵抗値等測定
                          </h5>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>
</main>
<?php get_footer(); ?>