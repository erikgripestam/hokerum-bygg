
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
$subId=$_POST["subId"];
$sida=$_POST["sida"];
$fileName = $_POST["fileName"];



if ($id) {
	$query = "DELETE FROM extraInfoInternt WHERE id = $id and subId = $subId and sida = '$sida'";
	echo "$query";
	$result = mysql_query($query)
	or die("Query failed");
	echo "<script>";
	echo "parent.parent.document.location.reload();";
	echo "</script>";

}

unlink($fileName);

?>

</BODY>
</HTML>