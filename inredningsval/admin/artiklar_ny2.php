<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databsen
include 'db_con.php';
//Skapa ett unikt filnamn för bilden
$filename = md5(date("U"));

//Ladda upp bilden
if (isset($_POST['artikelnr'])) {
if (@move_uploaded_file($_FILES['userfile']['tmp_name'], "../img/artiklar/$filename.jpg")) {
       //Om uppladdningen fungerade
       if (file_exists("../img/artiklar/$filename.jpg")) {
		//Lägg till i databasen
	       $resultat = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, leverantor, beskrivning, bild, varugrupp, kund_pris, inkop_pris) values('$_POST[artikelnr]','$_POST[artikel]','$_POST[leverantor]','$_POST[beskrivning]','$filename.jpg','$_POST[varugrupp]','$_POST[kund_pris]','$_POST[inkop_pris]')", $link) or die(mysql_error());
	       if ($_POST["variant1"]) {
		       $resultat = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values ('$_POST[v1_artnr]','$_POST[v1_namn]','$_POST[v1_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
	       }
	       if ($_POST["variant2"]) {
		       $resultat = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values ('$_POST[v2_artnr]','$_POST[v2_namn]','$_POST[v2_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
	       }
	       if ($_POST["variant3"]) {
		       $resultat = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values ('$_POST[v3_artnr]','$_POST[v3_namn]','$_POST[v3_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
	       }
	       if ($_POST["variant4"]) {
		       $resultat = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values ('$_POST[v4_artnr]','$_POST[v4_namn]','$_POST[v4_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
	       }
	       if ($_POST["variant5"]) {
		       $resultat = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values ('$_POST[v5_artnr]','$_POST[v5_namn]','$_POST[v5_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
		//mysql_close($link);
               	header("Location: artiklar_ny_tillagd2.php");
		} 
}  else {
	echo mysql_error();}
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval | Ny Artikel</title>
<link href="layout.css" rel="stylesheet" type="text/css">
</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Hantering av artiklar | Lägg till ny artikel</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">


	<input type="button" value="Tillbaka" onclick="window.location='artiklar.php';"><br><br><b>Lägg till ny artikel:</b><br><br>
	<form enctype="multipart/form-data" action="artiklar_ny2.php" method="post">
	Artikelnummer: (måste anges)<br>
	<input type="text" name="artikelnr"><br>
	Artikel:<br>
	<input type="text" name="artikel"><br>
	Välj Leverantör:<br>
	<select name="leverantor" id="leverantor">
	<option></option>
<?php
	$sql = "select leverantor from inred_lev order by leverantor asc";
       $result = mysql_query($sql);
       while ($rad = mysql_fetch_row($result)) {
	       echo "<option>$rad[0]</option>";
       }
?>
	</select><br>
	Bildfil: (måste väljas)<br>
	<input type="file" name="userfile"><br>
	Varugrupp:<br>
	<select name="varugrupp" id="varugrupp">
	<option>Dörrar och lister</option>
	<option>Golv och väggar</option>
	<option>Kakel och klinker</option>
	<option>Badrum</option>
	<option>Kök</option>
	<option>Vitvaror</option>
	<option>Belysning</option>
	<option>Uteplats och Balkong</option>
	<option>Förvaring</option>
	<option>El</option>
	<option>Övrigt</option>
	</select><br>
	kund pris:<br>
	<input type="text" name="kund_pris"><br>
	inköpspris(?):<br>
	<input type="text" name="inkop_pris"><br>
	beskrivning:<br>
	<textarea name="beskrivning" id="beskrivning" cols="45" rows="5"></textarea><br>
	<table>
		<tr><td><input type="checkbox" name="variant1"></td><td>Variant1:<br><input type="text" name="v1_namn"></td><td>Artikelnr:<br><input type="text" name="v1_artnr"></td><td>Pris:<br><input type="text" name="v1_pris"></td></tr>	
		<tr><td><input type="checkbox" name="variant2"></td><td>Variant2:<br><input type="text" name="v2_namn"></td><td>Artikelnr:<br><input type="text" name="v2_artnr"></td><td>Pris:<br><input type="text" name="v2_pris"></td></tr>
		<tr><td><input type="checkbox" name="variant3"></td><td>Variant3:<br><input type="text" name="v3_namn"></td><td>Artikelnr:<br><input type="text" name="v3_artnr"></td><td>Pris:<br><input type="text" name="v3_pris"></td></tr>
		<tr><td><input type="checkbox" name="variant4"></td><td>Variant4:<br><input type="text" name="v4_namn"></td><td>Artikelnr:<br><input type="text" name="v4_artnr"></td><td>Pris:<br><input type="text" name="v4_pris"></td></tr>
		<tr><td><input type="checkbox" name="variant5"></td><td>Variant5:<br><input type="text" name="v5_namn"></td><td>Artikelnr:<br><input type="text" name="v5_artnr"></td><td>Pris:<br><input type="text" name="v5_pris"></td></tr>
	</table>
	<input type="submit" value="Lägg till i registret">
</form>
	</div>
	</div>
</body>
</html>




