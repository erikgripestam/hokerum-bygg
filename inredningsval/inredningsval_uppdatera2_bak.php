<?php
//anslut och kolla så att kund är inloggad
include 'includes/lock.php';
//kolla om extra_val är valt i inredningsval.php
if (isset($_POST['extra_val'])) {
//om det är valt, hämta all information om artikeln
	$sql = "select * from inred_artiklar where id = '$_POST[id]'";
	$result = mysql_query($sql);
	while ($rad = mysql_fetch_Row($result)) {
		if (empty($_POST['extra_val'])) {
				$artikel = $rad[3];
				$artikelnr = $rad[2];

								$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
				$result = mysql_query($sql);
				echo " INGET EXTRAVAL insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
			} elseif ($_POST['extra_val'] == $rad[10]) {
				$artikel = $rad[10];
				$artikelnr = $rad[11];
				$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
				$result = mysql_query($sql);
				echo "Val1 insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
			} elseif ($_POST['extra_val'] == $rad[12]) {
				$artikel = $rad[12];
				$artikelnr = $rad[13];

								$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
				$result = mysql_query($sql);
				echo " Val2 insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
			} elseif ($_POST['extra_val'] == $rad[14]) {
				$artikel = $rad[14];
				$artikelnr = $rad[15];

								$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
				$result = mysql_query($sql);
				echo " val3 insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
			} elseif ($_POST['extra_val'] == $rad[16]) {
				$artikel = $rad[16];
				$artikelnr = $rad[17];

								$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
				$result = mysql_query($sql);
				echo " val4 insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
			} elseif ($_POST['extra_val'] == $rad[18]) {
				$artikel = $rad[18];
				$artikelnr = $rad[19];

								$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
				$result = mysql_query($sql);
				echo " val5 insert into inred_temp set kundid = '$login_session', artikelid = '$artikelnr', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
			} 
		}	
}
	//kolla om det finns en post i tabellen med vald varugrupp
#	if (mysql_num_rows($result) > 0) {
#		//finns det ingen post redan så lägg till ny
#		$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$_GET[id]', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
#		$result = mysql_query($sql);
#	} else {
#		//finns det en post redan så uppdatera informationen i den
#		$sql = "update inred_temp set artikelid = '$_GET[id]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]' where kundid = '$login_session' and artikelid = '$_GET[id]'";
#		$result = mysql_query($sql);
#	}
#		
#	//skicka kunden tillbaka till samma sida dom valde artikel på
#	header("Location: rapport.php");
?>


