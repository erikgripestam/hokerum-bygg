<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<TITLE> Hökerum Bygg AB </TITLE>
<link REL=STYLESHEET TYPE="text/css" HREF="../styles.css">
</HEAD>

<BODY>


<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="500" align="center" id="tbl">

<tr>
	<td colspan="3" class="pageHeader">Referenser</td>
</tr>

<tr height="10"><td colspan="3"></td></tr>


<tr bgcolor="#FFFFFF" height="25">
  <td class="infoText" colspan="3">
       Tag gärna kontakt med nedanstående personer och fråga om vår idé betr byggnation.
		Alla dessa objekt är byggda på totalentrepenad. <B>Ledord....Hålla tider samt kalkyl!</B>
		Eget kvalitetssystem <B>"Kvalitet Hökerum Bygg"</B> är drivande i våra byggnationer.	
  </td>
</tr>


<tr><td height="15" colspan="3"></td></tr>


<tr>
<td width="200" class="tdHeader">Företag</td>
<td width="150" class="tdHeader">Namn</td>
<td width="70" class="tdHeader">Tel</td>
</tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT foretag, namn, tel, id FROM referenser";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
    echo "<tr>";
		echo "<td class='infoText'><IMG SRC='../bilder/separator.gif'>&nbsp;&nbsp;$line[foretag] </td>";
		echo "<td class='infoText'>$line[namn] </td>";
		echo "<td class='infoText'>$line[tel]</td>";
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
