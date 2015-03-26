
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

</head>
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

		document.getElementById(navText1Sel).style.color="#D9D9D9";

		nav1Sel = val;
		navText1Sel = textVal;

		showNav2(val);
		changeText(val);
		changeContent(val);

	}
}

function changeNav2(val, textVal, link, nav){
	if(val != nav1Sel){
		var navId = document.getElementById(val);
		var prevNavId = document.getElementById(nav1Sel);
		navId.className="navCell_1_Sel";
		if(prevNavId != null)
			prevNavId.className="navCell_1";

		document.getElementById(navText1Sel).style.color="#D9D9D9";

		nav1Sel = val;
		navText1Sel = textVal;

		showNav2(val);
		changeText(val);
		changeContent(val);

		goToPage(link, nav);

	}
}

function changeText(val){

	var text = document.getElementById("box_text");
	if(val == "nav1_1"){
	}else if(val == "nav1_2"){
	}else if(val == "nav1_3"){
	}else if(val == "nav1_4"){
	}else if(val == "nav1_5"){
	}else if(val == "nav1_6"){
	}else if(val == "nav1_8"){
	}
}


function showNav2(val){
	var navRow2 = document.getElementById("navDiv_2");
	navRow2.innerHTML = "";
	if(val == "nav1_1"){
		//navRow2.innerHTML += "<a href=\"javascript:goToPage('hem.php', 'nav2_1_1')\" id='nav2_1_1' class='navText_2'>Startsidan</a>";
		//navRow2.innerHTML += "<a href=\"javascript:goToPage('tryggtbyggt.htm', 'nav2_1_2')\" id='nav2_1_2' class='navText_2'>Tryggt Byggt</a>";
	}else if(val == "nav1_8"){
		navRow2.innerHTML += "<a href=\"javascript:goToPage('tryggtbyggt/tryggtbyggt.htm', 'nav2_8_1')\" id='nav2_8_1' class='navText_2'>Tryggt byggt</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('tryggtbyggt/tryggtbyggtpartner.php', 'nav2_8_2')\" id='nav2_8_2' class='navText_2'>Partners</a>";
	}else if(val == "nav1_2"){
		/*navRow2.innerHTML += "<a href=\"javascript:goToPage('projekt/bostader.php', 'nav2_2_1')\" id='nav2_2_1' class='navText_2'>Bostäder</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('projekt/skolor.php', 'nav2_2_2')\" id='nav2_2_2' class='navText_2' >Skolor</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('projekt/industrier.php', 'nav2_2_3')\" id='nav2_2_3' class='navText_2' >Industrier</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('projekt/referenser.php', 'nav2_2_4')\" id='nav2_2_4' class='navText_2' >Referenser</a>";*/
	}else if(val == "nav1_3"){
		navRow2.innerHTML += "<a href=\"javascript:goToPage('br/bostader.php', 'nav2_3_1')\" id='nav2_3_1' class='navText_2'>Under försäljning / planerade</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('br/bostader_slutsalt.php', 'nav2_3_4')\" id='nav2_3_4' class='navText_2'>Slutsålt</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('br/faq.php', 'nav2_3_2')\" id='nav2_3_2' class='navText_2' >Frågor o Svar</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('br/brskola.htm', 'nav2_3_3')\" id='nav2_3_3' class='navText_2' >Bostadsrättsskolan</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('br/felanmalan.htm', 'nav2_3_5')\" id='nav2_3_5' class='navText_2' >Felanmälan</a>";
	}else if(val == "nav1_4"){
		navRow2.innerHTML += "<a href=\"javascript:goToPage('lgh/ledigt.php', 'nav2_4_1')\" id='nav2_4_1' class='navText_2' >Uthyrning</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('lgh/felanmalan.htm', 'nav2_4_2')\" id='nav2_4_2' class='navText_2' >Felanmälan</a>";
	}else if(val == "nav1_5"){
		navRow2.innerHTML += "<a href=\"javascript:goToPage('omoss/omOss.htm', 'nav2_5_1')\" id='nav2_5_1' class='navText_2' >Om oss</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('omoss/affarsIde.htm', 'nav2_5_2')\" id='nav2_5_2' class='navText_2' >Affärsidé</a>";
	}else if(val == "nav1_6"){
		navRow2.innerHTML += "<a href=\"javascript:goToPage('kontakt/personal.php', 'nav2_6_1')\" id='nav2_6_1' class='navText_2' >Personal</a>";
		navRow2.innerHTML += "<a href=\"javascript:goToPage('kontakt/adress.htm', 'nav2_6_2')\" id='nav2_6_2' class='navText_2' >Vägbeskrivning / Adress</a>";
	}
}

function changeContent(val){
	var contentId = document.getElementById("content");

	if(val == "nav1_1"){
		goToPage('hem.php', 'nav2_1_1');
	}else if(val == "nav1_8"){
		goToPage('tryggtbyggt/tryggtbyggt.htm', 'nav2_8_1');
//		goToPage('tryggtbyggt.htm', 'nav2_1_2');
	}else if(val == "nav1_2"){
		goToPage('projekt/byggentreprenader.php', 'nav2_2_1');
	}else if(val == "nav1_3"){
		goToPage('br/bostader.php', 'nav2_3_1');
	}else if(val == "nav1_4"){
		goToPage('lgh/ledigt.php', 'nav2_4_1');
	}else if(val == "nav1_5"){
		goToPage('omoss/omOss.htm', 'nav2_5_1');
	}else if(val == "nav1_6"){
		goToPage('kontakt/personal.php', 'nav2_6_1');
	}else if(val == "nav1_7"){
		goToPage('jobbaHosOss/annonser.php', '0');
	}
}

function goToPage(page, id){
	document.getElementById("content").src=page;
	if(id != "nav2_2_1" && id != "nav2_1_1"){
		document.getElementById(id).style.color = "#656F3A";
		var obj = document.getElementById(nav2Sel);
		nav2Sel = id;
		if(obj != null)
			obj.style.color = "#000000";
	}
	document.getElementById(navText1Sel).style.color="#7E7E7E";
}

</script>
<body>

<!-- Logotype -->
<div id="box_logo"><table><tr height="2"><td></td></tr><tr><td><IMG SRC="bilder/h_bygg.jpg" ></td></tr></table></div>


<!-- Länkar nivå 1 -->
<div id="navDiv_1">
</div>

<div id="navDiv_1_inner">
<table border="0" cellspacing="0" cellpadding="1px">
<th height="6"></th>
<tr>
<td id="nav1_0" class="navCell_1">&nbsp;</td>
<td id="nav1_1" class="navCell_1_Sel"><a href="javascript:changeNav('nav1_1', 'nav_text_1_1')" class="navText_1_Sel" id="nav_text_1_1">HEM</a></td>
<td id="nav1_8" class="navCell_1"><a href="javascript:changeNav('nav1_8', 'nav_text_1_8')" class="navText_1" id="nav_text_1_8">TRYGGT&nbsp;BYGGT</a></td>
<td id="nav1_2" class="navCell_1"><a href="javascript:changeNav('nav1_2', 'nav_text_1_2')" class="navText_1" id="nav_text_1_2">BYGGENTREPRENADER</a></td>
<td id="nav1_3" class="navCell_1"><a href="javascript:changeNav('nav1_3', 'nav_text_1_3')" class="navText_1" id="nav_text_1_3">BOSTADSRÄTTER</a></td>
<td id="nav1_4" class="navCell_1"><a href="javascript:changeNav('nav1_4', 'nav_text_1_4')" class="navText_1" id="nav_text_1_4">UTHYRNING</a></td>
<td id="nav1_5" class="navCell_1"><a href="javascript:changeNav('nav1_5', 'nav_text_1_5')" class="navText_1" id="nav_text_1_5">OM&nbsp;OSS</a></td>
<td id="nav1_6" class="navCell_1"><a href="javascript:changeNav('nav1_6', 'nav_text_1_6')" class="navText_1" id="nav_text_1_6">KONTAKT</a></td>
<!-- <td id="nav1_7" class="navCell_1"><a href="javascript:changeNav('nav1_7', 'nav_text_1_7')" class="navText_1" id="nav_text_1_7">JOBBA&nbsp;HOS&nbsp;OSS</a></td>
 --><td class="navCell_1" width="100%">&nbsp;</td>
</tr>
</table>
</div>

<div id="navDiv_2">
<!-- <a id="nav2_1_1" class="navText_2_act" href="javascript:goToPage('hem.php', 'nav2_1_1')">Startsidan</a> -->
<!-- <a id="nav2_1_2" class="navText_2" href="javascript:goToPage('tryggtbyggt.htm', 'nav2_1_2')">Tryggt Byggt</a> -->
</div>

<div id="box_top_img"><IMG SRC="bilder/nav/top.jpg" ></div>


<div id="box_text">
<span class="infoTextHeader">
VÄLKOMMEN TILL HÖKERUM BYGG<br><br>Hökerum Bygg AB är ett familjeföretag från Ulricehamn i Västergötland. Företaget grundades 1968 och bedriver verksamhet inom tre områden; Vi bygger Bostadsrätter i egen regi. Vi utför totalentreprenader och vi hyr ut bostäder i Ulricehamns och Borås kommun.
<span>
</div>


 
<iframe class="content" src="hem.php" frameborder="0" name="content" id="content"></iframe>




</body>

<script>
var url = window.location.href;
if(url.indexOf("bostadsratter") > 0){
	changeNav('nav1_3');
}
</script>

</html>
