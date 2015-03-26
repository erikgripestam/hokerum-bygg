
<HTML>

<HEAD>

<TITLE>Aktuellt</TITLE>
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

	var form = document.nyheter;

	var index = form.sel_bostad.selectedIndex;
	var lank = form.sel_bostad.options[index].value;
	form.lank.value = lank;

	form.submit();

}


</script>


<BODY>

<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Administration Aktuellt</span>&nbsp;&nbsp;</div> 


<table border="0" cellpadding="0" cellspacing="0" width="640">

<tr height="20"><td></td></tr>

	<tr>
		<td width="100%">
			<table border="0" bgcolor="#ffffff" cellpadding="4" cellspacing="0" width="640" rules="none">
			 <!--  <tr>
				<td class="infoTextEmp">Administration Nyheter</td>
			  </tr> -->
    		  <tr VALIGN="TOP">
					<td width=550 class="infoText">
					<br> <ul><li>Lägg till ny genom att fylla i formuläret nedan och klicka på "Lägg till". Har du precis uppdaterat en post, behöver du klicka på "Förbered för ny >>" för att förbereda forumäret för en ny.</li> 
					<li>Uppdatera en befintlig genom att klicka på <img src='update.jpg'> för den du vill uppdatera, ändra i formuläret och klicka på "Uppdatera".</li>
					<li>Radera genom att klicka på <img src='del.jpg'> för den du vill radera.</li>

					<li>Det finns två sätt att lägga in en nyhet. Antingen lägger man in den med Information och ev bild, eller så lägger man in en länk dit man vill att länken "Läs mer" ska leda till.</li>
					</ul>
					</td>
			   </tr>
			   <tr><td><a href="javascript:prepareForNew();" class="button">Förbered för ny >></a></td></tr>
			</table>
			</td>
		</tr>
	</table>


<form enctype="multipart/form-data" action="nyheter.php" method='post' name="nyheter" target="contentFrame">
<table>
<tr><td align="right" class="infoText">* Rubrik:</td><td align="left"><input type="text" name="rubrik" size="99"></textarea></td></tr>
<tr><td align="right" class="infoText">* Kort information på första sidan:</td><td align="left"><input type="text" name="infokort" size="99"></textarea></td></tr>
<tr><td align="right" class="infoText">Information:</td><td align="left"><textarea name="info" rows="5" cols="75"></textarea></td></tr>
<tr><td align="right" class="infoText">Bild:</td><td align="left" class="infoText"> <INPUT TYPE="file" NAME="userfile"></td></tr>
<tr><td align="right" class="infoText">Bostad:</td><td align="left"><select name='sel_bostad'><option value=""></option>


<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT namn, id FROM bostader order by namn";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
echo "<option value=\"$line[id]\">$line[namn]</option>";
}
?>
</select>
<input type="hidden" name="lank" size="10">


</td></tr>
<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Lägg till >></a></td></tr>


</table>
<input type="hidden" name="update" value="0">
<input type="hidden" name="id" value="">
</form>



<iframe name="contentFrame" id="contentFrame" src="nyheter.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>

<script>
	parent.setContentHeight(1500);
</script>

</HTML>