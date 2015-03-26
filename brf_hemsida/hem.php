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


$id = $_GET["id"];
//echo $id;


$query = "SELECT fargHuvudFot, fargInfoText, fargInfoTextHeaderBig,fargNavText, fargNavTextSel, fargLink, fargMaklarLink, fargBoxHeader FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

$fargHuvudFot = "";
$fargInfoText = "";
$fargInfoTextHeaderBig = "";
$fargNavText = "";
$fargNavTextSel = "";
$fargLink = "";
$fargMaklarLink = "";
$fargBoxHeader = "";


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
echo ".firstPageCell{border-left: 1px solid #$fargBoxHeader; border-top: 1px solid #$fargBoxHeader; vertical-align: top;}";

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


<script>


function wopen(url){
     window.open(url,'700x600','toolbar=yes,status=yes,scrollbars=yes,location=yes,menubar=yes,directories=yes,width=800,height=600');
}



</script>





<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

//$id=$HTTP_POST_VARS["id"];
//$id = $_POST["id"];
$id = $_GET["id"];

$query = "SELECT beskrivning, bild, namn, ort, adress, antalHus, antalLgh, stlkLgh, balkonger, inflyttning, visning, maklar_namn, maklar_tel, maklar_mailadress, maklar_webadress, status FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$bild = $line[bild];
	$visning = $line[visning];
	$beskrivning = $line[beskrivning];
	$namn = $line[namn];
	$ort = $line[ort];
	$adress = $line[adress];
	$antalHus = $line[antalHus];
	$antalLgh = $line[antalLgh];
	$stlkLgh = $line[stlkLgh];
	$balkonger = $line[balkonger];
	$inflyttning = $line[inflyttning];
	$maklar_namn = $line[maklar_namn];
	$maklar_tel = $line[maklar_tel];
	$maklar_mailadress = $line[maklar_mailadress];
	$maklar_webadress = $line[maklar_webadress];
	$status = substr($line[status],2,strlen($line[status]));
}

$query2 = "SELECT fil, typ, text FROM extraInfo where id = $id";
	$resultExtrInfo2 = mysql_query($query2)
	or die("Query failed");
	$logo="";
	$sida1_Bild="";
	$broschyr_Bild="";
	$allabilder_Bild="";
	$pdf="";
	$pdf_text="";

	while ($line2 = mysql_fetch_array($resultExtrInfo2, MYSQL_ASSOC)) {
		if($line2[typ] == "4_Logo"){
			$logo = $line2[fil];
		}else if($line2[typ] == "sida1_Bild"){
			$sida1_Bild = $line2[fil];
		}else if($line2[typ] == "broschyr_Bild"){
			$broschyr_Bild = $line2[fil];
		}else if($line2[typ] == "allabilder_Bild"){
			$allabilder_Bild = $line2[fil];
		}else if($line2[typ] == "1_Pdf"){
			$pdf = $line2[fil];
			$pdf_text= $line2[text];
		}
		
	}



echo "<table border='0' id='tbl' cellspacing='0' cellpadding='0'>";

echo "<tr valign='top'><td><img width='360' height='360' border='0' src='../bilder/bostader/$sida1_Bild'/>";

if ($id == 31){
echo "<br><br><A class=link href='http://www.bt.se/nyheter/boras/har-kan-boras-fa-annu-ett-hoghus---med-20-vaningar(2545350).gm#'  target='popup'>&nbsp;Läs artikel i BT &gt;&gt;</a>";
}

echo "</td>";


echo "<td width='30'></td>";

echo "<td width='420'><table border='0' cellspacing='0' cellpadding='0'>";
echo "<tr><td>";


if($logo){
	echo "<img style='border: 0;' src='../bilder/bostader/$logo'/>";
}else{
	echo "<br><span class='infoTextHeaderBig'>$namn<br><br></span>";
}



echo "</td></tr>";

echo "<tr>";
echo "<td class='infoText'>$beskrivning";
echo "</td></tr>";

echo "<tr><td class='infoTextEmp'><br>$visning</td></tr>";

echo "</table></td></tr>";

echo "<tr><td colspan='3'>&nbsp;</td></tr>";

echo "<tr valign='top'><td colspan='3'>";

echo "<table border='0' cellspacing='0' cellpadding='0' height='210'>";
//<!-- fakta -->
echo "<tr valign='top'><td width='360'>";
echo "<table class='firstPageCell' width='350' height='215'><tr>";
echo "<tr><td width='20' class='infoTextBoxHeader' align='right'> </td><td colspan='2' class='infoText'><b> - Fakta $namn - </b><br><br></td></tr>";
//echo "<tr><td width='20'></td><td class='infoText' width='100'>Namn:</td><td class='infoText'>$namn</td></tr>";
echo "<tr><td width='20'></td><td class='infoText' width='100'>Ort:</td><td class='infoText'>$ort</td></tr>";
echo "<tr><td width='20'></td><td class='infoText' width='100'>Adress:</td><td class='infoText'>$adress</td></tr>";
echo "<tr><td width='20'></td><td class='infoText' width='100'>Antal hus:</td><td class='infoText'>$antalHus</td></tr>";
echo "<tr><td width='20'></td><td class='infoText' width='100'>Antal lgh:</td><td class='infoText'>$antalLgh</td></tr>";
echo "<tr><td width='20'></td><td class='infoText' width='100'>Storlek lgh:</td><td class='infoText'>$stlkLgh</td></tr>";
echo "<tr><td width='20'></td><td class='infoText' width='100'>Balkonger:</td><td class='infoText'>$balkonger</td></tr>";
echo "<tr><td width='20'></td><td class='infoText' width='100'>Status:</td><td class='infoText'>$status</td></tr>";
echo "<tr><td width='20'></td><td class='infoText' width='100'>Inflyttning:</td><td class='infoText'>$inflyttning</td></tr>";



echo "</table></td>";

//<!-- broschyr -->
echo "<td width='225' valign='top'>";
echo "<table class='firstPageCell' width='215' height='215' border='0'><tr>";
echo "<tr><td width='20' class='infoTextBoxHeader' align='right'> </td><td colspan='2' class='infoText'><b> - Broschyrer - </b><br><br></td></tr>";
if($broschyr_Bild){
echo "<tr><td width='20'></td><td class='infoText' align='left'><img style='border: 0;' src='../bilder/bostader/$broschyr_Bild' width='150'/></td></tr>";
}
echo "<tr valign='top'><td width='20'></td><td class='infoText'><br>";
$query3 = "SELECT fil, typ, text FROM extraInfo where id = $id AND typ = '1_Pdf'";
	$resultExtrInfo3 = mysql_query($query3)
	or die("Query failed");

   if (mysql_num_rows($resultExtrInfo3)==0){
	   echo "<span class='infoText'>Broschyr kommer senare</span>";
   }

	while ($line3 = mysql_fetch_array($resultExtrInfo3, MYSQL_ASSOC)) {
			echo "<a href='../bilder/bostader/$line3[fil]' target='_new1'  class='link'>$line3[text] &gt;&gt;</a><br>";
	}

	
echo "</td></tr>";

echo "<tr valign='top'><td colspan='2' height='100%'></td></tr>";

echo "</table>";
echo "</td>";

//<!-- bilder -->
echo "<td width='225'>";
echo "<table  class='firstPageCell' width='215' height='215'><tr>";
echo "<tr><td width='20' class='infoTextBoxHeader' align='right'> </td><td colspan='2' class='infoText'><b> - Bilder - </b><br><br></td></tr>";
if($allabilder_Bild){
echo "<tr><td width='20'></td><td class='infoText' align='left'><img style='border: 0;' src='../bilder/bostader/$allabilder_Bild'' width='150'/></td></tr>";
}
echo "<tr><td width='20'></td><td class='infoText'><br><a href='allabilder.php?id=$id' class='link' target='popup' onClick=\"wopen('allabilder.php?id=$id'); return false;\">Alla bilder &gt;&gt;</a></td></tr>";
//echo "<tr><td width='20'></td><td class='infoText'><br><a href='allabilder.php' target='_new'  class='link'>Alla bilder &gt;&gt;</a></td></tr>";
echo "</table>";
echo "</td>";
echo "</table>";

echo "</td></tr>";

echo "</table>";

echo "<div id='footer'>";
echo "<table border='0' cellspacing='0' cellpadding='0'>";
echo "<tr><td width='700' align='left'>";


if($maklar_namn){
echo "<span class='infoTextMaklare'> Telefon $maklar_tel &nbsp;&nbsp;  | &nbsp;&nbsp;  <a href='mailto:$maklar_mailadress' class='maklar_link'>$maklar_mailadress</a>   &nbsp;&nbsp; |  &nbsp;&nbsp; <a href='http://$maklar_webadress' target='_new1'  class='maklar_link'>$maklar_webadress</a></span>";
}
?>

</td>
<td width='100' align='right'>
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
