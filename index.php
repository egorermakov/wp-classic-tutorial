<?php get_header(); ?>

<?php if (have_posts()) : ?>

	<?php while (have_posts()) : the_post(); ?>

		<?php get_template_part('template-parts/content'); ?>

	<?php endwhile; ?>

	<?php
	the_posts_pagination(array(
		'prev_text' => 'Назад',
		'next_text' => 'Вперед',
		'mid_size'  => 2,
	));
	?>

<?php else : ?>

	<p>Записей пока нет.</p>

<?php endif; ?>

<?php get_footer(); ?>
