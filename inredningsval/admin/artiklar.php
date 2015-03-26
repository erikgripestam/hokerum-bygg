<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}
//anslut till databasen
include 'db_con.php';
//definera varugrupper
$varugrupp = array(1 => "Dörrar och lister", 2 => "Golv och väggar", 3 => "Kakel och klinker", 4 => "Badrum", 5 => "Kök", 6 => "Vitvaror", 7 => "Belysning", 8 => "Uteplats och balkong", 9 => "Förvaring", 10 => "El", 11 => "Övrigt",);
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval</title>
<link href="layout.css" rel="stylesheet" type="text/css">
<script>
function goBack()
  {
  window.history.back()
  }
</script>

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

	<form action="artiklar.php" method="post">
	<input type="button" value="Lägg till ny artikel" onclick="window.location='artiklar_ny.php';"> - <input type="button" value="Visa listan med varugrupper" onclick="window.location='artiklar.php';"> - <input type="button" value="Visa lista med alla artiklar" onclick="window.location='artiklar.php?alla=1';"> - <input type="text" name="sok" placeholder="Sök bland alla artiklar" size="25"> <input type="submit" value="Sök"></form><br><br>
	<?php
	if (isset($_POST['sok'])) {
	//sök-fråga
	$sql = "select * from inred_artiklar where artikelnr like '%$_POST[sok]%' or id like '%$_POST[sok]%' or artikel like '%$_POST[sok]%' or beskrivning like '%$_POST[sok]%' or leverantor like '%$_POST[sok]%' or extra_val1 like '%$_POST[sok]%' or extra_val1_art like '%$_POST[sok]%' or extra_val2 like '%$_POST[sok]%' or extra_val2_art like '%$_POST[sok]%' or extra_val3 like '%$_POST[sok]%' or extra_val3_art like '%$_POST[sok]%' or extra_val4 like '%$_POST[sok]%' or extra_val4_art like '%$_POST[sok]%' or extra_val5 like '%$_POST[sok]%' or extra_val5_art like '%$_POST[sok]%' order by artikel";
	//hämta resultat
	$result = mysql_query($sql);
	//skriv ut resultat
	echo "<b>Sökresultat:</b><br><br>";
	while ($rad = mysql_fetch_row($result)) {
		echo "	<div id=\"artikel_alla\">
			<b>Art.nr:</b> <a href=\"artiklar.php?artikel=$rad[0]\">$rad[2]</a><br>
			<b>Artikel:</b> <a href=\"artiklar.php?artikel=$rad[0]\">$rad[3]</a><br>
			<b>Varugrupp:</b><a href=\"artiklar.php?varugrupp=$rad[4]\">$rad[4]</a><br>
			<img src=\"../img/artiklar/$rad[8]\"><br>
			<b>Beskrivning:</b><br>" . nl2br($rad[7]) . "<br>
			<b>Kund-pris:</b> $rad[5]<br>
			<b>Inköps-pris:</b> $rad[6]</div>";
	}
	}	
			//Visa information om vald artikel efter sökning nedan
elseif (isset($_GET['artikel'])) {
		$sql = "select * from inred_artiklar where id = '$_GET[artikel]' limit 1";
	//hämta resultat
	$result = mysql_query($sql);
	//skriv ut resultat
		while ($rad = mysql_fetch_row($result)) {
			echo "	<input type=\"button\" value=\"Tillbaka\" onclick=\"goBack()\">
				<form action=\"artiklar_uppdatera.php?id=$rad[0]\" method=\"post\">
				<b>Artikelnr:</b><br>
				<input type=\"text\" name=\"artikelnr\" value=\"$rad[2]\"><br>
				<b>Artikel:</b><br>
				<input type=\"text\" name=\"artikel\" value=\"$rad[3]\"><br>
				<b>Leverantör:</b><br>
				<select name=\"leverantor\" id=\"leverantor\">
				<option>$rad[9]</option>";
				$sql2 = "select leverantor from inred_lev order by leverantor asc";
				$result2 = mysql_query($sql2);
				while ($rad2 = mysql_fetch_row($result2)) {
					echo "<option>$rad2[0]</option>";
				}

				echo "
				</select><br>
				<b>Varugrupp:</b> $rad[4]<br>
				<img src=\"../img/artiklar/$rad[8]\" height=\"200\"><br>
				<b>Beskrivning:</b><br>
				<textarea name=\"beskrivning\" id=\"beskrivning\" cols=\"34\" rows=\"7\">$rad[7]</textarea><br>
				<b>Kund-pris:</b><br>
			       	<input type=\"text\" name=\"kund_pris\" value=\"$rad[5]\"><br>
				<b>Inköps-pris:</b><br> 
				<input type=\"text\" name=\"inkop_pris\" value=\"$rad[6]\"><br>
				<table><tr><td>
				<b>Extraval1:<br>
				<input type=\"text\" name=\"v1\" value=\"$rad[10]\"></td><td>
				<b>Artikelnr Extraval1:</b><br>
				<input type=\"text\" name=\"v1a\" value=\"$rad[11]\"></td></tr>	
				<tr><td><b>Extraval2:</b><br>
				<input type=\"text\" name=\"v2\" value=\"$rad[12]\"></td><td>
				<b>Artikelnr Extraval2:</b><br>
				<input type=\"text\" name=\"v2a\" value=\"$rad[13]\"></td></tr>
				<tr><td><b>Extraval3:</b><br>
				<input type=\"text\" name=\"v3\" value=\"$rad[14]\"></td><td>
				<b>Artikelnr Extraval3:</b><br>
				<input type=\"text\" name=\"v3a\" value=\"$rad[15]\"></td></tr>
				<tr><td><b>Extraval4:</b><br>
				<input type=\"text\" name=\"v4\" value=\"$rad[16]\"></td><td>
				<b>Artikelnr Extraval4:</b><br>
				<input type=\"text\" name=\"v4a\" value=\"$rad[17]\"></td></tr>
				<tr><td><b>Extraval5:</b><br>
				<input type=\"text\" name=\"v5\" value=\"$rad[18]\"></td><td>
				<b>Artikelnr Extraval5:</b><br>
				<input type=\"text\" name=\"v5a\" value=\"$rad[19]\"></td></tr></table>
				<table><tr><td><input type=\"submit\" value=\"Spara ändringar\"></form></td><td> - </td><td><input type=\"button\" value=\"Tabort artikel ur registret\" onclick=\"window.location='artiklar_verifiera_tabort.php?artikel=$rad[0]';\"></td>";
	}
       } elseif (isset($_GET['alla'])) {
	//Visa alla artiklar
	$sql = "select * from inred_artiklar order by artikel";
	//hämta resultat
	$result = mysql_query($sql);
	//skriv ut resultat
	echo "<b>Visar alla artiklar:</b><br>";
		while ($rad = mysql_fetch_row($result)) {
		echo "	<div id=\"artikel_alla\"><b>Art.nr:</b> <a href=\"artiklar.php?artikel=$rad[0]\">$rad[2]</a><br>
			<b>Artikel:</b> <a href=\"artiklar.php?artikel=$rad[0]\">$rad[3]</a><br>
			<b>Varugrupp:</b> $rad[4]<br>
			<img src=\"../img/artiklar/$rad[8]\"><br>
			<b>Beskrivning:</b><br>" . nl2br($rad[7]) . "<br>
			<b>Kund-pris:</b> $rad[5]<br>
			<b>Inköps-pris:</b> $rad[6]</div>";
	}
       } elseif (isset($_GET['varugrupp'])) {
	       //visa artiklar per vald varugrupp
     		 $sql = "select * from inred_artiklar where varugrupp = '$_GET[varugrupp]' order by artikel asc";
		//hämta resultat
		$result = mysql_query($sql);
		 //skriv ut resultat
		echo "<input type=\"button\" value=\"Tillbaka\" onclick=\"history.go(-1)\"><br>";
		echo "<b>Visar alla artiklar i varugruppen $_GET[varugrupp]:</b><br><br>";
			while ($rad = mysql_fetch_row($result)) {
			echo "	<div id=\"artikel\"><b>Art.nr:</b> <a href=\"artiklar.php?artikel=$rad[0]\">$rad[2]</a><br>
				<b>Artikel:</b> <a href=\"artiklar.php?artikel=$rad[0]\">$rad[3]</a><br>
				<img src=\"../img/artiklar/$rad[8]\"><br>
				<b>Beskrivning:</b><br>" . nl2br($rad[7]) . "<br></div>";
		}
      
      
       } else {
	       //visa varugrupper direkt när man kommer in på artiklar-sidan
	       echo "<table class=\"inredningsval\" border=\"0\"><tr><td class=\"underline\"><b>Visa artiklar per varugrupp:</b></td></tr>";
	       foreach ($varugrupp as $varugrupper) {
		       echo "<tr><td class=\"kantlinje\" width=\"250\"><a href=\"artiklar.php?varugrupp=$varugrupper\">$varugrupper</a></td></tr>";
	       }
	       echo "</table>";
       }
           
   
	
?>	

	</div>
	</div>
</body>
</html>


