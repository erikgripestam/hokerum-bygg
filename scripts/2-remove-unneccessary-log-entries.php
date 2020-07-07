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
			$apt->post_id = $post;
			$apt->id = $id;

			$entries[$site][$apt->name][] = $apt;

		}

	}

}

$remove_entries = [];
foreach ($entries as $site => $site_apartments) {

	foreach ($site_apartments as $apartment_entries) {

		$previous_status = false;
		foreach ($apartment_entries as $entry) {

			if ($entry->from == $entry->to) {

				$remove_entries[] = $entry->id;

			}

			if ($previous_status == $entry->value) {
				$remove_entries[] = $entry->id;
			} else
				$previous_status = $entry->value;

		}

	}

}

foreach ($remove_entries as $id) {

	$sql = "DELETE FROM hb_log
			WHERE id = {$id}";
	$conn->query($sql);

}

$conn->close();
