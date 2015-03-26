<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../styles.css" rel="stylesheet" type="text/css">


<script>
function wopen(url, name, w, h){
	 w += 32;
	 h += 96;
	 var win = window.open(url, name, 'width=' + w + ', height=' + h + ', ' + 'location=no, menubar=no, ' + 'status=no, toolbar=no, scrollbars=no, resizable=no');
	 win.resizeTo(w, h);
	 win.focus();
}

function wopenallpictures(url){
     window.open(url,'700x600','toolbar=yes,status=yes,scrollbars=yes,location=yes,menubar=yes,directories=yes,width=800,height=600');
}

</script> 

</head>

<BODY>



<TABLE BORDER="0" CELLSPACING="2" cellpadding="2" width="810" align="center" id="tbl">

<tr height="55">
<td width="100"></td>
<td width="390"></td>
<td width="310"></td>
</tr>


<tr><td colspan='3'>
<a href="javascript:history.back()" class="link">&lt;&lt; Tillbaka</a>
</td></tr>
<?php


$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

//$id=$HTTP_POST_VARS["id"];
$id = $_POST["id"];
//echo "id:$id";

$query = "SELECT namn, ort, adress, lage, antalHus, antalLgh, stlkLgh, balkonger, inflyttning, statusFors, merInfo, bild, visning FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed 1");
// Printing results in HTML


	$query2 = "SELECT fil FROM extraInfo where id = $id and typ = '4_Logo'";
	$resultExtrInfo2 = mysql_query($query2)
	or die("Query failed 2");
	// Printing results in HTML
	$logo="";
	while ($line2 = mysql_fetch_array($resultExtrInfo2, MYSQL_ASSOC)) {
		$logo = $line2[fil];
	}

	//Get extra info
	$query3 = "SELECT id, subId, typ, fil, text, sida FROM extraInfo where id = $id order by typ";
	$resultExtrInfo = mysql_query($query3)
	or die("Query failed 3");


while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$huvudbild = $line[bild];

if($logo){
	echo "<div id='contentHeader'>&nbsp;</div>";		
	echo "<div id='contentHeaderBrfLogo'><img src='../bilder/bostader/$logo' height='70' border='0'></div>";
}else{
	echo "<div id='contentHeader'>&nbsp;&nbsp;<span id='headerText'>$line[namn]</span>&nbsp;&nbsp;</div>";
}


/* echo "<tr height='10'><td colspan='2'></td></tr>";
 echo "<tr><td colspan='2' class='tdHeader'>$line[namn]</td></tr>";
 echo "<tr height=15'><td width='120'></td><td></td></tr>";*/
		
	if($line[visning]){
		echo "<tr>";
		echo "<td class='infoTextItalic' colspan='2'><span id='visning$id'>$line[visning]<br><br></span></td><td></td>";
		echo "</tr>";
	}

		echo "<tr valign='top'>";
		






	echo "<td align='right'>";
		echo "<table border=0>";
		
		

		echo "<tr><td colspan='2'>";
		echo "<a href='../bilder/bostader/$huvudbild' class='link' target='popup' onClick=\"wopen('../bilder/bostader/$huvudbild', 'popup', 400, 300); return false;\">";
		echo "<img src='../bilder/bostader/$huvudbild' width='300' border='0'>";
		echo "</a>";
		
		echo "</td></tr>";

		echo "<th height='5'>";



		while ($line2 = mysql_fetch_array($resultExtrInfo, MYSQL_ASSOC)) {
			if($line2[typ] == "1_Pdf"){
				echo "<tr>";
				//echo "<a href='../bilder/bostader/$line2[fil]' target='new'><img src='../bilder/bostader/broschyr.jpg' border='0'></a>";
				echo "<td colspan='2'>";
				echo "<a href='../bilder/bostader/$line2[fil]' class='link' target='new'>$line2[text] &gt;&gt;</a>";
				echo "</td></tr>";
			}
		}

		echo "<tr><td colspan='2'>";
		echo "<a href='allabilder.php?id=$id' class='link' target='popup' onClick=\'wopenallpictures('allabilder.php?id=$id'); return false;\'>Alla bilder &gt;&gt;</a>";
		echo "</td></tr>";
		
		/*$query3 = "SELECT id, subId, typ, fil, text, sida FROM extraInfo where id = $id order by typ";
		$resultExtrInfo = mysql_query($query3)
		or die("Query failed 4");

		while ($line2 = mysql_fetch_array($resultExtrInfo, MYSQL_ASSOC)) {
			if($line2[typ] == "2_Film"){
				echo "<tr><td colspan='2'>";
				echo "<embed src='../bilder/bostader/$line2[fil]' width=300px height=250px controls=smallconsole hidden=false autostart=true></embed>";
				echo "</td></tr>";
			}else if($line2[typ] == "3_Bild"){
				//echo "<td colspan='2'>";
				echo "<tr><td colspan='2'>";
				echo "<a href='../bilder/bostader/$line2[fil]' class='link' target='popup' onClick=\"wopen('../bilder/bostader/$line2[fil]', 'popup', 400, 300); return false;\">";
				echo "<img src='../bilder/bostader/$line2[fil]' width='300' border='0' alt='Klicka för större bild'>";	
				echo "</a>";
				echo "</td></tr>";
			}
		}*/
		echo "</table></td>";







		echo "<td colspan='2'><table border='0'>";

		/*echo "<tr>";
		echo "<td width='120' class='infoTextEmp'>Namn: </td>";
		echo "<td width='370' class='infoText'><span id='namn$id'>$line[namn]</span></td>";
		echo "</tr>";*/

		echo "<tr>";
		echo "<td width='140' class='infoTextEmp'>Ort: </td>";
		echo "<td width='350' class='infoText'><span id='ort$id'>$line[ort]</span></td>";
		echo "</tr>";
	   
		echo "<tr>";
		echo "<td class='infoTextEmp'>Adress: </td>";
		echo "<td class='infoText'><span id='adress$id'>$line[adress]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Antal hus: </td>";
		echo "<td class='infoText'><span id='antalHus$id'>$line[antalHus]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Antal lägenheter: </td>";
		echo "<td class='infoText'><span id='antalLgh$id'>$line[antalLgh]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Storlek lägenheter: </td>";
		echo "<td class='infoText'><span id='stlkLgh$id'>$line[stlkLgh]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Balkonger: </td>";
		echo "<td class='infoText'><span id='balkonger$id'>$line[balkonger]</span></td>";
		echo "</tr>";

		echo "<tr>";
		echo "<td class='infoTextEmp'>Inflyttning: </td>";
		echo "<td class='infoText'><span id='inflyttning$id'>$line[inflyttning]</span></td>";
		echo "</tr>";

	   /* echo "<tr>";
		echo "<td class='infoTextEmp'>Beskrivning läge: </td>";
		echo "<td class='infoText'><span id='lage$id'>$line[lage]</span></td>";
		echo "</tr>";

		

		echo "<tr>";
		echo "<td class='infoTextEmp'>Status försäljning: </td>";
		echo "<td class='infoText'><span id='statusFors$id'>$line[statusFors]</span></td>";
		echo "</tr>";*/

		echo "<th height='10'><tr>";
		echo "<td class='infoText' colspan='2'><span id='merInfo$id'>$line[merInfo]</span></td>";
		echo "</tr>";

		while ($line2 = mysql_fetch_array($resultExtrInfo, MYSQL_ASSOC)) {
			if($line2[typ] == "1_Pdf"){
				echo "<tr><td valign='middle' align='right'>";
				echo "</td><td valign='middle'><br>";
				echo "<a href='../bilder/bostader/$line2[fil]' target='new'><img src='../bilder/bostader/broschyr.jpg' border='0' width='40'></a><a href='../bilder/bostader/$line2[fil]' class='link' target='new'>&nbsp;&nbsp;$line2[text] &gt;&gt;</a>";
				echo "</td></tr>";
			}
		}

		echo "</table></td>";

	
		echo "</tr>";
	

	


    //echo "<tr>";
	//echo "<td colspan='2'>";
	//echo "<img src='../bilder/bostader/$huvudbild' width='250'>";
	//echo "<a href='../bilder/bostader/$huvudbild' class='link' target='popup' onClick=\"wopen('../bilder/bostader/$huvudbild', 'popup', 500, 350); return false;\">";
	//echo "<img src='../bilder/bostader/$huvudbild' width='250' border='0' alt='Klicka för större bild' >";	
	//echo "</a>";
	//echo "</td>";
	//echo "</tr>";
	//echo "\n";



	/*$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
		or die("Could not connect");
		mysql_select_db("1312347")
		or die("Could not select database");
		$query = "SELECT id, subId, typ, fil, text, sida FROM extraInfo where id = $id order by typ";
		$resultExtrInfo = mysql_query($query)
		or die("Query failed 5");
		while ($line = mysql_fetch_array($resultExtrInfo, MYSQL_ASSOC)) {

			echo "<tr>";
			if($line[typ] == "3_Bild"){
				echo "<td colspan='2'>";
				echo "<a href='../bilder/bostader/$line[fil]' class='link' target='popup' onClick=\"wopen('../bilder/bostader/$line[fil]', 'popup', 500, 350); return false;\">";
				echo "<img src='../bilder/bostader/$line[fil]' width='250' border='0' alt='Klicka för större bild'>";	
				echo "</a>";
				
			}
			echo "</tr>";
		
		}*/
}
?>





</table>




</body>

<script>
	parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>

</html>
