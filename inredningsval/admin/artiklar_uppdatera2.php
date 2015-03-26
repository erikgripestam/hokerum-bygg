<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databasen
include 'db_con.php';
if (!empty($_POST["artikelnr"])) {
	//OM BILD SKALL BYTAS UT KÖR DENNA KODEN
	$sql_delete = "delete from inred_artiklar_ny where visningsid = '$_POST[artikelnr]'";
$result_delete = mysql_query($sql_delete);
	//Om uppladdningen fungerade
if (@move_uploaded_file($_FILES['userfile']['tmp_name'], "../img/artiklar/$filename.jpg")) {
//Om uppladdningen fungerade
       if (file_exists("../img/artiklar/$filename.jpg")) {
               //Lägg till i databasen
               $resultat = mysql_query("update inred_artiklar_ny set artikelnr = '$_POST[artikelnr]', artikel = '$_POST[artikel]', kund_pris = '$_POST[kund_pris]', inkop_pris = '$_POST[inkop_pris]', beskrivning = '$_POST[beskrivning]', leverantor = '$_POST[leverantor]', bild = '$filename.jpg' where id = '$_GET[id]'", $link) or die(mysql_error());
	       //mysql_close($link);
	       if (!empty($_POST["v1_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v1_artnr]','$_POST[v1_namn]','$_POST[v1_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
if (!empty($_POST["v2_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v2_artnr]','$_POST[v2_namn]','$_POST[v2_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
if (!empty($_POST["v3_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v3_artnr]','$_POST[v3_namn]','$_POST[v3_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
if (!empty($_POST["v4_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v4_artnr]','$_POST[v4_namn]','$_POST[v4_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
if (!empty($_POST["v5_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v5_artnr]','$_POST[v5_namn]','$_POST[v5_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
header("Location: artiklar_uppdaterad.php?artikelnr=$_POST[artikelnr]&artikel=$_POST[artikel]&id=$_GET[id]");
       }

} else {

$sql_delete = "delete from inred_artiklar_ny where visningsid = '$_POST[artikelnr]'";
$result_delete = mysql_query($sql_delete);

$sql = "update inred_artiklar_ny set artikelnr = '$_POST[artikelnr]', artikel = '$_POST[artikel]', kund_pris = '$_POST[kund_pris]', inkop_pris = '$_POST[inkop_pris]', beskrivning = '$_POST[beskrivning]', leverantor = '$_POST[leverantor]' where id = '$_GET[id]'";
$result = mysql_query($sql);

if (!empty($_POST["v1_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v1_artnr]','$_POST[v1_namn]','$_POST[v1_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
if (!empty($_POST["v2_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v2_artnr]','$_POST[v2_namn]','$_POST[v2_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
if (!empty($_POST["v3_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v3_artnr]','$_POST[v3_namn]','$_POST[v3_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
if (!empty($_POST["v4_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v4_artnr]','$_POST[v4_namn]','$_POST[v4_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
if (!empty($_POST["v5_namn"])) {
	$resultat_variant = mysql_query("insert into inred_artiklar_ny (artikelnr, artikel, kund_pris, visningsid) values('$_POST[v5_artnr]','$_POST[v5_namn]','$_POST[v5_pris]','$_POST[artikelnr]')", $link) or die(mysql_error());
}
//$sql_delete_2 = "delete from inred_artiklar_ny where visningsid != 'artikelnr'";
//$result_delete_2 = mysql_query($sql_delete_2);

header("Location: artiklar_uppdaterad.php?artikelnr=$_POST[artikelnr]&artikel=$_POST[artikel]&id=$_GET[id]");
}
	} else {
		header("Location: artiklar2.php?artikel=$_GET[id]&error=1");
}
?>
