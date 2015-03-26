<?php
include('db_con.php');
session_start();
$user_check=$_SESSION['login_user'];

$ses_sql=mysql_query("select inloggning, id from inred_kunder where inloggning='$user_check' ");

$row=mysql_fetch_array($ses_sql);

$login_session=$row['id'];

if(!isset($login_session))
{
header("Location: login.php");
}
?>
