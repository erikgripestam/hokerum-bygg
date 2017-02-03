<article class="highlight wide highlight-right">

	<?php if ($infolink): ?>
		<a href="<?php echo $infolink; ?>">
	<?php endif; ?>

	<?php if (array_key_exists('infopuff', $images)): ?>
		<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['infopuff']; ?>&h=350&w=1382&zc=1&v=<?php echo getImageModTime($images['infopuff']); ?>" alt="Information" />
	<?php else: ?>
		<img src="http://placehold.it/1382x350&text=Information" alt="" />
	<?php endif; ?>

	<?php if ($infolink): ?>
		</a>
	<?php endif; ?>

</article>

<article class="highlight highlight-full device-phone">

	<?php if ($infolinkMobile): ?>
		<a href="<?php echo $infolinkMobile; ?>">
	<?php endif; ?>

	<?php if (array_key_exists('infopuff-mobile', $images)): ?>
		<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['infopuff-mobile']; ?>&w=1080&v=<?php echo getImageModTime($images['infopuff-mobile']); ?>" alt="Information" />
	<?php else: ?>
		<img src="http://placehold.it/1080x500&text=Information" alt="" />
	<?php endif; ?>

	<?php if ($infolinkMobile): ?>
		</a>
	<?php endif; ?>

</article>