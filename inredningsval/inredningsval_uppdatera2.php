<?php
//anslut och kolla så att kund är inloggad
include 'includes/lock.php';
	if (empty($_POST['variant'])) {
		//lägg till ny post i tabellen om variant är vald
		$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$_POST[artikelid]', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
		$result = mysql_query($sql);
	} else {
		//lägg till ny post i tabellen om variant inte är vald
		$sql_pris = "select kund_pris from inred_artiklar_ny where artikelnr = '$_POST[variant]'";
		$result_pris = mysql_query($sql_pris);
			while ($rad_pris = mysql_Fetch_row($result_pris)) {
		$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$_POST[variant]', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$result_pris[0]'";
		$result = mysql_query($sql);
			}
	}
	if (!empty($_GET['varugrupp'])) {	
	//skicka kunden tillbaka till samma sida dom valde artikel på
		header("Location: inredningsval2.php?varugrupp=$_GET[varugrupp]");
	} else {
		header("Location: inredningsval2.php");
	}
?>

