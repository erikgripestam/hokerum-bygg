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

	<form action="kunder.php" method="post">
	<input type="button" value="Lägg till ny kund" onclick="window.location='kunder_ny.php';"> - <input type="button" value="Visa lista med alla kunder" onclick="window.location='kunder.php?alla=1';"> - <input type="text" name="sok" placeholder="Sök bland befintliga kunder" size="25"> <input type="submit" value="Sök"></form><br><br>
	
<?php
	

	if (isset($_POST['sok'])) {
	//sök-fråga
	$sql = "select * from inred_kunder where fornamn like '%$_POST[sok]%' or id like '%$_POST[sok]%' or efternamn like '%$_POST[sok]%' or telefon like '%$_POST[sok]%' or epost like '%$_POST[sok]%' or lght_nr like '%$_POST[sok]%' or fornamn2 like '%$_POST[sok]%' or efternamn2 like '%$_POST[sok]%' or telefon2 like '%$_POST[sok]%' or epost2 like '%$_POST[sok]%' or projekt like '%$_POST[sok]%' order by projekt, fornamn";
	//hämta resultat
	$result = mysql_query($sql);
	//skriv ut resultat
	echo "<b>Sökresultat:</b><br>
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
			<td>LghtNr:<a href=\"kunder.php?kund=$rad[0]\">$rad[15]</a> <a href=\"kunder.php?kund=$rad[0]\">$rad[16]RoK</a></td></tr></table></div>
			";
	}
	}	
			//Visa information om vald kund efter sökning nedan
elseif (isset($_GET['kund'])) {
		$sql = "select * from inred_kunder where id = '$_GET[kund]' limit 1";
	//hämta resultat
	$result = mysql_query($sql);
	//skriv ut resultat
		while ($rad = mysql_fetch_row($result)) {
			echo "	<div class=\"kund_vald\"><form action=\"kunder_uppdatera.php?id=$rad[0]\" method=\"post\">
				<table>
				<tr><td>Förnamn:</td><td>Förnamn:</td></tr>
				<tr><td><input type=\"text\" name=\"fornamn\" value=\"$rad[2]\"></td><td><input type=\"text\" name=\"fornamn2\" value=\"$rad[10]\"></td></tr>
				<tr><td>Efternamn:</td><td>Efternamn:</td></tr>
				<tr><td><input type=\"text\" name=\"efternamn\" value=\"$rad[3]\"></td><td><input type=\"text\" name=\"efternamn2\" value=\"$rad[11]\"></td></tr>
				<tr><td>Telefon:</td><td>Telefon:</td></tr>
			       	<tr><td><input type=\"text\" name=\"telefon\" value=\"$rad[4]\"></td><td><input type=\"text\" name=\"telefon2\" value=\"$rad[12]\"></td></tr>
				<tr><td>E-post:</td><td>E-post:</td></tr>
			       	<tr><td><input type=\"text\" name=\"epost\" value=\"$rad[5]\"></td><td><input type=\"text\" name=\"epost2\" value=\"$rad[13]\"></td></tr>
				<tr><td>Projekt:</td><td>Lght nr:</td></tr> 
				<tr><td><b>$rad[14]</b></td><td><input type=\"text\" name=\"lght_nr\" value=\"$rad[15]\"></td></tr>
				<tr><td>Hus:</td><td>Storlek på lägenhet:</td></tr>
				<tr><td><input type=\"text\" name=\"lght_hus\" value=\"$rad[6]\"></td><td><input type=\"text\" name=\"lght_storlek\" value=\"$rad[16]\"></td></tr>
				<tr><td>Inloggning(anv.namn):</td><td>Lösenord:</td></tr>
				<tr><td><b>$rad[17]</b></td><td><input type=\"text\" name=\"sakerhet\" value=\"$rad[7]\"></td></tr>
				<tr><td><input type=\"submit\" value=\"Spara ändringar\"></form></td><td><form><input type=\"button\" value=\"Tabort kund ur registret\" onclick=\"window.location='kunder_verifiera_tabort.php?kund=$rad[0]';\"></form></td></tr></table></div>
				<div class=\"kund_vald\"><b>Lägg till en ritning</b><br><form enctype=\"multipart/form-data\" action=\"kunder_pdf.php?kund=$_GET[kund]\" method=\"post\"><input type=\"file\" name=\"userfile\"><br>Visningsnamn på fil:<br><input type=\"text\" name=\"namn\"><br><input type=\"submit\" value=\"Lägg till\"></form><br><b>Lista på tillgängliga ritningar:</b><br><table>";
			$sql = "select * from inred_ritning where kundid = '$_GET[kund]' order by namn";
			//hämta resultat
			$result = mysql_query($sql);
			//skriv ut resultat
			while ($rad = mysql_fetch_row($result)) {
				echo "<tr><td><a href=\"../pdf/$rad[3]\" target=\"_blank\">$rad[4]</a></td><td> - </td><td><a href=\"kunder_pdf_tabort.php?id=$rad[0]&kund=$_GET[kund]\">Tabort</a></td></tr>";
			}
			//slut på kund_vald
			echo "</table></div>";
	}
       } elseif (isset($_GET['alla'])) {

	$sql = "select * from inred_kunder order by projekt, lght_nr";
	//hämta resultat
	$result = mysql_query($sql);
	//skriv ut resultat
	echo "<b>Lista på alla kunder:</b><br>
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
			<td>LghtNr:<a href=\"kunder.php?kund=$rad[0]\">$rad[15]</a> <a href=\"kunder.php?kund=$rad[0]\">$rad[16]RoK</a></td></tr></table></div>
			";
	}
       }
           
   
	
?>
	</form>
	</div>
	</div>
</body>
</html>

