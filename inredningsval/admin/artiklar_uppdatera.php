<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databasen
include 'db_con.php';

$sql = "update inred_artiklar set 
	artikelnr = '$_POST[artikelnr]', 
	artikel = '$_POST[artikel]', 
	kund_pris = '$_POST[kund_pris]', 
	inkop_pris = '$_POST[inkop_pris]', 
	beskrivning = '$_POST[beskrivning]', 
	leverantor = '$_POST[leverantor]', 
	extra_val1 = '$_POST[v1]', 
	extra_val1_art = '$_POST[v1a]', 
	extra_val2 = '$_POST[v2]', 
	extra_val2_art = '$_POST[v2a]', 
	extra_val3 = '$_POST[v3]', 
	extra_val3_art = '$_POST[v3a]', 
	extra_val4 = '$_POST[v4]', 
	extra_val4_art = '$_POST[v4a]', 
	extra_val5 = '$_POST[v5]', 
	extra_val5_art = '$_POST[v5a]' 
	where id = $_GET[id]";
$result = mysql_query($sql);
header("Location: artiklar_uppdaterad.php?artikelnr=$_POST[artikelnr]&artikel=$_POST[artikel]&id=$_GET[id]");
?>

