<?php get_header(); ?>

<header class="page-header">
	<h1 class="page-title"><?php the_archive_title(); ?></h1>
</header>

<?php if (have_posts()) : ?>

	<?php while (have_posts()) : the_post(); ?>

		<?php get_template_part('template-parts/content'); ?>

	<?php endwhile; ?>

	<?php the_posts_pagination(); ?>

<?php endif; ?>

<?php get_footer(); ?>
