<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../styles.css" rel="stylesheet" type="text/css">

</head>

<BODY>
<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="500" align="center" id="tbl">

<tr><td colspan="2" class="pageHeader">Inplanerade visningar och träffar</td></tr>
<tr height="15"><td width="130"></td><td width="100%"></td></tr>



<tr height="30"><td colspan="2"></td></tr>

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT namn, ort, adress, lage, antalHus, antalLgh, stlkLgh, balkonger, inflyttning, statusFors, merInfo, status, bild, visning, id FROM bostader WHERE status = '1 Under försäljning' or status = '2 Planerat' order by status, namn";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {

	/*$status=$line[status];

	if($prevStatus != $status){
	 echo "<tr height='10'><td colspan='2'></td></tr>";
	 $stat = substr($status,2,strlen($status));
	 echo "<tr><td colspan=2 class='infoTextEmp'>$stat</td></tr>";
	 echo "<tr height='1'><td colspan='2' bgcolor='#666666'></td></tr>";
	}

	$prevStatus=$line[status];*/

	if($line[namn] != "TEST"){
		echo "<tr height='50'>";
		//echo "<td class='infoText'><img src='../bilder/bostader/$line[bild]' width='120'></td>";
		echo "<td colspan='2' valign='top' class='infoText'><b>$line[namn]</b> <br> <i>$line[visning]</i>";
		/*if($line[ort]){
			echo "<br>$line[ort]";
		}
		if($line[adress]){
			echo "<br>$line[adress]";
		}*/
		//echo "<br><a href=\"javascript:goToObj('$line[id]');\" class='link'>Mer information &gt;&gt;</a>";
		echo "</td>";
		echo "</tr>";
		echo "\n";
	}
}
?>

</table>
</body>

<script>
parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>
</html>
