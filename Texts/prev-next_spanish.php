<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
$q = "SELECT p.id, p.title, c.urlname FROM `posts` AS p, categories AS c WHERE p.cat = c.id && p.id ".($_GET['act'] == 'prev' ? '<' : '>')." '".((int) $_GET['id'])."' ORDER BY p.id ".($_GET['act'] == 'prev' ? 'DESC' : 'ASC')." LIMIT 1";
$query = mysql_query($q) or die($q.'-'.mysql_error());
if(mysql_num_rows($query)){
	$f = mysql_fetch_assoc($query);
//error_reporting(E_ALL);
	header('Location: /posts/'.$f['urlname'].'/'.$f['id'].'/'.url($f['title']).'.html');
	die;
}
$txt['page_title'] = $config['script_desc'].' - '.$config['script_name'];
?>