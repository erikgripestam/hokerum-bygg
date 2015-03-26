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
<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Kontakta oss</span>&nbsp;&nbsp;</div> 


<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="810" align="center" id="tbl">



<tr height="45">
<td width="90" class="tdHeader"></td>
<td width="300"></td>
<td width="90" class="tdHeader"></td>
<td width="300"></td>
</tr>

<tr>
<td colspan="4" class="infoText"><b>Hökerum Bygg AB</b>
<br>Adress: Båråsvägen 15 C<br>523 37 Ulricehamn<br>Tel: 0321-278 40<br>Fax: 0321-278 49</td>
</tr>



<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT namn, titel, tel, mobil, mailadress, avdelning, bild, id FROM personal order by avdelning, id";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
$prevAvdelning="";

$cnt="0";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$avdelning=$line[avdelning];
	if($avdelning == "förvaltning"){

	if($prevAvdelning != $avdelning){
	 echo "<tr height='10'><td colspan='4'></td></tr>";
	 echo "<tr><td colspan=4 class='tdHeader'>";
		 if($avdelning=="kontoret"){
			 echo "Kontoret, Ulricehamn";
		 }else if($avdelning=="förvaltning"){
			 echo "Förvaltning";
		 }else{
			 echo "Produktion";
		 }
		 echo"</td></tr>";
		 $cnt="0";
	}
	$prevAvdelning=$line[avdelning];

	if($cnt == "0"){
		echo "<tr>";
	}else{
	
	}

		echo "<td class='infoText'>";
		if($line[bild]){
			echo "<img src='../bilder/personal/$line[bild]' width='70'>";
		}
		echo "</td>";
	echo "<td valign='top'>";
	echo "<table><tr>";
		echo "<td class='infoTextEmp'>$line[namn]</td>";
		echo "</tr>";
		if($line[titel]){
		echo "<tr><td class='infoText'>$line[titel]</td></tr>";
		}
		if($line[tel]){
		echo "<tr><td class='infoText'>Tel: $line[tel]</td></tr>";
		}
		if($line[mobil]){
		echo "<tr><td class='infoText'>Mobil: $line[mobil]</td></tr>";
		}
		if($line[mailadress]){
		echo "<tr><td class='infoText'>Mailadress: <a href='mailto:$line[mailadress]' class='mailLink'>$line[mailadress]</a></td></tr>";
		}
		echo "</tr></table>";
		echo "</td>";

	if($cnt == "0"){
		$cnt = "1";
	}else{
		echo "</tr>";
		$cnt = "0";
	}
		
	echo "\n";
}
}
?>

</table>

</BODY>
<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight + 100);
</script>

</HTML>
