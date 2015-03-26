
<HTML>

<HEAD>

<TITLE>Bostäder</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>

function submitExtrInfoForm(form){

	/*var typ = form.typ.options[typ.selectedIndex].value;
	if (typ == "1_Pdf" && form.text.value.length == 0)
	{
		alert("Du måse lägga in text för länken när du lägger in en pdf");
		return;
	}*/

	form.submit();
}

function doDeleteExtraInfoInternt(id, subId, sida, fil){
	var form = document.deleteExtraInfoInternt;
	form.id.value = id;
	form.subId.value = subId;
	form.sida.value = sida;
	form.fileName.value = "../bilder/internt/" + fil;
	form.submit();
}


function doDelete(id, fileName){
	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/internt/" + fileName;
	form.dbTable.value="internt";
	form.submit();

}

function doUpdate(id){

	var form = parent.document.internInfo;
	 form.reset();
	form.huvudRubrik.value=document.getElementById("huvudRubrik" + id).innerHTML;
	form.huvudText.value=document.getElementById("huvudText" + id).innerHTML;
	form.rubrik1.value=document.getElementById("rubrik1" + id).innerHTML;
	form.text1.value=document.getElementById("text1" + id).innerHTML;
	form.rubrik2.value=document.getElementById("rubrik2" + id).innerHTML;
	form.text2.value=document.getElementById("text2" + id).innerHTML;
	form.rubrik3.value=document.getElementById("rubrik3" + id).innerHTML;
	form.text3.value=document.getElementById("text3" + id).innerHTML;
	
	form.update.value="1";
	form.id.value=id;
	parent.document.getElementById("action_button").innerHTML = "<< Uppdatera >>";
	form.huvudRubrik.focus();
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
$path = "../bilder/internt/";
$max_size = 100000;
$newId = "";
$bild = "";
$fileType="";

if($update){
	$newId=$id;
	echo "<script> var update = '1'; </script>";
}else{
	$query = "SELECT MAX(id)+1 as newId FROM internt";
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

$huvudRubrik=$_POST["huvudRubrik"];
$huvudText=$_POST["huvudText"];
$rubrik1=$_POST["rubrik1"];
$text1=$_POST["text1"];
$rubrik2=$_POST["rubrik2"];
$text2=$_POST["text2"];
$rubrik3=$_POST["rubrik3"];
$text3=$_POST["text3"];

if ($huvudRubrik) {
	if($update == 0){
		$query = "Insert into internt (huvudRubrik, huvudText, rubrik1, text1, rubrik2, text2, rubrik3, text3, bild, id) values('$huvudRubrik', '$huvudText', '$rubrik1', '$text1', '$rubrik2', '$text2', '$rubrik3', '$text3', '$bild', '$newId')";
	}else{
		if($bild){
			$query = "UPDATE internt SET huvudRubrik = '$huvudRubrik', huvudText = '$huvudText', rubrik1 = '$rubrik1', text1 = '$text1', rubrik2 = '$rubrik2', text2 = '$text2', rubrik3 = '$rubrik3', text3 = '$text3', bild = '$bild' WHERE id = '$id'";
		}else{
			$query = "UPDATE internt SET  huvudRubrik = '$huvudRubrik', huvudText = '$huvudText', rubrik1 = '$rubrik1', text1 = '$text1', rubrik2 = '$rubrik2', text2 = '$text2', rubrik3 = '$rubrik3', text3 = '$text3' WHERE id = '$id'";
		}
		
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
$query = "SELECT huvudRubrik, huvudText, rubrik1, text1, rubrik2, text2, rubrik3, text3, bild, id FROM internt order by id desc";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
	
    echo "<tr>";
		echo "<td class='infoText'><a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;<br><img src='../bilder/internt/$line[bild]' width='120'></td>";
	echo "<td>";
	echo "<table width='450' border=0><tr valign='top'>";
		echo "<td class='pageHeader' ><span id='huvudRubrik$id'>$line[huvudRubrik]</span></td>";
		echo "</tr>";
	    echo "<tr>";
		echo "<td class='infoText'><span id='huvudText$id'>$line[huvudText]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'><span id='rubrik1$id'>$line[rubrik1]</span></td>";
		echo "</tr>";
	    echo "<tr>";
		echo "<td class='infoText'><span id='text1$id'>$line[text1]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'><span id='rubrik2$id'>$line[rubrik2]</span></td>";
		echo "</tr>";
	    echo "<tr>";
		echo "<td class='infoText'><span id='text2$id'>$line[text2]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'><span id='rubrik3$id'>$line[rubrik3]</span></td>";
		echo "</tr>";
	    echo "<tr>";
		echo "<td class='infoText'><span id='text3$id'>$line[text3]</span></td>";
		echo "</tr>";
	    echo "</table></td></tr>";


	echo "<tr><td colspan=2 class='infoTextEmp'>Extra information</td></tr>";
	echo "<tr><td>";


	$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
	or die("Could not connect");
	mysql_select_db("1312347")
	or die("Could not select database");
	$query = "SELECT id, subId, typ, fil, text, sida FROM extraInfoInternt where id = $id order by typ";
	$resultExtrInfo = mysql_query($query)
	or die("Query failed");
	// Printing results in HTML
	$subIdCnt=1;
	while ($line = mysql_fetch_array($resultExtrInfo, MYSQL_ASSOC)) {

		
		if($line[typ] == "3_Bild"){
			echo "<img src='../bilder/internt/$line[fil]' width='100'>";
		}else if($line[typ] == "1_Pdf"){
			echo "<a href='../bilder/internt/$line[fil]' class='link' target='new'>$line[text] &gt;&gt;</a>";
		}else if($line[typ] == "2_Film"){
			echo "<embed src='../bilder/internt/$line[fil]' width=100px height=100px controls=smallconsole hidden=false autostart=false border='1'></embed>";
		}

		echo "&nbsp;&nbsp;<a href=\"javascript:doDeleteExtraInfoInternt('$id', '$line[subId]', '$line[sida]', '$line[fil]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;&nbsp;";

		
		$subIdCnt=$line[subId] + 1;

		
	}
	echo "</td></tr>";

	echo "<form enctype='multipart/form-data' action='addExtraInfoInterntHiddenPage.php' method='post' name='addExtraInfoInternt$id' target='addExtraInfoInterntHiddenPage'>";
	
	echo "<tr><td class='infoTextEmp' colspan='2'>";
	echo "Typ:&nbsp;&nbsp;<select name='typ'><option value='3_Bild'>Bild</option><option value='2_Film'>Film</option><option value='1_Pdf'>Pdf</option></select>";
	echo "&nbsp;&nbsp;&nbsp;Fil:&nbsp;<INPUT TYPE='file' NAME='userfile'>";
	echo "<br>Text:&nbsp;<input type='text' name='text' size='47'>";
	echo "&nbsp;&nbsp;&nbsp;<a href=javascript:submitExtrInfoForm(document.addExtraInfoInternt$id); class='button' id='action_button'><< Lägg till >></a>";
	echo "</td></tr>";
	echo "<input type='hidden' name='id' value='$id'>";
	echo "<input type='hidden' name='subId' value='$subIdCnt'>";
	echo "<input type='hidden' name='sida' value='internt'>";

	echo "</form>";
	
    
	
	echo "<tr height='2'>";
    echo "<td colspan='2' bgcolor='#666666'>";


	echo "\n";
}



?>
</table>


<form action="deleteExtraInfoInternt.php" method="post" id="deleteExtraInfoInternt" name="deleteExtraInfoInternt" target="deleteExtraInfoInterntFrame">
<input type="hidden" name="id" value="">
<input type="hidden" name="subId" value="">
<input type="hidden" name="sida" value="">
<input type="hidden" name="fileName" value="">
</form>

<form action="deleteContent.php" method='post' name="deleteContent" target="deleteContentFrame">
<input type="hidden" name="id" value="">
<input type="hidden" name="dbTable" value="">
<input type="hidden" name="fileName" value="">
</form>

<iframe name="deleteContentFrame" id="deleteContentFrame" src="deleteContent.php" width="100%" height="0" frameborder="0"></iframe><br> 
<iframe name="addExtraInfoInterntHiddenPage" id="addExtraInfoInterntHiddenPage" src="addExtraInfoInterntHiddenPage.php" width="100%" height="0" frameborder="1"></iframe>
<iframe name="deleteExtraInfoInterntFrame" id="deleteExtraInfoInterntFrame" src="deleteExtraInterntInfo.php" width="100%" height="0" frameborder="1"></iframe>
<br> 



</BODY>
<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
	if(update == "1")
		parent.document.location.reload();
</script>
</HTML>