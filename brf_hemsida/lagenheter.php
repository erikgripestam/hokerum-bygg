<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="styles.css" rel="stylesheet" type="text/css">

<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

//$id=$HTTP_POST_VARS["id"];
//$id = $_POST["id"];
$id = $_GET["id"];

$query = "SELECT fargHuvudFot, fargInfoText, fargInfoTextHeaderBig,fargNavText, fargNavTextSel, fargLink, fargMaklarLink, fargBoxHeader FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

$fargHuvudFot = "";
$fargInfoText = "";
$fargInfoTextHeaderBig = "";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$fargHuvudFot = $line[fargHuvudFot];
	$fargInfoText = $line[fargInfoText];
	$fargInfoTextHeaderBig = $line[fargInfoTextHeaderBig];
	$fargNavText = $line[fargNavText];
	$fargNavTextSel = $line[fargNavTextSel];
	$fargLink = $line[fargLink];
	$fargMaklarLink = $line[fargMaklarLink];
	$fargBoxHeader = $line[fargBoxHeader];

}


echo "<style type='text/css'>";
echo "#topDiv {background-color: #$fargHuvudFot;}";
echo "#navDiv_1_inner{background-color: #$fargHuvudFot;}";
echo "#footer{background-color: #$fargHuvudFot;}";
echo ".infoText{color: #$fargInfoText;}";
echo ".infoTextHeaderBig{color: #$fargInfoTextHeaderBig;}";
echo ".infoTextHeader{color: #$fargInfoTextHeaderBig;}";
echo ".firstPageCell{border-left: 1px solid #$fargInfoTextHeaderBig; vertical-align: top;}";

echo ".navText_1{color: #$fargNavText;}";
echo ".navText_1_Sel{color: #$fargNavTextSel;}";
echo "a.maklar_link{color: #$fargMaklarLink;}";
echo "a.link{color: #$fargLink;}";
echo ".infoTextBoxHeader{color: #$fargBoxHeader;}";
echo ".infoTextMaklare{color: #$fargMaklarLink;}";
echo "</style>";

?>

</head>




<BODY>


<table cellpadding="2" cellspacing="0" border="0" id="tbl">

<th height="10"></th>

<tr><td></td><td class="infoTextHeaderBig">Insatser och månadsavgifter</td></tr>

<th height="10"></th>

<tr>
<td width="10"></td>

<td>
<table cellpadding="2" cellspacing="0" border="0">

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

if($id == 31){
$query = "SELECT projektId, lghNr, vaning, rum, storlek, insats, manadsavgift, balkong, status, planlosning, ovrigt, id FROM lagenheter WHERE projektId = $id order by projektId, vaning, lghNr";
}else{
$query = "SELECT projektId, lghNr, vaning, rum, storlek, insats, manadsavgift, balkong, status, planlosning, ovrigt, id FROM lagenheter WHERE projektId = $id order by projektId, lghNr";
}
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
$prevProjektId="";
$prevLghNr="";
$toggle="1";
$projId=$id;



if (mysql_num_rows($result)==0){
   echo "<span class='infoText'>Insatser och månadsavgifter är ännu inte satta. <br> Denna sida kommer att uppdateras med detta så fort material finns framme.</span>";
}else{

	if ($id == 37){
	   echo "<span class='infoText'>Prissättningen är ännu inte fastställd i detalj, men här kommer en fingervisning om vart priserna kommer att hamna. Tänk på att det är lägst priser längst ner i huset och högre i toppen. Väderstreck kan också spela in i hur priserna ser ut för en bestämd lägenhet.
		<br><br><br> </span>";
	}

	
	
	echo "<tr>";
	echo "<td class='infoTextEmp' width='50'>Nr</td>";
	echo "<td class='infoTextEmp' width='60'>Våning</td>";
	echo "<td class='infoTextEmp' width='60'>Rum</td>";
	echo "<td class='infoTextEmp' width='80'>Storlek (m²)</td>";
	echo "<td class='infoTextEmp' width='70' align='right'>Insats</td>";
	echo "<td class='infoTextEmp' width='20'></td>";
	echo "<td class='infoTextEmp' width='90'>Mån avgift *</td>";
	echo "<td class='infoTextEmp' width='80'>Balkong (m²)</td>";
	echo "<td class='infoTextEmp' width='80'>Status</td>";
	echo "<td class='infoTextEmp' width='70'>Planlösning</td>";
	echo "<td class='infoTextEmp' width='70'></td>";
	echo "</tr>";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
	$projektId=$line[projektId];
	$lghNr=$line[lghNr];
	$status=$line[status];
	
	if ($projId == 22 && $line[lghNr] == 111){
		echo "<tr><td class='infoTextHeader'>Hus 1</td></tr>";
	}
	if ($projId == 22 && $line[lghNr] == 221){
		echo "<tr><td class='infoTextHeader'>&nbsp;</td></tr>";
		echo "<tr><td class='infoTextHeader'>Hus 2</td></tr>";
	}
	if ($projId == 30 && $line[lghNr] == 211){
		echo "<tr><td class='infoTextHeader' colspan='2'>Sjöporten 2</td></tr>";
	}
	if ($projId == 30 && $line[lghNr] == 311){
		echo "<tr><td class='infoTextHeader' colspan='2'><br>Sjöporten 3</td></tr>";
	}

	if ($projId == 35 && $line[lghNr] == 101){
		echo "<tr><td class='infoTextHeader' colspan='2'>Åsundaterrassen 1</td></tr>";
	}
	if ($projId == 35 && $line[lghNr] == 203){
		echo "<tr><td class='infoTextHeader' colspan='2'><br>Åsundaterrassen 2</td></tr>";
	}


	if($toggle == "1"){
	echo "<tr bgcolor='#E9E9E9'>";
	$toggle="0";
	}else{
	echo "<tr>";
	$toggle="1";
	}
	echo "<td class='infoText'>$line[lghNr]</td>";
	echo "<td class='infoText'>$line[vaning]</td>";
	echo "<td class='infoText'>$line[rum]</td>";
	echo "<td class='infoText'>$line[storlek]</td>";
	echo "<td class='infoText' align='right'>$line[insats]</td>";
	echo "<td class='infoText' align='right'></td>";
	echo "<td class='infoText'>$line[manadsavgift]</td>";
	echo "<td class='infoText'>$line[balkong]</td>";
	echo "<td class='infoText' valign='top'>";

	
		if($status == "Ledig"){
			if($toggle == "1"){
			echo "<IMG style='border: 0;' SRC='bilder/icon_green.jpg'>";
			}else{
			echo "<IMG style='border: 0;' SRC='bilder/icon_green_gbg.jpg'>";
			}
		}else if($status == "Reserverad"){
			if($toggle == "1"){
			echo "<IMG style='border: 0;' SRC='bilder/icon_orange.jpg'>";
			}else{
			echo "<IMG style='border: 0;' SRC='bilder/icon_orange_gbg.jpg'>";
			}
		}else if($status == "Såld"){
			if($toggle == "1"){
			echo "<IMG style='border: 0;' SRC='bilder/icon_red.jpg'>";
			}else{
			echo "<IMG style='border: 0;' SRC='bilder/icon_red_gbg.jpg'>";
			}
		}else if($status == "Bokad"){
			if($toggle == "1"){
			echo "<IMG style='border: 0;' SRC='bilder/icon_red.jpg'>";
			}else{
			echo "<IMG style='border: 0;' SRC='bilder/icon_red_gbg.jpg'>";
			}
		}

	echo "&nbsp;$status</td>";
	
	echo "<td class='infoText' align='center'><a href='../bilder/lagenheter/$line[planlosning]' target='_new1' class='link'>&nbsp;&gt;&gt;</a></td>";
	echo "<td class='infoText'>$line[ovrigt]</td>";
	echo "</tr>";
}

	echo "\n";

}


echo "</table>";
echo "</td></tr>";
echo "<th height='20'></th>";

echo "<tr><td colspan='2' class='infoTextSmall' align='right'>";
echo "HÖKERUM BYGG AB reserverar sig mot eventuella ändringar.<br><br>* I månadsavgiften ingår fastighetsskötsel, ränta, vatten, värme och sophämtning.<br>Avgift för hushållsel, tv, telefoni och bredband tillkommer.";


if ($projId == 29){
	echo "<br>** Endast halva den stora balkongen är inglasad från start.";
	echo "<br>*** Endast den stora balkongen är inglasad från start.";
	}


if ($projId == 35){
    echo "<br>** Sluttningsplan.";
	 echo "<br>*** Uteplats.";
	}


?>







</td>
</tr>
<th height="10"></th>
</table>


<div id="footer">
<table border="0" cellspacing="0" cellpadding="0">
<tr><td width="700" align="left">

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

//$id=$HTTP_POST_VARS["id"];
//$id = $_POST["id"];
$id = $_GET["id"];

$query = "SELECT maklar_namn, maklar_tel, maklar_mailadress, maklar_webadress FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	if($line[maklar_namn]){
		echo "<span class='infoTextMaklare'> Telefon $line[maklar_tel] &nbsp;&nbsp;  | &nbsp;&nbsp;  <a href='mailto:$line[maklar_mailadress]' class='maklar_link'>$line[maklar_mailadress]</a>   &nbsp;&nbsp; |  &nbsp;&nbsp; <a href='$line[maklar_webadress]' target='_new1'  class='maklar_link'>$line[maklar_webadress]</a></span>";
	}
}
?>

<!-- <span class="infoText"> Telefon 033-12 34 56 &nbsp;&nbsp;  | &nbsp;&nbsp;  boras@svenskfast.se   &nbsp;&nbsp; |  &nbsp;&nbsp;  www.svenskfast.se</span> -->
</td>
<td width="100" align="right">
<a href='http://www.hokerumbygg.se' target='_new1' title="Till Hökerum Byggs hemsida"><IMG style='border: 0;' SRC='bilder/hokerum-logo.png'></a>&nbsp;
</td>
</tr>
</table>
</div>

</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight+20);
	parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight+100);

</script>
</html>
