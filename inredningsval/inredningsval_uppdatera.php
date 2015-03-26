<?php
//anslut och kolla så att kund är inloggad
include 'includes/lock.php';
	$sql = "select * from inred_temp where artikelid = '$_GET[id]' and kundid = '$login_session' and varugrupp = '$_GET[varugrupp]'";
	$result = mysql_query($sql);
	//kolla om det finns en post i tabellen med vald varugrupp
	if (mysql_num_rows($result) == 0) {
		//finns det ingen post redan så lägg till ny
		$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$_GET[id]', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
		$result = mysql_query($sql);
	} else {
		//finns det en post redan så uppdatera informationen i den
		$sql = "update inred_temp set artikelid = '$_GET[id]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]' where kundid = '$login_session' and artikelid = '$_GET[id]'";
		$result = mysql_query($sql);
	}
		
	//skicka kunden tillbaka till samma sida dom valde artikel på
	header("Location: inredningsval.php?varugrupp=$_GET[varugrupp]");
?>
