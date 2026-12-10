<footer class="site-footer">
	<div class="container footer-main">
		<a class="brand footer-brand" href="<?php echo esc_url( home_url( '/#top' ) ); ?>" aria-label="<?php esc_attr_e( 'Ямастер — наверх', 'yamaster' ); ?>">
			<span class="brand-mark" aria-hidden="true">Я<span>.</span></span>
			<span class="brand-copy"><strong>ЯМАСТЕР</strong><span><?php esc_html_e( 'ДОМ НАЧИНАЕТСЯ С ДЕЛА', 'yamaster' ); ?></span></span>
		</a>
		<p><?php esc_html_e( 'Производство СИП-панелей', 'yamaster' ); ?><br /><?php esc_html_e( 'и строительство домов', 'yamaster' ); ?></p>
		<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Навигация в подвале', 'yamaster' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'menu_id'        => 'footer-menu',
					'fallback_cb'    => 'yamaster_footer_menu_fallback',
				)
			);
			?>
		</nav>
		<a class="to-top" href="<?php echo esc_url( home_url( '/#top' ) ); ?>"><?php esc_html_e( 'Наверх', 'yamaster' ); ?> <span aria-hidden="true">↑</span></a>
	</div>
	<div class="container footer-bottom">
		<span>© <span id="current-year"><?php echo esc_html( date_i18n( 'Y' ) ); ?></span> ООО «Ямастер»</span>
		<span><?php esc_html_e( 'СИП-панели · проектирование · строительство', 'yamaster' ); ?></span>
		<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Обсудить проект', 'yamaster' ); ?> ↗</a>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
