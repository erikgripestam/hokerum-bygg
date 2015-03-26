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


$linktoPage = "";
			$query_domain = "SELECT visasPa, domanNamn FROM bostader WHERE id='$line[lank]'";
			$result_domain = mysql_query($query_domain)
			or die("Query failed");
			while ($line_domain = mysql_fetch_array($result_domain, MYSQL_ASSOC)) {
				if($line_domain[visasPa] == "egen_hemsida"){
					$linktoPage = "<a href='http://$line_domain[domanNamn]' target='_new' class='link'>Läs mer &gt;&gt;</a>";
				}
			}

			if($line[lank] == "28"){
				echo "<span class='infoText'>Läs mer på </span><a class=link href='http://www.alltpaenstrand.se' target=_new>www.alltpåenstrand.se</a>";
			}else if($line[info]){
				echo "<a href=\"javascript:goToObj('$line[id]', 'nyhet');\" class='link'>Läs mer &gt;&gt;</a>";
			}else if($line[lank]){
				if($linktoPage == ""){
					echo "<a href=\"javascript:goToObj('$line[lank]', 'bostad');\" class='link'>Läs mer &gt;&gt;</a>";
				}else{
					echo $linktoPage;
				}
			}


			/*if($line[lank] == "28"){
				echo "<span class='infoText'>Läs mer på </span><a class=link href='http://www.alltpaenstrand.se' target=_new>www.alltpåenstrand.se</a>";
			}else if($line[info]){
				echo "<a href=\"javascript:goToObj('$line[id]', 'nyhet');\" class='link'>Läs mer &gt;&gt;</a>";
			}else if($line[lank]){
				echo "<a href=\"javascript:goToObj('$line[lank]', 'bostad');\" class='link'>Läs mer &gt;&gt;</a>";
			}*/


			echo "</td></tr>";
			echo "<tr height='150'><td width='100%'>";
			if($line[lank] == "28"){
				echo "<a class=link href='http://www.alltpaenstrand.se' target=_new><IMG SRC='bilder/nyheter/$line[bild]' width='190' border='0'></a>";
			}else if($line[info]){
				echo "<a href=\"javascript:goToObj('$line[id]', 'nyhet');\" class='link'><IMG SRC='bilder/nyheter/$line[bild]' width='190' border='0'></a></td>";
			}else if($line[lank]){
				echo "<a href=\"javascript:goToObj('$line[lank]', 'bostad');\" class='link'><IMG SRC='bilder/nyheter/$line[bild]' width='190' border='0'></a></td>";
			}else if($line[bild]){
				echo "<a class='link'><IMG SRC='bilder/nyheter/$line[bild]' width='190' border='0'></a></td>";
			}

			echo "</tr></table></div>";
			$cnt = $cnt+1;
		}
	}
}
?>

<div id="box_main_page_4">

<a href="filer/tryggtbyggt.pdf" target="_new"><img style="border: 0;" src="bilder/sidaett/tryggt_byggt_text.jpg" alt="ladda hem tryggt byggt pdf" /></a>
<br><br><br>
<a href="javascript:parent.changeNav('nav1_8', 'nav_text_1_8')"><img style="border: 0;" src="bilder/sidaett/tryggt_byggt.jpg" alt="ladda hem tryggt byggt pdf" /></a>



</div> 
</td>
</tr>


<div id="address">
  <span class="infoText">&nbsp;&nbsp;Boråsvägen 15 C,&nbsp;&nbsp;523 37 Ulricehamn,&nbsp;&nbsp;tel 0321-278 40, fax 0321-278 49 <span>
</div>

<div id="trippelA">
<a href="http://www.soliditet.se" target="_new"><img src="http://www.soliditet.se/ImageGenerator.ashx?duns=356506477&type=solo&eng=False&centered=True&size=Small"  border="0" title="Vårt företag har Trippel-A, den högsta kreditratingen i Soliditets värderingssystem, som baseras på cirka 2 400 beslutsregler. Denna uppgift är dagsfärsk, informationen uppdateras dagligen via Soliditets databas." alt="Vårt företag har Trippel-A, den högsta kreditratingen i Soliditets värderingssystem, som baseras på cirka 2 400 beslutsregler. Denna uppgift är dagsfärsk, informationen uppdateras dagligen via Soliditets databas."></a>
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
