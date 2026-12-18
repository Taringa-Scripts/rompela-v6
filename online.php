<?php
if(!defined($config['define'])) { header('Location: /index.php'); }
$ntime = 60*15;
mysql_query("DELETE FROM `connected` WHERE time < '".(time()-$ntime)."'") or die(mysql_error());

if(isLogged()) {
    $query = mysql_query("SELECT id FROM `connected` WHERE user = '".$currentuser['id']."'");
} else {
    $query = mysql_query("SELECT id FROM `connected` WHERE ip = '".mysql_clean($_SERVER['REMOTE_ADDR'])."'");
}

if(!mysql_num_rows($query)) {
	if(!isLogged()) {
		mysql_query("INSERT INTO `connected` (ip, time) VALUES ('".mysql_clean($_SERVER['REMOTE_ADDR'])."','".time()."')");
	} elseif($currentuser['show_status'] == '1') {
		mysql_query("INSERT INTO `connected` (ip, time, user, display) VALUES ('".mysql_clean($_SERVER['REMOTE_ADDR'])."','".time()."','".$currentuser['id']."','".$currentuser['show_status']."')");
	}
} else {
    $ss = (isLogged() ? $currentuser['show_status'] : '1');
	$f = mysql_fetch_row($query);
    mysql_query("UPDATE `connected` SET time = '".time()."', display = '".$ss."' WHERE id = '".$f[0]."'");
}
// stats
$pstats['total_users'] = mysql_num_rows(mysql_query("SELECT id FROM `connected`"));
?>