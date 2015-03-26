
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Nejlikan i Borås</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<META NAME="Keywords" CONTENT="Nejlikan i Borås, Nejlikan, Borås, bostadsrätter, bostadsrätt, lägenheter, Borås, Hökerum Bygg, bygg, Tryggt Byggt, bostäder, hyra, Hökerum">
<META NAME="Description" CONTENT="Brf Nejlikan kommer med sin höjd bli ett landmärke som syns vida omkring i Borås. Det förpliktigar. Genom en arkitekttävling vaskades ett förslag fram som sedan har utvecklats och förfinats. Resultatet är Brf Nejlikan 1 i Borås, ett hus som vi är mycket stolta över.">

<STYLE TYPE="text/css">

.content {
	position: absolute;
	float: left;
	width: 910px;
	top: 0px;
	text-align: center;
	margin-left: 0px;
	}
	
</STYLE>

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
function setContentHeight(h){
	document.getElementById("content").style.height = h + 50;
}

</script>

<body>


<?php



$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
or die("Could not connect");
mysql_select_db("1312347")
or die("Could not select database");

$referer = $_SERVER['HTTP_REFERER'];


	$domanNamn = substr($referer,stripos($referer,"www"));
	$domanNamn = substr($domanNamn,0,strlen($domanNamn)-1);

	if(strlen($domanNamn == 0)){
		echo "<iframe class='content' src='http://www.hokerumbygg.se/brf_hemsida/index.php?id=31' frameborder='0' name='content' id='content' width='100%' height='100%'></iframe>";
	}else{
		$query = "SELECT id from bostader where domanNamn='$domanNamn'";
		$result = mysql_query($query)
		or die("Query failed");

		while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	/*	echo "X";
		echo $line[id];
		echo "X";*/
		//	if(strlen($line[id] == 0)){
		//		echo "<iframe class='content' src='http://www.hokerumbygg.se/brf_hemsida/index.php?id=31' frameborder='0' name='content' id='content' width='100%' height='100%'></iframe>";
		//	}else{
				echo "<iframe class='content' src='http://www.hokerumbygg.se/brf_hemsida/index.php?id=$line[id]' frameborder='0' name='content' id='content' width='100%' height='100%'></iframe>";
		//	}
		}
	}
?>

</body>

</html>
