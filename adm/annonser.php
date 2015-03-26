
<HTML>

<HEAD>

<TITLE>Annonser</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id){

	var form = document.deleteContent;
	form.id.value = id;
	form.dbTable.value="annonser";
	form.submit();

}

function doUpdate(id){

	var form = parent.document.annonser;

	form.rubrik.value=document.getElementById("rubrik" + id).innerHTML;
	form.info.value=document.getElementById("info" + id).innerHTML;
	
	form.update.value="1";
	form.id.value=id;
	parent.document.getElementById("action_button").innerHTML = "<< Uppdatera >>";
	form.rubrik.focus();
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

$rubrik=$_POST["rubrik"];
$text=$_POST["info"];

if ($rubrik) {

	if($update == 0){
		$query = "Insert into annonser (rubrik, info) values('$rubrik', '$info')";
	}else{
		$query = "UPDATE annonser SET rubrik = '$rubrik', info = '$info' WHERE id = '$id'";
	}

$result = mysql_query($query)
or die("Query failed");

}

?>


<table cellpadding="2" cellspacing="0" border="0" width="450" id="tbl">

<tr>
<td width="35" class="tdHeader">&nbsp</td>
<td width="200" class="tdHeader">Annonser</td>

</tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT rubrik, info, id FROM annonser";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
    echo "<tr>";
		echo "<td class='infoText'><a href=\"javascript:doDelete('$id');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;</td>";

		echo "<td class='infoText'><b><span id='rubrik$id'>$line[rubrik]</span></b><br>";
		echo "<span id='info$id'>$line[info]</span></td>";
	echo "</tr>";
	echo "\n";
}
?>
</table>

<form action="deleteContent.php" method='post' name="deleteContent" target="deleteContentFrame">
<input type="hidden" name="id" value="">
<input type="hidden" name="dbTable" value="">
</form>

<iframe name="deleteContentFrame" id="deleteContentFrame" src="deleteContent.php" width="100%" height="0" frameborder="0"></iframe><br> 



</BODY>
<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>
</HTML>