<?php 
/*
 * Template name: Intresseanmälan lokal (avdelning)
 */

if (isset($_POST['interest-ajax']) && $_POST['interest-ajax'] == '1') {

	global $wpdb;
	
	require dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-includes/class-phpmailer.php';

	$name = $_POST['interest-name'];
	$phone = $_POST['interest-phone'];
	$mail = $_POST['interest-mail'];
	$premise = $_POST['interest-premise'];
	$other = $_POST['interest-other'];
	$interested = (isset($_POST['interest-other-info'])) ? 1 : 0;
	
	$result = $wpdb->insert('hb_interest_premise', array(
		'name' => $name,
		'phone' => $phone,
		'mail' => $mail,
		'other' => $other,
		'interested' => $interested,
		'premise_id' => $premise
	));
	
	$toMail = get_option('hb-email-interest-premises');
	if (empty($toMail))
		$toMail = 'maria.gustavsson@hokerumbygg.se';
	
	// Get apartment info
	if ($premise > 0) {
		$premise = new WP_Query('post_type=lokal&p='.$apt);
		$premise->the_post();
		$premiseName = get_the_title();
	} else
		$premiseName = 'Spelar ingen roll';
		
	$other = nl2br($other);
	
	$mailer = new PHPMailer();
	
	$interestText = ($interested) ? 'Ja' : 'Nej';
		
	$mailer->SetFrom($mail, $name);
	$mailer->AddAddress($toMail);
	$mailer->CharSet = 'UTF-8';
	$mailer->Subject = "[". get_bloginfo('name') ."] Intresseanmälan lokal";
	$body = <<<MAIL
<h1>Intresseanmälan</h1>
<p>Följande person har visat intresse för lokal.</p>
<p>
	<strong>Namn:</strong> {$name}<br />
	<strong>Telefon:</strong> {$phone}<br />
	<strong>E-post:</strong> {$mail}<br />
	<strong>Lokal:</strong> {$premiseName}<br />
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

$pid = (isset($_GET['pid'])) ? intval($_GET['pid']) : 0;

$postID = $post->ID;

get_header();?>

	<header class="page-header lokaler">
		<?php if (isset($_GET['tl'])): ?>
		<h1><a href="/lokaler/intresseanmalan/">Intresseanmälan</a></h1>
		<?php else: ?>
	    <h1><a href="/lokaler/">Lokaler</a></h1>
	    <?php endif; ?>
	
		<?php query_posts('page_id='.$postID); the_post(); ?>
		
		<?php if (!isset($_GET['tl'])): ?>
			<?php wp_nav_menu(array( 'theme_location' => 'submenu-lokaler', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
		<?php endif; ?>
		
		<?php if (isset($_GET['tl'])): ?>
		<nav class="submenu additional">
			<ul class="menu">
				<li class="menu-item"><a href="/hyresratter/intresseanmalan/?tl=1">Hyresrätter</a></li>
				<li class="menu-item current-menu-item"><a href="/lokaler/intresseanmalan/?tl=1">Lokaler</a></li>
			</ul>
		</nav>
		<?php endif; ?>
	</header>
	
	<article class="page lokaler">
	
		<?php the_content(); ?>
	
		<section class="apply-interest-premise form">
		
			<?php the_post(); the_content(); ?>
			
			<form id="apply-interest-premise" action="<?php $_SERVER['REQUEST_URI']; ?>" method="post">
			
				<p>
					<label for="interest-name">Namn*</label>
					<input type="text" name="interest-name" id="interest-name" class="text" />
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
					<label for="interest-premise">Lokal</label>
					<select name="interest-premise" id="interest-premise">
						<option value="0">Generell intresseanmälan</option>
						<?php
						$premises = new WP_Query('post_type=lokal&orderby=menu_order&order=ASC&posts_per_page=-1');
						
						while ($premises->have_posts()): $premises->the_post();
						
						$size = get_post_meta($post->ID, 'premise-area', true);
						$rent = get_post_meta($post->ID, 'premise-rent', true);
						?>
						<option value="<?php echo $post->ID; ?>"<?php if ($post->ID == $pid): ?> selected="selected"<?php endif; ?>><?php the_title(); ?> (<?php echo $size; ?> kvm, <?php echo number_format($rent, 0, ' ', ' '); ?> kr/mån)</option>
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