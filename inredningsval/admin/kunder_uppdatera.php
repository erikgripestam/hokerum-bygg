<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databasen
include 'db_con.php';

$sql = "update inred_kunder set fornamn = '$_POST[fornamn]', efternamn = '$_POST[efternamn]', telefon = '$_POST[telefon]', epost = '$_POST[epost]', lght_hus = '$_POST[lght_hus]', sakerhet = '$_POST[sakerhet]', fornamn2 = '$_POST[fornamn2]', efternamn2 = '$_POST[efternamn2]', telefon2 = '$_POST[telefon2]', epost2 = '$_POST[epost2]', lght_nr = '$_POST[lght_nr]', lght_storlek = '$_POST[lght_storlek]' where id = $_GET[id]";
$result = mysql_query($sql);
header("Location: kunder_uppdaterad.php?fornamn=$_POST[fornamn]&efternamn=$_POST[efternamn]&kund=$_GET[id]");
?>
