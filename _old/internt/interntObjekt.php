<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../styles.css" rel="stylesheet" type="text/css">


</head>

<BODY>

<TABLE BORDER="0" CELLSPACING="2" cellpadding="2" width="500" align="center" id="tbl">

<tr><td colspan='2'>
<a href="javascript:history.back()" class="link">&lt;&lt; Tillbaka</a>
</td></tr>
<?php


$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

$id=$HTTP_POST_VARS["id"];

$query = "SELECT huvudRubrik, huvudText, rubrik1, text1, rubrik2, text2, rubrik3, text3, bild FROM internt where id = $id";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML



while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$huvudbild = $line[bild];
	$huvudRubrik=$line["huvudRubrik"];
	$huvudText=$line["huvudText"];
	$rubrik1=$line["rubrik1"];
	$text1=$line["text1"];
	$rubrik2=$line["rubrik2"];
	$text2=$line["text2"];
	$rubrik3=$line["rubrik3"];
	$text3=$line["text3"];

 echo "<tr height='10'><td colspan='2'></td></tr>";
 echo "<tr><td colspan='2' class='tdHeader'>$line[namn]</td></tr>";
 echo "<tr height=15'><td width='120'></td><td></td></tr>";

echo "<tr>";	
echo "<td valign='top' class='pageHeader' colspan='2'>$line[huvudRubrik]</td>";
echo "</tr>";



		echo "<tr>";
		echo "<td valign='top' class='infoText'>";
		echo "<br>$line[huvudText]";
		echo "<br><br>";
		echo "<b>$line[rubrik1]</b>";
		echo "<br>$line[text1]";
		echo "<br><br>";
		echo "<b>$line[rubrik2]</b>";
		echo "<br>$line[text2]";
		echo "<br><br>";
		echo "<b>$line[rubrik3]</b>";
		echo "<br>$line[text3]";
		echo "</td>";
		echo "<td class='infoText'><img src='../bilder/internt/$line[bild]' width='150'></td>";
		echo "</tr>";

		echo "<tr><td colspan='2'>";

		$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
		or die("Could not connect");
		mysql_select_db("1312347")
		or die("Could not select database");
		$query = "SELECT id, subId, typ, fil, text, sida FROM extraInfoInternt where id = $id order by typ";
		$resultExtrInfo = mysql_query($query)
		or die("Query failed");
		// Printing results in HTML
		while ($line = mysql_fetch_array($resultExtrInfo, MYSQL_ASSOC)) {

			
			if($line[typ] == "1_Pdf"){
				echo "<a href='../bilder/internt/$line[fil]' class='link' target='new'>$line[text] &gt;&gt;</a><br><br>";
			}else if($line[typ] == "2_Film"){
				echo "<embed src='../bilder/internt/$line[fil]' width=120px controls=smallconsole hidden=false autostart=true></embed>";
			}

			
		
		}

	
	

   	echo "\n";



	$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
		or die("Could not connect");
		mysql_select_db("1312347")
		or die("Could not select database");
		$query = "SELECT id, subId, typ, fil, text, sida FROM extraInfoInternt where id = $id order by typ";
		$resultExtrInfo = mysql_query($query)
		or die("Query failed");
		// Printing results in HTML
		while ($line = mysql_fetch_array($resultExtrInfo, MYSQL_ASSOC)) {

			
			if($line[typ] == "3_Bild"){
				echo "<img src='../bilder/internt/$line[fil]' width='150'>";
			}
			
		}

		echo "</td></tr>";
}
?>




<tr><td colspan='2'>
<a href="javascript:history.back()" class="link">&lt;&lt; Tillbaka</a>
</td></tr>

</table>




</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>

</html>
