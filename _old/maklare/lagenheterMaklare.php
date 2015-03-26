
<HTML>

<HEAD>

<TITLE>Lägenheter</TITLE>
<link href="../../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id, fileName){
	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/lagenheter/" + fileName;
	form.dbTable.value="lagenheter";
	form.submit();

}

function doUpdate(id, projektId, status){

	var form = parent.document.lagenheter;
	form.reset();
	form.lghNr.value=document.getElementById("lghNr" + id).innerHTML;
	form.vaning.value=document.getElementById("vaning" + id).innerHTML;
	form.rum.value=document.getElementById("rum" + id).innerHTML;
	form.storlek.value=document.getElementById("storlek" + id).innerHTML;
	form.insats.value=document.getElementById("insats" + id).innerHTML;
	form.manadsavgift.value=document.getElementById("manadsavgift" + id).innerHTML;
	form.balkong.value=document.getElementById("balkong" + id).innerHTML;
	form.status.value=document.getElementById("status" + id).innerHTML;
	form.ovrigt.value=document.getElementById("ovrigt" + id).innerHTML;


	form.projektId.value=projektId;
	for(index = 0; index < form.sel_projektId.length; index++) {
	if(form.sel_projektId[index].value == form.projektId.value)
		 form.sel_projektId.selectedIndex = index;
	}

	form.status.value=status;
	for(index = 0; index < form.sel_status.length; index++) {
	if(form.sel_status[index].value == form.status.value)
		 form.sel_status.selectedIndex = index;
	}

	
	
	form.update.value="1";
	form.id.value=id;
	parent.document.getElementById("action_button").innerHTML = "<< Uppdatera >>";
	form.sel_status.focus();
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
$projektId=$_POST["projektId"];
$lghNr=$_POST["lghNr"];
$path = "../bilder/lagenheter/";
$userprojektId=$_POST["userprojektId"];

//$max_size = 1000000;
$newId = "";
$bild = "";
$fileType="";

if($update){
	$newId=$id;
	echo "<script> var update = '1'; </script>";
}else{
	$query = "SELECT MAX(id)+1 as newId FROM lagenheter";
	$result = mysql_query($query)
	or die("Query failed");
	while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
		$newId=$line[newId];
	}
	echo "<script> var update = '0'; </script>";
}



if (is_uploaded_file($_FILES['userfile']['tmp_name'])) {
	if ($_FILES['userfile']['type']=="image/gif") {$fileType=".gif";}
	else if ($_FILES['userfile']['type']=="image/pjpeg") {$fileType=".jpg";}
	else if ($_FILES['userfile']['type']=="image/jpeg") {$fileType=".jpg";}
	else if($_FILES['userfile']['type']=="application/pdf") {$fileType=".pdf";}
	if (($_FILES['userfile']['type']=="image/gif") || ($_FILES['userfile']['type']=="image/pjpeg") || ($_FILES['userfile']['type']=="image/jpeg") || ($_FILES['userfile']['type']=="application/pdf")) {
		$res = move_uploaded_file($_FILES["userfile"]["tmp_name"], $path . $newId . $fileType);
		if (!$res) { echo "upload of file failed!<br>\n"; exit; }
		else{$bild = $newId . $fileType;}
		//$res = rename($path . $_FILES['userfile']['name'], $path . $newId . $fileType);
		//if (!$res) { echo "rename of file failed!<br>\n"; exit; }
	} else { echo "Wrong file type<br>\n"; exit; }
}


 $vaning=$_POST["vaning"];
 $rum=$_POST["rum"];
 $storlek=$_POST["storlek"];
 $insats=$_POST["insats"];
 $manadsavgift=$_POST["manadsavgift"];
 $balkong=$_POST["balkong"];
 $status=$_POST["status"];
 $ovrigt=$_POST["ovrigt"];
 


if ($lghNr) {
	if($update == 0){
		$query = "Insert into lagenheter (projektId, lghNr, vaning, rum, storlek, insats, manadsavgift, balkong, status, planlosning, ovrigt, id) values('$projektId', '$lghNr', '$vaning', '$rum', '$storlek', '$insats', '$manadsavgift', '$balkong', '$status', '$bild', '$ovrigt', '$newId')";
	}else{
		if($bild){
			$query = "UPDATE lagenheter SET projektId = '$projektId', lghNr = '$lghNr', vaning = '$vaning', rum = '$rum', storlek = '$storlek', insats = '$insats', manadsavgift = '$manadsavgift', balkong= '$balkong', status = '$status', planlosning = '$planlosning', planlosning = '$bild' WHERE id = '$id'";
		}else{
			$query = "UPDATE lagenheter SET projektId = '$projektId', lghNr = '$lghNr', vaning = '$vaning', rum = '$rum', storlek = '$storlek', insats = '$insats', manadsavgift = '$manadsavgift', balkong= '$balkong', status = '$status' WHERE id = '$id'";
		}
		
	}

//echo "$query";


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

$query2 = "SELECT id, namn FROM bostader";
$result2 = mysql_query($query2)
or die("Query failed");

$query = "SELECT projektId, lghNr, vaning, rum, storlek, insats, manadsavgift, balkong, status, planlosning, ovrigt, id FROM lagenheter order by projektId, lghNr";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
$prevProjektId="";
$prevLghNr="";
$toggle="1";


while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
	$projektId=$line[projektId];
	$lghNr=$line[lghNr];
	$status=$line[status];

if(strpos($userprojektId ,",".$projektId. ",") >= 1){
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
	echo "<td class='infoTextEmp' width='50'>Nr</td>";
	echo "<td class='infoTextEmp' width='70'>Våning</td>";
	echo "<td class='infoTextEmp' width='70'>Rum</td>";
	echo "<td class='infoTextEmp' width='70'>Storlek</td>";
	echo "<td class='infoTextEmp' width='90'>Insats</td>";
	echo "<td class='infoTextEmp' width='90'>Mån avgift</td>";
	echo "<td class='infoTextEmp' width='70'>Balkong</td>";
	echo "<td class='infoTextEmp' width='70'>Status</td>";
	echo "<td class='infoTextEmp' width='70'>Planlösning</td>";
	echo "<td class='infoTextEmp' width='70'>Övrigt</td>";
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
	echo "<td class='infoText'><a href=\"javascript:doUpdate('$id', '$projektId', '$status');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='../adm/update.jpg'></a>&nbsp;&nbsp;</td>";
	echo "<td class='infoText'><span id='lghNr$id'>$line[lghNr]</span></td>";
	echo "<td class='infoText'><span id='vaning$id'>$line[vaning]</span></td>";
	echo "<td class='infoText'><span id='rum$id'>$line[rum]</span></td>";
	echo "<td class='infoText'><span id='storlek$id'>$line[storlek]</span></td>";
	echo "<td class='infoText'><span id='insats$id'>$line[insats]</span></td>";
	echo "<td class='infoText'><span id='manadsavgift$id'>$line[manadsavgift]</span></td>";
	echo "<td class='infoText'><span id='balkong$id'>$line[balkong]</span></td>";

	echo "<td class='infoText' valign='top'>";
	

		if($line[status] == "Ledig"){
			if($toggle == "1"){
			echo "<IMG style='border: 0;' SRC='../../brf_hemsida/bilder/icon_green.jpg'>";
			}else{
			echo "<IMG style='border: 0;' SRC='../../brf_hemsida/bilder/icon_green_gbg.jpg'>";
			}
		}else if($line[status] == "Reserverad"){
			if($toggle == "1"){
			echo "<IMG style='border: 0;' SRC='../../brf_hemsida/bilder/icon_orange.jpg'>";
			}else{
			echo "<IMG style='border: 0;' SRC='../../brf_hemsida/bilder/icon_orange_gbg.jpg'>";
			}
		}else if($line[status] == "Såld"){
			if($toggle == "1"){
			echo "<IMG style='border: 0;' SRC='../../brf_hemsida/bilder/icon_red.jpg'>";
			}else{
			echo "<IMG style='border: 0;' SRC='../../brf_hemsida/bilder/icon_red_gbg.jpg'>";
			}
		}else if($line[status] == "Bokad"){
			if($toggle == "1"){
			echo "<IMG style='border: 0;' SRC='../../brf_hemsida/bilder/icon_red.jpg'>";
			}else{
			echo "<IMG style='border: 0;' SRC='../../brf_hemsida/bilder/icon_red_gbg.jpg'>";
			}
		}
	echo "&nbsp;<span id='status$id'>$line[status]</span></td>";
	

	echo "<td class='infoText'><span id='planlosning$id'><a href='../../bilder/lagenheter/$line[planlosning]' target='_new' class='link'>&nbsp;&gt;&gt;</a></span></td>";
	echo "<td class='infoText'><span id='ovrigt$id'>$line[ovrigt]</span></td>";
	echo "</tr>";

	echo "\n";
}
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
//	parent.parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight + 1000);
//	parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight+1000);
	parent.setContentHeight(document.getElementById("tbl").offsetHeight+100);
//	parent.parent.setContentHeight(4000);
//	parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight+3000);
//	if(update == "1")
//		parent.document.location.reload();
</script>
</HTML>