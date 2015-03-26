<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databasen
include 'db_con.php';
//skriv ny kund till databasen
if (isset($_POST['sakerhet'])) {
	$inlogg = "$_POST[fornamn]$_POST[projekt]$_POST[lght_nr]";
	$inloggning = str_replace(" ", "", $inlogg);
$nykund = mysql_query("insert into inred_kunder (fornamn, efternamn, telefon, epost, lght_hus, sakerhet, fornamn2, efternamn2, telefon2, epost2, projekt, lght_nr, lght_storlek, inloggning) values('$_POST[fornamn]','$_POST[efternamn]','$_POST[telefon]','$_POST[epost]','$_POST[lght_hus]','$_POST[sakerhet]','$_POST[fornamn2]','$_POST[efternamn2]','$_POST[telefon2]','$_POST[epost2]','$_POST[projekt]','$_POST[lght_nr]','$_POST[lght_storlek]','$inloggning')", $link) or die(mysql_error());
               //mysql_close($link);
              header("Location: kunder_ny_tillagd.php");
} else {
	echo mysql_error();}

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
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Hantering av kund-konton | Lägg till ny kund</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">


	<input type="button" value="Tillbaka" onclick="window.location='kunder.php';"><br><br><b>Lägg till ny kund:</b><br><br>
	<form action="kunder_ny.php" method="post">
	<table>
	<tr><td>Förnamn:</td><td>Förnamn:</td></tr>
	<tr><td><input type="text" name="fornamn"></td><td><input type="text" name="fornamn2"></td></tr>
	<tr><td>Efternamn:</td><td>Efternamn:</td></tr>
	<tr><td><input type="text" name="efternamn"></td><td><input type="text" name="efternamn2"></td></tr>
	<tr><td>Telefonnummer:</td><td>Telefonnummer:</td></tr>
	<tr><td><input type="text" name="telefon"></td><td><input type="text" name="telefon2"></td></tr>
	<tr><td>E-post:</td><td>E-post:</td></tr>
	<tr><td><input type="text" name="epost"></td><td><input type="text" name="epost2"></td></tr>
	<tr><td>Projekt:</td><td>Lght nr:</td></tr>
	<tr><td><select name="projekt" id="projekt">
	<?php
$sql = "select * from inred_projekt order by datum";
$result = mysql_query($sql);
	while ($rad = mysql_fetch_row($result)) {
		echo "<option>$rad[2]</option>";
	}
?>
	</select></td><td><input type="text" name="lght_nr"></td></tr>
	<tr><td>Hus:</td><td>Storlek på Lägenhet:</td></tr>
	<tr><td><input type="text" name="lght_hus" placeholder="Husnummer"></td><td><input type="text" name="lght_storlek" placeholder="Antal RoK"></td></tr>
	<tr><td>Lösenord:</td></tr>
	<tr><td><input type="text" name="sakerhet"><br></td></tr>
	<tr><td><input type="submit" value="Lägg till i registret"></td></tr>
	</table>
	</div>
	</div>
</body>
</html>
