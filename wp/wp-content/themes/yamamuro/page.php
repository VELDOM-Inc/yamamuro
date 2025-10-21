<?php

/**
 * Template Name: 固定ページ（通常）
 */
?>
<?php get_header(); ?>
<main class="l-main">
	<?php get_template_part('template-parts/p-page-mv'); ?>
	<div class="p-page l-page">
		<div class="p-page__inner l-inner _short js-fade-in">
			<?php if (have_posts()) : ?>
				<?php while (have_posts()) : the_post(); ?>
					<div class="p-page__content p-editor">
						<?php the_content(); ?>
					</div>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php get_footer(); ?>