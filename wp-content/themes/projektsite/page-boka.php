<?php 
/*
 * Template name: Dold bokningssida
 */

date_default_timezone_set('Europe/Stockholm');
$countdownYear = get_option('countdown-year') ? intval(get_option('countdown-year')) : false;
$countdownMonth = get_option('countdown-month') ? intval(get_option('countdown-month')) : false;
$countdownDay = get_option('countdown-day') ? intval(get_option('countdown-day')) : false;
$countdownHour = get_option('countdown-hour') ? intval(get_option('countdown-hour')) : false;
$countdownMinute = get_option('countdown-minute') ? intval(get_option('countdown-minute')) : false;
$countdownTS = strtotime("{$countdownYear}-{$countdownMonth}-{$countdownDay} {$countdownHour}:{$countdownMinute}");
$tsNow = time();

get_header(); ?>

	<section class="page-header"></section>

	<?php wp_nav_menu(array( 'theme_location' => 'submenu', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	
	<section class="page-content">

		<?php if ($tsNow >= $countdownTS || is_user_logged_in()): ?>

			<?php the_post(); the_content(); ?>

		<?php else: ?>

			<div class="countdown-wrapper">

				<div class="countdown" data-url="<?php echo admin_url( 'admin-ajax.php' ); ?>" data-time="<?php echo $countdownTS; ?>">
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

			</div>

		<?php endif; ?>
	
	</section>

<?php get_footer(); ?>