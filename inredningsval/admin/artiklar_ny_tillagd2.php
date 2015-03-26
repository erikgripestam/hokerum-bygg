<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval | Ny Artikel</title>
<link href="layout.css" rel="stylesheet" type="text/css">
<meta http-equiv="REFRESH" content="5; http://www.hokerumbygg.se/inredningsval/admin/artiklar_ny2.php" /> 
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
	<h2>Ny artikel tillagd i databasen. Du kommer skickas tillbaka till artikelhanteringen inom 5 sekunder.</h2>

	
	</div>
	</div>
</body>
</html>





