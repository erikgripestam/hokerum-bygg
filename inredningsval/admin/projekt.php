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
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Projekt</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">

	<h2>Projekt</h2><br>
	<form action="projekt_ny.php" method="post">
	<b>Lägg till nytt projekt:</b><br>
	<input type="text" name="projekt" placeholder="Namn på projektet"><br>
	<input type="text" name="projekt_nr" placeholder="Projektnummer"><br>
	<input type="submit" value="Lägg till">
	</form>	<br>
	<b>Lista på alla projekt:</b><br>
	<?php
	$sql = "select id, projekt, projekt_nr from inred_projekt order by datum desc";
	$result = mysql_query($sql);
	while ($rad = mysql_fetch_row($result)) {
		echo "$rad[2] - $rad[1] - <a href=\"projekt_tabort.php?id=$rad[0]\">Tabort</a><br>";
	}
	echo "<br>";
	?>

	

	</div>
	</div>
</body>
</html>



