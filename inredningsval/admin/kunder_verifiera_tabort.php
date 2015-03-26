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
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Hantering av kund-konton</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">
	<b>Är du säker på att du vill radera följande kund från systemet:</b><br>
	<?php
	$sql = "select * from inred_kunder where id = '$_GET[kund]' limit 1";
	//hämta resultat
	$result = mysql_query($sql);
	//skriv ut resultat
		while ($rad = mysql_fetch_row($result)) {
			echo "	
				Kundnummer: $rad[0]<br>
				Förnamn:<br>
				$rad[2]<br>
				Efternamn:<br>
				$rad[3]<br>
				Telefon:<br>
			       	$rad[4]<br>
				E-post:<br>
			       	$rad[5]<br>
				Lägenhet:<br> 
				$rad[6]<br>
				<input type=\"button\" value=\"JA\" onclick=\"window.location='kunder_tabort.php?kund=$rad[0]';\"> - <input type=\"button\" value=\"NEJ\" onclick=\"window.location='kunder.php?kund=$rad[0]';\"></form>";
		}
?>
	
	</div>
	</div>
</body>
</html>


