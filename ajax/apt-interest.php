<?php
if (!isset($_POST['apt-firstname']))
	exit;

require dirname(dirname(__FILE__)) . '/wp-config.php';
require dirname(dirname(__FILE__)) . '/wp-includes/class-phpmailer.php';

global $wpdb;

$keys = array_keys($_POST);
foreach ($keys as &$value)
	$value = str_replace(array('apt-', '-'), array('', '_'), $value);

$data = array();

foreach ($_POST as $key => $value) {
	if (!is_array($value)) {
		$key = str_replace(array('apt-', '-'), array('', '_'), $key);
		$data[$key] = stripslashes($value);
	}
}

$data['wished_place'] = (sizeof($_POST['apt-wished-place']) > 0) ? implode(', ', $_POST['apt-wished-place']) : 'Ingen betydelse';
if (empty($data['wished_place']))
	$data['wished_place'] = isset($_POST['apt-wished-place']) ? trim($_POST['apt-wished-place']) : 'Ingen betydelse';

$result = $wpdb->insert('hb_interest_new', $data);

if ($result) {
	
	$toMail = get_option('hb-email-interest-apts');

	$data = (object)$data;
	
	$moveShortNotice = (isset($data->move_short_notice)) ? 'Ja' : 'Nej';
	$otherInfo = (isset($data->other_info)) ? 'Ja' : 'Nej';

	$mailer = new PHPMailer();
	
	$mailer->SetFrom('noreply@hokerumfastigheter.se', $data->firstname . ' ' . $data->lastname);
	$mailer->AddAddress($toMail);
	$mailer->CharSet = 'UTF-8';
	$mailer->Subject = "[Hökerum Fastigheter] Intresseanmälan lägenhet";
	$body = <<<MAIL
Hej,<br /><br />

En ny intresseanmälan har inkommit.<br /><br />

<h3>Personuppgifter</h3>
<strong>Namn:</strong> {$data->firstname} {$data->lastname}<br />
<strong>Telefon:</strong> {$data->phone}<br />
<strong>E-post:</strong> {$data->mail}<br /><br />

<h3>Adress</h3>
{$data->address}<br />
{$data->postalcode} {$data->city}<br /><br />

<h3>Bostadsönskemål</h3>
<strong>Antal rum:</strong> {$data->rooms}<br />
<strong>Antal kvm:</strong> {$data->size}<br />
<strong>Stad eller gata:</strong> {$data->wished_place}<br />
<strong>Lägenhet:</strong> {$data->apartment}<br /><br />

<h3>Arbete</h3>
<strong>Anställd sedan:</strong> {$data->hired_since}<br />
<strong>Årsinkomst:</strong> {$data->salary}<br />
<strong>Arbetsgivare:</strong> {$data->employer}<br />
<strong>Arbetsgivare tel:</strong> {$data->employer_phone}<br /><br />

<strong>Adress arbetsgivare</strong><br />
{$data->employer_address}<br />
{$data->postal_code} {$data->employer_city}<br /><br />

<h3>Övrigt</h3>
<strong>Nuvarande bostadsförhållande:</strong> {$data->current_living}<br />
<strong>Nuvarande hyresvärd:</strong> {$data->landlord}<br />
<strong>Telefon hyresvärd:</strong> {$data->landlord_phone}<br />
<strong>Antal vuxna:</strong> {$data->adults_count}<br />
<strong>Antal barn:</strong> {$data->kids_count}<br />
<strong>Barnens födelseår:</strong> {$data->kids_born}<br />
<strong>Kan flytta med kort varsel:</strong> {$moveShortNotice}<br />
<strong>Kan tänka sig att ta emot övrig info:</strong> {$otherInfo}<br /><br />

<strong>Anledning till intresseanmälan</strong><br />
{$data->reason_interest}<br /><br />

<strong>Meddelande</strong><br />
{$data->message}
MAIL;

	$mailer->MsgHTML($body);
	
	if (!empty($toMail))
		$mailer->Send();

}
	
$response = new stdClass();
if ($result)
	$response->status = 'success';
else {
	$response->status = 'fail';
}

header("Content-Type: application/json");
echo json_encode($response);