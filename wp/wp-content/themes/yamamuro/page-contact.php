<?php

/**
 * Template Name: 業務内容
 */
?>
<?php get_header(); ?>
<main class="l-main">
	<?php get_template_part('template-parts/p-page-mv'); ?>
	<div class="p-contact-detail l-section">
		<div class="p-contact-detail__inner l-inner _short">
			<div class="p-contact-detail__box">
				<div class="p-contact-detail__boxHeading">
					<div class="c-heading02">
						<h2 class="c-heading02__ja">お電話でお問い合わせ</h2>
					</div>
				</div>
				<div class="p-contact-detail__boxContent">
					<a href="tel:092-932-6692" class="p-contact-detail__tel">092-932-6692</a>
					<p class="p-contact-detail__boxText">受付時間：平日8：30～17：00</p>
				</div>
			</div>
			<section class="p-contact-detail__section">
				<div class="c-heading02">
					<h2 class="c-heading02__ja">フォームでのお問い合わせ</h2>
				</div>
				<p class="p-contact-detail__catch">下記のお問い合わせフォームより<br class="u-hidden-pc">お気軽にご相談ください。</p>
				<div class="p-contact-detail__texts">
					<p class="p-contact-detail__text _large">
						当ページでのお問い合わせおよびお見積依頼のお申込については、<br class="u-hidden-sp">
						3営業日以内に返信させていただいております
					</p>
					<p class="p-contact-detail__text">
						3営業日を過ぎても当社から何もアクセスがない場合は、当社へ直接お電話（TEL／<a href="tel:092-932-6692">092-932-6692</a>）ください。<br>
						ご記入いただいたメールアドレスの誤記やメール受信設定等が原因でお客様にメールを返信できない場合があります。<br>
						<span class="u-color-red">※</span>は必須項目です。
					</p>
				</div>
				<ul class="p-contact-detail__step">
					<li class="p-contact-detail__stepItem is-active">入力</li>
					<li class="p-contact-detail__stepItem">確認</li>
					<li class="p-contact-detail__stepItem">完了</li>
				</ul>
				<div class="p-contact-detail__form" id="form">
					<?php
					// Contact Form 7のショートコードを使用してフォームを表示
					echo do_shortcode('[contact-form-7 id="36b8c55" title="お問い合わせ" html_class="h-adr"]');
					?>
				</div>

			</section>
		</div>
	</div>
</main>
<?php get_footer(); ?>