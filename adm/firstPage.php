
<HTML>

<HEAD>

<TITLE>Referenser</TITLE>
<link href="../styles.css" rel="stylesheet" type="text/css">



</HEAD>

<BODY>

<?php

// Connecting, selecting database
$link = mysql_connect("mysql-hosting.webhosting.telia.com", "1312347", "H56bGy7")
    or die("Could not connect");

mysql_select_db("1312347")
    or die("Could not select database");


$nyheter=$_POST["nyheter"];

//echo "$nyheter";



if ($nyheter) {
	$query1 = "delete from first_page";
	$result1 = mysql_query($query1)
	or die("Query failed");

	$query2 = "Insert into first_page (nyheter) values('$nyheter')";
	$result2 = mysql_query($query2)
	or die("Query failed");


}

?>

</BODY>
<script>
	//parent.setContentHeight(document.getElementById("tbl").offsetHeight);
</script>
</HTML>