<?php
global $post;

setlocale(LC_TIME, 'sv_SE.UTF-8');

get_header(); the_post();

$event_id = get_the_ID();

$start_date = date('Y-m-d', strtotime(get_field('start_date')));
$start_time = date('H.i', strtotime(get_field('start_date')));

$end_date = get_field('end_date');
if (!empty($end_date)) :
	$end_date = date('Y-m-d', strtotime(get_field('end_date')));
	$end_time = date('H.i', strtotime(get_field('end_date')));
else : 
	$end_date = $start_date;
	unset($end_time);
endif;


// Address
$address = [];

if ($part = get_field('street_address'))
	$address[] = $part;

if ($part = get_field('postal_code'))
	$address[] = $part;

if ($part = get_field('city'))
	$address[] = $part;

$address = implode(', ', $address);
$encoded_address = urlencode($address);

// Google Calendar
$start_timestamp = strtotime(get_field('start_date'));
$tz_stockholm = new DateTimeZone('Europe/Stockholm');
$tz_GMT = new DateTimeZone('GMT');
$date_time = new DateTime();
$date_time->setTimezone($tz_stockholm);
$date_time->setDate(date('Y', $start_timestamp), date('m', $start_timestamp), date('d', $start_timestamp));
$date_time->setTime(date('H', $start_timestamp), date('i', $start_timestamp));
$date_time->setTimezone($tz_GMT);
$gcal_start_time = date('Ymd\THis\Z', $date_time->getTimestamp());

if (!empty(get_field('end_date'))) {
	$end_timestamp = strtotime(get_field('end_date'));

	$date_time->setTimezone($tz_stockholm);
	$date_time->setDate(date('Y', $end_timestamp), date('m', $end_timestamp), date('d', $end_timestamp));
	$date_time->setTime(date('H', $end_timestamp), date('i', $end_timestamp));
	$date_time->setTimezone($tz_GMT);

	$gcal_end_time = date('Ymd\THis\Z', $date_time->getTimestamp());
} else {

	$end_timestamp = $start_timestamp+3600;

	$date_time->setTimezone($tz_stockholm);
	$date_time->setDate(date('Y', $end_timestamp), date('m', $end_timestamp), date('d', $end_timestamp));
	$date_time->setTime(date('H', $end_timestamp), date('i', $end_timestamp));
	$date_time->setTimezone($tz_GMT);

	$gcal_end_time = date('Ymd\THis\Z', $date_time->getTimestamp());

}


?>

<section class="page-content single-event-wrapper event">
	
	<h1 class="single-event-title">
		<?php the_title(); ?>
		<small><?php echo strtolower(strftime('%A %e %B', $start_timestamp)); ?></small>
	</h1>
	
	<div class="event-meta">
		<?php if ( $start_date == $end_date ) : ?>
		
			<span class="event-date-time event-date-time-single">
				<span class="event-date"><img class="icon" src="/assets/lagenheter/images/icons/date.svg" alt=""><?php echo $start_date; ?></span>
				<span class="event-time"><img class="icon" src="/assets/lagenheter/images/icons/time.svg" alt=""><?php echo $start_time; if ($end_time) : echo ' - ' . $end_time; endif; ?></span>
			</span>
				
				
		<?php else : ?>
				
			<span class="event-date-time event-date-time-multiple">
				<img class="icon" src="/assets/lagenheter/images/icons/date.svg" alt=""><?php echo $start_date . ' ' . $start_time . ' - ' . $end_date . ' ' . $end_time; ?>
			</span>
				
		<?php endif; ?>
		
		
		<?php if ( !empty($address) ) : ?>
			<span class="event-address"><img class="icon map-marker" src="/assets/lagenheter/images/icons/map-marker.svg" alt=""><?php echo $address; ?> (<a target="_blank" href="<?php echo 'https://www.google.com/maps/dir/?api=1&destination=' . $encoded_address; ?>">vägbeskrivning</a>)</span>
		<?php endif; ?>


		<span class="event-links small">
				<a class="link" href="<?php echo get_bloginfo('home'); ?>/wp-admin/admin-ajax.php?action=hb_event_ics&cid=<?php echo get_the_id(); ?>" title="Lägg till i din kalender (.ics)">Lägg till i din kalender (.ics)</a>
				–
				<a class="link" target="_blank" href="http://www.google.com/calendar/event?action=TEMPLATE&text=<?php echo urlencode(get_the_title()); ?>&dates=<?php echo $gcal_start_time; ?>/<?php echo $gcal_end_time; ?>&location=<?php echo $encoded_address; ?>&ctz=Europe/Stockholm" title="Lägg till i Google Calendar">Google Calendar</a>
		</span><!-- .event-links -->

	</div><!-- .event-meta -->
						
	<div class="event-desc">
		<?php the_content(); ?>
	</div><!-- .event-desc -->

		
</section>

<?php

$event_page = new WP_Query([
	'pagename' => 'visningar'
]);

if ($event_page->post_count)
	$event_page->the_post();

$no_of_events = trim(get_field('no_of_events'));
$title = trim(get_field('other_events_title'));

if ( empty($no_of_events) ) :
	$no_of_events = -1;
endif;

$args = array(
	'post_type' => 'event',
	'meta_key'     => 'start_date',
	'meta_value'   => date('Y-m-d'),
	'meta_compare' => '>=',
	'posts_per_page' => $no_of_events,
	'orderby' => 'meta_value',
	'order' => 'ASC',
	'meta_type' => 'DATETIME',
	'post__not_in' => [$event_id]
);


$the_query = new WP_Query( $args );

if ( $the_query->have_posts() ) : ?>

	<hr class="event-separator">

	<?php if (!empty($title)): ?>
		<h2><?php echo $title; ?></h2>
	<?php endif; ?>

	<ul class="events-list">

		<?php
		while ( $the_query->have_posts() ) :
			$the_query->the_post();

			$start_date = date('Y-m-d', strtotime(get_field('start_date')));
			$start_time = date('H.i', strtotime(get_field('start_date')));

			$end_date = get_field('end_date');
			if (!empty($end_date)) :
				$end_date = date('Y-m-d', strtotime(get_field('end_date')));
				$end_time = date('H.i', strtotime(get_field('end_date')));
			else :
				$end_date = $start_date;
				unset($end_time);
			endif;

			// Address
			$address = [];

			if ($part = get_field('street_address'))
				$address[] = $part;

			if ($part = get_field('postal_code'))
				$address[] = $part;

			if ($part = get_field('city'))
				$address[] = $part;

			$address = implode(', ', $address);
			$encoded_address = urlencode($address);

			?>

			<li class="event">

				<h2 class="event-title"><a href="<?php echo get_permalink(); ?>" title="<?php get_the_title(); ?>"><?php the_title(); ?></a></h2>

				<div class="event-meta">
					<?php if ( $start_date == $end_date ) : ?>

						<span class="event-date-time event-date-time-single">
									<span class="event-date"><img class="icon" src="/assets/lagenheter/images/icons/date.svg" alt=""><?php echo $start_date; ?></span>
									<span class="event-time"><img class="icon" src="/assets/lagenheter/images/icons/time.svg" alt=""><?php echo $start_time; if ($end_time) : echo ' - ' . $end_time; endif; ?></span>
								</span>


					<?php else : ?>

						<span class="event-date-time event-date-time-multiple">
									<img class="icon" src="/assets/lagenheter/images/icons/date.svg" alt=""><?php echo $start_date . ' ' . $start_time . ' - ' . $end_date . ' ' . $end_time; ?>
								</span>

					<?php endif; ?>


					<?php if ( sizeof($address) ) : ?>
						<span class="event-address"><img class="icon map-marker" src="/assets/lagenheter/images/icons/map-marker.svg" alt=""><?php echo $address; ?> (<a href="<?php echo 'https://www.google.com/maps/dir/?api=1&destination=' . $encoded_address; ?>">vägbeskrivning</a>)</span>
					<?php endif; ?>
				</div><!-- .event-meta -->

			</li>

		<?php
		endwhile;
		?>

	</ul>


	<?php
	wp_reset_postdata();
endif;
?>

<?php get_footer(); ?>


