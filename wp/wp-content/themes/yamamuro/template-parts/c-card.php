<?php
/**
 * Card Component Template
 *
 * @param array $args {
 *     @type string $modifier       カードの修飾子クラス（例: '_small'）
 *     @type bool   $show_link      リンクを表示するかどうか（デフォルト: true）
 *     @type string $wrapper_class  liタグに追加するクラス
 *     @type string $heading_tag    見出しのHTMLタグ（デフォルト: 'h3'）
 * }
 */

// デフォルト値を設定
$modifier = isset($args['modifier']) ? ' ' . $args['modifier'] : '';
$show_link = isset($args['show_link']) ? $args['show_link'] : true;
$wrapper_class = isset($args['wrapper_class']) ? ' ' . $args['wrapper_class'] : '';
$heading_tag = isset($args['heading_tag']) ? $args['heading_tag'] : 'h3';

// カスタムフィールドの取得
$image_large_id = get_field('image_large'); // 画像IDとして取得
$japanese = get_field('japanese');
$english = get_field('english');

// タイトルの処理（XSS対策強化）
$title = get_the_title();
$title = wp_strip_all_tags($title); // HTMLタグを削除
$title = sanitize_text_field($title); // 改行・タブを削除、エスケープ
$title = preg_replace('/（.*?）/', '', $title); // 全角括弧を削除
$title = preg_replace('/\(.*?\)/', '', $title); // 半角括弧を削除
?>

<li class="<?php echo esc_attr($wrapper_class); ?> c-card<?php echo esc_attr($modifier); ?>">
	<?php if ($show_link) : ?>
		<a href="<?php the_permalink(); ?>" class="c-card__link">
	<?php endif; ?>
		<div class="c-card__img">
			<?php if ($image_large_id) : ?>
				<?php
				echo wp_get_attachment_image($image_large_id, 'large', false, array(
					'class' => 'c-card__image',
					'decoding' => 'async',
					'loading' => 'lazy',
					'alt' => $title
				));
				?>
			<?php else : ?>
				<img src="<?php echo get_vite_assets_path('/images/common/noimage.jpg'); ?>" alt="no image" decoding="async" loading="lazy">
			<?php endif; ?>
		</div>
		<div class="c-card__content">
			<<?php echo esc_html($heading_tag); ?> class="c-card__heading">
				<?php echo esc_html($title); ?>
				<?php if ($japanese): ?>
					<span class="c-card__headingSmall"><?php echo esc_html($japanese); ?></span>
				<?php endif; ?>
			</<?php echo esc_html($heading_tag); ?>>
			<?php if ($english) : ?>
				<p class="c-card__text"><?php echo esc_html($english); ?></p>
			<?php endif; ?>
		</div>
	<?php if ($show_link) : ?>
		</a>
	<?php endif; ?>
</li>