<?php
include('includes/lock.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval</title>
<link href="admin/layout.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" type="text/css" href="includes/thickbox.css">
	<script type="text/javascript" src="includes/jquery.js"></script>
	<script type="text/javascript" src="includes/thickbox.js"></script>
</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="img/logo.png"></td><td><h1>Inredningsval | 
		<?php 
			$sql = "select fornamn, efternamn from inred_kunder where id = '$login_session' limit 1"; 
			$result = mysql_query($sql); 
				while ($rad = mysql_fetch_row($result)) { 
					echo "$rad[0] $rad[1]"; 
				} 
		?>
</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">

<?php
$varugrupp = array(1 => "Dörrar och lister", 2 => "Golv och väggar", 3 => "Kakel och klinker", 4 => "Badrum", 5 => "Kök", 6 => "Vitvaror", 7 => "Belysning", 8 => "Uteplats och balkong", 9 => "Förvaring", 10 => "El", 11 => "Övrigt",);
if (isset($_GET['varugrupp'])) {
	echo "<form action=\"inredningsval2.php\" method=\"post\"><input type=\"button\" value=\"Tillbaka till listan på varugrupper\" onclick=\"history.go(-1)\"> - <input type=\"button\" value=\"Visa sammanställning av dina val\" onclick=\"window.location='rapport2.php'\"> - <input type=\"text\" name=\"sok\" placeholder=\"Sök bland alla artiklar\" size=\"25\"> <input type=\"submit\" value=\"Sök\"></form><br><hr height=\"1px\"><h2>Val utav $_GET[varugrupp]</h2>";
	echo "";
	$sql = "select * from inred_artiklar_ny LEFT OUTER JOIN inred_temp on inred_artiklar_ny.id = inred_temp.artikelid and inred_temp.kundid = '$login_session'  where inred_artiklar_ny.varugrupp = '$_GET[varugrupp]' group by inred_artiklar_ny.id order by inred_artiklar_ny.id";
	$result = mysql_query($sql);
		while ($rad = mysql_fetch_row($result)) {
			//om produkt är vald per session id rad12 skall vara rad 20 för att den skall matcha kundid i tabellen, men det behövs ej just nu.
			if ($login_session == "$rad[12]") {
				echo "
				<form action=\"inredningsval_uppdatera.php?varugrupp=$_GET[varugrupp]&id=$rad[0]\" method=\"post\">
				<div id=\"artikel_inred\">
				<table border=\"0\">
				<tr><td colspan=\"2\"><b>$rad[3]</b></td></tr>
				<tr><td colspal=\"2\"><a href=\"img/artiklar/$rad[8]\" class=\"thickbox\" rel=\"$rad[0]\"><img src=\"img/artiklar/$rad[8]\" border=\"0\"></a></td></tr>
				<tr><td colspan=\"2\">" . nl2br($rad[7]) . "</td></tr>
				<tr><td>Pris: $rad[5] Kr/st </td><td> <input type=\"text\" name=\"antal\" placeholder=\"Antal\" size=\"13\" value=\"$rad[17]\"></td></tr>
				<tr><td colspan=\"2\"><input type=\"text\" name=\"kommentar\" placeholder=\"Kommentar\" size=\"36\" value=\"$rad[15]\"></td></tr>
				<tr><td colspan=\"2\"><input type=\"text\" name=\"k_pris\" placeholder=\"Extra kostnad\" size=\"36\" value=\"$rad[16]\"></td></tr>
				<input type=\"hidden\" name=\"id\" value=\"$rad[0]\">
				<tr><td><input type=\"submit\" value=\"Uppdatera ditt val\"></td><td><input type=\"button\" value=\"Tabort val\" onClick=\"window.location='inredningsval_tabort.php?id=$rad[10]&varugrupp=$rad[14]'\"></td></tr>
				</table></div></form>";
			} else  {
				echo "
				<form action=\"inredningsval_uppdatera2.php?varugrupp=$_GET[varugrupp]&id=$rad[0]\" method=\"post\">	
				<div id=\"artikel_inred\">
				<table border=\"0\">
				<tr><td colspan=\"2\"><b>$rad[2] - $rad[3]</b></td></tr>
				<tr><td colspal=\"2\"><a href=\"img/artiklar/$rad[8]\" class=\"thickbox\" rel=\"$rad[0]\"><img src=\"img/artiklar/$rad[8]\" border=\"0\"></a></td></tr>
				<tr><td colspan=\"2\">" . nl2br($rad[7]) . "</td></tr>
				<tr><td colspan=\"2\">Pris: $rad[5] Kr/st </td></tr>";
				
				
				$sql_variant = "select id, artikelnr, artikel, kund_pris from inred_artiklar_ny where visningsid = '$rad[2]' order by artikel";
				$result_variant = mysql_query($sql_variant);
				$count = mysql_num_rows($result_variant);
				if ($count > 0) {
					echo "<tr><td>Variant:</td><td><select name=\"variant\" id=\"variant\"><option selected></option>";
					while ($rad_variant = mysql_fetch_row($result_variant)) {
						echo "<option value=\"$rad_variant[1]\">$rad_variant[2] - $rad_variant[3] Kr</option>
							";
					}
					echo "</select></td></tr>";
				}
				echo "
				<tr><td>Antal:</td><td> <input type=\"text\" name=\"antal\" placeholder=\"Antal\" size=\"13\"></td></tr>
				<tr><td>Kommentar(Special):</td><td><input type=\"text\" name=\"kommentar\" placeholder=\"Kommentar\" size=\"36\"></td></tr>
				<tr><td>Extrakostnad:</td><td><input type=\"text\" name=\"k_pris\" placeholder=\"Kr inkl moms\" size=\"36\"></td></tr>
				<input type=\"hidden\" name=\"artikelid\" value=\"$rad[2]\">
				<tr><td><input type=\"submit\" value=\"Välj denna produkt\"></td></tr>
				</table></div></form>";	
			}
			}
				
		
		
	echo "<div id=\"inredningsval_knappar\"><br><input type=\"button\" value=\"Tillbaka till listan på varugrupper\" onclick=\"history.go(-1)\"> - ";
	$next = $varugrupp[array_search($_GET["varugrupp"], $varugrupp) + 1];
	echo "<input type=\"button\" value=\"Gå vidare till nästa varugrupp\" onClick=\"window.location='inredningsval.php2?varugrupp=$next'\"> - ";
	echo"<input type=\"button\" value=\"Visa sammanställning av dina val\" onclick=\"window.location='rapport2.php'\"><br></div>";
} elseif (isset($_POST['sok'])) {
	//sök-fråga
	$sql = "select * from inred_artiklar_ny where artikelnr like '%$_POST[sok]%' or id like '%$_POST[sok]%' or artikel like '%$_POST[sok]%' or beskrivning like '%$_POST[sok]%' or leverantor like '%$_POST[sok]%' and visningsid = '' order by artikel";
	//hämta resultat
	$result = mysql_query($sql);
	//skriv ut resultat
	echo "<b>Sökresultat:</b><br><br>";
	while ($rad = mysql_fetch_row($result)) {
		
		echo "	<form action=\"inredningsval_uppdatera2.php?varugrupp=$_GET[varugrupp]&id=$rad[0]\" method=\"post\">	
				<div id=\"artikel_inred\">
				<table border=\"0\">
				<tr><td colspan=\"2\"><b>$rad[2] - $rad[3]</b></td></tr>
				<tr><td colspal=\"2\"><a href=\"img/artiklar/$rad[8]\" class=\"thickbox\" rel=\"$rad[0]\"><img src=\"img/artiklar/$rad[8]\" border=\"0\"></a></td></tr>
				<tr><td colspan=\"2\">" . nl2br($rad[7]) . "</td></tr>
				<tr><td colspan=\"2\">Pris: $rad[5] Kr/st </td></tr>";
				
				
				$sql_variant = "select id, artikelnr, artikel, kund_pris from inred_artiklar_ny where visningsid = '$rad[2]' order by artikel";
				$result_variant = mysql_query($sql_variant);
				$count = mysql_num_rows($result_variant);
				if ($count > 0) {
					echo "<tr><td>Variant:</td><td><select name=\"variant\" id=\"variant\"><option selected></option>";
					while ($rad_variant = mysql_fetch_row($result_variant)) {
						echo "<option value=\"$rad_variant[1]\">$rad_variant[2] - $rad_variant[3] Kr</option>
							";
					}
					echo "</select></td></tr>";
				}
				echo "
				<tr><td>Antal:</td><td> <input type=\"text\" name=\"antal\" placeholder=\"Antal\" size=\"13\"></td></tr>
				<tr><td>Kommentar(Special):</td><td><input type=\"text\" name=\"kommentar\" placeholder=\"Kommentar\" size=\"36\"></td></tr>
				<tr><td>Extrakostnad:</td><td><input type=\"text\" name=\"k_pris\" placeholder=\"Kr inkl moms\" size=\"36\"></td></tr>
				<input type=\"hidden\" name=\"artikelid\" value=\"$rad[2]\">
				<tr><td><input type=\"submit\" value=\"Välj denna produkt\"></td></tr>
				</table></div></form>";
		
		}
} else {
	echo "<h2>Välj varugrupp för att göra dina inredningsval!</h2>
		<form action=\"inredningsval2.php\" method=\"post\">
<input type=\"text\" name=\"sok\" placeholder=\"Sök bland alla artiklar\" size=\"25\"> <input type=\"submit\" value=\"Sök\">
</form>
		<p>Du kan när som helst, innan du godkännt din sammanställning av val, gå tillbaka till en redan vald varugrupp och ändra ditt val.</p>";
	echo "<table class=\"inredningsval\" border=\"0\"><tr><td class=\"underline\"><b>Varugrupp:</b></td><td class=\"underline\"><b>Val gjort:</b></td></tr>";
	foreach ($varugrupp as $varugrupper) {
		echo "<tr><td class=\"kantlinje\" width=\"300\"><a href=\"inredningsval2.php?varugrupp=$varugrupper\">$varugrupper</a></td>";
		$sql = "select * from inred_temp where kundid = '$login_session' and varugrupp = '$varugrupper'";
		$result = mysql_query($sql);
		if (mysql_num_rows($result) > 0) {
			echo "<td class=\"kantlinje\"><font color=\"green\">JA</font></td></tr>";
		} else {
			echo "<td class=\"kantlinje\"><font color=\"red\">NEJ</font></td></tr>";
	}
       
	}
	echo "</table><br>";
	
	echo "<input type=\"button\" value=\"Visa sammanställning av dina val\" onclick=\"window.location='rapport2.php'\">";
}	
?>
	</div>
	</div>
</body>
</html>

