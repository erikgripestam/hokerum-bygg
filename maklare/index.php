
<HTML>

<HEAD>

<TITLE>Login</TITLE>
<link href="../../styles.css" rel="stylesheet" type="text/css">

</HEAD>

<script>

function submitForm(){
	var form = document.login;
	form.submit();
}

function setContentHeight(h){
	document.getElementById("content").style.height = h + 50;
}

</script>

<BODY>

<form enctype="multipart/form-data" action="addLagenheterMaklare.php" method='post' name="login" target="contentFrame1">

<table id="tbl">
<tr><td align="right" class="infoText">Användarnamn:</td><td align="left"><input type="text" name="user" size="30"></td></tr>
<tr><td align="right" class="infoText">Lösenord:</td><td align="left"><input type="text" name="password" size="30"></td></tr>
<tr><td colspan="2" align="middle"><a href="javascript:submitForm();" class="button" id="action_button"><< Logga in >></a></td></tr>
</table>

<!-- <input type="hidden" name="update" value="0">
<input type="hidden" name="id" value=""> -->
</form>

<iframe name="contentFrame1" id="contentFrame1" src="addLagenheterMaklare.php" width="100%" height="80%" frameborder="1"></iframe><br>  

</BODY>
</HTML>