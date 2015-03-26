
<HTML>

<HEAD>

<TITLE>* * G O L F B O K N I N G  * *</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">

</HEAD>

<script>

function submitFormAdd(form){
	if(form.namnToAdd.value == ""){
		alert("Du måste lägga in ditt namn innan du klickar på Lägg till.");
		return;
	}
	form.submit();

}

function submitFormDelete(form){
	form.submit();
}


</script>




<BODY>


<?php
// Connecting, selecting database
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
    or die("Could not connect");
mysql_select_db("1312347")
    or die("Could not select database");

$namnToAdd=$HTTP_POST_VARS["namnToAdd"];
$namnToDel=$HTTP_POST_VARS["namnToDel"];
$id=$HTTP_POST_VARS["id"];

if ($namnToAdd) {
	$query = "UPDATE golfbokning SET namn = '$namnToAdd' WHERE id = '$id'";
	$result = mysql_query($query)
	or die("Query failed");
}

if ($namnToDel) {
	$query = "UPDATE golfbokning SET namn = '' WHERE id = '$id'";
	$result = mysql_query($query)
	or die("Query failed");
}


?>


<div style="visibility:visible;position:absolute;left:385px;top:30px">
<img src='golfbild.jpg' width="180">
</div>

<table border="0" bgcolor="#000000" cellpadding="0" cellspacing="0" width="640">
	<tr>
		<td width="100%">
			<table border="0" bgcolor="#ffffff" cellpadding="4" cellspacing="0" width="640" rules="none">
			  <tr>
				<td><img src='../bilder/h_bygg.jpg'><span id="headerText">&nbsp;&nbsp;&nbsp;&nbsp;GOLFBOKNING</span></td>
			  </tr>
    		  <tr VALIGN="TOP">
					<td class="infoText">
					<br> Här kan du boka dag för att spela golf.
					
					<br><br> Boka en dag genom att skriva in ditt namn och klicka på "Lägg till >>".
					<br>Ångrar du dig kan du avboka din golfdag genom att klicka på "Ta bort >>".
					<br>
					</td>
			   </tr>
			</table>
			</td>
		</tr>
	</table>

<table cellpadding="1" cellspacing="0">
<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT id, veckodag, dag, manad, namn FROM golfbokning order by id";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
$prevManad = "";
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$id=$line[id];
	$namn=$line[namn];	
	$manad = $line[manad];
	if($manad != $prevManad){
	echo "<tr height='25'><td colspan=4></td></tr>";
	echo "<tr><td colspan=4 class='tdHeader'>$manad</td></tr>";
	}
    echo "<tr height='25'>";
		echo "<td class='infoText'>$line[veckodag]</td>";
		echo "<td class='infoText'>$line[dag] $line[manad]</td>";
		if ($namn){
			echo "<form action=golfbokning.php method='post' name='delForm$id'>";
			echo "<td class='infoText'>$line[namn]</td>";
			echo "<input type='hidden' name='namnToDel' value=$namn></td>";
			echo "<input type='hidden' name='id' value=$id></td>";
			echo "<td><a href=javascript:submitFormDelete(document.delForm$id); class='button' id='action_button'>&nbsp;&nbsp; Ta bort >></a></td>";
			echo "</form>";
		}else{
			echo "<form action=golfbokning.php method='post' name='addForm$id'>";
			echo "<td class='infoText'>";
			echo "<input type='text' name='namnToAdd' size='60'>";
			echo "<input type='hidden' name='id' value=$id></td>";
			echo "<td><a href=javascript:submitFormAdd(document.addForm$id); class='button' id='action_button'>&nbsp;&nbsp; Lägg till >></a></td>";
			echo "</form>";
		}
	echo "</tr>";
	echo "\n";
	$prevManad = $manad;
}
?>
</table>


</BODY>
</HTML>