<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!mysql_num_rows($qpost = mysql_query("SELECT * FROM `posts` WHERE id = '".mysql_clean($_GET['id'])."'".(isAllowedTo('showrevposts') ? '' : " && deleted = '0' && revision = '0'")))){
	$txt['page_title'] = $config['script_desc'].' - '.$config['script_name'];
	$post = false;
}else{
	$post = mysql_fetch_assoc($qpost);
    define('_validPost', true);
    define('_titleFirst', true);
    $txt['keywords'] = htmlspecialchars($post['tags']);
	$txt['page_title'] = $post['title'].' - '.$config['script_name'];
	if($post['private'] == '1' && !isLogged()){
		header('Location: '.URL.'/registro-login?private=post&redirect='.urlencode($_SERVER['REQUEST_URI']));
	}
	if(isLogged()){ mysql_query('UPDATE connected SET current_post = \''.$post['id'].'\' WHERE user = \''.$currentuser['id'].'\'') or die(mysql_error()); }
	//mysql_query("UPDATE `notifications` SET readed = '1' WHERE what = '1' && `where` = '".$post['id']."' && readed = '0' && user = '".$currentuser['id']."'");
}
?>