<?php
//anslut till databasen
include 'db_con.php';

$sql = "update inred_temp set godkand_hb = 1, godkand = 1 where kundid = '$_GET[kund]'";
$result = mysql_query($sql);
header("Location: rapport2.php?kund=$_GET[kund]");
?>

