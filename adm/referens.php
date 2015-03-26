
<HTML>

<HEAD>

<TITLE>Referenser</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function doDelete(id, fileName){

	var form = document.deleteContent;
	form.id.value = id;
	form.fileName.value = "../bilder/referens/" + fileName;
	form.dbTable.value="referens";
	form.submit();

}

function doUpdate(id){

	var form = parent.document.referens;

	form.foretag.value=document.getElementById("foretag" + id).innerHTML;
	form.namn.value=document.getElementById("namn" + id).innerHTML;
	form.tel.value=document.getElementById("tel" + id).innerHTML;
	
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

$foretag=$_POST["foretag"];
$namn=$_POST["namn"];
$tel=$_POST["tel"];

//print "$foretag, $namn, $tel";


if ($namn) {

	if($update == 0){
		$query = "Insert into referenser (foretag, namn, tel) values('$foretag', '$namn', '$tel')";
	}else{
		$query = "UPDATE referenser SET foretag = '$foretag', namn = '$namn', tel = '$tel' WHERE id = '$id'";
	}

$result = mysql_query($query)
or die("Query failed");

}

?>


<table cellpadding="2" cellspacing="0" border="0" id="tbl">

<tr>
<td width="35" class="tdHeader">&nbsp</td>
<td width="200" class="tdHeader">Företag</td>
<td width="150" class="tdHeader">Namn</td>
<td width="70" class="tdHeader">Tel</td>

</tr>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT foretag, namn, tel, id FROM referenser";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
    echo "<tr>";
		echo "<td class='infoText'><a href=\"javascript:doDelete('$id', '$line[bild]');\" style='color:red;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='del.jpg'></a>&nbsp;&nbsp;<a href=\"javascript:doUpdate('$id');\" style='color:green;font-weight:bold;text-decoration:none;'><img style='border-style:none;' src='update.jpg'></a>&nbsp;&nbsp;</td>";
		echo "<td class='infoText'><span id='foretag$id'>$line[foretag]</span> </td>";
		echo "<td class='infoText'><span id='namn$id'>$line[namn]</span> </td>";
		echo "<td class='infoText'><span id='tel$id'>$line[tel]</span></td>";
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