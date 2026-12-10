<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="theme-color" content="#151b18" />
	<meta name="description" content="ООО «Ямастер»: производство СИП-панелей и строительство домов. Подберём комплектацию, согласуем проект и проведём по этапам от идеи до сборки." />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Перейти к содержанию', 'yamaster' ); ?></a>

<header class="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/#top' ) ); ?>" aria-label="<?php esc_attr_e( 'Ямастер — на главную', 'yamaster' ); ?>">
			<?php
			$custom_logo_id = get_theme_mod( 'custom_logo' );
			if ( $custom_logo_id ) :
				echo wp_get_attachment_image(
					$custom_logo_id,
					'full',
					false,
					array(
						'class' => 'brand-custom-logo',
						'alt'   => get_bloginfo( 'name' ),
					)
				);
			else :
				?>
				<span class="brand-mark" aria-hidden="true">Я<span>.</span></span>
			<?php endif; ?>
			<span class="brand-copy">
				<strong>ЯМАСТЕР</strong>
				<span><?php esc_html_e( 'ДОМ НАЧИНАЕТСЯ С ДЕЛА', 'yamaster' ); ?></span>
			</span>
		</a>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Основная навигация', 'yamaster' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'primary-menu',
					'menu_id'        => 'primary-menu',
					'fallback_cb'    => 'yamaster_primary_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<a class="header-cta" href="<?php echo esc_url( home_url( '/#estimate' ) ); ?>">
				<?php esc_html_e( 'Рассчитать дом', 'yamaster' ); ?>
				<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M10 4l6 6-6 6" /></svg>
			</a>
			<button
				class="menu-toggle"
				type="button"
				aria-label="<?php esc_attr_e( 'Открыть меню', 'yamaster' ); ?>"
				aria-controls="primary-nav"
				aria-expanded="false"
			>
				<span></span><span></span>
			</button>
		</div>
	</div>
</header>
