<?php
session_start();
unset($_SESSION["inloggad"]);
header("Location: index.php");
?>
