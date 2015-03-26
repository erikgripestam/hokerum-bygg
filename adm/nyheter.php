
<HTML>

<HEAD>

<TITLE>Aktuellt</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id){

	var form = document.deleteContent;
	form.id.value = id;
	form.dbTable.value="nyheter";
	form.submit();

}

function doUpdate(id, lank){

	var form = parent.document.nyheter;

	form.rubrik.value=document.getElementById("rubrik" + id).innerHTML;
	form.info.value=document.getElementById("info" + id).innerHTML;
	form.infokort.value=document.getElementById("infokort" + id).innerHTML;
	//form.lank.value=document.getElementById("lank" + id).innerHTML;

	
	form.lank.value=lank;
	for(index = 0; index < form.sel_bostad.length; index++) {
	if(form.sel_bostad[index].value == form.lank.value)
		 form.sel_bostad.selectedIndex = index;
	}
	
		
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
$path = "../bilder/nyheter/";
$max_size = 100000;
$newId = "";
$bild = "";
$fileType="";

if($update){
	$newId=$id;
	echo "<script> var update = '1'; </script>";
}else{
	$query = "SELECT MAX(id)+1 as newId FROM nyheter";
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


$rubrik=$_POST["rubrik"];
$info=$_POST["info"];
$infokort=$_POST["infokort"];
$lank=$_POST["lank"];



if ($rubrik) {

	if($update == 0){
		$query = "Insert into nyheter (rubrik, info, infokort, lank, bild, id) values('$rubrik', '$info', '$infokort', '$lank', '$bild', '$newId')";
	}else{
		if($bild){
			$query = "UPDATE nyheter SET rubrik = '$rubrik', info = '$info', infokort = '$infokort', lank = '$lank', bild = '$bild' WHERE id = '$id'";
		}else{
			$query = "UPDATE nyheter SET rubrik = '$rubrik', info = '$info', infokort = '$infokort', lank = '$lank' WHERE id = '$id'";
		}
	}

$result = mysql_query($query)
or die("Query failed");

}

?>


<table cellpadding="2" cellspacing="0" border="0" width="450" id="tbl">

<tr>
<td width="35" class="tdHeader"></td>
<td width="200" class="tdHeader"></td>

</tr>


<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT rubrik, infokort, info, lank, bild, id FROM nyheter order by id desc";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
    echo "<tr valign='top'>";

		echo "<td class='infoText'><a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id', '$line[lank]');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;<br>";
		if ($line[bild]) {
		echo "<img src='../bilder/nyheter/$line[bild]' width='190'>";
		}
		echo "</td>";
		echo "<td>";
		echo "<table width='500'><tr>";

		echo "<td class='infoText'><br><b><span id='rubrik$id'>$line[rubrik]</span></b><br>";
		echo "<span id='infokort$id'>$line[infokort]</span>";
		echo "<br><br><span id='info$id'>$line[info]</span>";
		if ($line[lank]) {
		echo "<br><a href=\"$line[lank]\" class=\"link\" target=\"_new\">Länk till bostad (<span id='lank$id'>$line[lank]</span>)";
		}

		echo "</td>";
	echo "</tr>";
	echo "</table>";
	echo "</td>";
	echo "</tr>";


	echo "<tr height='20'><td colspan='2'></tr>";
	echo "<tr height='1'>";
    echo "<td colspan='2' bgcolor='#AAAAAA'>";

	echo "\n";
}
?>
</table>

<form action="deleteContent.php" method='post' name="deleteContent" target="deleteContentFrame">
<input type="hidden" name="id" value="">
<input type="hidden" name="dbTable" value="">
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