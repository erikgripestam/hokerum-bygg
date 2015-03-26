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



echo "<BODY>";


echo "<table border='0' id='tbl' cellspacing='0' cellpadding='0'>";

echo "<th height='10'></th>";

echo "<tr><td width='10'></td>";
echo "<td colspan='3' class='infoTextHeaderBig'>";

if ($id == 22){
		echo "Detta lovar vi!";
	}else{
		echo "Hus byggda med kvalitet och beständighet i fokus";
	}



echo "</td></tr>";

echo "<tr height='40'><td colspan='3'>&nbsp;</td></tr>";


echo "<tr valign='top'><td width='10'></td>";
echo "<td width='390' class='infoText'>";
echo "Fastighetsaffärer ska förknippas med glädje, förväntningar och massor av lust. Samtidigt är det en stor affär och därför är det inte helt ovanligt med en smula nervositet och en och annan klump i magen. Det vill vi råda bot på. <br>";

if ($id == 22){
	echo "<br>Din bostad är något viktigt. Det är en plats där Du ska trivas och känna Dig trygg och bekväm. En plats där Du ska ha möjlighet att vara precis den Du vill vara. Därför har vi lagt mycket kraft på att den som köper en bostadsrätt av oss ska känna sig trygg och nöjd med sitt köp.";

	}else{
		echo "<BR>Vårt motto på Hökerum Bygg är Tryggt Byggt. Det är ett sätt för oss skapa trygghet. Både för dig som vill köpa en lägenhet men också för våra samarbetspartners och för oss själva.";
	}


echo "<br><br>";

echo "<b>Vi lovar:</b><br><br>";
echo "<UL style='padding: 2px 20px 0 0px; line-height: 1.80em;'>";
	echo "<LI>Alla lägenheter har en egen stor balkong (då detaljplan medger detta). </LI>";
	echo "<LI>Huset är mycket energieffektivt. </LI>";
	if ($id != 22){
	echo "<LI>Huset kan inte angripas av fukt och mögelbekymmer. </LI>";
	}
	echo "<LI>Från att du har skrivit på ditt upplåtelseavtal garanterar Hökerum Bygg att insatsen inte kommer att stiga. </LI>";
	echo "<LI>Du som köper bostadsrätt under byggtiden har goda möjligheter att sätta en personlig prägel på din bostad. </LI>";
	echo "<LI>Föreningen har en byggfelsförsäkring som gäller i tio år. </LI>";
	echo "<LI>Entreprenadgaranti i fem år. </LI>";
echo "</UL>";


echo "</head>";


echo "</td>";

echo "<td width='30'>";
echo "</td>";

echo "<td width='390' class='infoText'>";
echo "<br>";

if ($id == 22){
		echo "<img width='380' height='380' border='0' src='bilder/vi lovar.jpg'/>";
	}else{
		echo "<img width='380' height='380' border='0' src='bilder/Tryggt Byggt.jpg'/>";
	}



?>




</td>

</tr>

<tr><td colspan="3">&nbsp;</td></tr>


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
