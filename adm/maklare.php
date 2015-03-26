
<HTML>

<HEAD>

<TITLE>Lägenheter</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id, fileName){
	var form = document.deleteContent;
	form.id.value = id;
	form.dbTable.value="maklare";
	form.submit();

}

function doUpdate(id, projektId){

	var form = parent.document.maklare;
	form.reset();
	form.user.value=document.getElementById("user" + id).innerHTML;
	form.password.value=document.getElementById("password" + id).innerHTML;


	form.projektId.value=projektId;
	for(index = 0; index < form.sel_projektId.length; index++) {
	if(form.sel_projektId[index].value == form.projektId.value)
		 form.sel_projektId.selectedIndex = index;
	}


	
	
	form.update.value="1";
	form.id.value=id;
	parent.document.getElementById("action_button").innerHTML = "<< Uppdatera >>";
	form.sel_projektId.focus();
	parent.window.scrollTo(0,0);
}


</script>


</HEAD>

<BODY>

<?php

// Connecting, selecting database
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
    or die("Could not connect");

mysql_select_db("1312347")
    or die("Could not select database");

$update = $_POST["update"];
$id = $_POST["id"];
$newId = "";

if($update){
	$newId=$id;
	echo "<script> var update = '1'; </script>";
}else{
	$query = "SELECT MAX(id)+1 as newId FROM maklare";
	$result = mysql_query($query)
	or die("Query failed");
	while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
		$newId=$line[newId];
	}
	echo "<script> var update = '0'; </script>";
}

$projektId=$_POST["projektId"];
$user=$_POST["user"];
$password=$_POST["password"];
$md5_password = md5($password);



if ($user) {
	if($update == 0){
		$query = "Insert into maklare (projektId, user, password, id) values('$projektId', '$user', '$md5_password', '$newId')";
	}else{
		$query = "UPDATE maklare SET projektId = '$projektId', user = '$user', password = '$md5_password' WHERE id = '$id'";
	}


$result = mysql_query($query)
or die("Query failed");

}

?>


<table cellpadding="2" cellspacing="0" border="0" id="tbl">

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

$query2 = "SELECT id, namn FROM bostader order by id";
$result2 = mysql_query($query2)
or die("Query failed");


$query = "SELECT projektId, user, password, id FROM maklare order by projektId";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
$prevProjektId="";
$toggle="1";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
	$projektId=$line[projektId];

	if($prevProjektId != $projektId){
	 echo "<tr height='10'><td colspan='11'></td></tr>";
	 echo "<tr><td colspan=11 class='infoTextEmp'>";
	 while ($line2 = mysql_fetch_array($result2, MYSQL_ASSOC)) {
		if($line2[id] == $projektId){
			echo $line2[namn];
			break;
		}
	 }
	 echo "</td></tr>";
	 echo "<tr height='1'><td colspan='11' bgcolor='#666666'></td></tr>";

	echo "<tr>";
	echo "<td class='infoTextEmp' width='50'></td>";
	echo "<td class='infoTextEmp' width='200'>Användarnamn</td>";
	echo "<td class='infoTextEmp' width='200'>Lösenord</td>";
	echo "</tr>";


	 $prevProjektId="";
	}

	$prevProjektId=$line[projektId];

	if($toggle == "1"){
	echo "<tr bgcolor='#E9E9E9'>";
	$toggle="0";
	}else{
	echo "<tr>";
	$toggle="1";
	}
	echo "<td class='infoText'><a href=\"javascript:doDelete('$id');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id', '$projektId');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;</td>";
	echo "<td class='infoText'><span id='user$id'>$line[user]</span></td>";
	echo "<td class='infoText'><span id='password$id'>$line[password]</span></td>";
	echo "</tr>";

	echo "\n";
}


?>
</table>

<form action="deleteContent.php" method='post' name="deleteContent" target="deleteContentFrame">
<input type="hidden" name="id" value="">
<input type="hidden" name="dbTable" value="">
<input type="hidden" name="fileName" value="">
</form>

<iframe name="deleteContentFrame" id="deleteContentFrame" src="deleteContent.php" width="100%" height="0" frameborder="0"></iframe><br> 



</BODY>
<script>
	parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight + 1000);
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
	if(update == "1")
		parent.document.location.reload();
</script>
</HTML>