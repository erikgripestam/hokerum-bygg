<html>
<head>
	<meta charset="utf-8">
</head>
<body>


<?php
$sql = "INSERT INTO `wp_3_posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
VALUES
	(1, '2012-04-18 11:47:08', '2012-04-18 11:47:08', '', 'Lägenhet 1', '', 'publish', 'closed', 'closed', '', 'lagenhet-1', '', '', '2012-04-18 12:56:54', '2012-04-18 12:56:54', '', 0, 0, 'lagenhet', '', 0)";

$dbconn = mysql_pconnect('localhost', 'root', 'WQsa12xzwqSA12xz');
mysql_select_db('hokerum_old', $dbconn);
mysql_query('SET NAMES utf8', $dbconn);

$sql = "SELECT *
		FROM lagenheter
		WHERE projektId = 22
		ORDER BY lghNr";
$result = mysql_query($sql, $dbconn);

while ($row = mysql_fetch_array($result)) {

	mysql_select_db('hokerumbygg', $dbconn);

	$sql = "INSERT INTO `wp_3_posts` (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`)
VALUES
	(1, '2012-04-18 11:47:08', '2012-04-18 11:47:08', '', '{$row['lghNr']}', '', 'publish', 'closed', 'closed', '', '{$row['lghNr']}', '', '', '2012-04-18 12:56:54', '2012-04-18 12:56:54', '', 0, 0, 'lagenhet', '', 0)";
	mysql_query($sql, $dbconn);
	
	$id = mysql_insert_id($dbconn);
	
	$sql = "UPDATE wp_3_posts
			SET guid = 'http://www.hokerumbygg.se/askims-torg/?post_type=lagenhet&p={$id}'
			WHERE ID = {$id}";
	mysql_query($sql, $dbconn);
	
	$sql = "INSERT INTO wp_3_postmeta (post_id, meta_key, meta_value)
						VALUES ({$id}, 'apartment-status', '{$row['status']}')";
	mysql_query($sql, $dbconn);
	
	$sql = "INSERT INTO wp_3_postmeta (post_id, meta_key, meta_value)
						VALUES ({$id}, 'apartment-floor', '{$row['vaning']}')";
	mysql_query($sql, $dbconn);
	
	$sql = "INSERT INTO wp_3_postmeta (post_id, meta_key, meta_value)
						VALUES ({$id}, 'apartment-rooms', '{$row['rum']}')";
	mysql_query($sql, $dbconn);
	
	$sql = "INSERT INTO wp_3_postmeta (post_id, meta_key, meta_value)
						VALUES ({$id}, 'apartment-size', '{$row['storlek']}')";
	mysql_query($sql, $dbconn);
	
	$sql = "INSERT INTO wp_3_postmeta (post_id, meta_key, meta_value)
						VALUES ({$id}, 'apartment-deposit', '{$row['insats']}')";
	mysql_query($sql, $dbconn);
	
	$sql = "INSERT INTO wp_3_postmeta (post_id, meta_key, meta_value)
						VALUES ({$id}, 'apartment-fee', '{$row['manadsavgift']}')";
	mysql_query($sql, $dbconn);
	
	$sql = "INSERT INTO wp_3_postmeta (post_id, meta_key, meta_value)
						VALUES ({$id}, 'apartment-balcony', '{$row['balkong']}')";
	mysql_query($sql, $dbconn);
	
	$sql = "INSERT INTO wp_3_postmeta (post_id, meta_key, meta_value)
						VALUES ({$id}, 'apartment-planning', '{$row['planlosning']}')";
	mysql_query($sql, $dbconn);
	
	$sql = "INSERT INTO wp_3_postmeta (post_id, meta_key, meta_value)
						VALUES ({$id}, 'apartment-other', '{$row['ovrigt']}')";
	mysql_query($sql, $dbconn);

}

?>

	
</body>
</html>