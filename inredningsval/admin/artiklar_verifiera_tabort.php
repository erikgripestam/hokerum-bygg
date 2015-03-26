<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databasen
include 'db_con.php';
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
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Hantering av artiklar</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">
	<b>När du raderar en artikel försvinner även de varianter som finns på den valda artikeln.<br><br>Är du säker på att du vill radera följande artikel från systemet:</b><br><br>
	<?php
	$sql = "select * from inred_artiklar_ny where id = '$_GET[artikel]' limit 1";
	//hämta resultat
	$result = mysql_query($sql);
	//skriv ut resultat
		while ($rad = mysql_fetch_row($result)) {
			echo "	
				<b>Artikelnr:</b><br>
				$rad[2]<br>
				<b>Artikel:</b><br>
				$rad[3]<br>
				<b>Varugrupp:</b> $rad[4]<br>
				<img src=\"../img/artiklar/$rad[8]\" width=\"200\"><br>
				<b>Beskrivning:</b><br>
				" . nl2br($rad[7]) . "<br>
				<b>Kund-pris:</b><br>
			       	$rad[5]<br>
				<b>Inköps-pris:</b><br> 
				$rad[6]<br><br>
				<input type=\"button\" value=\"JA\" onclick=\"window.location='artiklar_tabort.php?artikel=$rad[0]';\"> - <input type=\"button\" value=\"NEJ\" onclick=\"window.location='artiklar.php?artikel=$rad[2]';\"></form>";
		}
?>
	
	</div>
	</div>
</body>
</html>



