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
<link href="layout.css" rel="stylesheet" type="text/css">
</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Projekt</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">
<?php
if (isset($_POST["varugrupp"]) && isset($_POST["projekt_v"]) && isset($_POST["hus"]) && $_POST["hus"] != "Välj hus") {
	//VISA ARTIKLAR OCH KOSTNAD PER VARUGRUPP EFTER GJORDA VAL
	$sql = "select * from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id where inred_temp.varugrupp = '$_POST[varugrupp]' and inred_kunder.projekt = '$_POST[projekt_v]' group by inred_temp.artikelid";
	$result = mysql_query($sql);
	echo "<h2>Rapport för $_POST[varugrupp], $_POST[projekt_v]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td width=\"75\"><b>Stk. Pris:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
				$sql1 = "select * from inred_artiklar where id = '$rad[3]'";
				$result1 = mysql_query($sql1);
					while ($rad1 = mysql_fetch_row($result1)) {
						echo "<tr><td>$rad1[2]</td><td>$rad1[3]</td><td>$rad[7]</td><td>$rad1[5] Kr/st</td><td>$rad[5]</td><td>$rad[6] Kr</td><tr>";

					}
			
			}
echo "</table>";


} elseif (isset($_POST["lev"]) && isset($_POST["projekt_l"]) && isset($_POST["hus"]) && $_POST["hus"] != "Välj hus") {
	//VISA ARTIKLAR PER LEVERANTÖR
	$sql = "select * from inred_temp RIGHT OUTER JOIN inred_kunder on inred_temp.kundid = inred_kunder.id RIGHT OUTER JOIN inred_artiklar on inred_temp.artikelid = inred_artiklar.id where inred_kunder.projekt = '$_POST[projekt_l]' and inred_artiklar.leverantor = '$_POST[lev]' group by inred_temp.artikelid";
	$result = mysql_query($sql);
	echo "<h2>Rapport för $_POST[lev], $_POST[projekt_l]:</h2>";
	//skriv ut tabellen och rubriker.
			echo "<table border=\"0\" width=\"100%\">
				<tr><td width=\"100\"><b>Artikelnr:</b></td><td><b>Artikel:</b></td><td width=\"45\"><b>Antal:</b></td><td width=\"75\"><b>Stk. Pris:</b></td><td><b>Kommentar:</b></td><td width=\"70\"><b>Extrakostnad:</b></td></tr>";
			while ($rad = mysql_fetch_row($result)) {
				$sql1 = "select * from inred_artiklar where id = '$rad[3]'";
				$result1 = mysql_query($sql1);
					while ($rad1 = mysql_fetch_row($result1)) {
						echo "<tr><td>$rad1[2]</td><td>$rad1[3]</td><td>$rad[7]</td><td>$rad1[5] Kr/st</td><td>$rad[5]</td><td>$rad[6] Kr</td><tr>";

					}
			
			}
echo "</table>";

} else {
	echo "
	<h2>Rapporter</h2><br>
	<div id=\"rapport_val\">
	<form action=\"rapport.php\" method=\"post\">
	<b>Skapa rapport per varugrupp</b><br><br>
	Välj varugrupp:<br>
	<select name=\"varugrupp\" id=\"varugrupp\" width=\"250\" style=\"width: 250px\">";
	if (isset($_POST['varugrupp'])) {
		echo "<option selected>$_POST[varugrupp]</option>";
	} else {		
	foreach ($varugrupp as $varugrupper) {
		       echo "<option>$varugrupper</option>";
	}
	}
	echo "
	</select><br><br>
	Välj projekt:<br>
	<select name=\"projekt_v\" id=\"projekt_v\" width=\"250\" style=\"width: 250px\" onchange=\"this.form.submit();\">";

if (isset($_POST['projekt_v'])) {
	echo "<option selected>$_POST[projekt_v]</option>";
} else {
	echo "<option selected>Välj Projekt</option>";
}
$sql = "select * from inred_projekt";
$result = mysql_query($sql);
	while ($rad = mysql_fetch_row($result)) {
		echo "<option>$rad[2]</option>";
	}
	echo "
	</select><br><br>
	Välj hus:<br>
	<select name=\"hus\" id=\"hus\" width=\"250\" style=\"width: 250px\">
	<option selected>Välj hus</option>
	<option>Alla</option>";

$sql = "select hus from inred_kunder where projekt = '$_POST[projekt_v]' group by hus";
$result = mysql_query($sql);
	while ($rad = mysql_fetch_row($result)) {
		echo "<option>$rad[0]</option>";
	}
	echo "
	</select><br><br>
	<input type=\"submit\" value=\"Generera rapport\">
	</form>
	
	
	</div>";
	//SLUT RAPPORT FÖR VARUGRUPP
	//START RAPPORT FÖR LEVERANTÖR
	echo "<div id=\"rapport_val2\">
	<form action=\"rapport.php\" method=\"post\">
	<b>Skapa rapport per leverantör</b><br><br>
	Välj Leverantör:<br>
	<select name=\"lev\" id=\"lev\">";
	if (isset($_POST['lev'])) {
		echo "<option selected>$_POST[lev]</option>";
	} else {
$sql = "select * from inred_lev";
$result = mysql_query($sql);
	while ($rad = mysql_fetch_row($result)) {
		echo "<option>$rad[2]</option>";
	}
	}
	echo "
	</select><br><br>
Välj projekt:<br>
	<select name=\"projekt_l\" id=\"projekt_l\" width=\"250\" style=\"width: 250px\" onchange=\"this.form.submit();\">";

if (isset($_POST['projekt_l'])) {
	echo "<option selected>$_POST[projekt_l]</option>";
} else {
	echo "<option selected>Välj Projekt</option>";
}
$sql = "select * from inred_projekt";
$result = mysql_query($sql);
	while ($rad = mysql_fetch_row($result)) {
		echo "<option>$rad[2]</option>";
	}
	echo "
	</select><br><br>
	Välj hus:<br>
	<select name=\"hus\" id=\"hus\" width=\"250\" style=\"width: 250px\">
	<option selected>Välj hus</option>
	<option>Alla</option>";

$sql = "select hus from inred_kunder where projekt = '$_POST[projekt_l]' group by hus";
$result = mysql_query($sql);
	while ($rad = mysql_fetch_row($result)) {
		echo "<option>$rad[0]</option>";
	}
	echo "
	</select><br><br>
	<input type=\"submit\" value=\"Generera rapport\">
	</form>

	</div>";
}
?>
	

	</div>
	</div>
</body>
</html>
