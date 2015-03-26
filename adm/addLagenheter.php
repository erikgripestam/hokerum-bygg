
<HTML>

<HEAD>

<TITLE>Lägenheter</TITLE>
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
	var form = document.lagenheter;

	var index = form.sel_projektId.selectedIndex;
	var projektId = form.sel_projektId.options[index].value;
	form.projektId.value = projektId;

	var index = form.sel_status.selectedIndex;
	var status = form.sel_status.options[index].value;
	form.status.value = status;


	form.submit();
}


</script>


<BODY>

<table border="0" bgcolor="#000000" cellpadding="0" cellspacing="0" width="640">
	<tr>
		<td width="100%">
			<table border="0" bgcolor="#ffffff" cellpadding="4" cellspacing="0" width="640" rules="none">
			  <tr>
				<td class="infoTextEmp">Administration Lägenheter</td>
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


<form enctype="multipart/form-data" action="lagenheter.php" method='post' name="lagenheter" target="contentFrame">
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


<tr><td align="right" class="infoText">Lägenhetsnummer:</td><td align="left"><input type="text" name="lghNr" size="60"></td></tr>
<tr><td align="right" class="infoText">Våningplan:</td><td align="left"><input type="text" name="vaning" size="60"></td></tr>
<tr><td align="right" class="infoText">Antal rum:</td><td align="left"><input type="text" name="rum" size="60"></td></tr>
<tr><td align="right" class="infoText">Storlek:</td><td align="left"><input type="text" name="storlek" size="60"></td></tr>
<tr><td align="right" class="infoText">Insats:</td><td align="left"><input type="text" name="insats" size="60"></td></tr>
<tr><td align="right" class="infoText">Månadsavgift:</td><td align="left"><input type="text" name="manadsavgift" size="60"></td></tr>
<tr><td align="right" class="infoText">Balkong kvm:</td><td align="left"><input type="text" name="balkong" size="60"></td></tr>
<tr><td align="right" class="infoText">Övrigt:</td><td align="left"><input type="text" name="ovrigt" size="60"></td></tr>

<tr><td align="right" class="infoText">Status:</td><td align="left" class="infoText">
<select name="sel_status">
<option value="Ledig">Ledig</option>
<option value="Reserverad">Reserverad</option>
<option value="Bokad">Bokad</option>
<option value="Såld">Såld</option>
</select><input type="hidden" name="status" size="10"></td></tr>

<tr><td align="right" class="infoText">Planlösning (jpg/pdf):</td><td align="left" class="infoText"> <INPUT TYPE="file" NAME="userfile"></td></tr>

<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Lägg till >></a></td></tr>

</table>
<input type="hidden" name="update" value="0">
<input type="hidden" name="id" value="">
</form>

<iframe name="contentFrame" id="contentFrame" src="lagenheter.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>
</HTML>