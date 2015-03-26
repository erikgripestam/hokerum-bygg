<pre>
<?php
ini_set('display_errors', 'on');
error_reporting(E_ALL);
//echo system("/bin/tar --exclude=bilde' --exclude=adm --exclude=golf --exclude=brf_hemsida --exclude=studiograph --exclude=skyddat --exclude=ppedit --exclude=maklare --exclude=inredningsval --exclude=filer cvf ../hokerum.tar ./");
//echo system('/bin/tar cvf ../hokerum.tar ./ --exclude=./adm --exclude=./_old --exclude=./bilder --exclude=./brf_hemsida --exclude=./db --exclude=./filer --exclude=./golf --exclude=./nejlikaniboras --exclude=./ppedit --exclude=./skyddat --exclude=./studiograph --exclude=./tbboken --exclude=./maklare --exclude=./inredningsval');

//echo system('/bin/tar cvf test.tar ./wp-content/uploads/2013/04');
//putenv('LANG=en_US.UTF-8');
//echo system('ls -al ./wp-content/uploads/2013/04');
//echo system('ls -al /bin/');

/*
require_once 'wp-config.php';

global $wpdb;

$sql = "SELECT domain
		FROM wp_domain_mapping";
$result = $wpdb->get_results($sql);

$domains = array();
foreach ($result as $row)
	$domains[] = $row->domain;
	
print(implode(' ', $domains));
*/
?>
</pre>