
<HTML>

<HEAD>

<TITLE>Aktuellt</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


</HEAD>

<script>

function setContentHeight(h){
	document.getElementById("contentFrame").style.height = h + 50;
}

function submitForm(val){
	var form = document.firstPage;
	
	//Get selected 
	var nyheter= ",";
	var cnt = 0;
	
	for (var i = 0; i < form.elements.length; i++ ) {
        if (form.elements[i].type == 'checkbox') {
            if (form.elements[i].checked == true) {
                nyheter += form.elements[i].value + ',';
				cnt =cnt+1;
            }
        }
    }

	if(cnt != 3){
		alert("Du behöver välja exakt tre för att första sidan ska se korrekt ut. Försök igen.");
		return;
	}
		
	form.nyheter.value = nyheter;
	form.submit();

}

</script>




<BODY>
<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Administration Första sidan</span>&nbsp;&nbsp;</div> 
<table border="0" cellpadding="0" cellspacing="0" width="640">
<tr height="20"><td></td></tr>
	<tr>
		<td width="100%">
			<table border="0" bgcolor="#ffffff" cellpadding="4" cellspacing="0" width="640" rules="none">
    		  <tr VALIGN="TOP">
					<td width=550 class="infoText">
					<br>
					Här bestämmer du vad som ska visas på första sida. Välj ut de <b>tre</b> du vill ska visas och klicka på "Uppdatera".
					</td>
			   </tr>
			</table>
			</td>
		</tr>
	</table>

<form enctype="multipart/form-data" action="firstPage.php" method='post' name="firstPage" target="contentFrame">
<table>


<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT rubrik, id FROM nyheter order by id desc";
$result = mysql_query($query)
or die("Query failed");

$query2 = "SELECT nyheter FROM first_page";
$result2 = mysql_query($query2)
or die("Query failed");


$showOnFirstPage = "";
while ($line2 = mysql_fetch_array($result2, MYSQL_ASSOC)) {
	$showOnFirstPage = $line2[nyheter];
}


// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	echo "<tr><td>";
		if(strpos($showOnFirstPage ,$line[id] . ",") >= 1){
			echo "<input type='checkbox' name='nyheter_cbx' value='$line[id]' checked><span class='infoText'>$line[rubrik]</span>";
		}else{
			echo "<input type='checkbox' name='nyheter_cbx' value='$line[id]'><span class='infoText'>$line[rubrik]</span>";
		}
	
	echo "</td></tr>";
}

?>
<input type="hidden" name="nyheter" value="">

<tr><td colspan='2' align='middle'><a href='javascript:submitForm();' class='button' id='action_button'><< Uppdatera >></a></td></tr>

</table>
 </form>

<iframe name="contentFrame" id="contentFrame" src="firstPage.php" width="100%" height="80%" frameborder="0"></iframe><br> 

</BODY>

<script>
	parent.setContentHeight(1500);
</script>

</HTML>