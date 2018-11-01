<?php
global $post;

get_header(); the_post();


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


$street = get_field('street_address');
$postal_code = get_field('postal_code');
$city = get_field('city');

$encoded_address = urlencode($street . ', ' . $postal_code . ', ' . $city);

?>

<section class="page-content single-event-wrapper event">
	
	<h1 class="single-event-title"><?php the_title(); ?></h1>
	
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
		
		
		<?php if ( $street && $postal_code && $city ) : ?>
			<span class="event-address"><img class="icon map-marker" src="/assets/lagenheter/images/icons/map-marker.svg" alt=""><?php echo $street . ', '; ?><?php echo $postal_code . ', '; ?><?php echo $city . ' '; ?> (<a href="<?php echo 'https://www.google.com/maps/dir/?api=1&destination=' . $encoded_address; ?>">vägbeskrivning</a>)</span>
		<?php elseif ($city) : ?>
			<span class="event-address city-only"><img class="icon map-marker" src="/assets/lagenheter/images/icons/map-marker.svg" alt=""><?php echo $city; ?></span>
		<?php endif; ?>
	</div><!-- .event-meta -->
						
	<div class="event-desc">
		<?php the_content(); ?>
	</div><!-- .event-desc -->
	
	<div class="event-links">
		<p class="small"><a class="link" href="#" title="Lägg till i din kalender (.ics)">Lägg till i din kalender (.ics)</a></p>
	</div><!-- .event-links -->

		
</section>

<?php get_footer(); ?>


