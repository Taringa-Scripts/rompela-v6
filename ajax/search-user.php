<?php
include('../config.php');
include('../functions.php');
if(!isAllowedTo('userlist') || !$_GET['_'] || !$_GET['q']) { die; }
$data = array();
$query = mysql_query("SELECT nick FROM `users` WHERE nick LIKE '%".mysql_clean($_GET['q'])."%' ORDER BY nick ASC LIMIT 15");
while($u = mysql_fetch_row($query)) {
	$data[] = $u[0];
	//echo $u[0].'';
}
jerror($data, 1);
?>