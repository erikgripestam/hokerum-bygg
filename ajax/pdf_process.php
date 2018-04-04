<?php
$id = trim($_POST['id']);
$blog_id = intval($_POST['blog_id']);
$page = intval($_POST['page']);

$path = dirname(dirname(__FILE__)) . '/wp-content/blogs.dir/' . $blog_id . '/pdf/' . $id;
$pdf_file = glob($path . '/*.pdf')[0];
$filename = 'page-' . str_pad($page, 3, '0', STR_PAD_LEFT) . '.png';

chdir($path);
exec('gs -dNOPAUSE -dBATCH -dUseArtBox -sDEVICE=png16m -dFirstPage='.$page.' -dLastPage='.$page.' -r300 -dTextAlphaBits=4 -dGraphicsAlphaBits=4 -sOutputFile="'.$filename.'" ' . $pdf_file);

chdir($path . '/thumbs');
exec('gs -dNOPAUSE -dBATCH -dUseArtBox -sDEVICE=png16m -dFirstPage='.$page.' -dLastPage='.$page.' -r50 -sOutputFile="'.$filename.'" ' . $pdf_file);