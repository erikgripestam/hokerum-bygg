
<HTML>

<HEAD>

<TITLE>Intern Information</TITLE>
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
	var form = document.internInfo;
	form.submit();
}


</script>


<BODY>

<table border="0" bgcolor="#000000" cellpadding="0" cellspacing="0" width="640">
	<tr>
		<td width="100%">
			<table border="0" bgcolor="#ffffff" cellpadding="4" cellspacing="0" width="640" rules="none">
			  <tr>
				<td class="infoTextEmp">Administration Intern Information</td>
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


<form enctype="multipart/form-data" action="internInfo.php" method='post' name="internInfo" target="contentFrame">
<table>
<tr><td align="right" class="infoText">Huvudrubrik:</td><td align="left"><input type="text" name="huvudRubrik" size="80"></td></tr>
<tr><td align="right" class="infoText">Huvudtext:</td><td align="left"><textarea name="huvudText" rows="3" cols="60"></textarea></td></tr>
<tr><td align="right" class="infoText">Rubrik 1:</td><td align="left"><input type="text" name="rubrik1" size="80"></td></tr>
<tr><td align="right" class="infoText">Text 1:</td><td align="left"><textarea name="text1" rows="3" cols="60"></textarea></td></tr>
<tr><td align="right" class="infoText">Rubrik 2:</td><td align="left"><input type="text" name="rubrik2" size="80"></td></tr>
<tr><td align="right" class="infoText">Text 2:</td><td align="left"><textarea name="text2" rows="3" cols="60"></textarea></td></tr>
<tr><td align="right" class="infoText">Rubrik 3:</td><td align="left"><input type="text" name="rubrik3" size="80"></td></tr>
<tr><td align="right" class="infoText">Text 3:</td><td align="left"><textarea name="text3" rows="3" cols="60"></textarea></td></tr>
<tr><td align="right" class="infoText">Bild:</td><td align="left" class="infoText"> <INPUT TYPE="file" NAME="userfile"></td></tr>


<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Lägg till >></a></td></tr>

</table>
<input type="hidden" name="update" value="0">
<input type="hidden" name="id" value="">
</form>

<iframe name="contentFrame" id="contentFrame" src="internInfo.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>
</HTML>