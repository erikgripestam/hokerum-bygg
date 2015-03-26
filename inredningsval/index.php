<?php
include('includes/lock.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<title>Hökerum Bygg | Inredningsval</title>
<link href="admin/layout.css" rel="stylesheet" type="text/css">
<meta http-equiv="REFRESH" content="0; http://www.hokerumbygg.se/inredningsval/inredningsval2.php" />
</head>
<body>
	<div id="head">
		<div id="head_logo">
		<table><tr><td><img src="img/logo.png"></td><td><h1>Inredningsval</h1></td></tr></table>
		</div>
	</div>
	<div id="holder">
	<div id="menu_cont">
<?php include 'meny.php'; ?>
	</div>
	<div id="content">
DENNA SIDAN SKALL ALDRIG VISAS!
<?php
$sql = "select * from inred_kunder where id = '$login_session' limit 1";
$result = mysql_query($sql);
while ($rad= mysql_fetch_row($result)) {
	echo "<h2>Inloggad som $rad[2] $rad[3]</h2>";
}
?>
	Inloggad som kund för att göra inredningsval!
	</div>
	</div>
</body>
</html>
