<?php
defined($config['define']) or die;
$id = (int) $_GET['id'];
if(!mysql_num_rows($q = mysql_query("SELECT * FROM mi WHERE id = '$id'".(isAllowedTo('delete_shouts') ? '' : " && deleted = '0'")))){
	$txt['page_title'] = $config['script_desc'].' - '.$config['script_name'];
	$del = true;
}else{
	$shout = mysql_fetch_assoc($q);
	$author = mysql_fetch_assoc(mysql_query("SELECT * FROM users WHERE id = '{$shout['author']}'"));
	$del = false;
	$txt['page_title'] = htmlspecialchars(mb_substr($shout['body'], 0, 10)).(mb_strlen($shout['body']) > 10 ? '...' : '').' - @'.$author['nick'];
}
?>