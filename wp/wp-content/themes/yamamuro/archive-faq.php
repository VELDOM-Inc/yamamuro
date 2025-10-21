<?php

/**
 * Template Name: よくある質問
 */

?>
<?php get_header(); ?>
<main class="l-main">
  <?php get_template_part('template-parts/p-page-mv'); ?>
  <div class="l-section p-page">

    <section class="p-faq">
      <div class="p-faq__inner l-inner ">
        <ul class="p-faq__items">
          <?php
          $faq_posts = new WP_Query(array(
            'post_type' => 'faq',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'orderby' => 'menu_order',
            'order' => 'ASC'
          ));

          if ($faq_posts->have_posts()) :
            while ($faq_posts->have_posts()) : $faq_posts->the_post();
              $answer = get_field('answer');
          ?>
          <li class="p-faq__item">
            <div class="c-faq">
              <h2 class="c-faq__question">
                <?php echo esc_html(get_the_title()); ?>
              </h2>
              <p class="c-faq__answer">
                <?php echo wp_kses($answer, array('br' => array())); ?>
              </p>
            </div>
          </li>
          <?php
            endwhile;
            wp_reset_postdata();
          else:
          ?>
          <li class="p-faq__item">
            <div class="c-faq">
              <h3 class="c-faq__question">
                よくある質問がまだ投稿されていません。
              </h3>
              <p class="c-faq__answer">
                <!--管理画面から「FAQ」を追加してください。-->公開までお待ちください。
              </p>
            </div>
          </li>
          <?php endif; ?>
        </ul>
      </div>
    </section>

  </div>
</main>
<?php get_footer(); ?>