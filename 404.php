<?php get_header(); ?>

<div class="error-404">
	<h1 class="page-title">Страница не найдена</h1>

	<p>
		К сожалению, запрашиваемая страница не существует
		или была перемещена.
	</p>

	<p>
		<a href="<?php echo esc_url(home_url('/')); ?>">
			Вернуться на главную
		</a>
	</p>
</div>

<?php get_footer(); ?>
