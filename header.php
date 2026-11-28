<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<header id="masthead" class="site-header">
		<div class="container">
			<?php if (is_front_page() && is_home()) : ?>
				<h1 class="site-title">
					<a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
						<?php echo esc_html(get_bloginfo('name')); ?>
					</a>
				</h1>
			<?php else : ?>
				<p class="site-title">
					<a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
						<?php echo esc_html(get_bloginfo('name')); ?>
					</a>
				</p>
			<?php endif; ?>

			<?php
			wp_nav_menu(array(
				'theme_location'  => 'header-menu',
				'container'       => 'nav',
				'container_class' => 'main-navigation',
				'menu_class'      => 'main-menu',
			));
			?>
		</div>
	</header>

	<div class="container layout">

		<main class="content">