
<HTML>

<HEAD>

<TITLE>Bostäder</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">

</HEAD>

<script>

function setContentHeight(h){
	document.getElementById("contentFrame").style.height = h + 150;
}

function prepareForNew(){
	document.getElementById("action_button").innerHTML = "&lt;&lt; Uppdatera &gt;&gt;";
	document.location.reload();
}

function submitForm(){
	var form = document.bostader;

	var index = form.sel_status.selectedIndex;
	var status = form.sel_status.options[index].value;
	form.status.value = status;

	var index = form.sel_visasPa.selectedIndex;
	var visasPa = form.sel_visasPa.options[index].value;
	form.visasPa.value = visasPa;

	form.projektId.value = form.id.value;

	form.submit();
}

function showProject(){
	var form = document.bostader;

	var index = form.sel_projektId.selectedIndex;
	var projektId = form.sel_projektId.options[index].value;
	form.projektId.value = projektId;

	form.update.value = "2";

	form.submit();
}

</script>


<BODY>

<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Administration Bostäder Under försäljning och planerade</span>&nbsp;&nbsp;</div> 

<table border="0" bgcolor="#000000" cellpadding="0" cellspacing="0" width="640">
	<tr>
		<td width="100%">
			<table border="0" bgcolor="#ffffff" cellpadding="4" cellspacing="0" width="640" rules="none">
			  <tr height="30">
				<td class="infoTextEmp"><!-- Administration Bostäder --></td>
			  </tr>
    		   <tr VALIGN="TOP">
					<td width=550 class="infoText">
					<br> <ul><li>Lägg till ny genom att fylla i formuläret nedan och klicka på "Lägg till". Har du precis uppdaterat en post, behöver du klicka på "Förbered för ny >>" för att förbereda forumäret för en ny.</li> 
					<li>Uppdatera en befintlig genom att klicka på <img src='update.jpg'> för den du vill uppdatera, ändra i formuläret och klicka på "Uppdatera".</li>
					<li>Radera genom att klicka på <img src='del.jpg'> för den du vill radera.</li>
					<li>Fält markerade med * visas på www.hokerumbygg.se.</li></ul>
					</td>
			   </tr>
			   <tr><td><a href="javascript:prepareForNew();" class="button">Förbered för ny >></a></td></tr>
			</table>
			</td>
		</tr>
	</table>


<form enctype="multipart/form-data" action="bostader2.php" method='post' name="bostader" target="contentFrame">
<table cellpadding="2" cellspacing="0" border="0">



<tr bgcolor="#F1F4EC"><td align="right" class="infoText">Status:</td><td align="left" class="infoText">
<select name="sel_status">
<option value="2 Planerat">Planerat</option>
<option value="1 Under försäljning">Under försäljning</option>
<option value="3 Slutsålt">Slutsålt</option>
</select>
<input type="hidden" name="status" size="20"></td></tr>

<tr bgcolor="#F1F4EC"><td align="right" class="infoText">Projektet ska visas på:</td><td align="left" class="infoText">
<select name="sel_visasPa">
<option value="visa_ej">Visa ej</option>
<option value="hokerumbygg_lite">www.hokerumbygg.se</option>
<!-- <option value="hokerumbygg_mycket">Mycket info på www.hokerumbygg.se</option> -->
<option value="egen_hemsida">Egen hemsida</option>
</select>
<input type="hidden" name="visasPa" size="20"></td></tr>
<tr bgcolor="#F1F4EC"><td align="right" class="infoText">Domän:</td><td align="left"><input type="text" name="domanNamn" size="60"> <span class="infoText">(tex www.sjoporten.se)</span></td></tr>

<th height="3" colspan="2"></th>

<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Namn:</td><td align="left"><input type="text" name="namn" size="99"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Ort:</td><td align="left"><input type="text" name="ort" size="99"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Adress:</td><td align="left"><input type="text" name="adress" size="99"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Bild på www.hokerumbygg.se:</td><td align="left" class="infoText"> <INPUT TYPE="file" NAME="userfile"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Information på www.hokerumbygg.se:</td><td align="left"><textarea name="merInfo" rows="5" cols="75"></textarea></td></tr>
<th height="3" colspan="2"></th>

<!-- <tr><td align="right" class="infoText">Beskrivning läge:</td><td align="left"><textarea name="lage" rows="5" cols="75"></textarea></td></tr> -->
<tr bgcolor="#F1F4EC"><td align="right" class="infoText">Övergripande beskrivning <br>Egen hemsida (sida 1):</td><td align="left"><textarea name="beskrivning" rows="5" cols="75"></textarea></td></tr>
<tr bgcolor="#F1F4EC"><td align="right" class="infoText">*Visningsinformation:</td><td align="left"><textarea name="visning" rows="3" cols="75"></textarea></td></tr>

<th height="3" colspan="2"></th>

<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Antal hus:</td><td align="left"><input type="text" name="antalHus" size="99"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Antal lägenheter:</td><td align="left"><input type="text" name="antalLgh" size="99"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Storlek lägenheter:</td><td align="left"><input type="text" name="stlkLgh" size="99"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Balkonger:</td><td align="left"><input type="text" name="balkonger" size="99"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">*Inflyttning:</td><td align="left"><input type="text" name="inflyttning" size="99"></td></tr>
<!-- <tr><td align="right" class="infoText">Status försäljning:</td><td align="left"><input type="text" name="statusFors" size="99"></td></tr> -->


<!-- <tr><td align="right" class="infoText">Visningsinformation:</td><td align="left"><input type="text" name="visning" size="99"></td></tr> -->
<th height="3" colspan="2"></th>


<tr bgcolor="#F1F4EC"><td align="right" class="infoText">Information under <br>Kontakt-fliken:</td><td align="left"><textarea name="kontakt" rows="3" cols="75"></textarea></td></tr>

<!-- Mäklarinfo -->
<tr bgcolor="#F1F4EC"><td align="right" class="infoText">Namn mäklare:</td><td align="left"><input type="text" name="maklar_namn" size="60"></td></tr>
<tr bgcolor="#F1F4EC"><td align="right" class="infoText">Tel mäklare:</td><td align="left"><input type="text" name="maklar_tel" size="20"></td></tr>
<tr bgcolor="#F1F4EC"><td align="right" class="infoText">Mailadress mäklare:</td><td align="left" class="infoText"><input type="text" name="maklar_mailadress" size="60"></td></tr>
<tr bgcolor="#F1F4EC"><td align="right" class="infoText">Hemsida mäklare:</td><td align="left" class="infoText"><input type="text" name="maklar_webadress" size="60"></td></tr>
<th height="3" colspan="2"></th>

<!-- Inställningar hemsida -->
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">Färg huvud och fot:</td><td align="left"><input type="text" name="fargHuvudFot" size="60"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">Färg text:</td><td align="left"><input type="text" name="fargInfoText" size="60"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">Färg rubriker:</td><td align="left"><input type="text" name="fargInfoTextHeaderBig" size="60"></td></tr>

<tr bgcolor="#E9E9E9"><td align="right" class="infoText">Färg länkar huvud:</td><td align="left"><input type="text" name="fargNavText" size="60"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">Färg länkar huvud aktiv:</td><td align="left"><input type="text" name="fargNavTextSel" size="60"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">Färg länkar:</td><td align="left"><input type="text" name="fargLink" size="60"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">Färg mäklarinfo i fot:</td><td align="left"><input type="text" name="fargMaklarLink" size="60"></td></tr>
<tr bgcolor="#E9E9E9"><td align="right" class="infoText">Färg "linjer" sida 1:</td><td align="left"><input type="text" name="fargBoxHeader" size="60"></td></tr>

<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Lägg till >></a><br><br></td></tr>


<tr bgcolor="#E9E9E9"><td colspan="2" class="infoText">


<tr bgcolor="#E9E9E9"><td align="right" class="infoText">Visa information för:</td><td align="left">
<select name='sel_projektId' onchange="javascript:showProject();">
<option value='0'></option>

<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");


$query = "SELECT id, namn FROM bostader where status <> '3 Slutsålt'";
$result = mysql_query($query)
or die("Query failed");

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {

echo "<option value='$line[id]'>$line[namn]</option>";

}
?>
</select>
</td></tr>
<input type="hidden" name="projektId" value="">
<!-- <a href="javascript:showProject();" class="button" id="action_button"><< Visa >></a> -->
</td></tr>



</table>
<input type="hidden" name="update" value="0">
<input type="hidden" name="id" value="">
</form>







<iframe name="contentFrame" id="contentFrame" src="bostader2.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>

<script>
	//parent.setContentHeight(1500);
</script>
</HTML>