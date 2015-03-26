<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="styles.css" rel="stylesheet" type="text/css">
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
<td></td>
</tr>

<div id="contentHeader">&nbsp;&nbsp;<span id="headerText">Aktuellt</span>&nbsp;&nbsp;</div> 

<tr height="350">
<td>


<?php
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");
$query = "SELECT rubrik, infokort, info, lank, bild, id FROM nyheter order by id desc";
$result = mysql_query($query)
or die("Query failed");
// Printing results in HTML
$cnt=1;


$query2 = "SELECT nyheter FROM first_page";
$result2 = mysql_query($query2)
or die("Query failed");
$showOnFirstPage = "";
while ($line2 = mysql_fetch_array($result2, MYSQL_ASSOC)) {
	$showOnFirstPage = $line2[nyheter];
}

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	if(strpos($showOnFirstPage ,$line[id] . ",") >= 1){
		if($cnt < 4){
			echo "<div id='box_main_page_$cnt'>";
			echo "<table border=0 cellspacing=0 cellpadding=0>";
			echo "<tr height='150'>";
			echo "<td width='100%' valign='top'><span class='infoTextEmp'>$line[rubrik]</span><br>";
			echo "<span class='infoText'>$line[infokort]<br></span>";
			if($line[info]){
				echo "<a href=\"javascript:goToObj('$line[id]', 'nyhet');\" class='link'>Läs mer &gt;&gt;</a>";
			}else if($line[lank]){
				echo "<a href=\"javascript:goToObj('$line[lank]', 'bostad');\" class='link'>Läs mer &gt;&gt;</a>";
			}
			echo "</td></tr>";
			echo "<tr height='150'><td width='100%'>";
			if($line[info]){
				echo "<a href=\"javascript:goToObj('$line[id]', 'nyhet');\" class='link'><IMG SRC='bilder/nyheter/$line[bild]' width='190' border='0'></a></td>";
			}else if($line[lank]){
				echo "<a href=\"javascript:goToObj('$line[lank]', 'bostad');\" class='link'><IMG SRC='bilder/nyheter/$line[bild]' width='190' border='0'></a>";
			}

			echo "</tr></table></div>";
			$cnt = $cnt+1;
		}
	}
}
?>


<!-- <div id="box_main_page_1">
<table border="0" cellspacing="0" cellpadding="0">
<tr height="150">
<td width="100%" valign="top"><span class="infoTextEmp">Brf Lilla Hamnen i Tranås</span><br>
<span class="infoText">Minst 18 kvadratmeter inglasningsbar balkong och utsikt över Svartån!  <br>Läs mer >></span></td></tr>
<tr height="150"><td width="100%">
<IMG SRC="bilder/test/lilla_hamnen.jpg" width="190"></td>
</tr></table></div> 

<div id="box_main_page_2">
<table border="0" cellspacing="0" cellpadding="0">
<tr height="150">
<td width="100%" valign="top"><span class="infoTextEmp">Brf i Gränna </span><br>
<span class="infoText">En utsikt att leva med! <br>Vi planerar att bygga Brf Vättervyn i Gränna. <br>Läs mer >></span></td>
</tr>
<tr height="150">
<td width="100%"><IMG SRC="bilder/test/vattervyn.jpg" width="190"></td>
</tr>
</table>
</div> 

<div id="box_main_page_3">
<table border="0" cellspacing="0" cellpadding="0">
<tr height="150">
<td width="100%" valign="top"><span class="infoTextEmp">Brf Askims Torg</span><br>
<span class="infoText">Med sitt centrala läge tror vi att 
Askims Torg kommer att bli ett 
mycket attraktivt bostadsområde.  <br>Läs mer >></span></td>
</tr>
<tr height="150">
<td width="100%"><IMG SRC="bilder/test/askim.jpg" width="190"></td>
</tr>
</table>
</div>  -->

<div id="box_main_page_4">

<a href="filer/tryggtbyggt.pdf" target="_new"><img style="border: 0;" src="bilder/sidaett/tryggt_byggt_text.jpg" alt="ladda hem tryggt byggt pdf" /></a>
<br><br><br>
<a href="javascript:parentgoToPage('tryggtbyggt.htm', 'nav2_1_2')"><img style="border: 0;" src="bilder/sidaett/tryggt_byggt.jpg" alt="ladda hem tryggt byggt pdf" /></a>



</div> 
</td>
</tr>


<!-- <tr><td class="pageHeader">Aktuellt</td></tr>
<th height="1" bgcolor="#656F3A"></th>

<tr><td class="infoText">
  
</td></tr>
 -->



<div id="address">
  <span class="infoText">&nbsp;&nbsp;Boråsvägen 15 C,&nbsp;&nbsp;523 37 Ulricehamn,&nbsp;&nbsp;tel 0321-278 40 <span>
</div>


</table>

<form action="nyheter/nyhetsObjekt.php" method='post' name="nyhetsObjekt">
<input type="hidden" name="id" value="">
</form>

<form action="br/bostadsObjekt.php" method='post' name="bostadsObjekt">
<input type="hidden" name="id" value="">
</form>



</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight+100);
</script>
</html>
