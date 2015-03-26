<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<TITLE> Hökerum Bygg AB </TITLE>
<link REL=STYLESHEET TYPE="text/css" HREF="../styles.css">
</HEAD>

<BODY>
<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Lediga objekt</span>&nbsp;&nbsp;</div> 


<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="810" align="center" id="tbl">

<!-- <tr>
	<td colspan="3" class="pageHeader">Lediga objekt</td>
</tr> -->

<tr height="45"><td colspan="3"></td></tr>


<tr bgcolor="#FFFFFF" height="25">
  <td class="infoText" colspan="5">
       Följande objekt är lediga. Ring 0321-278 40 om du är intresserad.<br><br>
	  <!--  För att se en större bild på fastighet, klicka på bilden. -->
  </td>
</tr>


<tr><td height="15" colspan="3"></td></tr>


<tr>
<td width="100" class="tdHeader">&nbsp;</td>
<td width="200" class="tdHeader">Adress/Typ</td>
<td width="50" class="tdHeader">Storlek</td>
<td width="80" class="tdHeader">Hyra</td>
<td width="100" class="tdHeader">Ledigt</td>
</tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT typ, ort, adress, datum, hyra, storlek, bild FROM ledigt order by typ";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$bild=$line[bild];
    echo "<tr height='100'>";
		echo "<td class='infoText'>";
		if ($bild){
			echo "<img src='../bilder/ledigt/$line[bild]' width='100'>";
		}
		echo "</td>";
		echo "<td class='infoText'><b>$line[ort]</b><br> $line[adress] <br>$line[typ] </td>";
		echo "<td class='infoText'>$line[storlek] kvm</td>";
		echo "<td class='infoText'>$line[hyra] kr/mån</td>";
		echo "<td class='infoText'>$line[datum]</td>";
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
