<?php
//kolla så att användare är inloggad och anslut till databasen
include 'includes/lock.php';
//Tabort kund ur databasen
$sql = "delete from inred_temp where id = $_GET[id]";
$result = mysql_query($sql);
header("Location: inredningsval.php?varugrupp=$_GET[varugrupp]");
?>
