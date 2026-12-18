<?php
if(!defined($config['define'])){
  include('../config.php');
  include('../functions.php');
  if($_GET['gc']) { $cat = mysql_clean($_GET['gc']); }
}
if(isset($cat) && $cat != 'novatos' && !mysql_num_rows(mysql_query("SELECT * FROM `categories` WHERE urlname = '".$cat."'"))) {
	unset($cat);
}
if(!isset($cat)) {
	$q = "SELECT c.id AS cid, p.id AS pid, p.title AS title, ca.urlname AS curl, c.author AS author FROM comments AS c, posts AS p, users AS u, categories AS ca WHERE p.id = c.post && u.id = p.author && u.rank != '0' && ca.id = p.cat";
} elseif($cat == 'novatos') {
	$q = "SELECT c.id AS cid, p.id AS pid, p.title AS title, ca.urlname AS curl, c.author AS author FROM comments AS c, posts AS p, users AS u, categories AS ca WHERE p.id = c.post && u.id = p.author && u.rank = '0' && ca.id = p.cat";
} else {
	$q = "SELECT c.id AS cid, p.id AS pid, p.title AS title, ca.urlname AS curl, c.author AS author FROM comments AS c, posts AS p, users AS u, categories AS ca WHERE p.id = c.post && u.id = p.author && u.rank != '0' && ca.id = p.cat && ca.urlname = '".$cat."'";
}
$q .= " && p.deleted = '0' && p.revision = '0' ORDER BY c.time DESC LIMIT 15";
$query = mysql_query($q) or die(mysql_error());
$rows = mysql_num_rows($query);
// echo '<div class="list">';
$lastcomm = false;
while($fetch = mysql_fetch_assoc($query)) {
	if(!$lastcomm) $lastcomm = $fetch['cid'];
	$author = mysql_fetch_assoc(mysql_query("SELECT nick FROM `users` WHERE id = '".$fetch['author']."'"));
	echo '<div class="list-element overflow"><span class="subinfo"><a href="',URL,'/',$author['nick'],'">'.$author['nick'].'</a></span> <a href="',URL,'/posts/'.$fetch['curl'].'/'.$fetch['pid'].'.'.$fetch['cid'].'/'.url($fetch['title']).'.html#comid-'.$fetch['cid'].'" class="size10" title="'.htmlspecialchars($fetch['title']).'">'.htmlspecialchars(mb_substr($fetch['title'], 0, 35)).(mb_strlen($fetch['title']) > 35 ? '...' : '').'</a></div>';
}
// echo '</div>';
?>