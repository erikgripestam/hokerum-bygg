
<HTML>

<HEAD>

<TITLE>projekt</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">

</HEAD>

<BODY>

<?php
// Connecting, selecting database
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
    or die("Could not connect");
mysql_select_db("1312347")
    or die("Could not select database");




$id=$_POST["id"];
$subId="";

$query = "SELECT MAX(subId)+1 as newSubId FROM extraInfoInternt where id = $id";
	$result = mysql_query($query)
	or die("Query failed");
	while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
		$subId=$line[newSubId];
	}

$typ=$_POST["typ"];
$fil="";
$text=$_POST["text"];
$sida=$_POST["sida"];

$path = "../bilder/" . $sida . "/";
$fileType="";

if (is_uploaded_file($_FILES['userfile']['tmp_name'])) {
	if ($_FILES['userfile']['type']=="image/gif") {$fileType=".gif";}
	else if ($_FILES['userfile']['type']=="image/pjpeg") {$fileType=".jpg";}
	else if ($_FILES['userfile']['type']=="image/jpeg") {$fileType=".jpg";}
	else if($_FILES['userfile']['type']=="application/pdf") {$fileType=".pdf";}
	else {$fileType=".wmv";}
	$fileName = $path . $id . "_" . $subId . $fileType;
	$res = move_uploaded_file($_FILES["userfile"]["tmp_name"], $path . $id . "_" . $subId . $fileType);
	if (!$res) { echo "upload of file failed!<br>\n"; exit; }
	else{$fil = $id . "_" . $subId . $fileType;}
} 


if ($id) {
	$query = "Insert into extraInfoInternt (id, subId, typ, fil, text, sida) values('$id', '$subId', '$typ', '$fil', '$text', '$sida')";
	echo "$query";
	$result = mysql_query($query)
	or die("Query failed");
	echo "<script>";
	echo "parent.parent.document.location.reload();";
	echo "</script>";

}

?>

</BODY>
</HTML>