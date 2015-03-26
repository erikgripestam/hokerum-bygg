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
$id = $_GET["id"];


$query = "SELECT kontakt, fargHuvudFot, fargInfoText, fargInfoTextHeaderBig,fargNavText, fargNavTextSel, fargLink, fargMaklarLink, fargBoxHeader FROM bostader where id = $id";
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
	$kontakt = $line[kontakt];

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


<table border="0" id="tbl" cellspacing="0" cellpadding="0">

<tr>
<td width="10"></td>
<td width="430"></td>
<td width="20"></td>
<td width="360"></td>
</tr>

<th height="10"></th>

<tr><td></td><td colspan="3" class="infoTextHeaderBig">Välkommen att höra av dig</td></tr>
<tr><td></td><td class="infoText">

<?php

echo "<br>$kontakt<br><br>";

echo "</td><td></td>";
echo "<td rowspan='2'>";

$query2 = "SELECT fil FROM extraInfo where id = $id and typ = 'kontakt_Bild'";
$result2 = mysql_query($query2)
or die("Query failed");
while ($line2 = mysql_fetch_array($result2, MYSQL_ASSOC)) {
	echo "<img width='360' height='360' border='0' src='../bilder/bostader/$line2[fil]'/>";
}

echo "<br><br></td>";

echo "</tr>";
echo "<tr><td></td><td valign='top'>";
echo "<table border='0' cellspacing='0' cellpadding='0'>";

echo "<tr>";




$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$id = $_GET["id"];


$query3 = "SELECT fil FROM extraInfo where id = $id and typ = 'maklar_Bild'";
$result3 = mysql_query($query3)
or die("Query failed");
$maklar_bild="";
while ($line3 = mysql_fetch_array($result3, MYSQL_ASSOC)) {
	$maklar_bild="$line3[fil]";
	
}

$query5 = "SELECT maklar_namn, maklar_tel, maklar_mailadress, maklar_webadress FROM bostader where id = $id";
$result5 = mysql_query($query5)
or die("Query failed");

while ($line5 = mysql_fetch_array($result5, MYSQL_ASSOC)) {

if($line5[maklar_namn]){

	echo "<td width='205' class='infoText'><b>Fastighetsmäklare:</b><br>";

	if($maklar_bild){
		echo "<br><a href='$line5[maklar_webadress]' target='_new1'  class='link'><img border='0' src='../bilder/bostader/$maklar_bild'/></a><br><br>";
	}else{
		echo "$line5[maklar_namn]<br>";
	}

	echo "tel:&nbsp;$line5[maklar_tel]<br>";
	echo "e-post:&nbsp;<br><a href='mailto:$line5[maklar_mailadress]' class='link'>$line5[maklar_mailadress]</a><br>";
	echo "hemsida:&nbsp;<br><a href='http://$line5[maklar_webadress]' target='_new1'  class='link'>$line5[maklar_webadress]</a><br>";
	}

	echo "</td><td width='20'></td>";
}

echo "<td width='205' class='infoText' valign='top'>";
echo "<b>Totalentreprenör:</b><br><br>";
echo "<a href='http://www.hokerumbygg.se' target='_new1'><IMG style='border: 0;' SRC='../bilder/h_bygg.jpg'></a>&nbsp;";
echo "<br> Boråsvägen 15 C<br>  523 37 Ulricehamn<br>  tel 0321-278 40<br><br>";
echo "</td></tr></table>";

echo "</td><td></td><td>";



echo "</td></tr>";

?>

</table>

<div id="footer">
<table border="0" cellspacing="0" cellpadding="0">
<tr><td width="700" align="left">
<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

//$id=$HTTP_POST_VARS["id"];
//$id = $_POST["id"];
$id = $_GET["id"];

$query6 = "SELECT maklar_namn, maklar_tel, maklar_mailadress, maklar_webadress FROM bostader where id = $id";
$result6 = mysql_query($query6)
or die("Query failed");

while ($line6 = mysql_fetch_array($result6, MYSQL_ASSOC)) {
	if($line6[maklar_namn]){
		echo "<span class='infoTextMaklare'> Telefon $line6[maklar_tel] &nbsp;&nbsp;  | &nbsp;&nbsp;  <a href='mailto:$line6[maklar_mailadress]' class='maklar_link'>$line6[maklar_mailadress]</a>   &nbsp;&nbsp; |  &nbsp;&nbsp; <a href='$line6[maklar_webadress]' target='_new1'  class='maklar_link'>$line6[maklar_webadress]</a></span>";
	}
}
?>
</td>
<td width="100" align="right">
<a href='http://www.hokerumbygg.se' target='_new1' title="Till Hökerum Byggs hemsida"><IMG style='border: 0;' SRC='bilder/hokerum-logo.png'></a>&nbsp;
</td>
</tr>
</table>
</div>

</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight+20);
	parent.parent.setContentHeight(document.getElementById("tbl").offsetHeight+100);

</script>
</html>
