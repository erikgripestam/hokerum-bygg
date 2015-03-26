<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../styles.css" rel="stylesheet" type="text/css">

</head>

<BODY>



<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

//$id=$HTTP_POST_VARS["id"];
//$id = $_POST["id"];
$id = $_GET["id"];

$query = "SELECT namn FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$namn = $line[namn];
}




echo "<table border='0' id='tbl' cellspacing='0' cellpadding='0'>";

echo "<tr><td width='50'></td><td></td></tr><th height='10'></th>";

echo "<tr><td></td><td class='infoTextHeaderBig'>Bilder $namn</td></tr>";


$query2 = "SELECT fil, typ, text FROM extraInfo where id = $id";
	$resultExtrInfo2 = mysql_query($query2)
	or die("Query failed");
	
	while ($line2 = mysql_fetch_array($resultExtrInfo2, MYSQL_ASSOC)) {
		if($line2[typ] == "3_Bild"){
			echo "<tr valign='top'><td></td><td class='infoText'><img border='0' src='../bilder/bostader/$line2[fil]'/><br><i>$line2[text]</i><br><br></td></tr>";
		}
	}





echo "</table>";

?>

</div>

</body>


</html>
