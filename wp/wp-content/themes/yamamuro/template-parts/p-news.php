<div class="p-news">
	<div class="p-news__inner l-inner">
		<div class="js-fade-in">
			<div class="p-news__heading c-heading _center">
				<h2 class="c-heading__en">Category</h2>
			</div>
			<ul class="p-news__category">
				<li class="p-news__categoryItem">
					<a href="<?php echo get_post_type_archive_link('news'); ?>" class="c-button03<?php echo (!is_tax('news_category')) ? ' is-active' : ''; ?>">すべて</a>
				</li>
				<?php
				// news_categoryタクソノミーのすべてのタームを取得
				$terms = get_terms(array(
					'taxonomy' => 'news_category',
					'hide_empty' => false, // 記事がなくても表示
				));

				if (!is_wp_error($terms) && !empty($terms)) :
					foreach ($terms as $term) :
						$current_term = get_queried_object();
						$is_current = (is_tax('news_category') && isset($current_term->term_id) && $current_term->term_id === $term->term_id);
				?>
						<li class="p-news__categoryItem">
							<a href="<?php echo get_term_link($term); ?>" class="c-button03<?php echo $is_current ? ' is-active' : ''; ?>"><?php echo esc_html($term->name); ?></a>
						</li>
				<?php
					endforeach;
				endif;
				?>
			</ul>
		</div>

		<?php
		// ページ番号取得
		$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

		// クエリ引数設定
		$args = array(
			'post_type' => 'news',
			'posts_per_page' => 15,
			'paged' => $paged,
			'post_status' => 'publish'
		);

		// カテゴリーページの場合はタクソノミーでフィルタ
		if (is_tax('news_category')) {
			$current_term = get_queried_object();
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'news_category',
					'field' => 'term_id',
					'terms' => $current_term->term_id,
				),
			);
		}

		// カスタムクエリ実行
		$news_query = new WP_Query($args);
		?>

		<?php if ($news_query->have_posts()) : ?>
			<ul class="p-news__list js-fade-in">
				<?php while ($news_query->have_posts()) : $news_query->the_post(); ?>
					<li class="p-news__item">
						<article class="c-card">
							<a href="<?php the_permalink(); ?>" class="c-card__link">
								<div class="c-card__image">
									<?php if (has_post_thumbnail()) : ?>
										<?php the_post_thumbnail('medium', array('decoding' => 'async', 'loading' => 'lazy')); ?>
									<?php else : ?>
										<img src="<?php echo get_vite_assets_path('/images/common/no-image.jpg'); ?>" alt="No Image" decoding="async" loading="lazy">
									<?php endif; ?>
								</div>
								<div class="c-card__body">
									<div class="c-card__meta">
										<time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="c-card__date"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
										<?php
										$categories = get_the_terms(get_the_ID(), 'news_category');
										if ($categories && !is_wp_error($categories)) :
											$category = array_shift($categories); // 最初の1件のみ表示
										?>
											<p class="c-card__category"><?php echo esc_html($category->name); ?></p>
										<?php endif; ?>
									</div>
									<h3 class="c-card__title"><?php the_title(); ?></h3>
								</div>
							</a>
						</article>
					</li>
				<?php endwhile; ?>
			</ul>

			<?php
			// ページネーション
			$pagination = paginate_links(array(
				'total' => $news_query->max_num_pages,
				'current' => $paged,
				'format' => '?paged=%#%',
				'show_all' => false,
				'end_size' => 1,
				'mid_size' => 2,
				'prev_next' => true,
				'prev_text' => '',
				'next_text' => '',
				'type' => 'plain',
			));

			if ($pagination) :
			?>
				<div class="p-news__pagination p-pagination js-fade-in">
					<?php echo $pagination; ?>
				</div>
			<?php endif; ?>

		<?php else : ?>
			<p class="p-news__empty">お知らせが見つかりませんでした。</p>
		<?php endif; ?>

		<?php
		// クエリリセット
		wp_reset_postdata();
		?>
	</div>
</div>