<?php

/**
 * Page Name: 404ページ
 */
?>
<?php get_header(); ?>
<main class="l-main">
  <?php get_template_part('template-parts/p-page-mv'); ?>
  <div class="p-404 l-section">
    <div class="p-404__inner l-inner">
      <h2 class="p-form-thanks__title u-color-accent">お探しのページが見つかりません</h2>
      <p class="p-form-thanks__text">
      お探しのページは一時的にアクセスができない状況にあるか、<br>
      移動もしくは削除された可能性があります。<br>
      お手数ではございますが、TOPにて目的のページをお探しください。
      </p>
      <div class="p-form-thanks__link">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="c-button03">
          <p class="c-button03__text">TOPへ戻る</p>
        </a>
      </div>
    </div>
  </div>
</main>
<?php get_footer(); ?>