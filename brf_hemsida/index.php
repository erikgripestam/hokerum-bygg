
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Hökerum Bygg AB</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<META NAME="Keywords" CONTENT="Hökerum Bygg, bygg, Tryggt Byggt, bostäder, bostadsrätter, lägenheter, hyra, Hökerum, Ulricehamn">
<META NAME="Description" CONTENT="Hökerum Bygg AB är ett familjeföretag från Ulricehamn i Västergötland. Företaget grundades 1968 och bedriver verksamhet inom tre områden; Vi bygger Bostadsrätter i egen regi. Vi utför totalentreprenader och vi hyr ut bostäder i Ulricehamns och Borås kommun.">

<link href="styles.css" rel="stylesheet" type="text/css">

 <script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-18139138-1']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>


<?php

$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

$id = $_GET["id"];


$query = "SELECT namn, fargHuvudFot, fargInfoText, fargInfoTextHeaderBig,fargNavText, fargNavTextSel, fargLink, fargMaklarLink, fargBoxHeader, domanNamn FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

$fargHuvudFot = "";
$fargInfoText = "";
$fargInfoTextHeaderBig = "";

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	$namn = $line[namn];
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

echo "a..navText_1:active {color: #$fargNavTextSel;}";


echo "</style>";


echo "</head>";
echo "<script>";

echo "var navTextColor = '#$fargNavText';";
echo "var navTextSelColor = '#$fargNavTextSel';";

echo "document.title = '$namn - Hökerum Bygg AB';";

echo "function changeContent(val){";
echo "	var contentId = document.getElementById('content');";

echo "	if(val == 'nav1_1'){";
echo "		goToPage('hem.php?id=$id', 'nav2_1_1');";
echo "	}else if(val == 'nav1_2'){";
echo "		goToPage('lagenheter.php?id=$id', 'nav2_2_1');";
echo "	}else if(val == 'nav1_3'){";
echo "		goToPage('tryggtbyggt.php?id=$id', 'nav2_3_1');";
echo "	}else if(val == 'nav1_4'){";
echo "		goToPage('brskolan.php?id=$id', 'nav2_4_1');";
echo "	}else if(val == 'nav1_5'){";
echo "		goToPage('kontakt.php?id=$id', 'nav2_5_1');";
echo "	}";
echo "}";


echo "</script>";

?>


<script>


var nav1Sel = "nav1_1";
var navText1Sel = "nav_text_1_1";
var nav2Sel = "nav2_1_1";

function setContentHeight(h){
	document.getElementById("content").style.height = h + 50;
}

function changeNav(val, textVal){
	if(val != nav1Sel){
		var navId = document.getElementById(val);
		var prevNavId = document.getElementById(nav1Sel);
		navId.className="navCell_1_Sel";
		if(prevNavId != null)
			prevNavId.className="navCell_1";

			//document.getElementById(navText1Sel).style.color=navTextColor;
			try{
				document.getElementById(navText1Sel).style.color=navTextColor;
			}catch(err){}

		nav1Sel = val;
		navText1Sel = textVal;

		changeContent(val);

	}
}



function goToPage(page, id){
	document.getElementById("content").src=page;
	document.getElementById(navText1Sel).style.color=navTextSelColor;
	if(id != "nav2_2_1" && id != "nav2_1_1"){
		document.getElementById(id).style.color = "#656F3A";
		var obj = document.getElementById(nav2Sel);
		nav2Sel = id;
		if(obj != null)
			obj.style.color = "#000000";
	}
	
}

</script>
<body>

<!-- Logotype -->

<div id="topDiv"></div>

<!-- Länkar nivå 1 -->

<div id="navDiv_1_inner">
<table border="0" cellspacing="0" cellpadding="1px">
<th height="6"></th>
<tr>

<?php

echo "<td id=\"nav1_0\" class=\"navCell_1\">&nbsp;</td>";
echo "<td id=\"nav1_1\" class=\"navCell_1_Sel\"><a href=\"javascript:changeNav('nav1_1', 'nav_text_1_1')\" class=\"navText_1_Sel\" id=\"nav_text_1_1\">hem&nbsp;</a></td>";
echo "<td id=\"nav1_2\" class=\"navCell_1\"><a href=\"javascript:changeNav('nav1_2', 'nav_text_1_2')\" class=\"navText_1\" id=\"nav_text_1_2\">lägenheter</a></td>";
if ($id == 22){
		echo "<td id=\"nav1_3\" class=\"navCell_1\"><a href=\"javascript:changeNav('nav1_3', 'nav_text_1_3')\" class=\"navText_1\" id=\"nav_text_1_3\">vi&nbsp;lovar</a></td>";
	}else{
		echo "<td id=\"nav1_3\" class=\"navCell_1\"><a href=\"javascript:changeNav('nav1_3', 'nav_text_1_3')\" class=\"navText_1\" id=\"nav_text_1_3\">tryggt&nbsp;byggt</a></td>";
	}
echo "<td id=\"nav1_4\" class=\"navCell_1\"><a href=\"javascript:changeNav('nav1_4', 'nav_text_1_4')\" class=\"navText_1\" id=\"nav_text_1_4\">bostadsrättsskolan</a></td>";
echo "<td id=\"nav1_5\" class=\"navCell_1\"><a href=\"javascript:changeNav('nav1_5', 'nav_text_1_5')\" class=\"navText_1\" id=\"nav_text_1_5\">kontakt</a></td>";


echo "<td class='navCell_1' width='100%'>&nbsp;</td>";
echo "</tr>";
echo "</table>";
echo "</div>";


echo "<iframe class='content' src='hem.php?id=$id' frameborder='0' name='content' id='content'></iframe>";
?>





</body>

</html>
