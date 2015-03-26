<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databasen
include 'db_con.php';
//definera varugrupper
$varugrupp = array(1 => "Dörrar och lister", 2 => "Golv och väggar", 3 => "Kakel och klinker", 4 => "Badrum", 5 => "Kök", 6 => "Vitvaror", 7 => "Belysning", 8 => "Uteplats och balkong", 9 => "Förvaring", 10 => "El", 11 => "Övrigt",);
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval</title>
<link media="screen" href="layout.css" rel="stylesheet" type="text/css">
<link media="print" rel="stylesheet" href="layout-print.css" type="text/css">
<script>
function PrintThis()
{
window.print(); return false;
}
</script>

</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Rapporter</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>

	<div id="content">

<?php
if ((isset($_GET['projekt'])) and (!isset($_GET['hus'])) and (!isset($_GET['alla']))) {
	//Visa lista på hus per valt projekt.
	echo"<table border=\"0\" width=\"100%\">
		<b>$_GET[projekt]:</b> Visar alla hus i projektet.<br>
		<table><tr><td><form><input type=\"button\" value=\"Lista alla projekt\" onclick=\"window.location='rapport2.php';\"></form></td>
		<td><form><input type=\"button\" value=\"Lista alla lägenheter för detta projekt\" onclick=\"window.location='rapport2.php?projekt=$_GET[projekt]&alla=1';\"></form></td></tr></table><table>
		<tr><td width=\"400\"><b>Hus:</b></td><td width=\"75\"><b>Antal Lght:</b></td><td width=\"100\"><b>Alla godkända:</b></td><td width=\"200\"><b>Rapport per Leverantör:</b></td><td width=\"200\"><b>Rapport per varugrupp:</b></td></tr></table>";
	$sql_hus = "select lght_hus, projekt from inred_kunder where projekt = '$_GET[projekt]' group by lght_hus order by lght_hus";
	$result_hus = mysql_query($sql_hus);
		while ($rad_hus = mysql_fetch_row($result_hus)) {

	$sql = "select inred_projekt.projekt, count(distinct inred_kunder.id), inred_projekt.projekt_nr from inred_projekt right outer join inred_kunder on inred_kunder.projekt = inred_projekt.projekt where inred_kunder.lght_hus = '$rad_hus[0]' and inred_kunder.projekt = '$rad_hus[1]' group by inred_projekt.projekt";
	$result = mysql_query($sql);
		while ($rad = mysql_fetch_row($result)) {
			echo "<div class=\"kund_highlight\"><table border=\"0\" width=\"100%\">
				<tr><td width=\"400\"><a href=\"rapport2.php?projekt=$_GET[projekt]&hus=$rad_hus[0]\"><b>Hus $rad_hus[0]</b></a></td><td width=\"75\">$rad[1] st</td><td width=\"100\">";
			$sql_godkand = "select count(distinct inred_kunder.id), inred_temp.godkand_hb from inred_kunder right outer join inred_temp on inred_kunder.id = inred_temp.kundid where inred_kunder.projekt = '$_GET[projekt]' and inred_kunder.lght_hus = '$rad_hus[0]'";
			$result_godkand = mysql_query($sql_godkand);
				while ($rad_godkand = mysql_fetch_row($result_godkand)) {
					if ($rad_godkand[1] < $rad_godkand[0]) {
						echo "Nej";
					} else {
						echo "Ja";
					}
				}
				
			
			//visa listvy
			echo "</td><td width=\"200\"><form action=\"rapport2.php?projekt_lev=$rad[0]&projekt_hus=$rad_hus[0]&val=list\" method=\"post\"><select name=\"lev\" id=\"lev\" onchange=\"this.form.submit();\" width=\"150\" style=\"width: 150px\"><option selected>Visa listat</option>";
			$sql_lev = "select * from inred_lev";
			$result_lev = mysql_query($sql_lev);
			while ($rad_lev = mysql_fetch_row($result_lev)) {
				echo "<option>$rad_lev[2]</option>";
			}

			echo "</select></form>";
			//Visa sumreringsvy
			echo "<form action=\"rapport2.php?projekt_lev=$rad[0]&projekt_hus=$rad_hus[0]&val=sum\" method=\"post\"><select name=\"lev\" id=\"lev\" onchange=\"this.form.submit();\" width=\"150\" style=\"width: 150px\"><option selected>Visa Sumrering</option>";
			$sql_lev = "select * from inred_lev";
			$result_lev = mysql_query($sql_lev);
			while ($rad_lev = mysql_fetch_row($result_lev)) {
				echo "<option>$rad_lev[2]</option>";
			}

			echo "</select></form>";
			//visa listvy
			echo "</td><td width=\"200\"><form action=\"rapport2.php?projekt_varugrupp=$rad[0]&projekt_hus=$rad_hus[0]&val=list\" method=\"post\"><select name=\"varugrupp\" id=\"varugrupp\" onchange=\"this.form.submit();\" width=\"150\" style=\"width: 150px\"><option selected>Visa Listat</option>";
			foreach ($varugrupp as $varugrupper) {
		       echo "<option>$varugrupper</option>";
			} 
			echo "</select></form>";
			//Visa Sumrerningsvy
			echo "<form action=\"rapport2.php?projekt_varugrupp=$rad[0]&projekt_hus=$rad_hus[0]&val=sum\" method=\"post\"><select name=\"varugrupp\" id=\"varugrupp\" onchange=\"this.form.submit();\" width=\"150\" style=\"width: 150px\"><option selected>Visa Sumrering</option>";
			foreach ($varugrupp as $varugrupper) {
		       echo "<option>$varugrupper</option>";
			} 
		       echo "</select></form>";
			echo "</td></tr></table></div>";
		}
		}

} elseif ((isset($_GET['projekt'])) and (isset($_GET['alla']))) {
	//visa alla kunder per valt projekt
	echo "<b>$_GET[projekt]:</b> Visar alla kunder i projektet.<br><br><form><input type=\"button\" value=\"Tillbaka till listan på hus för $_GET[projekt]\" onclick=\"window.location='rapport2.php?projekt=$_GET[projekt]';\"></form><br><table border=\"0\" width=\"100%\">
		<tr><td width=\"350\"><b>Projekt:</b></td><td width=\"50\"><b>LghtNr:</b></td><td width=\"400\"><b>Kund(er):</b></td><td><b>Godkänt inredningsval:</b></td></tr></table>";
	$sql = "select *, inred_temp.godkand_hb from inred_kunder right outer join inred_temp on inred_kunder.id = inred_temp.kundid right outer join inred_projekt on inred_kunder.projekt = inred_projekt.projekt where inred_kunder.projekt = '$_GET[projekt]' group by inred_kunder.id order by lght_nr";
	$result = mysql_query($sql);
		while ($rad = mysql_fetch_row($result)) {
			echo "<div class=\"kund_highlight\"><table border=\"0\" width=\"100%\"><tr><td width=\"350\">$rad[31] $_GET[projekt]</td><td width=\"50\"><a href=\"rapport2.php?kund=$rad[0]\"><b>$rad[15]</b></a></td><td width=\"400\"><a href=\"rapport2.php?kund=$rad[0]\"><b>$rad[2] $rad[3]<br>$rad[10] $rad[11]</b></a></td><td>";
			if ($rad[26] > 0) {
				echo "JA";
			} else {
				echo "NEJ";
			}
		
			echo "</td></tr></table></div>";
		}


} elseif ((isset($_GET['projekt'])) && (isset($_GET['hus']))) {

	echo "<b>$_GET[projekt]:</b> Visar alla kunder i Hus: $_GET[hus]<br><br><form><input type=\"button\" value=\"Tillbaka till listan på hus för $_GET[projekt]\" onclick=\"window.location='rapport2.php?projekt=$_GET[projekt]';\"></form><br><table border=\"0\" width=\"100%\">
		<r><td width=\"250\"><b>Projekt:</b></td><td width=\"50\"><b>LghtNr:</b></td><td width=\"380\"><b>Kund(er):</b></td><td width=\"160\"><b>Godkänt inredningsval:</b></td><td width=\"150\"><b>Rapport Varugrupp:</b></td></tr></table>";

		$sql = "select * from inred_kunder right outer join inred_projekt on inred_kunder.projekt = inred_projekt.projekt where inred_kunder.projekt = '$_GET[projekt]' and inred_kunder.lght_hus = '$_GET[hus]' group by inred_kunder.id order by lght_nr";	

		$result = mysql_query($sql);
		//KOLLAR EJ OM KUNDEN HAR GODKÄNT SITT VAL. MÅSTE KOLLAS MOT inred_temp.godkand_hb
		while ($rad = mysql_fetch_row($result)) {
			echo "<div class=\"kund_highlight\"><table border=\"0\" width=\"100%\"><tr><td width=\"250\">$rad[31] $_GET[projekt]</td><td width=\"50\"><a href=\"rapport2.php?kund=$rad[0]\"><b>$rad[15]</b></a></td><td width=\"380\"><a href=\"rapport2.php?kund=$rad[0]\"><b>$rad[2] $rad[3]<br>$rad[10] $rad[11]</b></a></td><td width=\"160\">";
			if ($rad[26] > 0) {
				echo "JA";
			} else {
				echo "NEJ";
			}
		
			echo "</td>";
			//Visa listat varugrupp för enstaka kund
			echo "<td width=\"150\"><form action=\"rapport2.php?projekt_varugrupp=$_GET[projekt]&kund=$rad[0]\" method=\"post\"><select name=\"varugrupp\" id=\"varugrupp\" onchange=\"this.form.submit();\" width=\"150\" style=\"width: 150px\"><option selected>Välj Varugrupp</option>";
			foreach ($varugrupp as $varugrupper) {
		       echo "<option>$varugrupper</option>";
			} 
			echo "</select></form></td>";
			echo"</tr></table></div>";
		}
	
	
} elseif (isset($_GET['kund']) && !isset($_GET['projekt_varugrupp'])) {
	//definera om pris skall visas på utskrift eller ej
	If (isset($_GET['print']) == 'pris') {
		$pris_print = 'print';
	} else {
		$pris_print = 'dontprint';
	}
	//VISA INFORMATION OM VALD KUND
	
			echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><br><h2>Kunduppgifter:</h2>";
			$sqlkund = "select * from inred_kunder right outer join inred_projekt on inred_kunder.projekt = inred_projekt.projekt where inred_kunder.id = '$_GET[kund]' limit 1";
			$resultkund = mysql_query($sqlkund);
			echo "<table width=\"100%\">
				<tr><td><b>Namn:</b></td><td><b>Telefon:</b></td><td><b>Epost:</b></td><td><b>Projekt:</b></td><td><b>LghtNr:</b></td><td><b>storlek:</b></td></tr>";
			while ($radkund = mysql_fetch_row($resultkund)) {
				echo "<tr><td>$radkund[2] $radkund[3]</td><td>$radkund[4]</td><td>$radkund[5]</td><td><a href=\"rapport2.php?projekt=$radkund[14]\">$radkund[14]</a></td><td>$radkund[15]</td><td>$radkund[16]RoK</td></tr>
					<tr><td>$radkund[10] $radkund[11]</td><td>$radkund[12]</td><td>$radkund[13]</td><td><a href=\"rapport2.php?projekt=$radkund[14]\">$radkund[21]</a></td></tr>";
			}
			echo "</table>";
//Visa kundens val och kostnader för dessa
echo "<h2>Sammanställning utav inredningsval:</h2>";
//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td>&nbsp;</td><td width=\"100\"><b>Artikelnr:</b></td><td width=\"45\"><b>Antal:</b></td><td><b>Artikel:</b></td><td width=\"75\" class=\"$pris_print\"><b>Stk. Pris:</b></td><td><b>Kommentar:</b></td><td width=\"70\" class=\"$pris_print\"><b>Extrakostnad:</b></td></tr>";
			if (isset($_GET['sort'])) {
				$sql1 = "select * from inred_artiklar_ny right outer join inred_temp on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_temp.kundid = '$_GET[kund]' order by $_GET[sort]";
			} else {
				$sql1 = "select * from inred_artiklar_ny right outer join inred_temp on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_temp.kundid = '$_GET[kund]' order by inred_artiklar_ny.varugrupp";
			}

			$result1 = mysql_query($sql1);
			$tidigare = "";
			while ($rad1 = mysql_fetch_row($result1)) {
					//Om kategori != tidigare så visa kategori
					if ($rad1[4] != $tidigare) {
						echo "<tr><td colspan=\"7\"><b>$rad1[4]</b></td></tr>";
						$tidigare = $rad1[4];
					}

					echo "<tr><td><div class=\"dontprint\"><a href=\"rapport_tabort.php?id=$rad1[11]&kund=$_GET[kund]\"><font color=\"red\">X</font></a></div></td><td>$rad1[2]</td><td>$rad1[18]</td><td>$rad1[3]</td><td class=\"$pris_print\">$rad1[5]</td><td>$rad1[16]</td><td  class=\"$pris_print\">$rad1[17] Kr</td><tr>";

				}
			
echo "</table>";

//beräkna kostnad


echo "<div class=\"$pris_print\">";
$sql = "select artikelid, antal, kommentar, k_pris from inred_temp where kundid = '$_GET[kund]'";
$result = mysql_query($sql);
//visa
$totalsumma = 0;
while ($rad = mysql_fetch_row($result)) {
	//Hämta a_pris för aktuell klass
	$sql_apris = "select kund_pris from inred_artiklar_ny where artikelnr = '$rad[0]'";
	$priser = mysql_query($sql_apris);
	while ($a_pris = mysql_fetch_row($priser)) {

	//Beräkna summa = kilo * a_pris
	$delsumma = round($rad[3] + $rad[1] * $a_pris[0],0);
}
if (isset($delsumma)) {
	$totalsumma = $totalsumma + $delsumma;
}
}
echo "<br><b>Totalt:</b> $totalsumma Kr<br></div>";
	

//slut kostnad
echo "<br><br>";
$sql = "SELECT inred_temp.godkand, inred_temp.datum, inred_temp.godkand_hb FROM `inred_temp` WHERE inred_temp.kundid = '$_GET[kund]' group by inred_temp.godkand";
$result = mysql_query($sql);
while ($rad = mysql_fetch_row($result)) {
		if ($rad[0] > 0) {
			echo "<div class=\"dontprint\">Kunden har godkänt sitt inredningsval.<br>$rad[1]<br>
				<input type=\"button\" value=\"Backa godkännande\" onclick=\"window.location='inredningsval_godkand_back.php?kund=$_GET[kund]'\"><br></div>";
		} else {
			echo "<div class=\"dontprint\">Kunden har ännu ej godkänt sitt inredningsval.<br><input type=\"button\" value=\"Godkänn kundens inredningsval\" onclick=\"window.location='inredningsval_godkand.php?kund=$_GET[kund]'\"><br></div>";
		}
		
		if ($rad[2] > 0 ) {
			echo "<div class=\"dontprint\">Hökerumbygg har godkänt kundens inredningsval.<br></div>";
		} else {
			echo "<div class=\"dontprint\">Hökerumbygg har inte godkänt kundens inredningsval.<br><input type=\"button\" value=\"Godkänn kundens inredningsval\" onclick=\"window.location='inredningsval_godkand.php?kund=$_GET[kund]'\"></div>";
		}
		echo "<div class=\"print_formular\"><br><br>
	<b>Härmed beställer vi ovanstående tillval/frånval.</b><br><br>
____________________________________________________<br>
Datum<br>
____________________________________________________<br>
Namnunderskrift<br>
____________________________________________________<br>
Namnförtydligande<br><br>
<b>Underskriven beställning gäller som ordererkännande.</b><br><br>
Hökerum Bygg<br><br>
____________________________________________________<br>
Peter Hjert<br>
____________________________________________________<br>
Datum</div>";
echo "	
	<div class=\"dontprint\"><br><button onclick=\"window.print(); return false;\">Skriv ut</button> ";
	If (isset($_GET['print']) == 'pris') {
		echo "rapporten kommer skrivas ut med priser. <button onclick=\"window.location.href='rapport2.php?kund=$_GET[kund]';\">Ändra</button><br>";
	} else {
		echo "rapporten kommer skrivas ut utan priser. <button onclick=\"window.location.href='rapport2.php?kund=$_GET[kund]&print=pris';\">Ändra</button><br>";
	} 
	echo "</div>";	
	}
//SLUT PÅ VISA INFORMATION OM VALD KUND

//VISA RAPPORT VARUGRUPP FÖR ENSKILD KUND NÄR MAN BLÄDDRAT VIA PROJEKT
} elseif (isset($_GET['kund']) && isset($_GET['projekt_varugrupp'])) {
	$sql = "select * from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id right outer join inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_temp.varugrupp = '$_POST[varugrupp]' and inred_kunder.projekt = '$_GET[projekt_varugrupp]' and inred_kunder.id = '$_GET[kund]' group by inred_temp.artikelid"; //HÄR SKALL ORDER GÅ PÅ GET[sort] från url för att sortera
	$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_POST[varugrupp], $_GET[projekt_varugrupp]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td><b>LghtNR</b></td><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr><td>$rad[25]</td><td>$rad[30]</td><td>$rad[31]</td><td>$rad[7]</td><td>$rad[5]</td><td>$rad[6] Kr</td><tr>";
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";


} elseif ((isset($_GET['projekt_lev'])) && (!isset($_GET['projekt_hus']) && (!isset($_GET['sort']) && (!isset($_GET['lev']))))) {
	if (isset($_GET['val']) && $_GET['val'] == 'list') {
		$sql = "select * from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id RIGHT OUTER JOIN inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_kunder.projekt = '$_GET[projekt_lev]' and inred_artiklar_ny.leverantor = '$_POST[lev]' order by inred_artiklar_ny.artikelnr";
		$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_POST[lev], $_GET[projekt_lev]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table width=\"100%\">
				<tr><td width=\"100\"><b>LghtNr</b></td><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[25]</td><td>$rad[30]</td><td>$rad[31]</td><td>$rad[7]</td><td>$rad[5]</td><td>$rad[6] Kr</td><tr>";
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";
	} elseif (isset($_GET['val']) && $_GET['val'] == 'sum') {
	//VISA RAPPORT PER LEVERANTÖR FÖR VALT PROJEKT
	$sql = "select sum(inred_temp.antal), inred_temp.artikelid, inred_artiklar_ny.artikel, inred_temp.kommentar from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id RIGHT OUTER JOIN inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_kunder.projekt = '$_GET[projekt_lev]' and inred_artiklar_ny.leverantor = '$_POST[lev]' group by inred_temp.artikelid"; //HÄR SKALL ORDER GÅ PÅ GET[sort] från url för att sortera
	$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_POST[lev], $_GET[projekt_lev]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&lev=$_POST[lev]&sort=artikelnr\">Artikelnr:</a></b></td><td><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&lev=$_POST[lev]&sort=artikel\">Artikel:</a></b></td><td width=\"45\"><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&lev=$_POST[lev]&sort=antal\">Antal:</a></b></td><td><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&lev=$_POST[lev]&sort=kommentar\">Kommentar:</a></b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[1]</td><td>$rad[2]</td><td>$rad[0]</td><td>$rad[3]</td><td>$rad[6] Kr</td><tr>";
			}
	echo "</table>";
	
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";
	}	
	
} elseif ((isset($_GET['projekt_lev'])) && (!isset($_GET['projekt_hus']) && (isset($_GET['sort']) && (isset($_GET['lev']))))) {
	if (isset($_GET['val']) && $_GET['val'] == 'sum') {
		echo "visa summrering";
	} else {
	//om sortering är valt och endast projekt och ej hus
	//VISA RAPPORT PER LEVERANTÖR FÖR VALT PROJEKT
	$sql = "select sum(inred_temp.antal) as antal, inred_temp.artikelid, inred_artiklar_ny.artikel, inred_temp.kommentar from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id RIGHT OUTER JOIN inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_kunder.projekt = '$_GET[projekt_lev]' and inred_artiklar_ny.leverantor = '$_GET[lev]' group by inred_temp.artikelid order by $_GET[sort]"; //HÄR SKALL ORDER GÅ PÅ GET[sort] från url för att sortera
	$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_GET[lev], $_GET[projekt_lev]:  $_GET[sum]</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&lev=$_GET[lev]&sort=artikelnr\">Artikelnr:</a></b></td><td><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&lev=$_GET[lev]&sort=artikel\">Artikel:</a></b></td><td width=\"45\"><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&lev=$_GET[lev]&sort=antal\">Antal:</a></b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[1]</td><td>$rad[2]</td><td>$rad[0]</td><td>$rad[3]</td><td>$rad[6] Kr</td><tr>";
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";
	}

} elseif ((isset($_GET['projekt_lev'])) && (isset($_GET['projekt_hus']) && (!isset($_GET['sort']) && (!isset($_GET['lev']))))) {
	if (isset($_GET['val']) && $_GET['val'] == 'list') {
	$sql = "select * from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id RIGHT OUTER JOIN inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_kunder.projekt = '$_GET[projekt_lev]' and inred_artiklar_ny.leverantor = '$_POST[lev]' and inred_kunder.lght_hus = '$_GET[projekt_hus]'"; //HÄR SKALL ORDER GÅ PÅ GET[sort] från url för att sortera
	$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_POST[lev], $_GET[projekt_lev] och hus $_GET[projekt_hus]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b>LghtNr</b></td><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[25]</td><td>$rad[30]</td><td>$rad[31]</td><td>$rad[7]</td><td>$rad[5]</td><td>$rad[6] Kr</td><tr>";
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";

	} elseif (isset($_GET['val']) && $_GET['val'] == 'sum') {
//VISA RAPPORT PER LEVERANTÖR FÖR VALT PROJEKT och HUS!
	$sql = "select sum(inred_temp.antal), inred_temp.artikelid, inred_artiklar_ny.artikel, inred_temp.kommentar from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id RIGHT OUTER JOIN inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_kunder.projekt = '$_GET[projekt_lev]' and inred_artiklar_ny.leverantor = '$_POST[lev]' and inred_kunder.lght_hus = '$_GET[projekt_hus]' group by inred_temp.artikelid"; //HÄR SKALL ORDER GÅ PÅ GET[sort] från url för att sortera
	$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_POST[lev], $_GET[projekt_lev] och hus $_GET[projekt_hus]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&projekt_hus=$_GET[projekt_hus]&lev=$_POST[lev]&sort=artikelnr\">Artikelnr:</a></b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[1]</td><td>$rad[2]</td><td>$rad[0]</td><td>$rad[3]</td><td>$rad[6] Kr</td><tr>";
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";
	
	}

} elseif ((isset($_GET['projekt_lev'])) && (isset($_GET['projekt_hus']) && (isset($_GET['sort']) && (isset($_GET['lev']))))) {

//VISA RAPPORT PER LEVERANTÖR FÖR VALT PROJEKT och HUS!
	$sql = "select sum(inred_temp.antal) as antal, inred_temp.artikelid, inred_artiklar_ny.artikel, inred_temp.kommentar from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id RIGHT OUTER JOIN inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_kunder.projekt = '$_GET[projekt_lev]' and inred_artiklar_ny.leverantor = '$_GET[lev]' and inred_kunder.lght_hus = '$_GET[projekt_hus]' group by inred_temp.artikelid order by $_GET[sort]"; //HÄR SKALL ORDER GÅ PÅ GET[sort] från url för att sortera
	$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_GET[lev], $_GET[projekt_lev] och hus $_GET[projekt_hus]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&projekt_hus=$_GET[projekt_hus]&lev=$_GET[lev]&sort=artikelnr\">Artikelnr:</b></td><td><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&projekt_hus=$_GET[projekt_hus]&lev=$_GET[lev]&sort=artikel\">Artikel:</a></b></td><td width=\"45\"><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&projekt_hus=$_GET[projekt_hus]&lev=$_GET[lev]&sort=antal\">Antal:</a></b></td><td><b><a href=\"rapport2.php?projekt_lev=$_GET[projekt_lev]&projekt_hus=$_GET[projekt_hus]&lev=$_GET[lev]&sort=kommentar\">Kommentar:</a></b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[1]</td><td>$rad[2]</td><td>$rad[0]</td><td>$rad[3]</td><td>$rad[6] Kr</td><tr>";
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";
	


} elseif ((isset($_GET['projekt_varugrupp'])) && (!isset($_GET['projekt_hus']))) {
	if (isset($_GET['val']) && $_GET['val'] == 'list') {
	
	//VISA RAPPORT PER VARUGRUPP OCH VALT PROJEKT
	$sql = "select * from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id right outer join inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_temp.varugrupp = '$_POST[varugrupp]' and inred_kunder.projekt = '$_GET[projekt_varugrupp]' order by inred_temp.kundid"; //HÄR SKALL ORDER GÅ PÅ GET[sort] från url för att sortera
	$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_POST[varugrupp], $_GET[projekt_varugrupp]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td><b>LghtNR</b></td><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[25]</td><td>$rad[30]</td><td>$rad[31]</td><td>$rad[7]</td><td>$rad[5]</td><td>$rad[6] Kr</td><tr>";

			
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";
		} elseif (isset($_GET['val']) && $_GET['val'] == 'sum') {
			$sql = "select sum(inred_temp.antal), inred_temp.artikelid, inred_artiklar_ny.artikel, inred_temp.kommentar from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id RIGHT OUTER JOIN inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_temp.varugrupp = '$_POST[varugrupp]' and inred_kunder.projekt = '$_GET[projekt_varugrupp]' group by inred_temp.artikelid";
			$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_POST[varugrupp], $_GET[projekt_varugrupp]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[1]</td><td>$rad[2]</td><td>$rad[0]</td><td>$rad[3]</td><td> Kr</td><tr>";

			
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";


		}
} elseif ((isset($_GET['projekt_varugrupp'])) && (isset($_GET['projekt_hus']))) {
	if (isset($_GET['val']) && $_GET['val'] == 'list') {	
//VISA RAPPORT PER VARUGRUPP OCH VALT PROJEKT OCH VALT HUS!
	$sql = "select * from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id right outer join inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_temp.varugrupp = '$_POST[varugrupp]' and inred_kunder.projekt = '$_GET[projekt_varugrupp]' and inred_kunder.lght_hus = '$_GET[projekt_hus]' group by inred_temp.artikelid"; //HÄR SKALL ORDER GÅ PÅ GET[sort] från url för att sortera
	$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_POST[varugrupp], $_GET[projekt_varugrupp] och hus $_GET[projekt_hus]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td><b>LghtNR</b></td><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[25]</td><td>$rad[30]</td><td>$rad[31]</td><td>$rad[7]</td><td>$rad[5]</td><td>$rad[6] Kr</td><tr>";
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";
	} elseif (isset($_GET['val']) && $_GET['val'] == 'sum') {
	$sql = "select sum(inred_temp.antal), inred_temp.artikelid, inred_artiklar_ny.artikel, inred_temp.kommentar from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id RIGHT OUTER JOIN inred_artiklar_ny on inred_temp.artikelid = inred_artiklar_ny.artikelnr where inred_temp.varugrupp = '$_POST[varugrupp]' and inred_kunder.projekt = '$_GET[projekt_varugrupp]' and inred_kunder.lght_hus = '$_GET[projekt_hus]' group by inred_temp.artikelid";
		$result = mysql_query($sql);
	echo "<div class=\"dontprint\"><button onclick=\"window.history.go(-1)\">Back</button><br></div><div class=\"print_formular\"><img src=\"../img/logo.png\" width=\"150\"></div><h2>Rapport för $_POST[varugrupp], $_GET[projekt_varugrupp] och hus $_GET[projekt_hus]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
						echo "<tr class=\"border_bottom\"><td>$rad[1]</td><td>$rad[2]</td><td>$rad[0]</td><td>$rad[7]</td><td>$rad[6] Kr</td><tr>";
			}
	echo "</table>";
	echo "<div class=\"dontprint\"><button onclick=\"window.print(); return false;\">Skriv ut</button></div>";



	}	
	//SÖKNING PÅ LÄGENHETSNUMMER
} elseif ((isset($_POST['sok'])) && (!empty($_POST['sok'])) && ($_POST['sok_typ'] == "lght_nr")) {
	echo "<b>Sökreslutat:</b> Visar alla kunder med lägenhetsnummer: $_POST[sok]<br><br>
		<table border=\"0\" width=\"100%\">
		<tr><td width=\"350\"><b>Projekt:</b></td><td width=\"50\"><b>LghtNr:</b></td><td width=\"400\"><b>Kund(er):</b></td><td><b>Godkänt inredningsval:</b></td></tr></table>";

		$sql = "select *, inred_temp.godkand_hb from inred_kunder right outer join inred_temp on inred_kunder.id = inred_temp.kundid right outer join inred_projekt on inred_kunder.projekt = inred_projekt.projekt where inred_kunder.lght_nr = '$_POST[sok]' group by inred_kunder.id order by lght_nr";	

		$result = mysql_query($sql);
		while ($rad = mysql_fetch_row($result)) {
			echo "<div class=\"kund_highlight\"><table border=\"0\" width=\"100%\"><tr><td width=\"350\">$rad[31] $_GET[projekt]</td><td width=\"50\"><a href=\"rapport2.php?kund=$rad[0]\"><b>$rad[15]</b></a></td><td width=\"400\"><a href=\"rapport2.php?kund=$rad[0]\"><b>$rad[2] $rad[3]<br>$rad[10] $rad[11]</b></a></td><td>";
			if ($rad[26] > 0) {
				echo "JA";
			} else {
				echo "NEJ";
			}
		
			echo "</td></tr></table></div>";
		}




	//SÖKNING PÅ PROJEKT
} elseif ((isset($_POST['sok'])) && (!empty($_POST['sok'])) && ($_POST['sok_typ'] == "projekt")) {
	echo "Du söker efter $_POST[sok_typ] $_POST[sok] nedan ser du dina resultat";

	echo"<table border=\"0\" width=\"100%\">
		<tr><td width=\"400\"><b>Projekt:</b></td><td width=\"75\"><b>Antal Lght:</b></td><td width=\"100\"><b>Alla godkända:</b></td><td width=\"200\"><b>Rapport per Leverantör:</b></td><td width=\"200\"><b>Rapport per varugrupp:</b></td></tr></table>";

	$sql = "select inred_projekt.projekt, count(distinct inred_kunder.id), inred_projekt.projekt_nr from inred_projekt right outer join inred_kunder on inred_kunder.projekt = inred_projekt.projekt where inred_projekt.projekt like '%$_POST[sok]%' or inred_projekt.projekt_nr like '%$_POST[sok]%' group by inred_projekt.projekt";
	$result = mysql_query($sql);
		while ($rad = mysql_fetch_row($result)) {
			echo "<div class=\"kund_highlight\"><table border=\"0\" width=\"100%\">
				<tr><td width=\"400\"><a href=\"rapport2.php?projekt=$rad[0]\"><b>$rad[2] $rad[0]</b></a></td><td width=\"75\">$rad[1] st</td><td width=\"100\">";
			$sql_godkand = "select count(distinct inred_kunder.id), inred_temp.godkand_hb from inred_kunder right outer join inred_temp on inred_kunder.id = inred_temp.kundid where inred_kunder.projekt like '%$_POST[sok]%'";
			$result_godkand = mysql_query($sql_godkand);
				while ($rad_godkand = mysql_fetch_row($result_godkand)) {
					if ($rad_godkand[1] < $rad_godkand[0]) {
						echo "Nej";
					} else {
						echo "Ja";
					}
				}
				
			
			
			echo "</td><td width=\"200\"><form action=\"rapport2.php?projekt_lev=$rad[0]\" method=\"post\"><select name=\"lev\" id=\"lev\" onchange=\"this.form.submit();\"><option selected>Välj leverantör</option>";
			$sql_lev = "select * from inred_lev";
			$result_lev = mysql_query($sql_lev);
			while ($rad_lev = mysql_fetch_row($result_lev)) {
				echo "<option>$rad_lev[2]</option>";
			}

			echo "</select></form></td><td width=\"200\"><form action=\"rapport2.php?projekt_varugrupp=$rad[0]\" method=\"post\"><select name=\"varugrupp\" id=\"varugrupp\" onchange=\"this.form.submit();\"><option selected>Välj varugrupp</option>";
			foreach ($varugrupp as $varugrupper) {
		       echo "<option>$varugrupper</option>";
			} 
		       echo "</select></form></td></tr></table></div>";
		}


} else {
	//om ingenting är valt visa listan med projekt och sökruta.
	echo"<div class=\"sok\"><table><tr><td><b>Sök i rapporter:</b></td><td><form action=\"rapport2.php\" method=\"post\"><select name=\"sok_typ\" id=\"sok_typ\"><option value=\"lght_nr\">Lägenhets nummer</option><option value=\"projekt\">Projekt</option></select></td></tr>
		<tr><td><input type=\"text\" name=\"sok\" placeholder=\"Ange sökord här\"></td><td><input type=\"submit\" value=\"Sök\"></form></td></tr></table></div>";
	echo"<table border=\"0\" width=\"100%\">
		<tr><td width=\"400\"><b>Projekt:</b></td><td width=\"75\"><b>Antal Lght:</b></td><td width=\"100\"><b>Alla godkända:</b></td><td width=\"200\"><b>Rapport per Leverantör:</b></td><td width=\"200\"><b>Rapport per varugrupp:</b></td></tr></table>";

	$sql = "select inred_projekt.projekt, count(distinct inred_kunder.id), inred_projekt.projekt_nr from inred_projekt right outer join inred_kunder on inred_kunder.projekt = inred_projekt.projekt group by inred_projekt.projekt";
	$result = mysql_query($sql);
		while ($rad = mysql_fetch_row($result)) {
			echo "<div class=\"kund_highlight\"><table border=\"0\" width=\"100%\">
				<tr><td width=\"400\"><a href=\"rapport2.php?projekt=$rad[0]\"><b>$rad[2] $rad[0]</b></a></td><td width=\"75\">$rad[1] st</td><td width=\"100\">";
			$sql_godkand = "select count(distinct inred_kunder.id), inred_temp.godkand_hb from inred_kunder right outer join inred_temp on inred_kunder.id = inred_temp.kundid where inred_kunder.projekt = '$rad[0]'";
			$result_godkand = mysql_query($sql_godkand);
				while ($rad_godkand = mysql_fetch_row($result_godkand)) {
					if ($rad_godkand[1] < $rad_godkand[0]) {
						echo "Nej";
					} else {
						echo "Ja";
					}
				}
				
			
			//Visa listat leverantör
			echo "</td><td width=\"200\"><form action=\"rapport2.php?projekt_lev=$rad[0]&val=list\" method=\"post\"><select name=\"lev\" id=\"lev\" onchange=\"this.form.submit();\" width=\"150\" style=\"width: 150px\"><option selected>Visa Listat</option>";
			$sql_lev = "select * from inred_lev";
			$result_lev = mysql_query($sql_lev);
			while ($rad_lev = mysql_fetch_row($result_lev)) {
				echo "<option>$rad_lev[2]</option>";
			}
			echo "</select></form>";
			//Visa sumrering leverantör
			echo "<form action=\"rapport2.php?projekt_lev=$rad[0]&val=sum\" method=\"post\"><select name=\"lev\" id=\"lev\" onchange=\"this.form.submit();\" width=\"150\" style=\"width: 150px\"><option selected>Visa Sumrering</option>";
			$sql_lev = "select * from inred_lev";
			$result_lev = mysql_query($sql_lev);
			while ($rad_lev = mysql_fetch_row($result_lev)) {
				echo "<option>$rad_lev[2]</option>";
			}
			echo "</select></form>";	
			//SLUT leverantör
			//Visa listat varugrupp
			echo "</td><td width=\"200\"><form action=\"rapport2.php?projekt_varugrupp=$rad[0]&val=list\" method=\"post\"><select name=\"varugrupp\" id=\"varugrupp\" onchange=\"this.form.submit();\" width=\"150\" style=\"width: 150px\"><option selected>Visa Listat</option>";
			foreach ($varugrupp as $varugrupper) {
		       echo "<option>$varugrupper</option>";
			} 
			echo "</select></form>";
			//Visa sumrering varugrupp 
			echo "<form action=\"rapport2.php?projekt_varugrupp=$rad[0]&val=sum\" method=\"post\"><select name=\"varugrupp\" id=\"varugrupp\" onchange=\"this.form.submit();\" width=\"150\" style=\"width: 150px\"><option selected>Visa Sumrering</option>";
			foreach ($varugrupp as $varugrupper) {
		       echo "<option>$varugrupper</option>";
			} 
			echo "</select></form>";
			//SLUT PÅ varugrupp
			 echo "</td></tr></table></div>";
		}
}
?>
	
	</div>
	</div>
</body>
</html>
