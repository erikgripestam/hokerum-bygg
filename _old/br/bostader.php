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

</head>

<BODY>

<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Bostädsrätter</span>&nbsp;&nbsp;</div> 


<TABLE BORDER="0" CELLSPACING="0" cellpadding="0" width="810" align="center" id="tbl">

<tr height="45">
<td width="400"></td>
<td width="400"></td>
</tr>


<tr><td colspan="2" class="infoText">
<table width="100%" border="0">
	<tr>
		<td width="550" class="infoText">
		<b>Ditt livs affär?</b><br><br>
		Ditt hem är något viktigt för oss.  Det är en plats där Du ska trivas och känna Dig trygg och bekväm.<br>
		En plats där Du ska ha möjlighet att vara precis den Du vill vara. Därför har vi lagt mycket kraft på att den som köper en bostadsrätt av oss ska känna sig trygg och nöjd med sitt köp. 
		<br><br> 
		Hökerum Byggs filosofi är att använda all samlad kunskap och erfarenhet vid varje nytt bygge. Vi sätter en ära i att bygga riktigt bra hus. Bostäderna ska vara välisolerade, tysta, ljusa och trivsamma. Trots att lägenheterna liknar varandra ska Du som kund ha stora möjligheter att göra Din lägenhet personlig. En riktigt stor balkong tillhör vår standard – i alla lägen där det är möjligt. <br>
		Välkommen till oss och Hökerum Bostadsrätter! 

	
		  <td width="50"></td>
		  <td width="200" align="center"><img src="360_cirkel.gif" alt="Interaktiv rundvandring" width="100" height="100"><br>
		  <span class="infoText"><p><a class="link" href="rundvandring.htm">Klicka här </a>för att göra rundvanringar i två av våra typlägenheter.</span></td>
    </tr>
  </table>
</td>
</tr>

<tr height="30"><td colspan="2"></td></tr>

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT namn, ort, adress, lage, antalHus, antalLgh, stlkLgh, balkonger, inflyttning, statusFors, merInfo, status, bild, id, visasPa, domanNamn FROM bostader WHERE status = '1 Under försäljning' or status = '2 Planerat' order by status, namn";
$result = mysql_query($query)
or die("Query failed");
$cnt=0;

// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {

	$status=$line[status];

	if($prevStatus != $status){
	 echo "<tr height='10'><td colspan='2'></td></tr>";
	 $stat = substr($status,2,strlen($status));
	 echo "<tr><td colspan='2' class='infoTextHeader2'>$stat</td></tr>";
	 echo "<tr height='1'><td colspan='2' bgcolor='#A9B960'></td></tr>";
	 $cnt=0;
	}

	$prevStatus=$line[status];

	if($line[visasPa] != "visa_ej"){
		if($cnt == 0){
			echo "<tr>";
		}
		echo "<td class='infoText'>";
		echo "<table border=0 cellspacing=0 cellpadding=0>";
		echo "<tr height='10'><td colspan='3'></td></tr>";
		echo "<tr height='130'>";
		echo "<td valign='top' width='190'>";
		if($line[visasPa] == "egen_hemsida"){
		echo "<a href='http://$line[domanNamn]' target='_new' class='link'><img src='../bilder/bostader/$line[bild]' width='185' border=0></a>";
		}else{
		echo "<a href=\"javascript:goToObj('$line[id]');\" class='link'><img src='../bilder/bostader/$line[bild]' width='185' border=0></a>";
		}

		echo "</td><td width='10'></td>";
		echo "<td width='200' valign='top'><span class='infoTextEmp'>$line[namn]</span><br>";
		echo "<span class='infoText'>";
		if($line[ort]){
			echo "$line[ort]<br>";
		}
		if($line[adress]){
			echo "$line[adress]<br>";
		}
		echo "</span>";
		if($line[visasPa] == "egen_hemsida"){
		echo "<a href='http://$line[domanNamn]' target='_new' class='link'>Mer information &gt;&gt;</a>";
		}else{
		echo "<a href=\"javascript:goToObj('$line[id]');\" class='link'>Mer information &gt;&gt;</a>";
		}
		echo "</td></tr>";
		echo "</table>";
		echo "\n";
		if($cnt == 1){
			echo "</tr>";
			$cnt = 0;
		}else{
			$cnt = $cnt+1;
		}
	}
}
?>
</td></tr>




</table>

<form action="bostadsObjekt.php" method='post' name="bostadsObjekt">
<input type="hidden" name="id" value="">
</form>


</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>

</html>
