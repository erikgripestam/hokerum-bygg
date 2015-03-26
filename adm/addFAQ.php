
<HTML>

<HEAD>

<TITLE>Frågor och Svar</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


</HEAD>

<script>

function setContentHeight(h){
	document.getElementById("contentFrame").style.height = h + 50;
}

function prepareForNew(){
	document.getElementById("action_button").innerHTML = "&lt;&lt; Uppdatera &gt;&gt;";
	document.location.reload();
}

function submitForm(){

	var form = document.faq;

    if(form.fraga.value == ""){
		alert("Fråga måste fyllas i.");
		return;
	}else if(form.fraga.value.length > 400){
		alert("Frågan kan inte vara längre än 400 tecken.");
		return;
	}else if(form.svar.value == ""){
		alert("Svar måste fyllas i.");
		return;
	}else if(form.svar.value.length > 400){
		alert("Svaret kan inte vara längre än 400 tecken.");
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
				<td class="infoTextEmp">Administration FAQ</td>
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


<form action="FAQ.php" method='post' name="faq" target="contentFrame">
<table>
<tr><td align="right" class="infoText">* Fråga:</td><td align="left"><textarea name="fraga" rows="5" cols="46"></textarea></td></tr>
<tr><td align="right" class="infoText">* Svar:</td><td align="left"><textarea name="svar" rows="5" cols="46"></textarea></td></tr>
<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Lägg till >></a></td></tr>


</table>
<input type="hidden" name="update" value="0">
<input type="hidden" name="id" value="">
</form>

<iframe name="contentFrame" id="contentFrame" src="FAQ.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>
</HTML>