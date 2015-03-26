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
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Leverantörer</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">

	<h2>Leverantörer</h2><br>
	<?php
	$sql = "select id, leverantor from inred_lev order by datum desc";
	$result = mysql_query($sql);
	while ($rad = mysql_fetch_row($result)) {
		echo "$rad[1] - <a href=\"lev_tabort.php?id=$rad[0]\">Tabort</a><br>";
	}
	echo "<br>";
	?>
	<form action="lev_ny.php" method="post">
	<input type="text" name="leverantor" placeholder="Lägg till ny leverantör"><br>
	<input type="submit" value="Lägg till">
	

	</div>
	</div>
</body>
</html>
