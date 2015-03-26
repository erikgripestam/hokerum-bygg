
<HTML>

<HEAD>

<TITLE>Ledigt</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">

</HEAD>

<script>
function setContentHeight(h){
	document.getElementById("contentFrame").style.height = h + 100;
}

function prepareForNew(){
	document.getElementById("action_button").innerHTML = "&lt;&lt; Uppdatera &gt;&gt;";
	document.location.reload();
}

function submitForm(){

	var form = document.ledigt;

    if(form.ort.value == ""){
		alert("Ort måste fyllas i.");
		return;
	}else if(form.adress.value == ""){
		alert("Adress måste fyllas i.");
		return;
	}else if(form.typ.value == ""){
		alert("Typ måste fyllas i.");
		return;
	}
	
	form.submit();

}


</script>


<BODY>

<table border="0" bgcolor="#000000" cellpadding="0" cellspacing="0" width="640">
	<tr>
		<td width="100%">
			<table border="0" bgcolor="#ffffff" cellpadding="4" cellspacing="0" width="640" rules="none">
			  <tr>
				<td class="infoTextEmp">Administration lediga objekt</td>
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


<form enctype="multipart/form-data" action="ledigt.php" method='post' name="ledigt" target="contentFrame">
<table>
<tr><td align="right" class="infoText">* Ort:</td><td align="left"><input type="text" name="ort" size="60"></td></tr>
<tr><td align="right" class="infoText">* Adress:</td><td align="left"><input type="text" name="adress" size="60"></td></tr>
<tr><td align="right" class="infoText">* Typ:</td><td align="left"><input type="text" name="typ" size="60"></td></tr>
<tr><td align="right" class="infoText">Storlek:</td><td align="left" class="infoText"><input type="text" name="storlek" size="10"> kvm</td></tr>
<tr><td align="right" class="infoText">Hyra:</td><td align="left" class="infoText"><input type="text" name="hyra" size="10"> kr/månad</td></tr>
<tr><td align="right" class="infoText">Ledigt datum:</td><td align="left" class="infoText"><input type="text" name="datum" size="10"> (åååå-mm-dd)</td></tr>
<tr><td align="right" class="infoText">Bild:</td><td align="left" class="infoText"> <INPUT TYPE="file" NAME="userfile"></td></tr>

<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Lägg till >></a></td></tr>

</table>
<input type="hidden" name="update" value="0">
<input type="hidden" name="id" value="">
</form>

<iframe name="contentFrame" id="contentFrame" src="ledigt.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>
</HTML>