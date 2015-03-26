
<HTML>

<HEAD>

<TITLE>Projekt</TITLE>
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
	var form = document.projekt;

	var index = form.sel_visa.selectedIndex;
	var visa = form.sel_visa.options[index].value;
	form.visa.value = visa;

	var index = form.sel_status.selectedIndex;
	var status = form.sel_status.options[index].value;
	form.status.value = status;

	var index = form.sel_typ.selectedIndex;
	var typ = form.sel_typ.options[index].value;
	form.typ.value = typ;


	form.submit();
}


</script>


<BODY>

<table border="0" bgcolor="#000000" cellpadding="0" cellspacing="0" width="640">
	<tr>
		<td width="100%">
			<table border="0" bgcolor="#ffffff" cellpadding="4" cellspacing="0" width="640" rules="none">
			  <tr>
				<td class="infoTextEmp">Administration Projekt</td>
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


<form enctype="multipart/form-data" action="projekt.php" method='post' name="projekt" target="contentFrame">
<table>
<tr><td align="right" class="infoText">Visa på hemsidan:</td><td align="left" class="infoText">
<select name="sel_visa">
<option value="ja">ja</option>
<option value="nej">nej</option>
</select>
<input type="hidden" name="visa" size="10"></td></tr>


<tr><td align="right" class="infoText">Namn:</td><td align="left"><input type="text" name="namn" size="60"></td></tr>
<tr><td align="right" class="infoText">Ort:</td><td align="left"><input type="text" name="ort" size="60"></td></tr>
<tr><td align="right" class="infoText">Antal lägenheter:</td><td align="left"><input type="text" name="antalLgh" size="60"></td></tr>
<tr><td align="right" class="infoText">Uppdragsgivare:</td><td align="left"><input type="text" name="uppdragsGivare" size="60"></td></tr>
<tr><td align="right" class="infoText">Status:</td><td align="left" class="infoText">
<select name="sel_status">
<option value="pågående">Pågående</option>
<option value="genomförd">Genomförd</option>
</select>
<input type="hidden" name="status" size="10"></td></tr>

<tr><td align="right" class="infoText">Typ:</td><td align="left" class="infoText">
<select name="sel_typ">
<option value="bostad">Bostad</option>
<option value="skola">Skola</option>
<option value="industri">Industri</option>

</select>
<input type="hidden" name="typ" size="10"></td></tr>

<tr><td align="right" class="infoText">Information:</td><td align="left"><textarea name="info" rows="5" cols="46"></textarea></td></tr>
<tr><td align="right" class="infoText">Bild:</td><td align="left" class="infoText"> <INPUT TYPE="file" NAME="userfile"></td></tr>

<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Lägg till >></a></td></tr>

</table>
<input type="hidden" name="update" value="0">
<input type="hidden" name="id" value="">
</form>

<iframe name="contentFrame" id="contentFrame" src="projekt.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>
</HTML>