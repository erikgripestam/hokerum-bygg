<?php
//kolla om kund är inloggad och ansluter till databasen
include('includes/lock.php');

$sql = "update inred_kunder set fornamn = '$_POST[fornamn]', efternamn = '$_POST[efternamn]', telefon = '$_POST[telefon]', epost = '$_POST[epost]', fornamn2 = '$_POST[fornamn2]', efternamn2 = '$_POST[efternamn2]', telefon2 = '$_POST[telefon2]', epost2 = '$_POST[epost2]', where id = $_GET[id]";
$result = mysql_query($sql);
header("Location: kund_uppdaterad.php");
?>



