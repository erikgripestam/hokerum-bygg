<?php
/*
 *	Template Name: Visningar
 */
	
add_filter( 'body_class','my_body_classes' );
function my_body_classes( $classes ) {

	$classes[] = 'regular-page';

	return $classes;

}

get_header(); the_post(); ?>

	<section class="page-content">
		
		<h1><?php the_title(); ?></h1>
		
		<?php the_content(); ?>
		
		
		<?php
		$no_of_events = trim(get_field('no_of_events'));
		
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
			'meta_type' => 'DATETIME'
		);
		
		
		$the_query = new WP_Query( $args );

		if ( $the_query->have_posts() ) : ?>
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
		
		
	
	</section>

<?php get_footer(); ?>
