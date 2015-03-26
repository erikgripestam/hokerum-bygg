
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Åsendaterrassen i Ulricehamn</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<META NAME="Keywords" CONTENT="Åsendaterrassen, Ulricehamn, Hökerum Bygg, bygg, Tryggt Byggt, bostäder, bostadsrätter, lägenheter, hyra, Hökerum, Ulricehamn">
<META NAME="Description" CONTENT="Det blir 43 lägenheter, allt från fina små tvåor till riktiga paradvåningar. Alla har en rejäl balkong som är vänd mot sjön och dessutom bygger vi en fantastisk terrass på taket som alla i föreningen kommer att ha tillgång till. ">

<STYLE TYPE="text/css">

.content {
	position: absolute;
	float: left;
	width: 900px;
	top: 0px;
	text-align: center;
	margin-left: 0px;
	}
	
</STYLE>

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

//echo $domanNamn;

	if(strlen($domanNamn == 0)){
		echo "<iframe class='content' src='http://www.hokerumbygg.se/brf_hemsida/index.php?id=35' frameborder='0' name='content' id='content' width='100%' height='100%'></iframe>";
	}else{

		$query = "SELECT id from bostader where domanNamn='$domanNamn'";
		$result = mysql_query($query)
		or die("Query failed");


		while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
		//echo $line[id];
		echo "<iframe class='content' src='http://www.hokerumbygg.se/brf_hemsida/index.php?id=$line[id]' frameborder='0' name='content' id='content' width='100%' height='100%'></iframe>";
		}
	}
?>

</body>

</html>
