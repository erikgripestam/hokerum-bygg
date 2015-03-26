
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
					<li>Radera genom att klicka på <img src='del.jpg'> för den du vill radera.</li></ul>
					</td>
			   </tr>
			   <tr><td><a href="javascript:prepareForNew();" class="button">Förbered för ny >></a></td></tr>
			</table>
			</td>
		</tr>
	</table>


<form enctype="multipart/form-data" action="bostader.php" method='post' name="bostader" target="contentFrame">
<table>
<tr><td align="right" class="infoText">Visningsinformation:</td><td align="left"><input type="text" name="visning" size="99"></td></tr>
<tr><td align="right" class="infoText">Namn:</td><td align="left"><input type="text" name="namn" size="99"></td></tr>

<tr><td align="right" class="infoText">Övergripande beskrivning:</td><td align="left"><textarea name="beskrivning" rows="5" cols="75"></textarea></td></tr>

<tr><td align="right" class="infoText">Ort:</td><td align="left"><input type="text" name="ort" size="99"></td></tr>
<tr><td align="right" class="infoText">Adress:</td><td align="left"><input type="text" name="adress" size="99"></td></tr>
<tr><td align="right" class="infoText">Beskrivning läge:</td><td align="left"><textarea name="lage" rows="5" cols="75"></textarea></td></tr>
<tr><td align="right" class="infoText">Antal hus:</td><td align="left"><input type="text" name="antalHus" size="99"></td></tr>
<tr><td align="right" class="infoText">Antal lägenheter:</td><td align="left"><input type="text" name="antalLgh" size="99"></td></tr>
<tr><td align="right" class="infoText">Storlek lägenheter:</td><td align="left"><input type="text" name="stlkLgh" size="99"></td></tr>
<tr><td align="right" class="infoText">Balkonger:</td><td align="left"><input type="text" name="balkonger" size="99"></td></tr>
<tr><td align="right" class="infoText">Inflyttning:</td><td align="left"><input type="text" name="inflyttning" size="99"></td></tr>
<tr><td align="right" class="infoText">Status försäljning:</td><td align="left"><input type="text" name="statusFors" size="99"></td></tr>
<tr><td align="right" class="infoText">Information:</td><td align="left"><textarea name="merInfo" rows="5" cols="75"></textarea></td></tr>
<tr><td align="right" class="infoText">Bild:</td><td align="left" class="infoText"> <INPUT TYPE="file" NAME="userfile"></td></tr>
<tr><td align="right" class="infoText">Status:</td><td align="left" class="infoText">
<select name="sel_status">
<option value="2 Planerat">Planerat</option>
<option value="1 Under försäljning">Under försäljning</option>
<option value="3 Slutsålt">Slutsålt</option>
</select>
<input type="hidden" name="status" size="10"></td></tr>
<!-- Mäklarinfo -->
<tr><td align="right" class="infoText">Namn mäklare:</td><td align="left"><input type="text" name="maklar_namn" size="60"></td></tr>
<tr><td align="right" class="infoText">Tel mäklare:</td><td align="left"><input type="text" name="maklar_tel" size="20"></td></tr>
<tr><td align="right" class="infoText">Mailadress mäklare:</td><td align="left" class="infoText"><input type="text" name="maklar_mailadress" size="60"></td></tr>
<tr><td align="right" class="infoText">Hemsida mäklare:</td><td align="left" class="infoText"><input type="text" name="maklar_webadress" size="60"></td></tr>
<tr><td align="right" class="infoText">Bild mäklare:</td><td align="left" class="infoText"> <INPUT TYPE="file" NAME="maklar_userfile"></td></tr>


<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Lägg till >></a></td></tr>

</table>
<input type="hidden" name="update" value="0">
<input type="hidden" name="id" value="">
</form>

<iframe name="contentFrame" id="contentFrame" src="bostader.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>

<script>
	//parent.setContentHeight(1500);
</script>
</HTML>