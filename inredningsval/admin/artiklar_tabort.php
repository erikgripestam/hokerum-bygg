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
$resultat = mysql_query("select bild, artikelnr from inred_artiklar_ny where id = $_GET[artikel]") or die(mysql_error());
$filnamn = mysql_fetch_row($resultat);

//Ta bort fil
unlink("../img/artiklar/$filnamn[0]");

//Ta bort i tabell
$resultat1 = mysql_query("delete from inred_artiklar_ny where visningsid = '$filnamn[1]'") or die(mysql_error());
$resultat2 = mysql_query("delete from inred_artiklar_ny where id = '$_GET[artikel]'") or die(mysql_error());


//Gå tillbaks
header("Location: artiklar2.php");
?>
