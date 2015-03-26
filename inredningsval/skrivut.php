<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval</title>
<style type="text/css" media="print">
.dontprint
{ display: none; }
</style>
</head>
<body>
<?php
include('includes/lock.php');
			echo "<div class=\"dontprint\"><form><input type=\"button\" onclick=\"window.print();\" value=\"Skriv ut denna sidan\"></form><form><input type=\"button\" onclick=\"window.close();\" value=\"Stäng fönster\"></form></div>";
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

$sql = "select * from inred_temp where kundid = '$login_session'";
$result = mysql_query($sql);
echo "<h2>Sammanställning utav dina inredningsval:</h2>";
//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td width=\"75\"><b>Stk. Pris:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
while ($rad = mysql_fetch_row($result)) {
		
			$sql1 = "select * from inred_artiklar_ny where artikelnr = '$rad[3]'";
			$result1 = mysql_query($sql1);
			
				while ($rad1 = mysql_fetch_row($result1)) {
					echo "<tr><td>$rad1[2]</td><td>$rad1[3]</td><td>$rad[7]</td><td>$rad1[5]</td><td>$rad[5]</td><td>$rad[6] Kr</td><tr>";

				}
			
}
echo "</table>";

		//beräkna kostnad
$sql = "select artikelid, antal, kommentar, k_pris from inred_temp where kundid = '$login_session'";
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
echo "<b>Totalt:</b> $totalsumma Kr<br><br><br>";

//slut kostnad'
?>

<b>Härmen beställer vi ovanstående tillval/frånval.</b><br><br>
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
Datum
</body>
</html>
