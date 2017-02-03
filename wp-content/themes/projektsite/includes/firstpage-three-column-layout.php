<article class="highlight">

	<a href="<?php bloginfo('wpurl'); ?>/lagenheter/">
		<?php if (array_key_exists('aptpuff', $images)): ?>
			<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['aptpuff']; ?>&h=175&w=227&zc=1&q=85&v=<?php echo getImageModTime($images['aptpuff']); ?>" alt="Lägenheter" />
		<?php else: ?>
			<img src="http://placehold.it/227x175&text=Lägenheter" alt="" />
		<?php endif; ?>
	</a>

</article>

<article class="highlight">

	<a href="<?php bloginfo('wpurl'); ?>/dokument/">
		<?php if (array_key_exists('docpuff', $images)): ?>
			<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['docpuff']; ?>&h=175&w=227&zc=1&v=<?php echo getImageModTime($images['docpuff']); ?>" alt="Broschyr" />
		<?php else: ?>
			<img src="http://placehold.it/227x175&text=Broschyr" alt="" />
		<?php endif; ?>
	</a>

</article>

<article class="highlight highlight-right">

	<?php if ($infolink): ?>
	<a href="<?php echo $infolink; ?>">
		<?php endif; ?>

		<?php if (array_key_exists('infopuff', $images)): ?>
			<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['infopuff']; ?>&h=175&w=227&zc=1&v=<?php echo getImageModTime($images['infopuff']); ?>" alt="Broschyr" />
		<?php else: ?>
			<img src="http://placehold.it/227x175&text=Erbjudande" alt="" />
		<?php endif; ?>

		<?php if ($infolink): ?>
	</a>
<?php endif; ?>

</article>