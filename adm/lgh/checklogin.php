
<HTML>

<HEAD>

<TITLE>Check Login</TITLE>
<link href="../../styles.css" rel="stylesheet" type="text/css">

</HEAD>


<BODY>

<?php
$host="mysql-hosting.webhosting.telia.com"; // Host name 
$username="1312347"; // Mysql username 
$password="H56bGy7"; // Mysql password 
$db_name="1312347"; // Database name 
$tbl_name="maklare"; // Table name 

// Connect to server and select databse.
mysql_connect("$host", "$username", "$password")or die("cannot connect"); 
mysql_select_db("$db_name")or die("cannot select DB");

// username and password sent from form 
$myusername=$_POST['user']; 
$mypassword=$_POST['password']; 

$sql="SELECT * FROM $tbl_name WHERE user='$myusername' and password='".md5($mypassword)."'";
$result=mysql_query($sql);

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
echo "<br><br><br>";
echo "$line[id]<br>";
echo "$line[user]<br>";
echo "$line[password]<br>";
echo "$line[projektId]<br>";
}

// Mysql_num_row is counting table row
$count=mysql_num_rows($result);

// If result matched $myusername and $mypassword, table row must be 1 row

if($count>=1){
// Register $myusername, $mypassword and redirect to file "login_success.php"
session_register("myusername");
session_register("mypassword"); 
//echo "Du är inloggad";
header("location:addLagenheterMaklare.php");
}
else {
echo "Fel användarnamn försök igen";
}



?>



</BODY>
</HTML>