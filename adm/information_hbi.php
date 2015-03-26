
<HTML>

<HEAD>

<TITLE>Information Hyreslägenheter</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id, fileName){

	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/information_hbi/" + fileName;
	form.dbTable.value="information_hbi";
	form.submit();

}

function doUpdate(id){

	var form = parent.document.information_hbi;

	form.foretag.value=document.getElementById("rubrik" + id).innerHTML;
	form.namn.value=document.getElementById("text" + id).innerHTML;
	
	form.update.value="1";
	form.id.value=id;
	parent.document.getElementById("action_button").innerHTML = "<< Uppdatera >>";
	form.foretag.focus();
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
$text=$_POST["text"];

//print "$rubrik, $text";

if ($rubrik) {

	if($update == 0){
		$query = "Insert into information_hbi (rubrik, text) values('$rubrik', '$text')";
	}else{
		$query = "UPDATE information_hbi SET rubrik = '$rubrik', text = '$text' WHERE id = '$id'";
	}

$result = mysql_query($query)
or die("Query failed");

}

?>


<table cellpadding="2" cellspacing="0" border="0" id="tbl">

<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT rubrik, text, id FROM information_hbi";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
    echo "<tr>";
		echo "<td class='infoText'><a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;</td>";
		echo "<td class='infoText'><span id='rubrik$id'><b>$line[rubrik]</b></span><br><span id='text$id'>$line[text]</span></td>";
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
	parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight + 1000);
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>
</HTML>