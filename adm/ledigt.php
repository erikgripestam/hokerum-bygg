
<HTML>

<HEAD>

<TITLE>Ledigt</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id, fileName){

	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/ledigt/" + fileName;
	form.dbTable.value="ledigt";
	form.submit();

}

function doUpdate(id){

	var form = parent.document.ledigt;

	form.reset();

	form.ort.value=document.getElementById("ort" + id).innerHTML;
	form.adress.value=document.getElementById("adress" + id).innerHTML;
	form.typ.value=document.getElementById("typ" + id).innerHTML;
	form.storlek.value=document.getElementById("storlek" + id).innerHTML;
	form.hyra.value=document.getElementById("hyra" + id).innerHTML;
	form.datum.value=document.getElementById("datum" + id).innerHTML;
	
	form.update.value="1";
	form.id.value=id;
	parent.document.getElementById("action_button").innerHTML = "<< Uppdatera >>";
	form.ort.focus();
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
$path = "../bilder/ledigt/";
$max_size = 100000;
$newId = "";
$bild = "";
$fileType="";

if($update){
	$newId=$id;
	echo "<script> var update = '1'; </script>";
}else{
	$query = "SELECT MAX(id)+1 as newId FROM ledigt";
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



$typ=$_POST["typ"];
$ort=$_POST["ort"];
$adress=$_POST["adress"];
$datum=$_POST["datum"];
$hyra=$_POST["hyra"];
$storlek=$_POST["storlek"];

//print "$typ, $ort, $adress, $datum, $hyra, $storlek";


if ($typ) {

	if($update == 0){
		$query = "Insert into ledigt (typ, ort, adress, datum, hyra, storlek, bild, id) values('$typ', '$ort', '$adress', '$datum', '$hyra', '$storlek', '$bild', '$newId')";
	}else{
		if($bild){
			$query = "UPDATE ledigt SET typ = '$typ', ort = '$ort', adress = '$adress', datum = '$datum', hyra = '$hyra', storlek = '$storlek', bild = '$bild' WHERE id = '$id'";
		}else{
			$query = "UPDATE ledigt SET typ = '$typ', ort = '$ort', adress = '$adress', datum = '$datum', hyra = '$hyra', storlek = '$storlek' WHERE id = '$id'";
		}

		
	}

$result = mysql_query($query)
or die("Query failed");

}

?>


<table cellpadding="2" cellspacing="0" border="0" id="tbl">

<tr>
<td width="35" class="tdHeader">&nbsp</td>
<td width="50" class="tdHeader">&nbsp</td>
<td width="200" class="tdHeader">Adress/Typ</td>
<td width="80" class="tdHeader">Storlek</td>
<td width="80" class="tdHeader">Hyra</td>
<td width="100" class="tdHeader">Datum</td>

</tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT typ, ort, adress, datum, hyra, storlek, bild, id FROM ledigt order by typ";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
	$bild=$line[bild];
    echo "<tr height='80'>";
		echo "<td class='infoText'><a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;</td>";
		echo "<td class='infoText'>";
		if ($bild){
			echo "<img src='../bilder/ledigt/$line[bild]' width='100'>";
		}
		echo "</td>";
		echo "<td class='infoText'><b><span id='ort$id'>$line[ort]</span></b>, <br><span id='adress$id'>$line[adress]</span> <br><span id='typ$id'>$line[typ]</span></td>";
		echo "<td class='infoText'><span id='storlek$id'>$line[storlek] kvm</span></td>";
		echo "<td class='infoText'><span id='hyra$id'>$line[hyra] kr/mån</span></td>";
		echo "<td class='infoText'><span id='datum$id'>$line[datum]</span></td>";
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