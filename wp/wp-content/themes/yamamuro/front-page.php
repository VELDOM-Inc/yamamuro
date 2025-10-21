<?php

/**
 * フロントページ
 */
?>
<?php get_header(); ?>
<main class="l-main">

	<div class="p-top-mv js-mv">
		<div class="p-top-mv__bgOverlay"></div>
		<picture class="p-top-mv__bg">
			<source srcset='<?php echo get_vite_assets_path('/images/top/mv-sp@2x.jpg'); ?>' media='(max-width: 768px)'>
			<img src='<?php echo get_vite_assets_path('/images/top/mv@2x.jpg'); ?>' alt='背景画像' width='1920' height='700' decoding='async'>
		</picture>
		<div class="p-top-mv__content">
			<p class="p-top-mv__title">
				<span class="p-top-mv__titlePart js-mv-text">重量を超えて、</span>
				<span class="p-top-mv__titlePart js-mv-text">信頼を築く</span>
			</p>
			<a href="#about" class="p-top-mv__scroll">
				<span class="p-top-mv__scrollText">SCROLL</span>
				<svg xmlns="http://www.w3.org/2000/svg" width="32" height="86" viewBox="0 0 32 86" fill="none">
					<circle cx="16" cy="70" r="16" transform="rotate(90 16 70)" fill="#C3EC47" />
					<path d="M16 1L16 74" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M23 68L16 75L9 68" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</a>
		</div>
	</div>
	<!-- /.p-top-mv -->

	<div class="p-top-about l-top-about" id="about">
		<div class="p-top-about__inner l-inner">
			<div class="p-top-about__content">
				<p class="p-top-about__text">
					<span>昭和45年創業、</span>
					<span>クレーンの設計・製造から</span>
					<span>保守まで一貫対応する山室製作所。</span>
					<span>荷役機器や省力化ニーズにも応え、</span>
					<span>ものづくりを通じて社会に貢献する</span>
					<span>企業を目指しています。</span>
				</p>
				<div class="p-top-about__button">
					<a href="<?php echo esc_url(home_url('/about-us')); ?>" class="c-link">私たちについて</a>
				</div>
			</div>
			<div class="p-top-about__images">
				<div class="p-top-about__image _image01 " data-speed="-50">
					<img src='<?php echo get_vite_assets_path('/images/top/about01@2x.jpg'); ?>' alt='作業員' width='360' height='240' loading='lazy' decoding='async'>
				</div>
				<div class="p-top-about__image _image02 " data-speed="-50">
					<img src='<?php echo get_vite_assets_path('/images/top/about02@2x.jpg'); ?>' alt='外観' width='540' height='360' loading='lazy' decoding='async'>
				</div>
			</div>
		</div>
	</div>
	<!-- /.p-top-about -->

	<div class="l-top-gradient">
		<section class="p-top-product">
			<div class="p-top-product__inner l-inner">
				<div class="p-top-product__header">
					<hgroup class="c-heading _row ">
						<p class="c-heading__en">product</p>
						<h2 class="c-heading__jp">製品紹介</h2>
					</hgroup>
					<p class="p-top-product__text">多彩な製品を製造・提供しています。</p>
				</div>
				<div class="p-top-product__link">
					<a href="<?php echo esc_url(home_url('/product-works#product')); ?>" class="c-link">製品一覧</a>
				</div>
				<div class="p-top-product__slider splide js-product-slider">
					<div class="splide__track">
						<ul class="splide__list">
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
								'posts_per_page' => 4
							));

							if ($product_query->have_posts()): ?>
								<?php while ($product_query->have_posts()): $product_query->the_post(); ?>
									<?php
									$product_fields = function_exists('get_field') ? get_field('product') : array();
									$image = !empty($product_fields['product_image']) ? $product_fields['product_image'] : '';
									$title = !empty($product_fields['product_name']) ? $product_fields['product_name'] : get_the_title();
									?>
									<li class="splide__slide">
										<article class="c-card">
											<a href="<?php echo esc_url(home_url('/product-works/#product-' . get_the_ID())); ?>" class="c-card__link">
												<div class="c-card__image " data-speed="-50">
													<?php if ($image): ?>
														<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="400" height="267" loading="lazy" decoding="async">
													<?php else: ?>
														<img src='<?php echo get_vite_assets_path('/images/common/dummy01@2x.jpg'); ?>' alt='' width='400' height='267' loading='lazy' decoding='async'>
													<?php endif; ?>
												</div>
												<div class="c-card__body">
													<h3 class="c-card__title"><?php echo esc_html($title); ?></h3>
												</div>
											</a>
										</article>
									</li>
								<?php endwhile; ?>
							<?php endif; ?>
							<?php wp_reset_postdata(); ?>
						</ul>
					</div>
				</div>
			</div>
		</section>
		<!-- /.p-top-product -->
	</div>
	<!-- /.l-top-gradient -->

	<section class="p-top-service">
		<div class="p-top-service__inner l-inner">
			<div class="p-top-service__header">
				<hgroup class="c-heading _white">
					<p class="c-heading__en">service</p>
					<h2 class="c-heading__jp">サービス</h2>
				</hgroup>
				<p class="p-top-service__text">
					<span>山室製作所は</span><span>クレーン製造のプロフェッショナルとして、</span><span>産業の基盤を支えてきました。</span>
				</p>
				<div class="p-top-service__link">
					<a href="<?php echo esc_url(home_url('/service')); ?>" class="c-link _white">詳細を見る</a>
				</div>
			</div>
			<div class="p-top-service__slider splide js-service-slider">
				<div class="splide__track">
					<ul class="splide__list">
						<li class="splide__slide">
							<div class="p-top-service__image ">
								<img src='<?php echo get_vite_assets_path('/images/top/service01@2x.jpg'); ?>' alt='設計' width='960' height='800' loading='lazy' decoding='async'>
							</div>
						</li>
						<li class="splide__slide">
							<div class="p-top-service__image ">
								<img src='<?php echo get_vite_assets_path('/images/top/service02@2x.jpg'); ?>' alt='製造' width='960' height='800' loading='lazy' decoding='async'>
							</div>
						</li>
						<li class="splide__slide">
							<div class="p-top-service__image ">
								<img src='<?php echo get_vite_assets_path('/images/top/service03@2x.jpg'); ?>' alt='工事' width='960' height='800' loading='lazy' decoding='async'>
							</div>
						</li>
						<li class="splide__slide">
							<div class="p-top-service__image ">
								<img src='<?php echo get_vite_assets_path('/images/top/service04@2x.jpg'); ?>' alt='保守' width='960' height='800' loading='lazy' decoding='async'>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<!-- /.p-top-service -->

	<div class="p-top-boxes l-top-boxes">
		<div class="p-top-boxes__inner l-inner">
			<div class="p-top-boxes__box">
				<a href="<?php echo esc_url(home_url('/product-works#works')); ?>" class="p-box">
					<div class="p-box__heading">
						<hgroup class="c-heading">
							<p class="c-heading__en">works</p>
							<h2 class="c-heading__jp">実績紹介</h2>
						</hgroup>
					</div>
					<div class="p-box__content">
						<p class="p-box__text">詳細を見る</p>
					</div>
				</a>
			</div>
			<div class="p-top-boxes__box">
				<a href="<?php echo esc_url(home_url('/faq')); ?>" class="p-box">
					<div class="p-box__heading">
						<hgroup class="c-heading">
							<p class="c-heading__en">FAQ</p>
							<h2 class="c-heading__jp">よくある質問</h2>
						</hgroup>
					</div>
					<div class="p-box__content">
						<p class="p-box__text">詳細を見る</p>
					</div>
				</a>
			</div>
		</div>
	</div>
	<!-- /.p-top-boxes -->

	<section class="p-top-news l-top-news">
		<div class="p-top-news__inner l-inner">
			<hgroup class="p-top-news__heading c-heading">
				<p class="c-heading__en">news</p>
				<h2 class="c-heading__jp">お知らせ</h2>
			</hgroup>
			<div class="p-top-news__content">
				<ul class="p-top-news__list">
					<?php
					$news_query = new WP_Query(array(
						'post_type' => 'news',
						'posts_per_page' => 3,
						'post_status' => 'publish',
						'orderby' => 'date',
						'order' => 'DESC'
					));

					if ($news_query->have_posts()) :
						while ($news_query->have_posts()) : $news_query->the_post();
					?>
							<li class="p-top-news__item">
								<article class="c-news">
									<a href="<?php echo esc_url(home_url('/news/#news-' . get_the_ID())); ?>" class="c-news__link">
										<time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="c-news__date"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
										<h3 class="c-news__title"><?php echo esc_html(get_the_title()); ?></h3>
									</a>
								</article>
							</li>
						<?php
						endwhile;
						wp_reset_postdata();
					else :
						?>
						<p>お知らせはありません</p>
					<?php endif; ?>
				</ul>
				<div class="p-top-news__link">
					<a href="<?php echo esc_url(home_url('/news')); ?>" class="c-link">お知らせ一覧</a>
				</div>
			</div>
		</div>
	</section>
	<!-- /.p-top-news -->

	<section class="p-top-recruit l-top-recruit">
		<div class="p-top-recruit__inner l-inner _short">
			<hgroup class="p-top-recruit__heading c-heading _row _white">
				<p class="c-heading__en">recruit</p>
				<h2 class="c-heading__jp">採用情報</h2>
			</hgroup>
			<p class="p-top-recruit__text"><span>社会インフラを支える大型クレーン。</span><span>技術と責任を持つ仕事に、次の一歩を。</span></p>
			<div class="p-top-recruit__button">
				<a href="<?php echo esc_url(home_url('/recruit')); ?>" class="c-link _white">詳細を見る</a>
			</div>
			<ul class="p-top-recruit__list">
				<li class="p-top-recruit__item">
					<a href="<?php echo esc_url(home_url('/recruit#message')); ?>" class="c-button">採用メッセージ</a>
				</li>
				<li class="p-top-recruit__item">
					<a href="<?php echo esc_url(home_url('/recruit#interview')); ?>" class="c-button">インタビュー</a>
				</li>
				<li class="p-top-recruit__item">
					<a href="<?php echo esc_url(home_url('/recruit#schedule')); ?>" class="c-button">ある1日のスケジュール</a>
				</li>
			</ul>
		</div>
		<div class="p-top-recruit__bg " data-speed="-100">
			<img src='<?php echo get_vite_assets_path('/images/top/recruit-background@2x.jpg'); ?>' alt='背景' width='1920' height='755' loading='lazy' decoding='async'>
		</div>
	</section>

</main>
<?php get_footer(); ?>