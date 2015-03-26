<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}
include 'db_con.php';
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval | Administration</title>
<link href="layout.css" rel="stylesheet" type="text/css">
<link href="../includes/thickbox.css" rel="stylesheet" type="text/css">
</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Förhandsgranskning Inredningsval</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">
	<h2>Förhandsgranskning av hur inredningsvalet ser ut för kunden.</h2>

<?php
//definera varugrupper
$varugrupp = array(1 => "Dörrar och lister", 2 => "Golv och väggar", 3 => "Kakel och klinker", 4 => "Badrum", 5 => "Kök", 6 => "Vitvaror", 7 => "Belysning", 8 => "Uteplats och balkong", 9 => "Förvaring", 10 => "El", 11 => "Övrigt",);

if (isset($_GET['varugrupp'])) {
	echo "<form action=\"inredningsval.php?varugrupp=$_GET[varugrupp]\" method=\"post\">";
	$sql = "select * from inred_artiklar where varugrupp = '$_GET[varugrupp]' order by leverantor";
	$result = mysql_query($sql);
		while ($rad = mysql_fetch_row($result)) {
			echo "<div id=\"artikel\">
				<table>
				<tr><td colspan=\"2\"><b>$rad[3]</b></td></tr>
				<tr><td colspal=\"2\"><a href=\"../img/artiklar/$rad[8]\" class=\"thickbox\" rel=\"$rad[0]\"><img src=\"../img/artiklar/$rad[8]\" border=\"0\"></a></td></tr>
				<tr><td>Pris: $rad[5]</td></tr>
				<tr><td colspan=\"2\">" . nl2br($rad[7]) . "</td></tr></table></div>";
		}
	echo "</form>";

} else {
      	echo "<h2>Välj varugrupp för att göra dina inredningsval!</h2><br>";
	echo "<table class=\"inredningsval\" border=\"0\"><tr><td class=\"underline\"><b>Varugrupp:</b></td></tr>";
	foreach ($varugrupp as $varugrupper) {
		echo "<tr><td class=\"kantlinje\" width=\"300\"><a href=\"inredningsval.php?varugrupp=$varugrupper\">$varugrupper</a></td>";
		
       
	}
	echo "</table>";
}       
?>
	
	</div>
	</div>
</body>
</html>
