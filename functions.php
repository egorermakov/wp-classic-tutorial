<?php

// Запрещаем прямой доступ к файлу.
if (!defined('ABSPATH')) {
	exit;
}

function wp_classic_starter_enqueue_styles()
{
	wp_enqueue_style(
		'my-theme-style',
		get_stylesheet_uri(),
		array(),
		'1.0.0'
	);
}

add_action(
	'wp_enqueue_scripts',
	'wp_classic_starter_enqueue_styles'
);

function my_theme_setup()
{
	add_theme_support('title-tag');

	add_theme_support('post-thumbnails');

	register_nav_menus(array(
		'header-menu' => 'Меню в шапке',
	));

	register_sidebar(array(
		'name'          => 'Основной сайдбар',
		'id'            => 'sidebar-1',
		'description'   => 'Область виджетов в боковой колонке',
		'before_widget' => '<section class="widget">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	));
}

add_action('after_setup_theme', 'my_theme_setup');
