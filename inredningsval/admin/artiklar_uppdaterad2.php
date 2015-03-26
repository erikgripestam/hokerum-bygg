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
<meta http-equiv="REFRESH" content="3; http://www.hokerumbygg.se/inredningsval/admin/artiklar2.php?artikel=<?php echo"$_GET[id]";?>" />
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
	<h2>Artnr: <?php echo "$_GET[artikelnr] - $_GET[artikel]";?> är nu uppdaterad.<br> Du kommer skickas tillbaka till artikel-hanteringen inom några sekunder.</h2>

	</div>
	</div>
</body>
</html>




