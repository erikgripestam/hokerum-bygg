<?php 
/*
 * Template name: Intresseanmälan hyresrätt (avdelning)
 */

if (isset($_POST['interest-ajax']) && $_POST['interest-ajax'] == '1') {

	global $wpdb;
	
	require dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-includes/class-phpmailer.php';

	$name = $_POST['interest-name'];
	$city = $_POST['interest-city'];
	$phone = $_POST['interest-phone'];
	$mail = $_POST['interest-mail'];
	$apt = $_POST['interest-apt'];
	$other = $_POST['interest-other'];
	$interested = (isset($_POST['interest-other-info'])) ? 1 : 0;
	$projectName = get_bloginfo('name');
	
	$result = $wpdb->insert('hb_interest', array(
		'name' => $name,
		'city' => $city,
		'phone' => $phone,
		'mail' => $mail,
		'other' => $other,
		'interested' => $interested,
		'apartment_id' => $apt,
		'project_id' => 0
	));
	
	$toMail = get_option('hb-email-interest-apts');
	if (empty($toMail))
		$toMail = 'maria.gustavsson@hokerumbygg.se';
	
	// Get apartment info
	if ($apt > 0) {
		$apt = new WP_Query('post_type=hyresratt&p='.$apt);
		$apt->the_post();
		$aptName = get_the_title();
	} else
		$aptName = 'Spelar ingen roll';
	
	$mailer = new PHPMailer();
	
	$interestText = ($interested) ? 'Ja' : 'Nej';
		
	$mailer->SetFrom($mail, $name);
	$mailer->AddAddress($toMail);
	$mailer->CharSet = 'UTF-8';
	$mailer->Subject = "[". get_bloginfo('name') ."] Intresseanmälan lägenhet";
	$body = <<<MAIL
<h1>Intresseanmälan</h1>
<p>Följande person har visat intresse för lägenhet.</p>
<p>
	<strong>Namn:</strong> {$name}<br />
	<strong>Ort:</strong> {$city}<br />
	<strong>Telefon:</strong> {$phone}<br />
	<strong>E-post:</strong> {$mail}<br />
	<strong>Lägenhet:</strong> {$aptName}<br />
	<strong>Önskar övrig info:</strong> {$interestText}
</p>
<h2>Övriga kommentarer</h2>
<p>
	{$other}
</p>
MAIL;
	$mailer->MsgHTML($body);
	$mailer->Send();
	
	if ($result)
		echo 'OK';
	else
		echo 'ERROR';
	
	exit;

}

$aid = (isset($_GET['aid'])) ? intval($_GET['aid']) : 0;

$postID = $post->ID;

get_header();?>

	<header class="page-header hyresratter">
	    <h1><a href="/hyresratter/"><?php the_title(); ?></a></h1>
	
		<?php query_posts('page_id='.$postID); the_post(); ?>
	
		<?php wp_nav_menu(array( 'theme_location' => 'submenu-hyresratter', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	</header>
	
	<article class="page hyresratter">
	
		<?php the_content(); ?>
	
		<section class="apply-interest-apt form">
		
			<?php the_post(); the_content(); ?>
			
			<form id="apply-interest-apt" action="<?php $_SERVER['REQUEST_URI']; ?>" method="post">
			
				<p>
					<label for="interest-name">Namn*</label>
					<input type="text" name="interest-name" id="interest-name" class="text" />
				</p>
			
				<p>
					<label for="interest-city">Ort*</label>
					<input type="text" name="interest-city" id="interest-city" class="text" />
				</p>
			
				<p>
					<label for="interest-phone">Telefonnummer*</label>
					<input type="text" name="interest-phone" id="interest-phone" class="text" />
				</p>
			
				<p>
					<label for="interest-mail">E-postadress*</label>
					<input type="text" name="interest-mail" id="interest-mail" class="text" />
				</p>
				
				<p>
					<label for="interest-apt">Lägenhet</label>
					<select name="interest-apt" id="interest-apt">
						<option value="0">Generell intresseanmälan</option>
						<?php
						$apts = new WP_Query('post_type=hyresratt&orderby=menu_order&order=ASC&posts_per_page=-1');
						
						while ($apts->have_posts()): $apts->the_post();
						
						$rooms = get_post_meta($post->ID, 'apartment-rooms', true);
						$size = get_post_meta($post->ID, 'apartment-area', true);
						$rent = get_post_meta($post->ID, 'apartment-rent', true);
						$floor = get_post_meta($post->ID, 'apartment-floor', true);
						?>
						<option value="<?php echo $post->ID; ?>"<?php if ($post->ID == $aid): ?> selected="selected"<?php endif; ?>><?php the_title(); ?> (<?php echo $rooms; ?>:a, vån. <?php echo $floor; ?>, <?php echo $size; ?> kvm, <?php echo number_format($rent, 0, ' ', ' '); ?> kr/mån)</option>
						<?php endwhile; ?>
					</select>
				</p>
				
				<p>
					<label for="interest-other">Övrigt</label>
					<textarea name="interest-other" id="interest-other" cols="30" rows="5"></textarea>
				</p>
				
				<p>
					<input type="checkbox" name="interest-other-info" id="interest-other-info" value="1" />
					<label for="interest-other-info" style="display: inline;">Jag kan tänka mig att få annan information från Hökerum Bygg</label>
				</p>
				
				<p>
					<input type="hidden" name="interest-ajax" id="interest-ajax" value="0" />
					<input type="submit" value="Skicka in" />
				</p>
			
			</form>
		
		</section>
	
	</article>

<?php get_footer(); ?>