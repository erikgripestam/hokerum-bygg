<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databasen
include 'db_con.php';
//Tabort kund ur databasen
$sql = "delete from inred_kunder where id = $_GET[kund]";
$result = mysql_query($sql);
header("Location: kunder.php");
?>
