<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="styles.css" rel="stylesheet" type="text/css">


<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

//$id=$HTTP_POST_VARS["id"];
//$id = $_POST["id"];
$id = "31";


$query = "SELECT fargHuvudFot, fargInfoText, fargInfoTextHeaderBig,fargNavText, fargNavTextSel, fargLink, fargMaklarLink, fargBoxHeader FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

$fargHuvudFot = "";
$fargInfoText = "";
$fargInfoTextHeaderBig = "";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$fargHuvudFot = $line[fargHuvudFot];
	$fargInfoText = $line[fargInfoText];
	$fargInfoTextHeaderBig = $line[fargInfoTextHeaderBig];
	$fargNavText = $line[fargNavText];
	$fargNavTextSel = $line[fargNavTextSel];
	$fargLink = $line[fargLink];
	$fargMaklarLink = $line[fargMaklarLink];
	$fargBoxHeader = $line[fargBoxHeader];

}


echo "<style type='text/css'>";
echo "#topDiv {background-color: #$fargHuvudFot;}";
echo "#navDiv_1_inner{background-color: #$fargHuvudFot;}";
echo "#footer{background-color: #$fargHuvudFot;}";
echo ".infoText{color: #$fargInfoText;}";
echo ".infoTextHeaderBig{color: #$fargInfoTextHeaderBig;}";
echo ".infoTextHeader{color: #$fargInfoTextHeaderBig;}";
echo ".firstPageCell{border-left: 1px solid #$fargInfoTextHeaderBig; vertical-align: top;}";

echo ".navText_1{color: #$fargNavText;}";
echo ".navText_1_Sel{color: #$fargNavTextSel;}";
echo "a.maklar_link{color: #$fargMaklarLink;}";
echo "a.link{color: #$fargLink;}";
echo ".infoTextBoxHeader{color: #$fargBoxHeader;}";
echo ".infoTextMaklare{color: #$fargMaklarLink;}";
echo "</style>";

?>
</head>




<BODY>


<script>
function goToObj(id, no){
	if(no == "nyhet"){
		var form = document.nyhetsObjekt;
	}else if(no == "bostad"){
		var form = document.bostadsObjekt;
	}
	form.id.value = id;
	form.submit();

}
</script>



<table border="0" id="tbl" cellspacing="0" cellpadding="0">

<tr>
<td width="20"></td>
<td width="420"></td>
<td width="20"></td>
<td width="360"></td>
</tr>

<th height="10"></th>

<tr><td></td><td colspan="3" class="infoTextHeaderBig">Välkommen att höra av dig</td></tr>
<tr><td></td><td class="infoText">
<br>Om du har några frågor så tveka inte att ställa dem! Kontakta fastighetsmäklaren som är ansvarig för försäljningen. <br>
Totalentreprenör bakom projektet är Hökerum Bygg.<br><br>

<b>Fastighetsmäklare:</b><br>
<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$id = "31";

$query = "SELECT maklar_namn, maklar_tel, maklar_mailadress, maklar_webadress FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

$query3 = "SELECT fil FROM extraInfo where id = $id and typ = 'maklar_Bild'";
$result3 = mysql_query($query3)
or die("Query failed");
$maklar_bild="";
while ($line3 = mysql_fetch_array($result3, MYSQL_ASSOC)) {
	$maklar_bild="$line3[fil]";
	
}



while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {

if($maklar_bild){
	echo "<br><img border='0' src='../bilder/bostader/$maklar_bild'/><br><br>";
}else{
	echo "$line[maklar_namn]<br>";
}

echo "tel:&nbsp;$line[maklar_tel]<br>";
echo "e-post:&nbsp;<a href='mailto:$line[maklar_mailadress]' class='link'>$line[maklar_mailadress]</a><br>";
echo "hemsida:&nbsp;<a href='$line[maklar_webadress]' target='_new'  class='link'>$line[maklar_webadress]</a><br>";
}


echo "<br><br><b>Totalentreprenör:</b><br><br>";
echo "<a href='http://hokerumbygg.se' target='_new'><IMG style='border: 0;' SRC='../bilder/h_bygg.jpg'></a>&nbsp;";
echo "<br> Boråsvägen 15 C<br>  523 37 Ulricehamn<br>  tel 0321-278 40";

echo "</td><td></td><td>";
$query2 = "SELECT fil FROM extraInfo where id = $id and typ = 'kontakt_Bild'";
$result2 = mysql_query($query2)
or die("Query failed");
while ($line2 = mysql_fetch_array($result2, MYSQL_ASSOC)) {
	echo "<img width='360' height='360' border='0' src='../bilder/bostader/$line2[fil]'/>";
}


echo "</td></tr>";

?>

</table>

<div id="footer">
<table border="0" cellspacing="0" cellpadding="0">
<tr><td width="600" align="left">
<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

//$id=$HTTP_POST_VARS["id"];
//$id = $_POST["id"];
$id = "31";

$query = "SELECT maklar_namn, maklar_tel, maklar_mailadress, maklar_webadress FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	echo "<span class='infoTextMaklare'> Telefon $line[maklar_tel] &nbsp;&nbsp;  | &nbsp;&nbsp;  <a href='mailto:$line[maklar_mailadress]' class='maklar_link'>$line[maklar_mailadress]</a>   &nbsp;&nbsp; |  &nbsp;&nbsp; <a href='$line[maklar_webadress]' target='_new'  class='maklar_link'>$line[maklar_webadress]</a></span>";
}
?>
</td>
<td width="200" align="right">
<IMG SRC="bilder/hokerum-logo.png">&nbsp;
</td>
</tr>
</table>
</div>

</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>
</html>
