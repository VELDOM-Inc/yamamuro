<?php

/**
 * Page Name: お知らせ一覧
 */

?>
<?php get_header(); ?>
<main class="l-main">
  <?php get_template_part('template-parts/p-page-mv'); ?>

  <div class="p-news-archive l-section">
    <div class="p-news-archive__inner l-inner _short">
      <div class="p-news-archive__container">
        <?php
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

        $news_query = new WP_Query(array(
          'post_type' => 'news',
          'posts_per_page' => 6,
          'paged' => $paged,
          'orderby' => 'date',
          'order' => 'DESC'
        ));

        if ($news_query->have_posts()) : ?>
          <div class="p-news-archive__list">
            <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>
              <article class="p-news-archive__item p-accordion" id="news-<?php echo get_the_ID(); ?>">
                <div class="p-news-archive__header">
                  <time class="p-news-archive__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                    <?php echo esc_html(get_the_date('Y.m.d')); ?>
                  </time>
                  <h2 class="p-news-archive__title">
                    <?php echo esc_html(get_the_title()); ?>
                  </h2>
                </div>
                <div class="p-accordion js-accordion">
                  <div class="p-accordion__title js-accordion-summary">
                    more
                  </div>
                  <div class="p-accordion__content js-accordion-content">
                    <div class="p-accordion__contentInner">
                      <div class="p-accordion__editor p-editor">
                        <?php the_content(); ?>
                      </div>
                    </div>
                  </div>
                </div>
              </article>
            <?php endwhile; ?>
          </div>

          <?php
          $pagination_links = paginate_links(array(
            'total' => $news_query->max_num_pages,
            'current' => $paged,
            'prev_text' => '<span aria-hidden="true">前へ</span><span class="p-news-archive__paginationText screen-reader-text">前のページへ</span>',
            'next_text' => '<span aria-hidden="true">次へ</span><span class="p-news-archive__paginationText screen-reader-text">次のページへ</span>',
            'type' => 'array',
            'before_page_number' => '<span class="p-news-archive__paginationPrev screen-reader-text">ページ </span>',
            'after_page_number' => '<span class="p-news-archive__paginationNext screen-reader-text"> へ移動</span>'
          ));

          if ($pagination_links) : ?>
            <nav class="p-news-archive__pagination" role="navigation" aria-label="お知らせ記事のページネーション">
              <ul class="p-news-archive__paginationList" role="list">
                <?php foreach ($pagination_links as $link) : ?>
                  <li class="p-news-archive__paginationItem" role="listitem">
                    <?php echo $link; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            </nav>
          <?php endif; ?>

        <?php else : ?>
          <div class="p-news-archive__empty">
            <p>お知らせはまだありません。</p>
          </div>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
      </div>
    </div>
  </div>

</main>
<?php get_footer(); ?>