<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../styles.css" rel="stylesheet" type="text/css">


</head>

<BODY>

<script>
function goToObj(id){
	var form = document.bostadsObjekt;
	form.id.value = id;
	form.submit();

}
</script>

<TABLE BORDER="0" CELLSPACING="2" cellpadding="2" width="810" align="center" id="tbl">

<tr height="55">
<td width="380"></td>
<td width="40"></td>
<td width="380"></td>
</tr>


<tr><td colspan='3'>
<a href="javascript:history.back()" class="link">&lt;&lt; Tillbaka</a>
</td></tr>
<?php


$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

//$id=$HTTP_POST_VARS["id"];
$id = $_POST["id"];

$query = "SELECT rubrik, info, bild FROM nyheter where id = $id";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML


while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	echo "<div id='contentHeader'>&nbsp;&nbsp;<span id='headerText'>$line[rubrik]</span>&nbsp;&nbsp;</div>";
	$huvudbild = $line[bild];
	echo "<tr height='10'><td colspan='3'></td></tr>";
	//echo "<tr><td colspan='2' class='tdHeader'>$line[rubrik]</td></tr>";

	echo "<tr>";
	echo "<td class='infoText'><br>$line[info]<br><br></td><td></td><td valign='top'>";
	if($line[bild]){
		echo "<img src='../bilder/nyheter/$huvudbild' width='380'>";
	}
	echo "</td></tr>";
	echo "\n";
}
?>





</table>


<form action="../br/bostadsObjekt.php" method='post' name="bostadsObjekt">
<input type="hidden" name="id" value="">
</form>


</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>

</html>
