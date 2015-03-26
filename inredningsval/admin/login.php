<?php

if (isset($_POST['namn'])) {
	if ($_POST['namn'] == "hokerumbygg" and $_POST['losen'] == "boge2013") {

	session_start("inloggad");

	$_SESSION['inloggad'] = 1;

	//Gå till den skyddade sidan nedan om namnet och lösenordet är korrekt

	header("Location: index.php");

	die();

	} else {
		$fel = "<b>Fel användarnamn eller lösenord!</b> Var god försök igen.";
	}
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval | Inloggning</title>
<link href="layout.css" rel="stylesheet" type="text/css">
</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="../img/logo.png"></td><td><h1>Inredningsval | Inloggning för administratör</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
	</div>
	<div id="content">
<h2>Logga in för administration av inredningsval</h2><br>


<form action="login.php" method="post">

Användarnamn:<br>

<input type="text" name="namn"><br>

Lösenord:<br>

<input type="password" name="losen"><br><br>

<input type="submit" value="Logga in">

</form>
<br>
<?php
if (isset($fel)) {
	echo $fel;
}
?>
	</div>
	</div>
</body>
</html>

