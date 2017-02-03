<article class="highlight split">

	<?php if ($infolink): ?>
		<a href="<?php echo $infolink; ?>">
	<?php endif; ?>

	<?php if (array_key_exists('infopuff', $images)): ?>
		<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['infopuff']; ?>&h=350&w=689&zc=1&v=<?php echo getImageModTime($images['infopuff']); ?>" alt="Information" />
	<?php else: ?>
		<img src="http://placehold.it/1382x350&text=Information" alt="" />
	<?php endif; ?>

	<?php if ($infolink): ?>
		</a>
	<?php endif; ?>

</article>

<article class="highlight split highlight-right">

	<?php if ($infolink2): ?>
		<a href="<?php echo $infolink2; ?>">
	<?php endif; ?>

	<?php if (array_key_exists('infopuff-2', $images)): ?>
		<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['infopuff-2']; ?>&h=350&w=689&zc=1&v=<?php echo getImageModTime($images['infopuff-2']); ?>" alt="Information" />
	<?php else: ?>
		<img src="http://placehold.it/689x350&text=Information" alt="" />
	<?php endif; ?>

	<?php if ($infolink2): ?>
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

<?php if (array_key_exists('infopuff-2-mobile', $images)): ?>

	<br />

	<article class="highlight highlight-full device-phone">

		<?php if ($infolinkMobile2): ?>
			<a href="<?php echo $infolinkMobile2; ?>">
		<?php endif; ?>

		<?php if (array_key_exists('infopuff-2-mobile', $images)): ?>
			<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['infopuff-2-mobile']; ?>&w=1080&v=<?php echo getImageModTime($images['infopuff-2-mobile']); ?>" alt="Information" />
		<?php else: ?>
			<img src="http://placehold.it/1080x500&text=Information" alt="" />
		<?php endif; ?>

		<?php if ($infolinkMobile2): ?>
			</a>
		<?php endif; ?>

	</article>

<?php endif; ?>
