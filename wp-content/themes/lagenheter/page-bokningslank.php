<?php 
/*
 * Template name: Bokningslänk
 */

date_default_timezone_set('Europe/Stockholm');
$countdownYear = get_option('countdown-year') ? intval(get_option('countdown-year')) : false;
$countdownMonth = get_option('countdown-month') ? intval(get_option('countdown-month')) : false;
$countdownDay = get_option('countdown-day') ? intval(get_option('countdown-day')) : false;
$countdownHour = get_option('countdown-hour') ? intval(get_option('countdown-hour')) : false;
$countdownMinute = get_option('countdown-minute') ? intval(get_option('countdown-minute')) : false;
$countdownTS = strtotime("{$countdownYear}-{$countdownMonth}-{$countdownDay} {$countdownHour}:{$countdownMinute}");
$nowTS = time();
$timeLeft = $countdownTS - $nowTS;

if (isset($_GET['test-countdown']))
	$timeLeft = 3;

get_header(); ?>

	<style>
		@media screen and (max-width: 1024px) {
			html,body {
				height: 100% !important;
				width: 100% !important;
				overflow: hidden !important;
				overflow-x: hidden !important;
			}
		}
	</style>

	<?php if (isset($_GET['fullscreen'])): ?>
	<style>
	#container {
		padding: auto;
		width: auto;
	}

	section.main {
		position: fixed;
		top: 0;
		left: 0;
		bottom: 0;
		right: 0;
	}

	.booking-link {
		padding: 1rem;
		position: absolute;
		left: 50%;
		top: 50%;
		transform: translate(-50%, -50%);
		white-space: nowrap;
	}

	@media screen and (max-width: 400px) {
	.booking-link a {
		font-size: 1.1rem;
	}
	}
	</style>
	<?php endif; ?>

	<div class="booking-link">

		<?php if ($timeLeft <= 0): ?>

			<?php the_post(); the_content(); ?>

		<?php else: ?>

			<div class="countdown-wrapper">

				<div class="countdown" data-time="<?php echo $timeLeft; ?>">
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

				<div class="hidden-data">
					<?php the_post(); the_content(); ?>
				</div>

			</div>

		<?php endif; ?>

	</div>

<?php get_footer(); ?>
