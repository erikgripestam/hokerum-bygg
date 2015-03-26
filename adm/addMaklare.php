
<HTML>

<HEAD>

<TITLE>Administrera åtkomst för mäklare</TITLE>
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
	var form = document.maklare;

	var index = form.sel_projektId.selectedIndex;
	var projektId = form.sel_projektId.options[index].value;
	form.projektId.value = projektId;

	form.submit();
}


</script>


<BODY>

<table border="0" bgcolor="#000000" cellpadding="0" cellspacing="0" width="640">
	<tr>
		<td width="100%">
			<table border="0" bgcolor="#ffffff" cellpadding="4" cellspacing="0" width="640" rules="none">
			  <tr>
				<td class="infoTextEmp">Administrera åtkomst för mäklare</td>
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


<form enctype="multipart/form-data" action="maklare.php" method='post' name="maklare" target="contentFrame">
<table>
<tr><td align='right' class='infoText'>Projekt:</td><td align='left' class='infoText'>
<select name='sel_projektId'>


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
<input type='hidden' name='projektId' size='10'></td></tr>
<tr><td align="right" class="infoText">Användarnamn:</td><td align="left"><input type="text" name="user" size="60"></td></tr>
<tr><td align="right" class="infoText">Lösenord:</td><td align="left"><input type="text" name="password" size="60"></td></tr>
<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Lägg till >></a></td></tr>

</table>
<input type="hidden" name="update" value="0">
<input type="hidden" name="id" value="">
</form>

<iframe name="contentFrame" id="contentFrame" src="maklare.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>
</HTML>