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


<table border="0" id="tbl" cellspacing="0" cellpadding="0">

<th height="10"></th>
<tr><td width="10"></td>
<td colspan="3" class="infoTextHeaderBig">
Så här går det till att köpa bostadsrätt  
</td></tr>

<tr height="40"><td colspan="3">&nbsp;</td></tr>


<tr valign="top"><td width="10"></td>
<td width="650" class="infoText">


Välkommen till köpskolan; "Att köpa bostadsrätt". En bostadsrätt är rätten att nyttja en bostad i obegränsad tid genom andel och medlemskap i en bostadsrättsförening som äger fastigheten. En bostadsrätt är oftast en lägenhet men kan även vara en villa eller ett radhus.
<OL style="padding: 2px 20px 0 0px; line-height: 1.50em; ">
	<LI>Presentation av projekt<br>
	- Du får vid ett möte en information om ett kommande projekt (bostadsrättshus/förening) som ska byggas i framtiden. Du lämnar en intresseanmälan.</LI>
	<br><br><LI>Säljstart<br>
	- Den mäklare som håller i försäljningen av projektet har mer information om hur vi går till väga med just det projektet DU är intresserad av säljs. Det kan skilja något mellan olika projekt beroende på var i processen vi befinner oss när försäljningen börjar.</LI>
	<br><br><LI>Förhandsavtal ( Upprättas i de fall då den Ekonomiska planen inte är fastställd i det skedet du bestämmer dig för en lägenhet)<br>
	- När du bestämt dig för att köpa en bostad tecknar vi ett förhandsavtal. Du betalar en förskottsavgift på ca 25 000 kronor och bostaden reserveras för dig. Avtalet är bindande för båda parter under vissa förutsättningar. Skulle förutsättningarna ändras har du i vissa fall rätt att säga upp avtalet och få tillbaka förskottsavgiften inklusive en bestämd ränta. I vissa fall förbehåller sig Hökerum Bygg AB rätten att ta ut en administrativ avgift på 5 000:- vid avbokad lägenhet. Detta regleras i avtalet mellan parterna.</LI>
	<br><br><LI>Tillval<br>
	- Tillvalet ger dig möjlighet att påverka utformningen av din bostad. Du kan bland annat välja på olika ytskikt såsom färger, tapeter, golv, skåpluckor, vitvaror etc. Tillvalen presenteras i kataloger och på en utställningsplats.  Vår inredningssäljare hjälper dig att välja och talar om vad dina tillval och ändringar kommer att kosta. I de fall köpet sker under senare delen av byggnationen kan tillvalsmöjligheter vara begränsade.</LI>
	<br><br><LI>Byggarbetsplatsbesök<br>
	- Se din bostad växa fram! Under byggtiden ordnas normalt tre besök på byggarbetsplatsen för dig som köpare. Vi guidar dig runt överallt där det är möjligt. Av säkerhetsskäl har vi inte möjlighet att ta emot spontana besök på byggarbetsplatsen. Du är dock alltid välkommen att ta kontakt med respektive säljansvarig om du har frågor eller önskemål.</LI>
	<br><br><LI>Upplåtelseavtal<br>
	- I de fall då upplåteseavtal skrivs: Vid en viss tidpunkt ersätts förhandsavtalet med ett upplåtelseavtal. Handpenningen reduceras med det förskott du tidigare erlagt.
    I samband med att upplåtelseavtalet skrivs betalar Du normalt handpenning på 10 procent av insatsen. I samband med upplåtelseavtalet görs en sedvanlig kreditprövning.</LI>
	<br><br><LI>Besiktning<br>
	- I god tid före inflyttning blir du inbjuden att delta i slutbesiktningen av din bostad. Då kontrolleras att de tillval du beställt är riktiga och att lägenheten är fri från fel och brister. Besiktningen sker tillsammans med representanter från Hökerum Bygg AB samt en opartisk besiktningsman. De eventuella fel eller brister som konstateras åtgärdas före inflyttning. </LI>
	<br><br><LI>Inflyttning<br>
	- Dagen D! Inför inflyttningen kontaktar vi dig för att planera flytten. Detta för att undvika kaos när alla flyttar in på samma gång. Efter uppvisat kvitto på betald slutlikvid får du nycklarna till bostaden. Du bör nu ha ordnat med hemförsäkring för den nya bostaden. 
	I bostaden finns en lägenhetspärm där du bland annat hittar skötselinstruktioner för utrustning. På inflyttningsdagen avläses elmätare och ibland även mätare för värme och vatten. Nu är det bara att flytta in och börja bo.</LI>

	<br><br><LI> Överlämnande av bostadsrättsförening<br>
	- Senast två år efter inflyttningen lämnar Hökerum Bygg AB styrelsen för bostadsrättsföreningen. Det sker vid en föreningsstämma där medlemmarna väljer en ny styrelse. 
	Från och med nu är föreningen fri att välja t ex förvaltning, el, värme och kabel-tv. De flesta avtal Hökerum Bygg AB har tecknat är inte längre än att föreningen ska ha kommit igång och fått sin egen styrelse på plats.  </LI>

	<br><br><LI>Garantibesiktning<br>
	- Efter två år sker en sk. garantibesiktning av byggnationen. Här tas alla saker upp som skett med din bostad under garantitiden.
	När besiktningsmannen godkänt garantibesiktningen, dvs. när alla fel och brister är åtgärdade enligt besiktningsprotokollet, övertar bostadsrättsföreningen i stort sett ansvaret för fastigheten och du för lägenheten.</LI>

	<br><br><LI>Ansvarstid (år 3-10)<br>
	- Under ansvarstiden ansvarar Hökerum Bygg AB för dolda fel som orsakats genom vårdslöshet under byggnationen. Det gäller således inte fel som beror på slitage eller misskötsel. Vårdslöshet i byggande brukar uttryckas som att utförandet avviker från vad som anses vara fackmässigt utförande.  </LI>
</OL>



<td width="30">
</td>

<td width="150" height="1300" class="infoText" valign="top">

<img width="150" border="0" src="bilder/brskola.jpg"/><br>
<img width="150" border="0" src="bilder/brskola2.jpg"/>



</td>

</tr>

<tr><td colspan="3">&nbsp;</td></tr>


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

$query = "SELECT maklar_namn, maklar_tel, maklar_mailadress, maklar_webadress FROM bostader where id = $id";
$result = mysql_query($query)
or die("Query failed");

while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	if($line[maklar_namn]){
		echo "<span class='infoTextMaklare'> Telefon $line[maklar_tel] &nbsp;&nbsp;  | &nbsp;&nbsp;  <a href='mailto:$line[maklar_mailadress]' class='maklar_link'>$line[maklar_mailadress]</a>   &nbsp;&nbsp; |  &nbsp;&nbsp; <a href='$line[maklar_webadress]' target='_new1'  class='maklar_link'>$line[maklar_webadress]</a></span>";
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
