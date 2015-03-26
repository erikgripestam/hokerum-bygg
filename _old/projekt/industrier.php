<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<TITLE> Hökerum Bygg AB </TITLE>
<link REL=STYLESHEET TYPE="text/css" HREF="../styles.css">
</HEAD>

<BODY>


<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="500" align="center" id="tbl">

<tr>
	<td colspan="2" class="pageHeader">Industrier</td>
</tr>

<tr height="15"><td width="125" class="tdHeader"></td><td></td></tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT namn, ort, antalLgh, uppdragsGivare, status, info, bild FROM projekt WHERE typ = 'industri' order by status desc";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
$prevStatus="";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$status=$line[status];
	$bild=$line[bild];
	if($prevStatus != $status ){
	 echo "<tr height='10'><td colspan='2'></td></tr>";
	 echo "<tr><td colspan=2 class='tdHeader'>";
		 if($status=="genomförd"){
			 echo "Genmförda";
		 }else{
			 echo "Pågående";
		 }
		 echo"</td></tr>";
	}
	$prevStatus=$line[status];

    echo "<tr height='150'>";

		echo "<td class='infoText'>";
		if ($bild){
		echo "<img src='../bilder/projekt/$line[bild]' width='120'>";
		}
		echo "</td>";

	echo "<td valign='top'>";
	echo "<table><tr>";
		echo "<td class='infoTextEmp'>$line[namn]</td>";
		echo "</tr>";
		if($line[ort]){
		echo "<tr>";
		echo "<td class='infoText'>Ort: $line[ort]</td>";
		echo "</tr>";
		}
		if($line[uppdragsGivare]){
		echo "<tr>";
		echo "<td class='infoText'>Updragsgivare: $line[uppdragsGivare]</td>";
		echo "</tr>";
		}
		if($line[info]){
		echo "<tr>";
		echo "<td class='infoText'>$line[info]</td>";
		echo "</tr>";
		}
		echo "</tr></table>";
		echo "</td>";
		echo "</tr>";
	echo "\n";
}
?>

</table>

</BODY>
<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>

</HTML>
