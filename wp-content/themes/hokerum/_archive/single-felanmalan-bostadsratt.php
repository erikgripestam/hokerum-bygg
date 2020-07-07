<?php 
/*
 * Template name: Felanmälan bostadsrätt (avdelning)
 */

if (isset($_POST['fault-ajax']) && $_POST['fault-ajax'] == '1') {

	global $wpdb;
	
	require dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-includes/class-phpmailer.php';

	$name = trim($_POST['fault-name']);
	$phone = trim($_POST['fault-phone']);
	$mail = trim($_POST['fault-mail']);
	$issue = trim($_POST['fault-desc']);
	
	$mail = (empty($mail)) ? null : $mail;
	
	$result = $wpdb->insert('hb_fault_reports', array(
		'name' => $name,
		'phone' => $phone,
		'mail' => $mail,
		'issue' => $issue,
		'type' => 'APTBUY'
	));
	
	$toMail = get_option('hb-email-faults-aptsbuy');
	if (empty($toMail))
		$toMail = 'maria.gustavsson@hokerumbygg.se';
	
	$issue = nl2br($issue);
	
	$mailer = new PHPMailer();
		
	$mailer->SetFrom('noreply@hokerumbygg.se', $name);
	$mailer->AddAddress($toMail);
	$mailer->CharSet = 'UTF-8';
	$mailer->Subject = "[". get_bloginfo('name') ."] Felanmälan bostadsrätt";
	$body = <<<MAIL
<h1>Felanmälan</h1>
<p>Följande person har lämnat in en felanmälan på sin lägenhet.</p>
<p>
	<strong>Namn:</strong> {$name}<br />
	<strong>Telefon:</strong> {$phone}<br />
	<strong>E-post:</strong> {$mail}<br />
</p>
<h2>Felbeskrivning</h2>
<p>
	{$issue}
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

$postID = $post->ID;

get_header();?>

	<header class="page-header bostadsratter">
	    <h1><a href="/hyresratter/"><?php the_title(); ?></a></h1>
	
		<?php query_posts('page_id='.$postID); the_post(); ?>
	
		<?php wp_nav_menu(array( 'theme_location' => 'submenu-bostadsratter', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
	</header>
	
	<article class="page bostadsratter">
	
		<?php the_content(); ?>
	
		<section class="fault-report-apt form">
		
			<?php the_post(); the_content(); ?>
			
			<form id="fault-report" action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
			
				<p>
					<label for="fault-name">Namn*</label>
					<input type="text" name="fault-name" id="fault-name" class="text" />
				</p>
			
				<p>
					<label for="fault-phone">Telefonnummer*</label>
					<input type="text" name="fault-phone" id="fault-phone" class="text" />
				</p>
			
				<p>
					<label for="fault-mail">E-postadress</label>
					<input type="text" name="fault-mail" id="fault-mail" class="text" />
				</p>				
				<p>
					<label for="fault-desc">Beskriv ditt problem*</label>
					<textarea name="fault-desc" id="fault-desc" cols="30" rows="5"></textarea>
				</p>
				
				<p>
					<input class="ajax-val" type="hidden" name="fault-ajax" id="fault-ajax" value="0" />
					<input type="submit" value="Skicka in" />
				</p>
			
			</form>
		
		</section>
	
	</article>

<?php get_footer(); ?>