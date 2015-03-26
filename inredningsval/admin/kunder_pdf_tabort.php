<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databasen
include 'db_con.php';
//Hämta filnamn
$resultat = mysql_query("select fil from inred_ritning where id = $_GET[id]") or die(mysql_error());
$filnamn = mysql_fetch_row($resultat);

//Ta bort fil
unlink("../pdf/$filnamn[0]");

//Ta bort i tabell
$resultat = mysql_query("delete from inred_ritning where id = $_GET[id]") or die(mysql_error());
header("Location: kunder.php?kund=$_GET[kund]");
?>
