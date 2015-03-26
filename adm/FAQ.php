
<HTML>

<HEAD>

<TITLE>Frågor och svar</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id, fileName){

	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/faq/" + fileName;
	form.dbTable.value="faq";
	form.submit();

}

function doUpdate(id){

	var form = parent.document.faq;

	form.fraga.value=document.getElementById("fraga" + id).innerHTML;
	form.svar.value=document.getElementById("svar" + id).innerHTML;
	
	form.update.value="1";
	form.id.value=id;
	parent.document.getElementById("action_button").innerHTML = "<< Uppdatera >>";
	form.fraga.focus();
	parent.window.scrollTo(0,0);
}

</script>


</HEAD>

<BODY>

<?php

// Connecting, selecting database
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
    or die("Could not connect");

mysql_select_db("1312347")
    or die("Could not select database");

$fraga=$_POST["fraga"];
$svar=$_POST["svar"];

//print "$fraga, $svar";



if ($fraga) {

	if($update == 0){
		$query = "Insert into faq (fraga, svar) values('$fraga', '$svar')";
	}else{
		$query = "UPDATE faq SET fraga = '$fraga', svar = '$svar' WHERE id = '$id'";
	}

$result = mysql_query($query)
or die("Query failed");

}

?>


<table cellpadding="2" cellspacing="0" border="0" width="450" id="tbl">

<tr>
<td width="35" class="tdHeader">&nbsp</td>
<td width="200" class="tdHeader">Fråga och Svar</td>
<!-- <td width="200" class="tdHeader">Svar</td> -->

</tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT fraga, svar, id FROM faq";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
    echo "<tr>";
		echo "<td class='infoText'><a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;</td>";

		echo "<td class='infoText'><b><span id='fraga$id'>$line[fraga]</span></b><br>";
		echo "<span id='svar$id'>$line[svar]</span></td>";
	echo "</tr>";
	echo "\n";
}
?>
</table>

<form action="deleteContent.php" method='post' name="deleteContent" target="deleteContentFrame">
<input type="hidden" name="id" value="">
<input type="hidden" name="dbTable" value="">
<input type="hidden" name="fileName" value="">
</form>

<iframe name="deleteContentFrame" id="deleteContentFrame" src="deleteContent.php" width="100%" height="0" frameborder="0"></iframe><br> 



</BODY>
<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>
</HTML>