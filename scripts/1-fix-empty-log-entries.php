<?php
require 'db.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_DATA);

if ($conn === false)
	die('fail');

$conn->set_charset('utf8mb4');

$sql = "SELECT *
		FROM hb_log
		ORDER BY timestamp";
$result = $conn->query($sql);

if ($result->num_rows) {

	while ($row = $result->fetch_array(MYSQLI_NUM)) {

		$comment = trim($row[6]);

		if (strpos($comment, '( =>')) {

			$id = intval($row[0]);
			$comment = str_replace('( =>', '(Ledig =>', $comment);

			$sql = "UPDATE hb_log
					SET log_comment = '{$comment}'
					WHERE id = {$id}";
			$conn->query($sql);

		}

	}

}

$conn->close();
