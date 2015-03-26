
<HTML>

<HEAD>

<TITLE>Lägenheter</TITLE>
<link href="../../styles.css" rel="stylesheet" type="text/css">

</HEAD>

<script>

function setContentHeight(h){
	document.getElementById("contentFrame").style.height = h + 150;
}

function submitForm(){
	var form = document.lagenheter;

	var index = form.sel_status.selectedIndex;
	var status = form.sel_status.options[index].value;
	form.status.value = status;

	form.submit();
}
</script>


<BODY>

<?php
$host="mysql-hosting.webhosting.telia.com"; // Host name 
$username="1312347"; // Mysql username 
$password="H56bGy7"; // Mysql password 
$db_name="1312347"; // Database name 
$tbl_name="maklare"; // Table name 
$userprojektId = ",";

// Connect to server and select databse.
mysql_connect("$host", "$username", "$password")or die("cannot connect"); 
mysql_select_db("$db_name")or die("cannot select DB");

// username and password sent from form 
$myusername=$_POST['user']; 
$mypassword=$_POST['password']; 

$sql="SELECT * FROM $tbl_name WHERE user='$myusername' and password='".md5($mypassword)."'";
$result=mysql_query($sql);


while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
$userprojektId = $userprojektId.",$line[projektId]";
}
$userprojektId = $userprojektId.",";

// Mysql_num_row is counting table row
$count=mysql_num_rows($result);

// If result matched $myusername and $mypassword, table row must be 1 row

if($count>=1){
// Register $myusername, $mypassword and redirect to file "login_success.php"
session_register("myusername");
session_register("mypassword"); 

echo "<table border='0' bgcolor='#000000' cellpadding='0' cellspacing='0' width='640'>";
	echo "<tr>";
		echo "<td width='100%'>";
			echo "<table border='0' bgcolor='#ffffff' cellpadding='4' cellspacing='0' width='640' rules='none'>";
			  echo "<tr>";
				echo "<td class='infoTextEmp'>Uppdatera status lägenheter</td>";
			  echo "</tr>";
    		   echo "<tr VALIGN='TOP'>";
					echo "<td width=550 class='infoText'>";
					echo "Uppdatera status genom att klicka på <img src='../adm/update.jpg'> för den lägenhet du vill uppdatera, ändra status i formuläret och klicka på 'Uppdatera'.";
					echo "</td>";
			   echo "</tr>";
			echo "</table>";
			echo "</td>";
		echo "</tr>";
	echo "</table>";

echo "<form enctype='multipart/form-data' action='lagenheterMaklare.php' method='post' name='lagenheter' target='contentFrame'>";
echo "<input type='hidden' name='userprojektId' value='$userprojektId'>";
echo "<table>";
echo "<tr><td align='right' class='infoText'>Projekt:</td><td align='left' class='infoText'>";
echo "<select name='sel_projektId' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'>";

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

$query2 = "SELECT id, namn FROM bostader where status <> '3 Slutsålt'";
$result2 = mysql_query($query2)
or die("Query failed");
while ($line2 = mysql_fetch_array($result2, MYSQL_ASSOC)) {
	$projId=$line2[id];
	if(strpos($userprojektId ,",".$projId. ",") >= 1){
	//if ($projId == $userprojektId){
		echo "<option value='$line2[id]'>$line2[namn]</option>";
	}
}

echo "</select>";
echo "<input type='hidden' name='projektId' size='10'></td></tr>";
echo "<tr><td align='right' class='infoText'>Lägenhetsnummer:</td><td align='left'><input type='text' name='lghNr' size='60' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'></td></tr>";
echo "<tr><td align='right' class='infoText'>Våningplan:</td><td align='left'><input type='text' name='vaning' size='60' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'></td></tr>";
echo "<tr><td align='right' class='infoText'>Antal rum:</td><td align='left'><input type='text' name='rum' size='60' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'></td></tr>";
echo "<tr><td align='right' class='infoText'>Storlek:</td><td align='left'><input type='text' name='storlek' size='60' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'></td></tr>";
echo "<tr><td align='right' class='infoText'>Insats:</td><td align='left'><input type='text' name='insats' size='60' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'></td></tr>";
echo "<tr><td align='right' class='infoText'>Månadsavgift:</td><td align='left'><input type='text' name='manadsavgift' size='60' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'></td></tr>";
echo "<tr><td align='right' class='infoText'>Balkong kvm:</td><td align='left'><input type='text' name='balkong' size='60' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'></td></tr>";
echo "<tr><td align='right' class='infoText'>Övrigt:</td><td align='left'><input type='text' name='ovrigt' size='60' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'></td></tr>";
echo "<tr><td align='right' class='infoText'>Status:</td><td align='left' class='infoText'>";
echo "<select name='sel_status'>";
echo "<option value='Ledig'>Ledig</option>";
echo "<option value='Reserverad'>Reserverad</option>";
echo "<option value='Bokad'>Bokad</option>";
echo "<option value='Såld'>Såld</option>";
echo "</select><input type='hidden' name='status' size='10'></td></tr>";
echo "<tr><td align='right' class='infoText'>Planlösning (jpg/pdf):</td><td align='left' class='infoText'> <INPUT TYPE='file' NAME='userfile' readonly='readonly' style='background: #F1F1F1;color: #A1A1A1;'></td></tr>";
echo "<tr><td colspan='2' align='middle'><a href='javascript:submitForm();' class='button' id='action_button'></a></td></tr>";
echo "</table>";
echo "<input type='hidden' name='update' value='0'>";
echo "<input type='hidden' name='id' value=''>";
echo "</form>";

echo "<iframe name='contentFrame' id='contentFrame' src='lagenheterMaklare.php' width='100%' height='80%' frameborder='0'></iframe><br> ";

echo "<script>";
echo "document.lagenheter.sel_status.focus();";
echo "submitForm();";
echo "</script>";



}else {
echo "<span class='infoText'>Felaktig inloggning. Försök igen.</span>";
}



?>


<script>
//	parent.parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight + 1000);
//	parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight+1000);
	parent.setContentHeight(4000);
//	if(update == "1")
//		parent.document.location.reload();
</script>







</BODY>
</HTML>