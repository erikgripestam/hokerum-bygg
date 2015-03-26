<?php
//kolla om kund är inloggad och ansluter till databasen
include('includes/lock.php');

$sql = "update inred_temp set godkand = 1 where kundid = '$login_session'";
$result = mysql_query($sql);
header("Location: rapport.php");
?>
