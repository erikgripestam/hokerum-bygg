<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<TITLE> Hökerum Bygg AB </TITLE>
<link REL=STYLESHEET TYPE="text/css" HREF="../styles.css">
</HEAD>

<BODY>

<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Frågor och svar</span>&nbsp;&nbsp;</div> 


<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="810" align="center" id="tbl">



<tr height="45"><td width="125" class="tdHeader"></td><td></td></tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT fraga, svar, id FROM faq";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {

    echo "<tr>";
	echo "<td><span class='infoTextEmp'>$line[fraga]</span><br><span class='infoText'>$line[svar]</span></td>";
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
