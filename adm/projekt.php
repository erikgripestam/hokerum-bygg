
<HTML>

<HEAD>

<TITLE>projekt</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id, fileName){
	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/projekt/" + fileName;
	form.dbTable.value="projekt";
	form.submit();

}

function doUpdate(id, typ, status, visa){

	var form = parent.document.projekt;
	 form.reset();
	form.namn.value=document.getElementById("namn" + id).innerHTML;
	form.ort.value=document.getElementById("ort" + id).innerHTML;
	form.antalLgh.value=document.getElementById("antalLgh" + id).innerHTML;
	form.uppdragsGivare.value=document.getElementById("uppdragsGivare" + id).innerHTML;
	form.info.value=document.getElementById("info" + id).innerHTML;

	form.visa.value=visa;
	for(index = 0; index < form.sel_visa.length; index++) {
	if(form.sel_visa[index].value == form.visa.value)
		 form.sel_visa.selectedIndex = index;
	}

	form.status.value=status;
	for(index = 0; index < form.sel_status.length; index++) {
	if(form.sel_status[index].value == form.status.value)
		 form.sel_status.selectedIndex = index;
	}

	form.typ.value=typ;
	for(index = 0; index < form.sel_typ.length; index++) {
	if(form.sel_typ[index].value == form.typ.value)
		 form.sel_typ.selectedIndex = index;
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
$path = "../bilder/projekt/";
$max_size = 100000;
$newId = "";
$bild = "";
$fileType="";

if($update){
	$newId=$id;
	echo "<script> var update = '1'; </script>";
}else{
	$query = "SELECT MAX(id)+1 as newId FROM projekt";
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
$ort=$_POST["ort"];
$antalLgh=$_POST["antalLgh"];
$uppdragsGivare=$_POST["uppdragsGivare"];
$status=$_POST["status"];
$info=$_POST["info"];
$typ=$_POST["typ"];


if ($namn) {

	if($update == 0){
		$query = "Insert into projekt (namn, ort, antalLgh, uppdragsGivare, status, visa, info, bild, typ, id) values('$namn', '$ort', '$antalLgh', '$uppdragsGivare', '$status', '$visa', '$info', '$bild', '$typ', '$newId')";
	}else{
		if($bild){
			$query = "UPDATE projekt SET namn = '$namn', ort = '$ort', antalLgh = '$antalLgh', uppdragsGivare = '$uppdragsGivare', status = '$status', visa= '$visa', info = '$info', typ = '$typ', bild = '$bild' WHERE id = '$id'";
		}else{
			$query = "UPDATE projekt SET namn = '$namn', ort = '$ort', antalLgh = '$antalLgh', uppdragsGivare = '$uppdragsGivare', status = '$status', visa= '$visa', info = '$info', typ = '$typ' WHERE id = '$id'";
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
$query = "SELECT namn, ort, antalLgh, uppdragsGivare, status, info, typ, bild, id, visa FROM projekt order by visa, typ, status";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
$prevStatus="";
$prevTyp="";
$prevVisa="";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
	$status=$line[status];
	$typ=$line[typ];
	$visa=$line[visa];

	if($prevVisa != $visa){
     echo "<tr height='10'><td colspan='2'></td></tr>";
	 echo "<tr><td colspan=2 class='infoTextEmp'>";
	 if($visa == "ja"){
	 echo "Visas på hemsidan";
	 }else{
	 echo "Visas ej på hemsidan";
	 }
	 echo "</td></tr>";
	 echo "<tr height='1'><td colspan='2' bgcolor='#666666'></td></tr>";

	 $prevVisa="";
	}

	$prevVisa=$line[visa];

	/*if($prevTyp != $typ){
     echo "<tr height='10'><td colspan='2'></td></tr>";
	 echo "<tr><td colspan=2 class='infoTextEmp'>$visa - $typ - $status</td></tr>";
	 echo "<tr height='1'><td colspan='2' bgcolor='#666666'></td></tr>";

	 $prevStatus="";
	}

	if($prevStatus != $status && $prevStatus != ""){
	 echo "<tr height='10'><td colspan='2'></td></tr>";
	 echo "<tr><td colspan=2 class='infoTextEmp'>$visa - $typ - $status</td></tr>";
	 echo "<tr height='1'><td colspan='2' bgcolor='#666666'></td></tr>";
	}*/

	//$prevStatus=$line[status];
	//$prevTyp=$line[typ];

    echo "<tr>";
		echo "<td class='infoText'><a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id', '$typ', '$status', '$visa');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;<br><img src='../bilder/projekt/$line[bild]' width='250'></td>";
	echo "<td valign='top'>";
	echo "<table><tr>";
		echo "<td class='infoTextEmp'>Namn: </td>";
		echo "<td class='infoText'><span id='namn$id'>$line[namn]</span></td>";
		echo "</tr>";
	    echo "<tr>";
		echo "<td class='infoTextEmp'>Ort: </td>";
		echo "<td class='infoText'><span id='ort$id'>$line[ort]</span></td>";
		echo "</tr>";
	    echo "<tr>";

		echo "<td class='infoTextEmp'>Antal lägenheter: </td>";
		echo "<td class='infoText'><span id='antalLgh$id'>$line[antalLgh]</span></td>";
	echo "</tr>";
    echo "<tr>";
		echo "<td class='infoTextEmp'>Updragsgivare: </td>";
		echo "<td class='infoText'><span id='uppdragsGivare$id'>$line[uppdragsGivare]</span></td>";
	echo "</tr>";

    echo "<tr>";
		echo "<td class='infoTextEmp'>Information: </td>";
		echo "<td class='infoText'><span id='info$id'>$line[info]</span></td>";
	echo "</tr>";

	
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
	parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight + 1000);
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
	if(update == "1")
		parent.document.location.reload();
</script>
</HTML>