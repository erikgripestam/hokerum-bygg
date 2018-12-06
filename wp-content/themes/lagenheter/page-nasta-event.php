<?php 
/*
 * Template name: Nästa event
 */

get_header();

the_post();

$no_events_text = get_field('no_events_text');
$center_text = get_field('center_text');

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
	<style>
	html,body {
                overflow: hidden !important;
        }
	</style>

	<div class="next-event<?php if ($center_text): ?> center-text<?php endif; ?>">

		<?php if ($event->post_count): ?>

			<h2><?php the_title(); ?> - <?php echo strtolower(strftime('%A %e %B', strtotime($start_date))); ?></h2>

			<span class="info">
				<img class="icon" src="/assets/lagenheter/images/icons/time.svg" alt=""> <?php echo date('H:i', strtotime($start_date)); ?> – <?php echo $end_time; ?>
				<img class="icon map-marker" src="/assets/lagenheter/images/icons/map-marker.svg" alt=""> <?php echo implode(', ', $address); ?>
			</span>

		<?php else: ?>

			<?php if (!empty($no_events_text)): ?>
				<h2><?php echo $no_events_text; ?></h2>
			<?php else: ?>
				<script type="text/javascript">
					window.iFrameResizer = {
						readyCallback: function() {
							parentIFrame.sendMessage({ type: 'hide_next_event_iframe' });
						}
					};
				</script>
			<?php endif; ?>

			<script type="text/javascript">
				window.iFrameResizer = {
					readyCallback: function() {
						parentIFrame.sendMessage({ type: 'hide_next_event_button' });
					}
				};
			</script>

		<?php endif; ?>

	</div>

<?php get_footer(); ?>
