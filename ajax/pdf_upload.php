<?php

function friendly_name($name) {

	$clean = iconv('UTF-8', 'ASCII//TRANSLIT', $name);
	$clean = preg_replace("/[^a-zA-Z0-9\/_| -]/", '', $clean);
	$clean = strtolower(trim($clean, '-'));
	$clean = preg_replace("/[\/_| -]+/", '-', $clean);

	return $clean;

}

$blog_id = intval($_GET['blogid']);
$id = uniqid();
$path = dirname(dirname(__FILE__)) . '/wp-content/blogs.dir/' . $blog_id . '/pdf/' . $id;
$name = pathinfo($_FILES['pdf']['name'][0], PATHINFO_FILENAME);
$file_name = friendly_name($name) . '.pdf';
$file_dest = $path . '/' . $file_name;

mkdir($path, 0755, true);
mkdir($path . '/thumbs/');

move_uploaded_file($_FILES['pdf']['tmp_name'][0], $file_dest);

$pdf = new Imagick();
$pdf->pingImage($file_dest);
$page_count = $pdf->getNumberImages();

echo json_encode(array(
	'id' => $id,
	'pages' => $page_count
));

exit;