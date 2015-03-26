<?php
//kolla så att användare är inloggad och anslut till databasen
include 'db_con.php';
//Tabort kund ur databasen
$sql = "delete from inred_temp where id = '$_GET[id]'";
$result = mysql_query($sql);
header("Location: rapport2.php?kund=$_GET[kund]");
?>
