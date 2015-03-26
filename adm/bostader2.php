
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

function doDeleteExtraInfo(id, subId, sida, fil){
	var form = document.deleteExtraInfo;
	form.id.value = id;
	form.subId.value = subId;
	form.sida.value = sida;
	form.fileName.value = "../bilder/bostader/" + fil;
	form.submit();
}


function doDelete(id, fileName){
	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/bostader/" + fileName;
	form.dbTable.value="bostader";
	form.submit();

}

function doUpdate(id, status, visasPa){

	var form = parent.document.bostader;
	 form.reset();
	form.visning.value=document.getElementById("visning" + id).innerHTML;
	form.kontakt.value=document.getElementById("kontakt" + id).innerHTML;
	form.namn.value=document.getElementById("namn" + id).innerHTML;
	form.ort.value=document.getElementById("ort" + id).innerHTML;
	form.adress.value=document.getElementById("adress" + id).innerHTML;
	//form.lage.value=document.getElementById("lage" + id).innerHTML;
	form.antalHus.value=document.getElementById("antalHus" + id).innerHTML;
	form.antalLgh.value=document.getElementById("antalLgh" + id).innerHTML;
	form.stlkLgh.value=document.getElementById("stlkLgh" + id).innerHTML;
	form.balkonger.value=document.getElementById("balkonger" + id).innerHTML;
	form.inflyttning.value=document.getElementById("inflyttning" + id).innerHTML;
	form.merInfo.value=document.getElementById("merInfo" + id).innerHTML;

	form.beskrivning.value=document.getElementById("beskrivning" + id).innerHTML;
	form.maklar_namn.value=document.getElementById("maklar_namn" + id).innerHTML;
	form.maklar_tel.value=document.getElementById("maklar_tel" + id).innerHTML;
	form.maklar_mailadress.value=document.getElementById("maklar_mailadress" + id).innerHTML;
	form.maklar_webadress.value=document.getElementById("maklar_webadress" + id).innerHTML;

	form.domanNamn.value=document.getElementById("domanNamn" + id).innerHTML;
	form.fargHuvudFot.value=document.getElementById("fargHuvudFot" + id).innerHTML;
	form.fargInfoText.value=document.getElementById("fargInfoText" + id).innerHTML;
	form.fargInfoTextHeaderBig.value=document.getElementById("fargInfoTextHeaderBig" + id).innerHTML;
	
	form.fargNavText.value=document.getElementById("fargNavText" + id).innerHTML;
	form.fargNavTextSel.value=document.getElementById("fargNavTextSel" + id).innerHTML;
	form.fargLink.value=document.getElementById("fargLink" + id).innerHTML;
	form.fargMaklarLink.value=document.getElementById("fargMaklarLink" + id).innerHTML;
	form.fargBoxHeader.value=document.getElementById("fargBoxHeader" + id).innerHTML;
	

	form.status.value=status;
	for(index = 0; index < form.sel_status.length; index++) {
	if(form.sel_status[index].value == form.status.value)
		 form.sel_status.selectedIndex = index;
	}

	
	form.visasPa.value=visasPa;
	for(index = 0; index < form.sel_visasPa.length; index++) {
	if(form.sel_visasPa[index].value == form.visasPa.value)
		 form.sel_visasPa.selectedIndex = index;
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
$path = "../bilder/bostader/";
$max_size = 100000;
$newId = "";
$bild = "";
$fileType="";

if($update == 1){
	$newId=$id;
	echo "<script> var update = '1'; </script>";
}else if($update == 0){
	$query = "SELECT MAX(id)+1 as newId FROM bostader";
	$result = mysql_query($query)
	or die("Query failed");
	while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
		$newId=$line[newId];
	}
	echo "<script> var update = '0'; </script>";
}else{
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


$visning=$_POST["visning"];
$kontakt=$_POST["kontakt"];
$namn=$_POST["namn"];
$ort=$_POST["ort"];
$adress=$_POST["adress"];
$lage=$_POST["lage"];
$antalHus=$_POST["antalHus"];
$antalLgh=$_POST["antalLgh"];
$stlkLgh=$_POST["stlkLgh"];
$balkonger=$_POST["balkonger"];
$inflyttning=$_POST["inflyttning"];
$merInfo=$_POST["merInfo"];
$status=$_POST["status"];

$beskrivning=$_POST["beskrivning"];
$maklar_namn=$_POST["maklar_namn"];
$maklar_tel=$_POST["maklar_tel"];
$maklar_mailadress=$_POST["maklar_mailadress"];
$maklar_webadress=$_POST["maklar_webadress"];

$domanNamn=$_POST["domanNamn"];
$fargHuvudFot=$_POST["fargHuvudFot"];
$fargInfoText=$_POST["fargInfoText"];
$fargInfoTextHeaderBig=$_POST["fargInfoTextHeaderBig"];

$fargNavText=$_POST["fargNavText"];
$fargNavTextSel=$_POST["fargNavTextSel"];
$fargLink=$_POST["fargLink"];
$fargMaklarLink=$_POST["fargMaklarLink"];
$fargBoxHeader=$_POST["fargBoxHeader"];

$visasPa=$_POST["visasPa"];




$projektId=$_POST["projektId"];

if ($namn) {
	if($update == 0){
		$query = "Insert into bostader (namn, ort, adress, lage, antalHus, antalLgh, stlkLgh, balkonger, inflyttning, merInfo, bild, status, visning, kontakt, beskrivning, maklar_namn, maklar_tel, maklar_mailadress, maklar_webadress, domanNamn, fargHuvudFot, fargInfoText, fargInfoTextHeaderBig, fargNavText, fargNavTextSel, fargLink, fargMaklarLink, fargBoxHeader, visasPa, id) values('$namn', '$ort', '$adress', '$lage', '$antalHus', '$antalLgh', '$stlkLgh', '$balkonger', '$inflyttning', '$merInfo', '$bild', '$status', '$visning', '$kontakt', '$beskrivning', '$maklar_namn', '$maklar_tel', '$maklar_mailadress', '$maklar_webadress', '$domanNamn', '$fargHuvudFot', '$fargInfoText', '$fargInfoTextHeaderBig', '$fargNavText', '$fargNavTextSel', '$fargLink', '$fargMaklarLink', '$fargBoxHeader', '$visasPa', '$newId')";
	}else if($update == 1){
		if($bild){
			$query = "UPDATE bostader SET namn = '$namn', ort = '$ort', adress = '$adress', lage = '$lage', antalHus = '$antalHus', antalLgh = '$antalLgh', stlkLgh = '$stlkLgh', balkonger = '$balkonger', inflyttning = '$inflyttning', merInfo = '$merInfo', bild = '$bild', status = '$status', visning = '$visning', kontakt = '$kontakt', beskrivning='$beskrivning', maklar_namn='$maklar_namn', maklar_tel='$maklar_tel', maklar_mailadress='$maklar_mailadress', maklar_webadress='$maklar_webadress', domanNamn='$domanNamn', fargHuvudFot='$fargHuvudFot', fargInfoText='$fargInfoText', fargInfoTextHeaderBig='$fargInfoTextHeaderBig', fargNavText='$fargNavText', fargNavTextSel='$fargNavTextSel', fargLink='$fargLink', fargMaklarLink='$fargMaklarLink', fargBoxHeader='$fargBoxHeader', visasPa='$visasPa' WHERE id = '$id'";
		}else{
			$query = "UPDATE bostader SET namn = '$namn', ort = '$ort', adress = '$adress', lage = '$lage', antalHus = '$antalHus', antalLgh = '$antalLgh', stlkLgh = '$stlkLgh', balkonger = '$balkonger', inflyttning = '$inflyttning', merInfo = '$merInfo', status = '$status', visning = '$visning', kontakt = '$kontakt',  beskrivning='$beskrivning', maklar_namn='$maklar_namn', maklar_tel='$maklar_tel', maklar_mailadress='$maklar_mailadress', maklar_webadress='$maklar_webadress', domanNamn='$domanNamn', fargHuvudFot='$fargHuvudFot', fargInfoText='$fargInfoText', fargInfoTextHeaderBig='$fargInfoTextHeaderBig', fargNavText='$fargNavText', fargNavTextSel='$fargNavTextSel', fargLink='$fargLink', fargMaklarLink='$fargMaklarLink', fargBoxHeader='$fargBoxHeader', visasPa='$visasPa' WHERE id = '$id'";
		}
	}else{
	}

//echo $query;
$result = mysql_query($query)
or die("Query failed");
}


?>


<table cellpadding="2" cellspacing="0" border="0" id="tbl" width="770">

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT namn, ort, adress, lage, antalHus, antalLgh, stlkLgh, balkonger, inflyttning, merInfo, id, status, bild, beskrivning, maklar_namn, maklar_tel, maklar_mailadress, maklar_webadress, visning, kontakt, domanNamn, fargHuvudFot, fargInfoText, fargInfoTextHeaderBig, fargNavText, fargNavTextSel, fargLink, fargMaklarLink, fargBoxHeader, visasPa  FROM bostader where id = '$projektId' order by status, namn";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
//$prevStatus="";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
	$status=$line[status];
	$visasPa=$line[visasPa];

	//if($prevStatus != $status){
	// echo "<tr height='10'><td colspan='2'></td></tr>";
	 //$stat = substr($status,2,strlen($status));
	// echo "<tr><td colspan=2 class='infoTextHeader2' bgcolor='#$line[fargHuvudFot]'>&nbsp;</td></tr>";
    // echo "<tr><td></td><td class='infoTextHeader2'><span id='namn$id'>$line[namn]</span></td></tr>";
	// echo "<tr height='1'><td colspan='2' bgcolor='#999999'></td></tr>";
	//}

	//$prevStatus=$line[status];
	//echo "<tr height='20'><td colspan='2'></tr>";
    echo "<tr><td valign='top'>";
		echo "<table border='0'><tr>";
		echo "<td class='infoText'>";
		echo "<a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id', '$status', '$visasPa');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;<br><img src='../bilder/bostader/$line[bild]' width='190'><br><i>bild på www.hokerumbygg.se</i>";
		echo "</td></tr>";
		echo "<tr><td class='infoText' style='color:#$line[fargInfoText]'>";
		echo "<b><br><br>Inställningar hemsida:</b>";
		
		echo "<br><a href='http://www.hokerumbygg.se/brf_hemsida/index.php?id=$id' target='_new' class='link'> Se hur hemsidan kommer att se ut...</a>";
		echo "</td></tr>";
		
		echo "<tr><td class='infoText' bgcolor='#$line[fargHuvudFot]'>&nbsp;</td></tr>";
		
		echo "<tr><td class='infoTextHeaderBig' style='color:#$line[fargInfoTextHeaderBig]'>";
		echo "Färg rubriker:<br><span id='fargInfoTextHeaderBig$id'>$line[fargInfoTextHeaderBig]";
		echo "</td></tr>";
		
		echo "<tr><td class='infoText' style='color:#$line[fargInfoText]'>";
		echo "Färg huvud + fot:<br><span id='fargHuvudFot$id'>$line[fargHuvudFot]</span>";
		echo "</td></tr>";
		echo "<tr><td class='infoText' style='color:#$line[fargInfoText]'>";
		echo "Färg informationstext:<br><span id='fargInfoText$id'>$line[fargInfoText]";
		echo "</td></tr>";

		echo "<tr><td class='infoText' style='color:#$line[fargNavText]'>";
		echo "Färg navigering huvud:<br><span id='fargNavText$id'>$line[fargNavText]";
		echo "</td></tr>";
		echo "<tr><td class='infoText' style='color:#$line[fargNavTextSel]'>";
		echo "Färg navigering huvud vald:<br><span id='fargNavTextSel$id'>$line[fargNavTextSel]";
		echo "</td></tr>";
		echo "<tr><td class='infoText' style='color:#$line[fargLink]'>";
		echo "Färg länkar:<br><span id='fargLink$id'>$line[fargLink]";
		echo "</td></tr>";
		echo "<tr><td class='infoText' style='color:#$line[fargMaklarLink]'>";
		echo "Färg mäklarinfo i fot:<br><span id='fargMaklarLink$id'>$line[fargMaklarLink]";
		echo "</td></tr>";
		echo "<tr><td class='infoText' style='color:#$line[fargBoxHeader]'>";
		echo "Färg boxar sida 1:<br><span id='fargBoxHeader$id'>$line[fargBoxHeader]";
		echo "</td></tr>";
		

		
		echo "<tr><td class='infoText' bgcolor='#$line[fargHuvudFot]'>&nbsp;</td></tr>";
		echo "</table></td>";
		echo "<td valign='top'>";
		echo "<table width='500'>";
		 echo "<tr valign='top'><td colspan='2' class='infoTextHeader2' valign='top'><br><span id='namn$id'>$line[namn]</span>($id)<br>";
		 echo "</td></tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Status:</td>";
		echo "<td class='infoText'>$line[status]</td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Projektet visas på:</td>";
		echo "<td class='infoText'>";
		 if($line[visasPa] == "hokerumbygg_lite"){
			echo "Visas på www.hokerumbygg.se";
		 }else if($line[visasPa] == "hokerumbygg_mycket"){
			echo "Mycket info på www.hokerumbygg.se";
		 }else if($line[visasPa] == "visa_ej"){
			echo "Visas ej";
		 }else{
			echo "Egen hemsida";
		 }
		echo "</td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Domännamn:</td>";
		echo "<td class='infoText'><span id='domanNamn$id'>$line[domanNamn]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>*Ort: </td>";
		echo "<td class='infoText'><span id='ort$id'>$line[ort]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>*Adress: </td>";
		echo "<td class='infoText'><span id='adress$id'>$line[adress]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>*Information på www.hokerumbygg.se:</td>";
		echo "<td class='infoText'><span id='merInfo$id'>$line[merInfo]</span></td>";
		echo "</tr>";
		

		echo "<tr>";
		echo "<td class='infoTextEmp'>Övergripande beskrivning egen hemsida: </td>";
		echo "<td class='infoText'><span id='beskrivning$id'>$line[beskrivning]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp' width='150'>Visning: </td>";
		echo "<td class='infoText' width='480'><span id='visning$id'>$line[visning]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>*Antal hus: </td>";
		echo "<td class='infoText'><span id='antalHus$id'>$line[antalHus]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>*Antal lägenheter: </td>";
		echo "<td class='infoText'><span id='antalLgh$id'>$line[antalLgh]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>*Storlek lägenheter: </td>";
		echo "<td class='infoText'><span id='stlkLgh$id'>$line[stlkLgh]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>*Balkonger: </td>";
		echo "<td class='infoText'><span id='balkonger$id'>$line[balkonger]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>*Inflyttning: </td>";
		echo "<td class='infoText'><span id='inflyttning$id'>$line[inflyttning]</span></td>";
		echo "</tr>";

		

		echo "<tr>";
		echo "<td class='infoTextEmp' width='150'>Information under Kontakt: </td>";
		echo "<td class='infoText' width='480'><span id='kontakt$id'>$line[kontakt]</span></td>";
		echo "</tr>";

		//Mäklarinformation
		echo "<tr>";
		echo "<td class='infoTextEmp'>Namn mäklare: </td>";
		echo "<td class='infoText'><span id='maklar_namn$id'>$line[maklar_namn]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Tel mäklare: </td>";
		echo "<td class='infoText'><span id='maklar_tel$id'>$line[maklar_tel]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Mailadress mäklare: </td>";
		echo "<td class='infoText'><span id='maklar_mailadress$id'>$line[maklar_mailadress]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Hemsida mäklare: </td>";
		echo "<td class='infoText'><span id='maklar_webadress$id'>$line[maklar_webadress]</span></td>";
		echo "</tr>";
	
		echo "</tr>";
	 //   echo "<tr><td colspan=2 class='infoTextHeader2' bgcolor='#$line[fargHuvudFot]'>&nbsp;</td></tr>";
		echo "</table>";
		echo "</td>";
		echo "</tr>";


	echo "<tr><td colspan='2'>";
	echo "<table cellpadding='2' cellspacing='0' border=1>";

	echo "<tr><td colspan='3' class='infoTextEmp'>Extra information kring bostaden</td></tr>";


	$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
	or die("Could not connect");
	mysql_select_db("1312347")
	or die("Could not select database");
	$query = "SELECT id, subId, typ, fil, text, sida FROM extraInfo where id = $id order by typ";
	$resultExtrInfo = mysql_query($query)
	or die("Query failed");
	// Printing results in HTML
	$subIdCnt=1;
	$cnt=0;
	while ($line = mysql_fetch_array($resultExtrInfo, MYSQL_ASSOC)) {

		
		if($cnt < 4){
			if($cnt == 0){
				echo "<tr>";
			}
			$cnt = $cnt+1;
		}


		if($line[typ] == "3_Bild"){
			echo "<td width='230'  class='infoText'><img src='../bilder/bostader/$line[fil]' width='190'><br>Bildtext: $line[text]";
		}else if($line[typ] == "4_Logo"){
			echo "<td  width='230'  class='infoText'><img src='../bilder/bostader/$line[fil]' width='190'><br>Logo";
		}else if($line[typ] == "1_Pdf"){
			echo "<td width='230'  class='infoText'><a href='../bilder/bostader/$line[fil]' class='link' target='new'>$line[text] &gt;&gt;</a>";
		}else if($line[typ] == "2_Film"){
			echo "<td width='230'  class='infoText'><embed src='../bilder/bostader/$line[fil]' width=100px height=100px controls=smallconsole hidden=false autostart=false border='1'></embed>";
		}else if($line[typ] == "sida1_Bild"){
			echo "<td width='230'  class='infoText'><img src='../bilder/bostader/$line[fil]' width='190'><br>Bild Sida 1";
		}else if($line[typ] == "broschyr_Bild"){
			echo "<td width='230'  class='infoText'><img src='../bilder/bostader/$line[fil]' width='150'><br>Bild Broschyr";
		}else if($line[typ] == "allabilder_Bild"){
			echo "<td width='230'  class='infoText'><img src='../bilder/bostader/$line[fil]' width='150'><br>Bild Alla bilder";
		}else if($line[typ] == "kontakt_Bild"){
			echo "<td width='230'  class='infoText'><img src='../bilder/bostader/$line[fil]' width='190'><br>Bild Kontakt";
		}else if($line[typ] == "maklar_Bild"){
			echo "<td width='230'  class='infoText'><img src='../bilder/bostader/$line[fil]' width='190'><br>Bild Mäklare";
		}


		echo "&nbsp;&nbsp;<a href=\"javascript:doDeleteExtraInfo('$id', '$line[subId]', '$line[sida]', '$line[fil]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a><br><br></td>";

		if($cnt == 3){
			echo "</tr>";
			$cnt = 0;
		}

		
		$subIdCnt=$line[subId] + 1;

		
	}

	echo "<form enctype='multipart/form-data' action='addExtraInfoHiddenPage.php' method='post' name='addExtraInfo$id' target='addExtraInfoHiddenPage'>";
	
	echo "<tr><td class='infoTextEmp' colspan='2'>";
	echo "Typ:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name='typ'><option value='3_Bild'>Bild (600*450)</option><option value='4_Logo'>Logo (maxhöjd ca 100-150)</option><option value='2_Film'>Film</option><option value='1_Pdf'>Pdf (första sidan och samt hokerumbygg.se)</option><option value='sida1_Bild'>Bild Sida 1 (360*360) </option><option value='broschyr_Bild'>Bild Broshyr (150*150)</option><option value='allabilder_Bild'>Bild Alla Bilder (150*150)</option><option value='kontakt_Bild'>Bild kontakt (360*360)</option><option value='maklar_Bild'>Bild mäklare (max höjd 200, max bredd 200)</option></select>";
	echo "<br>Fil:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<INPUT TYPE='file' NAME='userfile'>";
	echo "<br>Text:&nbsp;&nbsp;&nbsp;<input type='text' name='text' size='60'>";
	echo "<br><a href=javascript:submitExtrInfoForm(document.addExtraInfo$id); class='button' id='action_button'><< Lägg till >></a>";
	echo "</td></tr>";
	echo "<input type='hidden' name='id' value='$id'>";
	echo "<input type='hidden' name='projektId' value='$id'>";
	echo "<input type='hidden' name='subId' value='$subIdCnt'>";
	echo "<input type='hidden' name='sida' value='bostader'>";

	echo "</form>";
	echo "</table></td></tr>";
    
	echo "<tr height='20'><td colspan='2'></tr>";
	echo "<tr height='1'>";
    echo "<td colspan='2' bgcolor='#AAAAAA'>";


	echo "\n";
}



?>
</table>


<form action="deleteExtraInfo.php" method="post" id="deleteExtraInfo" name="deleteExtraInfo" target="deleteExtraInfoFrame">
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
<iframe name="addExtraInfoHiddenPage" id="addExtraInfoHiddenPage" src="addExtraInfoHiddenPage.php" width="100%" height="0" frameborder="0"></iframe>
<iframe name="deleteExtraInfoFrame" id="deleteExtraInfoFrame" src="deleteExtraInfo.php" width="100%" height="0" frameborder="0"></iframe>
<br> 



</BODY>
<script>
	parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight + 1500);
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
	if(update == "1")
		//parent.document.location.reload();
</script>
</HTML>