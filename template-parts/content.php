<article <?php post_class(); ?>>
	<h2>
		<a href="<?php the_permalink(); ?>">
			<?php the_title(); ?>
		</a>
	</h2>

	<p><?php echo get_the_date(); ?></p>

	<?php if (has_post_thumbnail()) : ?>
		<div class="entry-thumbnail">
			<?php the_post_thumbnail('medium'); ?>
		</div>
	<?php endif; ?>

	<?php the_excerpt(); ?>
</article>