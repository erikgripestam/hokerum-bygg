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
		$resultat = mysql_query("insert into inred_artiklar (artikelnr, artikel, leverantor, beskrivning, bild, varugrupp, kund_pris, inkop_pris, extra_val1, extra_val1_art, extra_val2, extra_val2_art, extra_val3, extra_val3_art, extra_val4, extra_val4_art, extra_val5, extra_val5_art) values('$_POST[artikelnr]','$_POST[artikel]','$_POST[leverantor]','$_POST[beskrivning]','$filename.jpg','$_POST[varugrupp]','$_POST[kund_pris]','$_POST[inkop_pris]','$_POST[v1]','$_POST[v1a]','$_POST[v2]','$_POST[v2a]','$_POST[v3]','$_POST[v3a]','$_POST[v4]','$_POST[v4a]','$_POST[v5]','$_POST[v5a]')", $link) or die(mysql_error());
		//mysql_close($link);
               	header("Location: artiklar_ny_tillagd.php");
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
	<form enctype="multipart/form-data" action="artiklar_ny.php" method="post">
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
	<tr><td>
	Extraval1:<br>
	<input type="text" name="v1"></td><td>
	Artikelnr Extraval1:<br>
	<input type="text" name="v1a"></td></tr>	
	<tr><td>Extraval2:<br>
	<input type="text" name="v2"></td><td>
	Artikelnr Extraval2:<br>
	<input type="text" name="v2a"></td></tr>
	<tr><td>Extraval3:<br>
	<input type="text" name="v3"></td><td>
	Artikelnr Extraval3:<br>
	<input type="text" name="v3a"></td></tr>
	<tr><td>Extraval4:<br>
	<input type="text" name="v4"></td><td>
	Artikelnr Extraval4:<br>
	<input type="text" name="v4a"></td></tr>
	<tr><td>Extraval5:<br>
	<input type="text" name="v5"></td><td>
	Artikelnr Extraval5:<br>
	<input type="text" name="v5a"></td></tr>
</table>
	<input type="submit" value="Lägg till i registret">
</form>
	</div>
	</div>
</body>
</html>



