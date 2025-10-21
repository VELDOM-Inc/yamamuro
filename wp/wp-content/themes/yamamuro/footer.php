<section class="p-contact l-contact">
	<div class="p-contact__inner l-inner">
		<div class="p-contact__content">
			<div class="p-contact__heading">
				<hgroup class="c-heading _row">
					<p class="c-heading__en">contact</p>
					<h2 class="c-heading__jp">お問い合わせ</h2>
				</hgroup>
			</div>
			<p class="p-contact__text">
				ご質問やご相談など<br class="u-hidden-pc">お気軽にお問い合わせください。
			</p>
		</div>
		<div class="p-contact__button">
			<a href="<?php echo esc_url(home_url('/contact')); ?>" class="c-link">詳細を見る</a>
		</div>
	</div>
</section>
<!-- /p-contact -->

<div class="l-pagetop js-pagetop">
	<a href="#top" class="l-pagetop__link">
		<img src='<?php echo get_vite_assets_path('/images/common/pagetop@2x.png'); ?>' alt='ページトップへ戻る' width='33' height='126' loading='lazy' decoding='async'>
	</a>
</div>

<footer class="p-footer l-footer">
	<div class="p-footer__inner l-inner">
		<div class="p-footer__info">
			<a href="<?php echo esc_url(home_url('/')); ?>" class="p-footer__logo">
				<img src='<?php echo get_vite_assets_path('/images/common/logo@2x.png'); ?>' alt='株式会社山室製作所' width='527' height='42' loading='lazy' decoding='async'>
			</a>
			<div class="p-footer__address">
				<span class="p-footer__addressText">〒811-2126</span>
				<span class="p-footer__addressText">福岡県糟屋郡宇美町障子岳南2丁目22番7号</span>
				<span class="p-footer__addressText">Tel／<a href="tel:092-932-6692">092-932-6692</a>（代表）</span>
				<span class="p-footer__addressText">Fax／092-932-6683</span>
			</div>
		</div>
		<div class="p-footer__nav">
			<ul class="p-footer__list">
				<li class="p-footer__item">
					<a href="<?php echo esc_url(home_url('/')); ?>" class="p-footer__itemLink">トップ</a>
				</li>
				<li class="p-footer__item">
					<a href="<?php echo esc_url(home_url('/about-us')); ?>" class="p-footer__itemLink">私たちについて</a>
					<span class="p-footer__itemPlus"></span>
					<ul class="p-footer__subList">
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/about-us#message')); ?>" class="p-footer__subLink">ご挨拶</a></li>
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/about-us#overview')); ?>" class="p-footer__subLink">会社概要</a></li>
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/about-us#access')); ?>" class="p-footer__subLink">アクセス</a></li>
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/about-us#history')); ?>" class="p-footer__subLink">沿革</a></li>
					</ul>
				</li>
				<li class="p-footer__item">
					<a href="<?php echo esc_url(home_url('/product-works#product')); ?>" class="p-footer__itemLink">製品紹介</a>
				</li>
				<li class="p-footer__item">
					<a href="<?php echo esc_url(home_url('/service')); ?>" class="p-footer__itemLink">事業案内</a>
					<span class="p-footer__itemPlus"></span>
					<ul class="p-footer__subList">
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/service#service')); ?>" class="p-footer__subLink">設計</a></li>
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/service#production')); ?>" class="p-footer__subLink">製造</a></li>
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/service#construction')); ?>" class="p-footer__subLink">工事</a></li>
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/service#maintenance')); ?>" class="p-footer__subLink">保守</a></li>
					</ul>
				</li>
				<li class="p-footer__item">
					<a href="<?php echo esc_url(home_url('/product-works#works')); ?>" class="p-footer__itemLink">実績紹介</a>
				</li>
				<li class="p-footer__item">
					<a href="<?php echo esc_url(home_url('/faq')); ?>" class="p-footer__itemLink">よくある質問</a>
				</li>
				<li class="p-footer__item">
					<a href="<?php echo esc_url(home_url('/news')); ?>" class="p-footer__itemLink">お知らせ</a>
				</li>
				<li class="p-footer__item">
					<a href="<?php echo esc_url(home_url('/recruit')); ?>" class="p-footer__itemLink">採用情報</a>
					<span class="p-footer__itemPlus"></span>
					<ul class="p-footer__subList">
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/recruit#message')); ?>" class="p-footer__subLink">採用メッセージ</a></li>
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/recruit#interview')); ?>" class="p-footer__subLink">インタビュー</a></li>
						<li class="p-footer__subItem"><a href="<?php echo esc_url(home_url('/recruit#schedule')); ?>" class="p-footer__subLink">スケジュール</a></li>
					</ul>
				</li>
			</ul>
			<a href="<?php echo esc_url(home_url('/contact')); ?>" class="p-footer__contact c-button02 _open">
				<span class="c-button02__text">お問い合わせ</span>
			</a>
		</div>
		<div class="p-footer__bottom">
			<a href="<?php echo esc_url(home_url('/privacy-policy')); ?>" class="p-footer__privacy">プライバシーポリシー</a>
			<p class="p-footer__copyright"><span>Copyright &copy; Yamamuro Factory Co.,Ltd.</span> <span>All Rights Reserved.</span></p>

		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>

</html>