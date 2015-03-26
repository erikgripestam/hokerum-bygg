<?php
include('includes/lock.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval</title>
<link href="admin/layout.css" rel="stylesheet" type="text/css">
</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="img/logo.png"></td><td><h1>Inredningsval | <?php 
			$sql = "select fornamn, efternamn from inred_kunder where id = '$login_session' limit 1"; 
			$result = mysql_query($sql); 
				while ($rad = mysql_fetch_row($result)) { 
					echo "$rad[0] $rad[1]"; 
				} 
		?></h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">
<?php
			echo "<h2>Kunduppgifter:</h2>";
			$sqlkund = "select * from inred_kunder where id = '$login_session' limit 1";
			$resultkund = mysql_query($sqlkund);
			echo "<table width=\"100%\">
					<tr><td><b>Namn:</b></td><td><b>Telefon:</b></td><td><b>Epost:</b></td><td><b>Projekt:</b></td><td><b>LghtNr:</b></td><td><b>storlek:</b></td></tr>";
			while ($radkund = mysql_fetch_row($resultkund)) {
				echo "<tr><td>$radkund[2] $radkund[3]</td><td>$radkund[4]</td><td>$radkund[5]</td><td>$radkund[14]</td><td>$radkund[15]</td><td>$radkund[16]RoK</td></tr>
					<tr><td>$radkund[10] $radkund[11]</td><td>$radkund[12]</td><td>$radkund[13]</td></tr>";
			}
			echo "</table>";
$varugrupp = array(1 => "Dörrar och lister", 2 => "Golv och väggar", 3 => "Kakel och klinker", 4 => "Badrum", 5 => "Kök", 6 => "Vitvaror", 7 => "Belysning", 8 => "Uteplats och balkong", 9 => "Förvaring", 10 => "El", 11 => "Övrigt",);


echo "<h2>Sammanställning utav dina inredningsval:</h2>";
//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td>&nbsp;</td><td width=\"100\"><b><a href=\"rapport.php?sort=artikelnr\">Artikelnr:</a></b></td><td><b><a href=\"rapport.php?sort=artikel\">Artikel:</a></b></td><td width=\"45\"><b><a href=\"rapport.php?sort=antal\">Antal:</a></b></td><td width=\"75\"><b><a href=\"rapport.php?sort=kund_pris\">Stk. Pris:</a></b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";

			if (isset($_GET['sort'])) {	
				$sql1 = "select * from inred_artiklar right outer join inred_temp on inred_temp.artikelid = inred_artiklar.id where inred_temp.kundid = '$login_session' order by $_GET[sort]";
			} else {
				$sql1 = "select * from inred_artiklar right outer join inred_temp on inred_temp.artikelid = inred_artiklar.id where inred_temp.kundid = '$login_session'";
			}
			$result1 = mysql_query($sql1);
			
				while ($rad1 = mysql_fetch_row($result1)) {
					echo "<tr><td><a href=\"rapport_tabort.php?id=$rad1[20]\"><font color=\"red\">X</font></a></td><td>$rad1[2]</td><td>$rad1[3]</td><td>$rad1[27]</td><td>$rad1[5] Kr/st</td><td>$rad1[25]</td><td>$rad1[26] Kr</td><tr>";

				}
			

echo "</table>";

		//beräkna kostnad
$sql = "select artikelid, antal, kommentar, k_pris from inred_temp where kundid = '$login_session'";
$result = mysql_query($sql);
//visa
$totalsumma = 0;
while ($rad = mysql_fetch_row($result)) {
	//Hämta a_pris för aktuell klass
	$sql_apris = "select kund_pris from inred_artiklar where id = '$rad[0]'";
	$priser = mysql_query($sql_apris);
	while ($a_pris = mysql_fetch_row($priser)) {

	//Beräkna summa = kilo * a_pris
	$delsumma = round($rad[3] + $rad[1] * $a_pris[0],0);
}
if (isset($delsumma)) {
	$totalsumma = $totalsumma + $delsumma;
}
}
echo "<b>Totalt:</b> $totalsumma Kr<br>";

		//slut kostnad
echo "<br><table><tr><td><FORM><INPUT type=\"button\" value=\"Skriv ut\" onClick=\"window.open('skrivut.php','mywindow','width=600,height=600')\"></FORM></td><td>För att godkänna dina inredningsval skall denna rapport skrivas ut, skrivas under och skickas in till Hökerum Bygg!</td></tr></table>";
echo "<br><br>";
$sql = "SELECT inred_temp.godkand, inred_temp.datum, inred_temp.godkand_hb FROM `inred_temp` WHERE inred_temp.kundid = '$login_session' group by inred_temp.godkand";
$result = mysql_query($sql);
while ($rad = mysql_fetch_row($result)) {
		if ($rad[0] > 0) {
			echo "Ni har godkänt ert inredningsval.<br>$rad[1]<br>";
		} else {
			echo "Ni har ej godkänt ert inredningsval.<br><input type=\"button\" value=\"Godkänn inredningsval\" onclick=\"window.location='rapport_godkand.php?kund=$login_session'\">";
		}
}
	
?>
	</div>
	</div>
</body>
</html>


