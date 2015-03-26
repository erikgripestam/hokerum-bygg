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
if (isset($_POST['leverantor'])) {
$nykund = mysql_query("insert into inred_lev (leverantor) values('$_POST[leverantor]')", $link) or die(mysql_error());
               //mysql_close($link);
              header("Location: lev.php");
}
?>
