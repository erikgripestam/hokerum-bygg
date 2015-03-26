
<HTML>

<HEAD>

<TITLE>Ledigt</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id, fileName){

	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/personal/" + fileName;
	form.dbTable.value="personal";
	form.submit();

}

function doUpdate(id, avd){

	var form = parent.document.personal;
	form.reset();

	form.namn.value=document.getElementById("namn" + id).innerHTML;
	form.titel.value=document.getElementById("titel" + id).innerHTML;
	form.tel.value=document.getElementById("tel" + id).innerHTML;
	form.mobil.value=document.getElementById("mobil" + id).innerHTML;
	form.mailadress.value=document.getElementById("mailadress" + id).innerHTML;
	
	form.avdelning.value=avd;
	for(index = 0; index < form.sel_avdelning.length; index++) {
	if(form.sel_avdelning[index].value == form.avdelning.value)
		 form.sel_avdelning.selectedIndex = index;
	}

	form.update.value="1";
	form.id.value=id;
	parent.document.getElementById("action_button").innerHTML = "<< Uppdatera >>";
	form.namn.focus();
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
$path = "../bilder/personal/";
$max_size = 100000;
$newId = "";
$bild = "";
$fileType="";

if($update){
	$newId=$id;
	echo "<script> var update = '1'; </script>";
}else{
	$query = "SELECT MAX(id)+1 as newId FROM personal";
	$result = mysql_query($query)
	or die("Query failed");
	while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
		$newId=$line[newId];
	}
	echo "<script> var update = '0'; </script>";
}



if (is_uploaded_file($_FILES['userfile']['tmp_name'])) {
	if ($_FILES['userfile']['size']>$max_size) { echo "Filen är för stor. Peka ut en ny och försök igen.<br>\n"; exit; }
	if ($_FILES['userfile']['type']=="image/gif") {$fileType=".gif";}
	else if ($_FILES['userfile']['type']=="image/pjpeg") {$fileType=".jpg";}
	else if ($_FILES['userfile']['type']=="image/jpeg") {$fileType=".jpg";}
	if (($_FILES['userfile']['type']=="image/gif") || ($_FILES['userfile']['type']=="image/pjpeg") || ($_FILES['userfile']['type']=="image/jpeg")) {
		$res = move_uploaded_file($_FILES["userfile"]["tmp_name"], $path . $newId . $fileType);
		if (!$res) { echo "upload of file failed!<br>\n"; exit; }
		else{$bild = $newId . $fileType;}
		//$res = rename($path . $_FILES['userfile']['name'], $path . $newId . $fileType);
		//if (!$res) { echo "rename of file failed!<br>\n"; exit; }
	} else { echo "Wrong file type<br>\n"; exit; }
}


$namn=$_POST["namn"];
$titel=$_POST["titel"];
$tel=$_POST["tel"];
$mobil=$_POST["mobil"];
$mailadress=$_POST["mailadress"];
$avdelning=$_POST["avdelning"];

//print "$typ, $titel, $tel, $mobil, $mailadress, $avdelning, $bild";

if ($namn) {
	if($update == 0){
		$query = "Insert into personal (namn, titel, tel, mobil, mailadress, avdelning, bild, id) values('$namn', '$titel', '$tel', '$mobil', '$mailadress', '$avdelning', '$bild', '$newId')";
	}else{
		if($bild){
			$query = "UPDATE personal SET namn = '$namn', titel = '$titel', tel = '$tel', mobil = '$mobil', mailadress = '$mailadress', avdelning = '$avdelning', bild = '$bild' WHERE id = '$id'";
		}else{
			$query = "UPDATE personal SET namn = '$namn', titel = '$titel', tel = '$tel', mobil = '$mobil', mailadress = '$mailadress', avdelning = '$avdelning' WHERE id = '$id'";
		}
	}
	$result = mysql_query($query)
	or die("Query failed");
}

?>


<table cellpadding="2" cellspacing="0" border="0"  id="tbl">

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT namn, titel, tel, mobil, mailadress, avdelning, bild, id FROM personal order by avdelning, id";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
$toggle = 0;
$prevAvdelning = "";
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
	$avdelning=$line[avdelning];

	if($prevAvdelning != $avdelning){
	 echo "<tr height='20'><td colspan='5'></td></tr>";
	 echo "<tr><td colspan='5' class='infoTextEmp'>$avdelning</td></tr>";
	 echo "<tr height='1'><td colspan='5' bgcolor='#666666'></td></tr>";
	 $toggle = 0;
	}
	$prevAvdelning=$line[avdelning];

	if ($toggle == 0){
		echo "<tr>";
	}
		echo "<td class='infoText'><a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id', '$avdelning');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;<br><img src='../bilder/personal/$line[bild]' width='70'></td>";
		echo "<td class='infoText'>";
		echo "<b><span id='namn$id'>$line[namn]</span></b>";
		echo "<br><span id='titel$id'>$line[titel]</span>";
		echo "<br><span id='tel$id'>$line[tel]</span>";
		echo "<br><span id='mobil$id'>$line[mobil]</span>";
		echo "<br><span id='mailadress$id'>$line[mailadress]</span>";

		echo "</td>";
	if ($toggle == 1){
		echo "</tr>";
		//echo "<tr height='1'>";
		//echo "<td colspan='5' bgcolor='#666666'>";
		//echo "</tr>";
		$toggle = 0;
	}else{
		echo "<td>&nbsp;&nbsp;</td>";
		$toggle = 1;
	}
	echo "\n";
}
?>
</table>

<form action="deleteContent.php" method='post' name="deleteContent" target="deleteContentFrame">
<input type="hidden" name="id" value="">
<input type="hidden" name="dbTable" value="">
<input type="hidden" name="fileName" value="">
</form>

<iframe name="deleteContentFrame" id="deleteContentFrame" src="deleteContent.php" width="100%" frameborder="0"></iframe><br> 



</BODY>
<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
	if(update == "1")
		parent.document.location.reload();
</script>
</HTML>
