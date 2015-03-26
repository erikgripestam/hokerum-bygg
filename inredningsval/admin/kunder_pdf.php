<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}
//Anslut till databsen
include 'db_con.php';
//Skapa ett unikt filnamn för bilden
$filename = md5(date("U"));

//Ladda upp bilden
if (isset($_POST['namn'])) {
if (@move_uploaded_file($_FILES['userfile']['tmp_name'], "../pdf/$filename.pdf")) {
       //Om uppladdningen fungerade
       if (file_exists("../pdf/$filename.pdf")) {
		//Lägg till i databasen
	       $resultat = mysql_query("insert into inred_ritning (kundid, fil, namn) values('$_GET[kund]','$filename.pdf','$_POST[namn]')", $link) or die(mysql_error());
//mysql_close($link);
header("Location: kunder.php?kund=$_GET[kund]");
       } 
}
}
?>
