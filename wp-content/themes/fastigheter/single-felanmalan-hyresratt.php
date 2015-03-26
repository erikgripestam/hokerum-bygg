<?php 
/*
 * Template name: Felanmälan hyresrätt (avdelning)
 */

if (isset($_POST['fault-ajax']) && $_POST['fault-ajax'] == '1') {

	global $wpdb;
	
	require dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-includes/class-phpmailer.php';

	$name = trim($_POST['fault-name']);
	$phone = trim($_POST['fault-phone']);
	$mail = trim($_POST['fault-mail']);
	$apartment = trim($_POST['fault-apartment']);
	$address = trim($_POST['fault-address']);
	$issue = trim($_POST['fault-desc']);
	$masterkey = (isset($_POST['fault-masterkey'])) ? 1 : 0;
	
	$mail = (empty($mail)) ? null : $mail;
	
	$result = $wpdb->insert('hb_fault_reports', array(
		'name' => $name,
		'phone' => $phone,
		'mail' => $mail,
		'address' => $address,
		'apartment' => $apartment,
		'issue' => $issue,
		'masterkey' => $masterkey,
		'type' => 'APT'
	));
	
	$toMail = get_option('hb-email-faults-apts');
	if (empty($toMail))
		$toMail = 'maria.gustavsson@hokerumbygg.se';
	
	$issue = nl2br($issue);
	$address = nl2br($address);
	$masterkey = ($masterkey) ? 'Ja' : 'Nej';
	
	$mailer = new PHPMailer();
		
	$mailer->SetFrom('noreply@hokerumbygg.se', $name);
	$mailer->AddAddress($toMail);
	$mailer->CharSet = 'UTF-8';
	$mailer->Subject = "[". get_bloginfo('name') ."] Felanmälan hyresrätt";
	$body = <<<MAIL
<h1>Felanmälan</h1>
<p>Följande person har lämnat in en felanmälan på sin lägenhet.</p>
<p>
	<strong>Namn:</strong> {$name}<br />
	<strong>Telefon:</strong> {$phone}<br />
	<strong>E-post:</strong> {$mail}<br />
	<strong>Lägenhet:</strong> {$apartment}<br />
	<strong>Huvudnyckel:</strong> {$masterkey}<br />
</p>
<h2>Adress</h2>
<p>
	{$address}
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

	<header class="page-header hyresratter">

		<h1>
			<?php if ($post->ID == 14 || isset($_GET['tl'])): ?>
			<a href="/felanmalan/">Felanmälan</a>
		    <?php else: ?>
		    <a href="/hyresratter/">Hyresrätter</a>
		    <?php endif; ?>
	    </h1>
	
		<?php query_posts('page_id='.$postID); the_post(); ?>
		
		<?php if (!isset($_GET['tl'])): ?>
			<?php wp_nav_menu(array( 'theme_location' => 'submenu-hyresratter', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
		<?php endif; ?>
		
		<?php if ($post->ID == 14 || isset($_GET['tl'])): ?>
		<nav class="submenu additional">
			<ul class="menu">
				<li class="menu-item current-menu-item"><a href="/hyresratter/felanmalan/?tl=1">Hyresrätter</a></li>
				<li class="menu-item"><a href="/lokaler/felanmalan/?tl=1">Lokaler</a></li>
			</ul>
		</nav>
		<?php endif; ?>
	</header>
	
	<article class="page hyresratter">
	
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
					<label for="fault-apartment">Lägenhetsnummer</label>
					<input type="text" name="fault-apartment" id="fault-apartment" class="text" />
				</p>	
							
				<p>
					<label for="fault-address">Adress*</label>
					<textarea name="fault-address" id="fault-address" cols="30" rows="5"></textarea>
				</p>	
							
				<p>
					<label for="fault-desc">Beskriv ditt problem*</label>
					<textarea name="fault-desc" id="fault-desc" cols="30" rows="5"></textarea>
				</p>
				
				<p>
					<input type="checkbox" name="fault-masterkey" id="fault-masterkey" value="1" /> <label style="display: inline;" for="fault-masterkey">Ja, ni får gå in med huvudnyckel</label>
				</p>
				
				<p>
					<input class="ajax-val" type="hidden" name="fault-ajax" id="fault-ajax" value="0" />
					<input type="submit" value="Skicka in" />
				</p>
			
			</form>
		
		</section>
	
	</article>

<?php get_footer(); ?>