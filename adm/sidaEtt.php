
<HTML>

<HEAD>

<TITLE>Sida Ett</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id, fileName){
	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/sidaEtt/" + fileName;
	form.dbTable.value="sidaett";
	form.submit();

}

function doUpdate(id, typ, status){

	var form = parent.document.sidaEtt;
	 form.reset();
	form.rubrik.value=document.getElementById("rubrik" + id).innerHTML;
	form.text.value=document.getElementById("text" + id).innerHTML;
	
	
	form.update.value="1";
	form.id.value=id;
	parent.document.getElementById("action_button").innerHTML = "<< Uppdatera >>";
	form.rubrik.focus();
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
$path = "../bilder/sidaett/";
$max_size = 100000;
$newId = "";
$bild = "";
$fileType="";

if($update){
	$newId=$id;
	echo "<script> var update = '1'; </script>";
}else{
	$query = "SELECT MAX(id)+1 as newId FROM sidaett";
	$result = mysql_query($query)
	or die("Query failed");
	while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
		$newId=$line[newId];
	}
	echo "<script> var update = '0'; </script>";
}

if($newId == ""){
$newId = "1";
echo "newId: = 1";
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



$rubrik=$_POST["rubrik"];
$text=$_POST["text"];

if ($rubrik) {

	if($update == 0){
		$query = "Insert into sidaett (rubrik, text, bild, id) values('$rubrik', '$text', '$bild', '$newId')";
	}else{
		if($bild){
			$query = "UPDATE sidaett SET rubrik = '$rubrik', text = '$text', bild = '$bild' WHERE id = '$id'";
		}else{
			$query = "UPDATE sidaett SET rubrik = '$rubrik', text = '$text' WHERE id = '$id'";
		}
		
	}

//echo "$query";

$result = mysql_query($query)
or die("Query failed");

}

?>


<table cellpadding="2" cellspacing="0" border="0" id="tbl">

<!-- <tr>
<td width="150" class="tdHeader">Företag</td>
<td width="100" class="tdHeader">Namn</td>
<td width="50" class="tdHeader">Tel</td>
<td width="50" class="tdHeader">Radera</td>

</tr>
 -->

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT rubrik, text, bild, id FROM sidaett";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];


    echo "<tr>";
		echo "<td class='infoText'><a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id', '$typ', '$status');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;<br><img src='../bilder/sidaEtt/$line[bild]' width='120'></td>";
	echo "<td valign='top'>";
	echo "<table><tr>";
		echo "<td class='infoTextEmp'>Rubrik: </td>";
		echo "<td class='infoText'><span id='rubrik$id'>$line[rubrik]</span></td>";
		echo "</tr>";
	    echo "<tr>";
		echo "<td class='infoTextEmp'>Text: </td>";
		echo "<td class='infoText'><span id='text$id'>$line[text]</span></td>";
		echo "</tr>";
	    echo "<tr>";

	echo "</tr></table>";
	echo "</td>";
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
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
	if(update == "1")
		parent.document.location.reload();
</script>
</HTML>