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

$entries = [];
if ($result->num_rows) {

	while ($row = $result->fetch_array(MYSQLI_NUM)) {

		$id = intval($row[0]);
		$site = intval($row[1]);
		$post = intval($row[2]);
		$comment = trim($row[6]);

		$match = preg_match('/^Lgh (.+) \(([\p{L}]+) => ([\p{L}]+)\)$/u', $comment, $matches);
		if ($match) {

			$apt = new stdClass();
			$apt->name = $matches[1];
			$apt->value = $row[5];
			$apt->from = $matches[2];
			$apt->to = $matches[3];
			$apt->site = $site;
			$apt->post_id = $post;
			$apt->id = $id;

			$entries[$site][$apt->name][] = $apt;

		}

	}

}

$remove_entries = [];
foreach ($entries as $site => $site_apartments) {

	foreach ($site_apartments as $apartment_entries) {

		$counter=1;
		foreach ($apartment_entries as $entry) {

			if ($counter == 1)
				$previous_status = $entry->from;

			if ($previous_status != $entry->from) {
				$comment = "Lgh {$entry->name} ({$previous_status} => {$entry->value})";
				$sql = "UPDATE hb_log
						SET log_comment = '{$comment}'
						WHERE id = {$entry->id}";
				$conn->query($sql);
			}

			$counter++;

			$previous_status = $entry->value;

		}

	}

}

$conn->close();
