<?php
include("admin/db_con.php");
session_start();
if($_SERVER["REQUEST_METHOD"] == "POST")
{
// username and password sent from Form
$myusername=addslashes($_POST['username']);
$mypassword=addslashes($_POST['password']);

$sql="SELECT id FROM inred_kunder WHERE inloggning='$myusername' and sakerhet='$mypassword'";
$result=mysql_query($sql);
$row=mysql_fetch_array($result);
$active=$row['active'];
$count=mysql_num_rows($result);


// If result matched $myusername and $mypassword, table row must be 1 row
if($count==1)
{
session_register("myusername");
$_SESSION['login_user']=$myusername;

header("location: inredningsval2.php");
}
else
{
$error="Du har angett fel Användarnamn eller Lösenord, var god försök igen.";
}
}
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
		<table><tr><td><img src="img/logo.png"></td><td><h1>Inredningsval</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
	</div>
	<div id="content">
	<h2>Logga in för att göra ditt inredningsval</h2>
<form action="login.php" method="post">
<label>Användarnamn :</label><br>
<input type="text" name="username"/><br />
<label>Lösenord :</label><br>
<input type="password" name="password"/><br/><br>
<input type="submit" value="Logga in"/><br />
</form>
	</div>
	</div>
</body>
</html>
