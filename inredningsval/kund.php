<?php
include('includes/lock.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval</title>
<link href="admin/layout.css" rel="stylesheet" type="text/css">
</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="img/logo.png"></td><td><h1>Inredningsval | Kontaktuppgifter</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">
<?php
if (isset($_GET['id'])) {
$sql = "select * from inred_kunder where id = '$login_session' limit 1";
$result = mysql_query($sql);
while ($rad= mysql_fetch_row($result)) {
	echo "<h2>Inloggad som $rad[2] $rad[3]</h2><br><input type=\"button\" value=\"Tillbaka\" onClick=\"history.go(-1)\"><br><br>
		
	<div class=\"kund_vald\"><form action=\"kund_uppdatera.php?id=$login_session\" method=\"post\">
		<table>
		<tr><td><b>Inloggning:</b></td></tr>
		<tr><td>$rad[17]</td></tr>
				<tr><td><b>Förnamn:</b></td><td><b>Förnamn:</b></td></tr>
				<tr><td><input type=\"text\" name=\"fornamn\" value=\"$rad[2]\"></td><td><input type=\"text\" name=\"fornamn2\" value=\"$rad[10]\"></td></tr>
				<tr><td><b>Efternamn:</b></td><td><b>Efternamn:</b></td></tr>
				<tr><td><input type=\"text\" name=\"efternamn\" value=\"$rad[3]\"></td><td><input type=\"text\" name=\"efternamn2\" value=\"$rad[11]\"></td></tr>
				<tr><td><b>Telefon:</b></td><td><b>Telefon:</b></td></tr>
			       	<tr><td><input type=\"text\" name=\"telefon\" value=\"$rad[4]\"></td><td><input type=\"text\" name=\"telefon2\" value=\"$rad[12]\"></td></tr>
				<tr><td><b>E-post:</b></td><td><b>E-post:</b></td></tr>
			       	<tr><td><input type=\"text\" name=\"epost\" value=\"$rad[5]\"></td><td><input type=\"text\" name=\"epost2\" value=\"$rad[13]\"></td></tr>
				<tr><td><b>Projekt:</b></td><td><b>Lght nr:</b></td></tr> 
				<tr><td>$rad[14]</td><td>$rad[15]</td></tr>
				<tr><td><b>Hus:</b></td><td><b>Storlek på lägenhet:</b></td></tr>
				<tr><td>$rad[6]</td><td>$rad[16] RoK</td></tr>
				<tr><td><input type=\"submit\" value=\"Spara ändringar\"></td><td><input type=\"button\" value=\"Avbryt\" onclick=\"window.location='inredningsval2.php';\"></td></tr></table></div>
				
				<div class=\"kund_vald\"><b>Lista på tillgängliga ritningar:</b><br><table>";
			$sql = "select * from inred_ritning where kundid = '$login_session' order by namn";
			//hämta resultat
			$result = mysql_query($sql);
			//skriv ut resultat
			while ($rad = mysql_fetch_row($result)) {
				echo "<tr><td><a href=\"pdf/$rad[3]\" target=\"_blank\">$rad[4]</a></td></tr>";
			}
			//slut på kund_vald
			echo "</table></div>";
	}
}
?>
	</div>
	</div>
</body>
</html>

