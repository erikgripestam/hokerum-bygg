<?php if (array_key_exists('infopuff-2', $images)): // Two column layout ?>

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

		<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['countdown']; ?>&h=350&w=689&zc=1&v=<?php echo getImageModTime($images['countdown']); ?>" alt="Nedräkningsbild" />

		<div class="countdown-text">
			<p>
				<?php echo $countdownDescription; ?>
			</p>
		</div>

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

	<br />

	<article class="highlight highlight-full device-phone">

		<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['countdown-mobile']; ?>&w=1080&v=<?php echo getImageModTime($images['countdown-mobile']); ?>" alt="Nedräkningsbild" />

		<div class="countdown-text">
			<p>
				<?php echo $countdownDescription; ?>
			</p>
		</div>

	</article>

<?php else: // Single column layout ?>

	<article class="highlight wide highlight-right">

		<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['countdown']; ?>&h=350&w=1382&zc=1&v=<?php echo getImageModTime($images['countdown']); ?>" alt="Nedräkningsbild" />

		<div class="countdown-text">
			<p>
				<?php echo $countdownDescription; ?>
			</p>
		</div>

	</article>

	<article class="highlight highlight-full device-phone">

		<img src="/assets/projektsite/images/thumb.php?src=/wp-content/blogs.dir/<?php echo $images['blogid']; ?>/user/<?php echo $images['countdown-mobile']; ?>&w=1080&v=<?php echo getImageModTime($images['countdown-mobile']); ?>" alt="Nedräkningsbild" />

		<div class="countdown-text">
			<p>
				<?php echo $countdownDescription; ?>
			</p>
		</div>

	</article>

<?php endif; ?>

<div class="countdown" data-time="<?php echo $timeLeft; ?>"<?php if (isset($_GET['test-countdown'])): ?> data-test="yes"<?php endif; ?>>
	<div class="counter countdown-days">
		<span class="value">00</span>
		<span class="title">dagar</span>
	</div>
	<div class="counter countdown-hours">
		<span class="value">00</span>
		<span class="title">timmar</span>
	</div>
	<div class="counter countdown-minutes">
		<span class="value">00</span>
		<span class="title">minuter</span>
	</div>
	<div class="counter countdown-seconds">
		<span class="value">00</span>
		<span class="title">sekunder</span>
	</div>
</div>
<div class="countdown-data">
	<?php echo hb_after_countdown(); ?>
</div>