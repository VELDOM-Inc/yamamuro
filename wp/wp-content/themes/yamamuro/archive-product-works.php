<?php

/**
 * Template Name: 製品・実績紹介
 */

?>
<?php get_header(); ?>
<main class="l-main">
  <?php get_template_part('template-parts/p-page-mv'); ?>
  <div class="l-section p-page">
    <section class="p-product">
      <div class="p-product__inner l-inner _short">
        <ul class="p-product__buttons">
          <li class="p-product__button">
            <a href="#product" class="c-category">製品紹介</a>
          </li>
          <li class="p-product__button">
            <a href="#works" class="c-category">実績紹介</a>
          </li>
        </ul>
      </div>
      <div class="p-product__inner l-inner">
        <div class="p-product__heading" id="product">
          <hgroup class="c-heading _row _columnSp">
            <p class="c-heading__en">product</p>
            <h2 class="c-heading__jp">製品紹介</h2>
          </hgroup>
        </div>
        <h3 class="p-product__title">用途・現場に応じた<br class="u-hidden-pc">最適なクレーンをラインナップ</h3>
        <div class="p-product__texts">
          <p class="p-product__text">
            長年の実績と経験に基づき、<br class="u-hidden-pc">山室製作所では多彩なタイプのクレーン等を<br class="u-hidden-pc">製造・提供しています。
          </p>
          <p class="p-product__text">
            お客様のニーズに応じた製品を<br class="u-hidden-pc">お選びいただけます。
          </p>
        </div>
        <ul class="p-product__items">
          <?php
          $product_query = new WP_Query(array(
            'post_type' => 'product-works',
            'post_status' => 'publish',
            'meta_query' => array(
              array(
                'key' => 'type',
                'value' => '製品',
                'compare' => '='
              )
            ),
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'posts_per_page' => -1
          ));

          if ($product_query->have_posts()): ?>
            <?php while ($product_query->have_posts()): $product_query->the_post(); ?>
              <?php
              $product_fields = function_exists('get_field') ? get_field('product') : array();
              $image = !empty($product_fields['product_image']) ? $product_fields['product_image'] : '';
              $title = !empty($product_fields['product_name']) ? $product_fields['product_name'] : get_the_title();
              $product_use = !empty($product_fields['product_use']) ? $product_fields['product_use'] : '';
              ?>
              <li class="p-product__item" id="product-<?php echo get_the_ID(); ?>">
                <article class="c-card02">
                  <div class="c-card02__link">
                    <div class="c-card02__image">
                      <?php if ($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" width="620" height="413" decoding="async" loading="lazy">
                      <?php else: ?>
                        <img src='<?php echo get_vite_assets_path("/images/common/dummy01@2x.jpg"); ?>' alt='画像なし' width='620' height='413' decoding='async' loading='lazy'>
                      <?php endif; ?>
                    </div>
                    <div class="c-card02__body">
                      <h3 class="c-card02__title"><?php echo esc_html($title); ?></h3>
                      <p class="c-card02__text"><?php echo esc_html($product_use); ?></p>
                    </div>
                  </div>
                </article>
              </li>
            <?php endwhile; ?>
          <?php endif; ?>
          <?php wp_reset_postdata(); ?>
        </ul>
      </div>
    </section>

    <section class="l-section p-works" id="works">
      <div class="p-works__inner l-inner">
        <div class="p-works__heading">
          <hgroup class="c-heading _row _white">
            <p class="c-heading__en">works</p>
            <h2 class="c-heading__jp">実績紹介</h2>
          </hgroup>
        </div>
        <ul class="p-works__items">
          <?php
          $works_query = new WP_Query(array(
            'post_type' => 'product-works',
            'post_status' => 'publish',
            'meta_query' => array(
              array(
                'key' => 'type',
                'value' => '実績',
                'compare' => '='
              )
            ),
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'posts_per_page' => -1
          ));

          if ($works_query->have_posts()): ?>
            <?php while ($works_query->have_posts()): $works_query->the_post(); ?>
              <?php
              $works_fields = function_exists('get_field') ? get_field('wroks') : array();
              $works_name = !empty($works_fields['wroks_name']) ? $works_fields['wroks_name'] : '';
              $customer_name = !empty($works_fields['wroks_customer']) ? $works_fields['wroks_customer'] : get_the_title();
              $works_date = !empty($works_fields['wroks_date']) ? $works_fields['wroks_date'] : get_the_date('Y.m.d');
              ?>
              <li class="p-works__item">
                <article class="c-news _works">
                  <div class="c-news__link">
                    <div class="c-news__meta">
                      <time datetime="<?php echo date('c', strtotime($works_date)); ?>" class="c-news__date"><?php echo esc_html($works_date); ?></time>
                      <p class="c-news__category"><?php echo esc_html($works_name); ?></p>
                    </div>
                    <h3 class="c-news__title"><?php echo esc_html($customer_name); ?></h3>
                  </div>
                </article>
              </li>
            <?php endwhile; ?>
          <?php endif; ?>
          <?php wp_reset_postdata(); ?>
        </ul>
      </div>
    </section>
  </div>
</main>
<?php get_footer(); ?>