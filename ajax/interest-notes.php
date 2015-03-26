<?php
require '../wp-config.php';

global $wpdb;

if (!current_user_can('manage_options'))
	die('ERROR');

$id = intval($_POST['intid']);
$note = trim($_POST['note']);	

$sql = "INSERT INTO hb_interest_notes (int_id, note, created)
		VALUES({$id}, '{$note}', NOW())
		ON DUPLICATE KEY
		UPDATE note = '{$note}'";
$wpdb->query($sql);