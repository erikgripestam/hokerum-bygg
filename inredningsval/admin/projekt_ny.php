<?php

session_start("inloggad");

if ($_SESSION['inloggad'] != 1) {

//Gå till inloggningssidan om administratör inte är inloggad

header("Location: login.php");

die();

}

//Anslut till databasen
include 'db_con.php';
//skriv ny kund till databasen
if (isset($_POST["projekt_nr"]) && !empty($_POST["projekt_nr"])) {
$nyttprojekt = mysql_query("insert into inred_projekt (projekt, projekt_nr) values('$_POST[projekt]','$_POST[projekt_nr]')", $link) or die(mysql_error());
               //mysql_close($link);
              header("Location: projekt.php");
} else {
	header("Location: projekt.php");
}
?>

