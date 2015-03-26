<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../styles.css" rel="stylesheet" type="text/css">

<script>
function goToObj(id){

	var form = document.bostadsObjekt;
	form.id.value = id;
	form.submit();

}
</script>

</head>

<BODY>
<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="500" align="center" id="tbl">

<tr><td colspan="2" class="pageHeader">Bostäder slutsålt</td></tr>
<tr height="15"><td width="130"></td><td width="100%"></td></tr>


<tr><td colspan="2" class="infoText">

I dessa hus är samtliga bostäder sålda. Här kan ni dock finna information om huset och status om bl.a. inflyttning etc. 
<br><br>Vi gratulerar våra köpare till deras nya bostad!

</td></tr>
<tr height="30"><td colspan="2"></td></tr>

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT namn, ort, adress, lage, antalHus, antalLgh, stlkLgh, balkonger, inflyttning, statusFors, merInfo, bild, visning, id FROM bostader WHERE status='3 Slutsålt' order by namn";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {

	if($line[namn] != "TEST"){
		echo "<tr>";
		echo "<td class='infoText'><img src='../bilder/bostader/$line[bild]' width='120'></td>";
		echo "<td valign='top' class='infoText'><b>$line[namn]</b>";
		if($line[ort]){
			echo "<br>$line[ort]";
		}
		if($line[adress]){
			echo "<br>$line[adress]";
		}
		echo "<br><a href=\"javascript:goToObj('$line[id]');\" class='link'>Mer information &gt;&gt;</a>";
		echo "</td>";
		echo "</tr>";
		echo "\n";
	}
}
?>





</table>

<form action="bostadsObjekt.php" method='post' name="bostadsObjekt">
<input type="hidden" name="id" value="">
</form>


</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>

</html>
