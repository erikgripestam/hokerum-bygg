<?php
//anslut och kolla så att kund är inloggad
include 'includes/lock.php';
//kolla om det finns en befintlig post i tabellen för vald artikel utan kommentar eller k_pris
$sql = "select * from inred_temp where artikelid = '$_GET[id]' and kundid = '$login_session' and kommentar or k_pris = 0";
	$result = mysql_query($sql);
	if (mysql_num_rows($result) > 0) {
		//finns det en post redan så uppdatera informationen i den
		$sql = "update inred_temp set artikelid = '$_GET[id]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]' where kundid = '$login_session' and artikelid = '$_GET[id]'";
		$result = mysql_query($sql);
	} else {
		$sql = "insert into inred_temp set kundid = '$login_session', artikelid = '$_GET[id]', varugrupp = '$_GET[varugrupp]', antal = '$_POST[antal]', kommentar = '$_POST[kommentar]', k_pris = '$_POST[k_pris]'";
		$result = mysql_query($sql);
	}
	//Om extraval är satt lägg till med annat artnr och namn
	$sql = "select * from inred_artiklar where id = '$_GET[id]'";
	$result = mysql_query($sql);
	while ($rad = mysql_fetch_row($result)) {
		$variabel = $rad[9] || $rad[10] ||$rad[11] || $rad[12] || $rad[13] || $rad[14] || $rad[15] || $rad[16] || $rad[17] || $rad[18] || $rad[19];
		if (!empty($variabel)) {

		} else {

//Om extraval ej är satt lägg till ny post som vanligt
