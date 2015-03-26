<?php
require '../wp-config.php';

global $wpdb;

if (!current_user_can('manage_options'))
	die('ERROR');
	
$id = intval($_POST['intid']);
$status = trim($_POST['status']);

$sql = "UPDATE hb_interest_new
		SET `status` = '{$status}'
		WHERE id = {$id}";
$wpdb->query($sql);