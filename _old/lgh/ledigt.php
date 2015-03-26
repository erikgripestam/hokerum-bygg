<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<TITLE> Hökerum Bygg AB </TITLE>
<link REL=STYLESHEET TYPE="text/css" HREF="../styles.css">

<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-18139138-1']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>

</HEAD>

<BODY>
<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Uthyrning</span>&nbsp;&nbsp;</div> 

<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="810" align="center" id="tbl">

<!-- <tr>
	<td colspan="3" class="pageHeader">Lediga objekt</td>
</tr> -->

<tr height="45"><td colspan="6"></td></tr>
<tr><td class='infoText' colspan="5">Vi hyr ut bostäder och lokaler i Ulricehamns och Borås kommun.<br>Följande objekt är lediga just nu. Ring 0321-278 40 om du är intresserad.</td><td></td></tr>
<tr><td height="15" colspan="3"></td></tr>

<tr>
<td width="100" class="tdHeader">&nbsp;</td>
<td width="150" class="tdHeader">Adress/Typ</td>
<td width="60" class="tdHeader">Storlek</td>
<td width="90" class="tdHeader">Hyra</td>
<td width="90" class="tdHeader">Ledigt</td>
<td width="270" class="tdHeader"></td>
</tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT typ, ort, adress, datum, hyra, storlek, bild FROM ledigt order by typ";
$result = mysql_query($query)
or die("Query failed");


//Get Info HBI
$query2 = "SELECT rubrik, text FROM information_hbi";
$result2 = mysql_query($query2)
or die("Query failed");

// Printing Info HBI in HTML
echo "<div  style='position: absolute;	float: left; width: 220px; top: 70px; margin-left: 590px; border-left: 1px solid #c4cbac; padding-left: 10px; '>";
while ($line2 = mysql_fetch_array($result2, MYSQL_ASSOC)) {
	if ($line2[rubrik]){
	echo "<span class='infoTextEmp'>$line2[rubrik]</span><br><span class='infoText'>$line2[text]</span><br><br>";
	}
}
echo "<IMG SRC='../bilder/ledigt.jpg' width='210'>";
echo "</div>";

// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$bild=$line[bild];
    echo "<tr height='80'>";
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
	parent.setContentHeight(document.getElementById("tbl").offsetHeight+200);
</script>

</HTML>
