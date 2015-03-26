<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../styles.css" rel="stylesheet" type="text/css">

<script>
function goToObj(id){

	var form = document.interntObjekt;
	form.id.value = id;
	form.submit();

}
</script>

</head>

<BODY>
<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="500" align="center" id="tbl">

<tr><td colspan="2" class="pageHeader">Hökerum Bygg - Internt</td></tr>
<tr height="15"><td width="130"></td><td width="100%"></td></tr>


<tr><td colspan="2" class="infoText">
Här hittar du intern information på Hökerum Bygg. Klicka dig vidare för att läsa mer.
<br><br>
</td></tr>
<tr height="30"><td colspan="2"></td></tr>

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT huvudRubrik, huvudText, bild, id FROM internt order by id desc";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {

	
		echo "<tr>";
		echo "<td class='infoText'><img src='../bilder/internt/$line[bild]' width='150'></td>";
		echo "<td valign='top' class='infoText'><b>$line[huvudRubrik]</b>";
		echo "<br><br><a href=\"javascript:goToObj('$line[id]');\" class='link'>$line[huvudText] &gt;&gt;</a>";
		echo "</td>";
		echo "</tr>";
		echo "\n";
		echo "\n";
		echo "<tr height='1'><td colspan='2' bgcolor='#E7E7E7'></tr>";
	
}
?>





</table>

<form action="interntObjekt.php" method='post' name="interntObjekt">
<input type="hidden" name="id" value="">
</form>


</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>

</html>
