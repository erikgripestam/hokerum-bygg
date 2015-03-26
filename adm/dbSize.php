<html><head><title>MySQL Database Size</title></head><body> 
<h1>MySQL Database Size</h1> 
<?php 
function file_size_info($filesize) { 
$bytes = array('KB', 'KB', 'MB', 'GB', 'TB'); # values are always displayed 
if ($filesize < 1024) $filesize = 1; # in at least kilobytes. 
for ($i = 0; $filesize > 1024; $i++) $filesize /= 1024; 
$file_size_info['size'] = ceil($filesize); 
$file_size_info['type'] = $bytes[$i]; 
return $file_size_info; 
} 
$db_server = 'mysql-hosting.webhosting.telia.com'; 
$db_user = '1312347'; 
$db_pwd = 'H56bGy7'; 
$db_name = '1312347';
$db_link = @mysql_connect($db_server, $db_user, $db_pwd) 
or exit('Could not connect: ' . mysql_error()); 
$db = @mysql_select_db($db_name, $db_link) 
or exit('Could not select database: ' . mysql_error()); 
// Calculate DB size by adding table size + index size: 
$rows = mysql_query("SHOW TABLE STATUS"); 
$dbSize = 0; 
while ($row = mysql_fetch_array($rows)) { 
$dbSize += $row['Data_length'] + $row['Index_length']; 
} 
$dbSize = file_size_info($dbSize); 
print "Storleken på databasen är {$dbSize['size']} {$dbSize['type']}."; 
?> 

<br><br>När databasen överstiger 10.000 KB kommer Hökerum Bygg att debiteras en kostnad.
</body></html> 
 
  
