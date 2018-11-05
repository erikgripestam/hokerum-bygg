<?php 
/*
 * Template name: Nästa event
 */

get_header();

$args = array(
	'post_type' => 'event',
	'meta_key'     => 'start_date',
	'meta_value'   => date('Y-m-d'),
	'meta_compare' => '>=',
	'posts_per_page' => 1,
	'orderby' => 'meta_value',
	'order' => 'ASC',
	'meta_type' => 'DATETIME'
);
$event = new WP_Query( $args );

setlocale(LC_TIME, 'sv_SE.UTF-8');

if ($event->post_count)
	$event->the_post();

$start_date = get_field('start_date');
$end_date = get_field('end_date');

if ($end_date) {
	if (date('Y-m-d', strtotime($start_date)) == date('Y-m-d', strtotime($end_date)))
		$end_time = date('H:i', strtotime($end_date));
	else
		$end_time = date('H:i (j/n)', strtotime($end_date));
} else {
	$end_time = date('H:i', strtotime($start_date)+3600);
}

$address = [];

if ($part = get_field('street_address'))
	$address[] = $part;

if ($part = get_field('postal_code'))
	$address[] = $part;

if ($part = get_field('city'))
	$address[] = $part;
?>

	<div class="next-event">

		<?php if ($event->post_count): ?>

			<h2><?php echo strftime('%a', strtotime($start_date)); ?> <?php echo date('j/n', strtotime($start_date)); ?> - <?php the_title(); ?></h2>

			<span class="info">
				<img class="icon" src="/assets/lagenheter/images/icons/time.svg" alt=""> <?php echo date('H:i', strtotime($start_date)); ?> – <?php echo $end_time; ?>
				<img class="icon map-marker" src="/assets/lagenheter/images/icons/map-marker.svg" alt=""> <?php echo implode(', ', $address); ?>
			</span>

		<?php else: ?>

			<h2>Inga kommande visningar</h2>

		<?php endif; ?>

	</div>

<?php get_footer(); ?>
