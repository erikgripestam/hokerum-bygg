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

<script>
function wopen(url, name, w, h){
	 w += 32;
	 h += 96;
	 var win = window.open(url, name, 'width=' + w + ', height=' + h + ', ' + 'location=no, menubar=no, ' + 'status=no, toolbar=no, scrollbars=no, resizable=no');
	 win.resizeTo(w, h);
	 win.focus();
}
</script> 


<BODY>

<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Byggentreprenader</span>&nbsp;&nbsp;</div> 

<TABLE BORDER="0" CELLSPACING="2" cellpadding="4" width="810" align="center" id="tbl">



<tr height="45">
<td width="125" class="tdHeader"></td>
<td></td>
<td width="125" class="tdHeader"></td>
<td></td>
</tr>

<tr><td class='infoText' colspan="3">Vår affärsidé är att bygga hus med samma grundkoncept och bra kvalitet i hela Sverige. <br>Företaget har sedan 2002 byggt ca 3000 lägenheter och har för närvarande  en årsproduktion på ca 500 lägenheter.<br>Här visas ett urval av både pågående och genomförda projekt från olika delar av Sverige.<br><br></td>
<!-- <td colspan="2" align="right"><img src="../bilder/byggbild.jpg"></td> -->
</tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT namn, ort, antalLgh, uppdragsGivare, status, info, bild FROM projekt WHERE visa = 'ja' order by status desc";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
//$prevStatus="";
$cnt="0";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
//	$status=$line[status];
	$bild=$line[bild];
	
/*	if($prevStatus != $status ){
	 echo "<tr height='10'><td colspan='4'></td></tr>";
	 echo "<tr><td colspan='4' class='tdHeader'>";
		 if($status=="genomförd"){
			 echo "Genomförda";
		 }else{
			 echo "Pågående";
		 }
		 echo"</td></tr>";
	}*/
//	$prevStatus=$line[status];

	if($cnt == "0"){
		echo "<tr>";
	}else{
	
	}

  //  echo "<tr height='150'>";
		echo "<td class='infoText'>";		
			if ($bild){	
				echo "<a href='../bilder/projekt/$line[bild]' class='link' target='popup' onClick=\"wopen('../bilder/projekt/$line[bild]', 'popup', 400, 300); return false;\">";
				echo "<img src='../bilder/projekt/$line[bild]' width='185' border='0' alt='Klicka för större bild'>";	
				echo "</a>";
			}		
		echo "</td>";
	echo "<td valign='top'>";
	echo "<table><tr>";
		echo "<td class='infoTextEmp'>$line[namn]</td>";
		echo "</tr>";
		if($line[antalLgh]){
		echo "<tr>";
		echo "<td class='infoText'>Antal lägenheter: $line[antalLgh]</td>";
		echo "</tr>";
		}
		if($line[ort]){
		echo "<tr>";
		echo "<td class='infoText'>Ort: $line[ort]</td>";
		echo "</tr>";
		}
		if($line[uppdragsGivare]){
		echo "<tr>";
		echo "<td class='infoText'>Uppdragsgivare: $line[uppdragsGivare]</td>";
		echo "</tr>";
		}
		if($line[info]){
		echo "<tr>";
		echo "<td class='infoText'>$line[info]</td>";
		echo "</tr>";
		}
		echo "</tr></table>";
		echo "</td>";
	//	echo "</tr>";
	if($cnt == "0"){
		$cnt = "1";
	}else{
		echo "</tr>";
		$cnt = "0";
	}
	echo "\n";
}
?>

</table>

</BODY>
<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight+150);
</script>

</HTML>
