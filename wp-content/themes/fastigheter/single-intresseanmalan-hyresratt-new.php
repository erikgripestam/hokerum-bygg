<?php 
/*
 * Template name: Intresseanmälan hyresrätt (ny)
 */

// Find unique streets where we have premises
$premisesStreets = array();
$premises = new WP_Query('post_type=fastighet&posts_per_page=-1');
while ($premises->have_posts()) {
	$premises->the_post();
	$premisesStreets[get_field('city')][] = get_field('street');
}
foreach ($premisesStreets as $city => $streets) {
	sort($premisesStreets[$city]);
	$premisesStreets[$city] = array_unique($premisesStreets[$city]);
}
ksort($premisesStreets);

// Find apartments
$apartmentList = array();
$apartments = new WP_Query('post_type=hyresratt&orderby=title&order=asc&posts_per_page=-1');
while ($apartments->have_posts()) {
	$apartments->the_post();
	$apartmentList[$post->ID] = get_the_title();
}

$aid = isset($_GET['aid']) ? intval($_GET['aid']) : false;
if (in_array($aid, array_keys($apartmentList))) {
	$specificApartment = true;
	$apt = new WP_Query('post_type=hyresratt&p='.$aid);
	$apt = array(
		'rooms' => get_field('rooms'),
		'size' => get_field('size')
	);
	
	$premise = get_field('premise');
	$apt['street'] = get_field('street', $premise[0]->ID);
}

wp_reset_query();

get_header();?>

	<header class="page-header hyresratter">
	    <h1>
	    	<?php if ($post->ID == 12 || isset($_GET['tl'])): ?>
	    	<a href="/intresseanmalan/">Intresseanmälan</a>
	    	<?php else: ?>
	    	<a href="/hyresratter/">Hyresrätter</a>
	    	<?php endif; ?>
	    </h1>
	
		<?php if (!isset($_GET['tl'])): ?>
			<?php wp_nav_menu(array( 'theme_location' => 'submenu-hyresratter', 'container' => 'nav', 'container_class' => 'submenu' )); ?>
		<?php endif; ?>
		
		<?php if ($post->ID == 12 || isset($_GET['tl'])): ?>
		<nav class="submenu additional">
			<ul class="menu">
				<li class="menu-item current-menu-item"><a href="/hyresratter/intresseanmalan/?tl=1">Hyresrätter</a></li>
				<li class="menu-item"><a href="/lokaler/intresseanmalan/?tl=1">Lokaler</a></li>
			</ul>
		</nav>
		<?php endif; ?>
	</header>
	
	<article class="page hyresratter">
		
		<?php the_post(); the_content(); ?>
	
		<section class="apartment-interest">
		
			<form id="apartment-interest-form">
			
				<fieldset>
				
					<legend>Bostadsönskemål</legend>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-rooms">Antal rum</label>
							<select name="apt-rooms" id="apt-rooms"<?php if ($specificApartment): ?> disabled="disabled"<?php endif; ?>>
								<?php if ($specificApartment): ?><option value="<?php echo $apt['rooms']; ?>"><?php echo $apt['rooms']; ?></option><?php endif; ?>
								<option value="Ingen betydelse">Ingen betydelse</option>
								<option value="1">1</option>
								<option value="2">2</option>
								<option value="3">3</option>
								<option value="4">4</option>
								<option value="5+">5 eller fler</option>
							</select>
							<?php if ($specificApartment): ?><input type="hidden" name="apt-rooms" value="<?php echo $apt['rooms']; ?>" /><?php endif; ?>
						</div>
						<div class="cell">
							<label for="apt-size">Antal kvadratmeter</label>
							<select name="apt-size" id="apt-size"<?php if ($specificApartment): ?> disabled="disabled"<?php endif; ?>>
								<?php if ($specificApartment): ?><option value="<?php echo $apt['size']; ?> kvm"><?php echo $apt['size']; ?> kvm</option><?php endif; ?>
								<option value="Ingen betydelse">Ingen betydelse</option>
                                <option value="0-30 kvm">0-30 kvm</option>
                                <option value="30-50 kvm">30-50 kvm</option>
                                <option value="50-70 kvm">50-70 kvm</option>
                                <option value="70+ kvm">70- kvm</option>
							</select>
							<?php if ($specificApartment): ?><input type="hidden" name="apt-size" value="<?php echo $apt['size']; ?>" /><?php endif; ?>
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-wished-place">Stad eller gata</label>
							<select name="apt-wished-place[]" id="apt-wished-place"<?php if ($specificApartment): ?> disabled="disabled" class="specific-apartment"<?php endif; ?><?php if (!$specificApartment): ?> multiple="multiple"<?php endif; ?>>
								<?php if ($specificApartment): ?><option value="<?php echo $apt['street']; ?> kvm"><?php echo $apt['street']; ?></option><?php endif; ?>
								<optgroup label="Städer">
									<option value="Ingen betydelse">Ingen betydelse</option>
									<?php foreach (array_keys($premisesStreets) as $city): ?>
									<option value="<?php echo $city; ?>"><?php echo $city; ?></option>
									<?php endforeach; ?>
								</optgroup>
								<?php foreach ($premisesStreets as $city => $streets): ?>
								<optgroup label="Gator i <?php echo $city; ?>">
									<?php foreach ($streets as $street): ?>
									<option value="(<?php echo $city; ?>) <?php echo $street; ?>"><?php echo $street; ?></option>
									<?php endforeach; ?>
								</optgroup>
								<?php endforeach; ?>
							</select>
							<?php if ($specificApartment): ?><input type="hidden" name="apt-wished-place" value="<?php echo $apt['street']; ?>" /><?php endif; ?>
						</div>
					
						<div class="cell">
							<label for="apt-apartment">Lägenhet</label>
							<select name="apt-apartment" id="apt-apartment"<?php if ($specificApartment): ?> disabled="disabled"<?php endif; ?>>
								<option value="Ingen betydelse">Ingen betydelse</option>
								<?php foreach ($apartmentList as $id => $apartment): ?>
								<option value="<?php echo $apartment; ?>"<?php if ($id == $aid): ?> selected="selected"<?php endif; ?>><?php echo $apartment; ?></option>
								<?php endforeach; ?>
							</select>
							<?php if ($specificApartment): ?><input type="hidden" name="apt-apartment" value="<?php echo $apartmentList[$aid]; ?>" /><?php endif; ?>
						</div>
					
					</div>
					
				</fieldset>
			
				<fieldset>
				
					<legend>Bostadssökande</legend>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-firstname">Förnamn*</label>
							<input type="text" name="apt-firstname" id="apt-firstname" class="required" data-valid="notEmpty" />
						</div>
						<div class="cell">
							<label for="apt-lastname">Efternamn*</label>
							<input type="text" name="apt-lastname" id="apt-lastname" class="required" data-valid="notEmpty" />
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-birthdate">Födelsedag* (yyyy-mm-dd)</label>
							<input type="text" name="apt-birthdate" id="apt-birthdate" class="required" data-valid="birthdate" />
						</div>
						<div class="cell">
							<label for="apt-address">Adress*</label>
							<input type="text" name="apt-address" id="apt-address" class="required" data-valid="notEmpty" />
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-postalcode">Postnummer*</label>
							<input type="text" name="apt-postalcode" id="apt-postalcode" class="required" data-valid="numbers" />
						</div>
						<div class="cell">
							<label for="apt-city">Postort*</label>
							<input type="text" name="apt-city" id="apt-city" class="required" data-valid="notEmpty" />
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-phone">Telefon*</label>
							<input type="text" name="apt-phone" id="apt-phone" class="required" data-valid="numbers" />
						</div>
						<div class="cell">
							<label for="apt-mail">E-post</label>
							<input type="text" name="apt-mail" id="apt-mail" data-valid="mail" />
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-marital-status">Civilstånd</label>
							<input type="text" name="apt-marital-status" id="apt-marital-status" />
						</div>
						<div class="cell">
							<label for="apt-occupation">Yrke</label>
							<input type="text" name="apt-occupation" id="apt-occupation" />
						</div>
					
					</div>
					
				</fieldset>
			
				<fieldset>
				
					<legend>Arbete</legend>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-hired-since">Anställd sedan år</label>
							<input type="text" name="apt-hired-since" id="apt-hired-since" />
						</div>
						<div class="cell">
							<label for="apt-salary">Årsinkomst</label>
							<input type="text" name="apt-salary" id="apt-salary" />
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-employer">Arbetsgivare</label>
							<input type="text" name="apt-employer" id="apt-employer" />
						</div>
						<div class="cell">
							<label for="apt-employer-address">Adress (arbetsgivare)</label>
							<input type="text" name="apt-employer-address" id="apt-employer-address" />
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-employer-postalcode">Postnummer (arbetsgivare)</label>
							<input type="text" name="apt-employer-postalcode" id="apt-employer-postalcode" />
						</div>
						<div class="cell">
							<label for="apt-employer-city">Arbetsgivare (postort)</label>
							<input type="text" name="apt-employer-city" id="apt-employer-city" />
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-employer-phone">Telefon (arbetsgivare)</label>
							<input type="text" name="apt-employer-phone" id="apt-employer-phone" />
						</div>
						<div class="cell">
						</div>
					
					</div>
					
				</fieldset>
			
				<fieldset>
				
					<legend>Övrigt</legend>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-current-living">Nuvarande bostadsförhållande</label>
							<input type="text" name="apt-current-living" id="apt-current-living" />
						</div>
						<div class="cell">
							<label for="apt-landlord">Nuvarandes hyresvärd</label>
							<input type="text" name="apt-landlord" id="apt-landlord" />
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-landlord-phone">Telefon (nuvarande hyresvärd)</label>
							<input type="text" name="apt-landlord-phone" id="apt-landlord-phone" />
						</div>
						<div class="cell">
							<label for="apt-adults-count">Antal vuxna</label>
							<select name="apt-adults-count" id="apt-adults-count">
								<?php for ($i=1; $i<10; $i++): ?>
								<option value="<?php echo $i; ?>"><?php echo $i; ?> st</option>
								<?php endfor; ?>
							</select>
						</div>
					
					</div>
					
					<div class="half clearfix">
					
						<div class="cell">
							<label for="apt-kids-count">Antal barn</label>
							<select name="apt-kids-count" id="apt-kids-count">
								<?php for ($i=0; $i<10; $i++): ?>
								<option value="<?php echo $i; ?>"><?php echo $i; ?> st</option>
								<?php endfor; ?>
							</select>
						</div>
						<div class="cell">
							<label for="apt-kids-born">Barnens födelseår</label>
							<input type="text" name="apt-kids-born" id="apt-kids-born" />
						</div>
					
					</div>
					
					<div class="full">
						<div class="cell">
							<input type="checkbox" name="apt-move-short-notice" id="apt-move-short-notice" value="1" />
							<label for="apt-move-short-notice" style="display: inline;">Kan flytta med kort varsel</label>
						</div>
					</div>
					
					<div class="full">
						<div class="cell">
						
							<label for="apt-reason-interest">Anledning till intresseanmälan</label>
							<textarea name="apt-reason-interest" id="apt-reason-interest" cols="30" rows="10"></textarea>
						
						</div>
					</div>
					
					<div class="full">
						<div class="cell">
						
							<label for="apt-message">Meddelande</label>
							<textarea name="apt-message" id="apt-message" cols="30" rows="10"></textarea>
						
						</div>
					</div>
					
					<div class="full">
						<div class="cell">
							<input type="checkbox" name="apt-other-info" id="apt-other-info" value="1" />
							<label for="apt-other-info" style="display: inline;">Jag kan tänka mig att få annan information från Hökerum Fastigheter</label>
						</div>
					</div>
					
				</fieldset>
				
				<p>
					<input type="submit" value="Skicka in" class="button-primary" />
				</p>
			
			</form>
		
		</section>
	
	</article>

<?php get_footer(); ?>