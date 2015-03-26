<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}
//anslut
include 'db_con.php';
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval | Ny kund</title>
<link href="layout.css" rel="stylesheet" type="text/css">
<!-- <meta http-equiv="REFRESH" content="10; http://www.hokerumbygg.se/inredningsval/admin/kunder.php" /> -->
</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Hantering av kunder | Lägg till ny kund</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">
	<h2>Ny kund tillagd i databasen. <!-- Du kommer skickas tillbaka till kundhanteringen inom 10 sekunder. --></h2>

	<?php
	$sql = "SELECT * FROM inred_kunder ORDER BY id DESC LIMIT 1";
	$result = mysql_query($sql);
	//skriv ut resultat
	echo "<b>Uppgifter på kunden du precis lade till:</b><br><br>
		<table width=\"100%\"><tr>
		<td width=\"19%\"><b>Förnamn:</b></td>
		<td width=\"19%\"><b>Efternamn:</b></td>
		<td width=\"19%\"><b>Telefon:</b></td>
		<td width=\"19%\"><b>E-post:</b></td>
		<td width=\"19%\"><b>Projekt:</b></td>
		</tr></table>";
	while ($rad = mysql_fetch_row($result)) {
		echo "	<div class=\"kund_highlight\"><table border=\"0\" width=\"100%\">
			<tr>
			<td width=\"19%\"><a href=\"kunder.php?kund=$rad[0]\">$rad[2]</a></td>
			<td width=\"19%\"><a href=\"kunder.php?kund=$rad[0]\">$rad[3]</a></td>
			<td width=\"19%\"><a href=\"kunder.php?kund=$rad[0]\">$rad[4]</a></td>
			<td width=\"19%\"><a href=\"kunder.php?kund=$rad[0]\">$rad[5]</a></td>
			<td width=\"19%\"><a href=\"kunder.php?kund=$rad[0]\">$rad[14]</a></td>
			</tr><tr>
			<td><a href=\"kunder.php?kund=$rad[0]\">$rad[10]</a></td>
			<td><a href=\"kunder.php?kund=$rad[0]\">$rad[11]</a></td>
			<td><a href=\"kunder.php?kund=$rad[0]\">$rad[12]</a></td>
			<td><a href=\"kunder.php?kund=$rad[0]\">$rad[13]</a></td>
			<td>LghtNr:<a href=\"kunder.php?kund=$rad[0]\">$rad[15]</a> <a href=\"kunder.php?kund=$rad[0]\">$rad[16]RoK</a></td></tr></table>
			<form action=\"kunder_ny_tillagd.php\" method=\"post\"><input type=\"hidden\" name=\"kund\" value=\"$rad[0]\"></form></div>
			";
	}

	?>

	
	</div>
	</div>
</body>
</html>
