<?php
include('../config.php');
include('../functions.php');
if(!ctype_digit($_GET['_']) || !ctype_digit($_GET['id']) || ($_GET['a'] != '1' && $_GET['a'] != '-1') || ($_GET['type'] != 'post' && $_GET['type'] != 'topic' && $_GET['type'] != 'shout')) { die('Error de usuario'); }
if(!isLogged()) { die('Debes logearte'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
$prefix = ($_GET['type'] == 'shout' ? 'mi_' : ($_GET['type'] == 'topic' ? 'group_' : ''));
$atype = ($_GET['type'] == 'shout' ? 24 : ($_GET['type'] == 'topic' ? 23 : 20));
if(!mysql_num_rows(mysql_query("SELECT id FROM `{$prefix}comments` WHERE id = '".mysql_clean($_GET['id'])."'"))) { die('No existe el comentario'); }
if(mysql_num_rows(mysql_query("SELECT id FROM `{$prefix}comment_votes` WHERE ".($_GET['type'] == 'shout' ? 'reply' : 'comment')." = '".mysql_clean($_GET['id'])."' && user = '".$currentuser['id']."'"))) { die('Ya has votado este comentario'); }
// if(mysql_num_rows(mysql_query("SELECT id FROM `comment_votes` WHERE user = '".$currentuser['id']."' && time > '".(time()-10)."'")) > 5) { die('No puedes votar tantos comentarios en tan poco tiempo'); }
if(mysql_num_rows(mysql_query("SELECT id FROM `{$prefix}comment_votes` WHERE user = '".$currentuser['id']."' && time > '".(time()-10)."'")) > 5) { die('No puedes votar tantos comentarios en tan poco tiempo'); }
if($atype == 24){
	list($id, $nick, $sid) = mysql_fetch_row(mysql_query("SELECT sc.author, u.nick, s.id FROM mi_comments AS sc LEFT JOIN mi AS s ON sc.shout = s.id LEFT JOIN users AS u ON s.author = u.id WHERE sc.id = '".mysql_clean($_GET['id'])."' GROUP BY sc.id")) or die(mysql_error());
	$link = URL.'/'.$nick.'/mi/'.$sid;
}elseif($atype == 23){
	list($id, $pid, $title, $cid, $gurl) = mysql_fetch_row(mysql_query("SELECT u.id, p.id, p.title, c.id, g.urlname FROM users AS u, group_comments AS c, group_posts AS p, groups AS g WHERE c.id = '".mysql_clean($_GET['id'])."' && u.id = c.author && p.id = c.post && g.id = p.group GROUP BY c.id"));
	$link = URL.'/comunidades/'.$gurl.'/'.$pid.'/'.url($title).'.html#'.$cid;
}else{
	list($id, $pid, $title, $cid, $cat) = mysql_fetch_row(mysql_query("SELECT u.id, p.id, p.title, c.id, k.urlname FROM users AS u, comments AS c, posts AS p, categories AS k WHERE c.id = '".mysql_clean($_GET['id'])."' && u.id = c.author && p.id = c.post && k.id = p.cat GROUP BY c.id"));
	$link = URL.'/posts/'.$cat.'/'.$pid.'/'.mysql_clean(url($title)).'.html#'.$cid;
}
if($id == $currentuser['id']) { die('No puedes votar tu propio comentario'); }
mysql_query("INSERT INTO `{$prefix}comment_votes` (user, ".($_GET['type'] == 'shout' ? 'reply' : 'comment').", amount, time) VALUES ('".$currentuser['id']."', '".mysql_clean($_GET['id'])."', '".mysql_clean($_GET['a'])."', '".time()."')");
mysql_query("INSERT INTO activity (user, name, link, what, type, time) VALUES ('{$currentuser['id']}', '".mysql_clean($title)."', '$link', '$pid', '$atype', '".time()."')") or die(mysql_error());
/*list($votes) = mysql_fetch_row(mysql_query("SELECT SUM(amount) FROM `comment_votes` WHERE comment = '".mysql_clean($_GET['id'])."'"));
if($votes == 15) {
	mysql_query("INSERT INTO `points` (user_to, pnum, time) VALUES ('".$id."', '1', '".time()."')");
	mysql_query("INSERT INTO `notifications` (user, `text`, link, img, time, who, displayuser) VALUES ('".$id."', 'Ganaste un punto por un <a href=\"".URL."/posts/".$cat."/".$pid.".".$cid."/".mysql_clean(url($title)).".html#".$cid."\" title=\"".htmlspecialchars($title)."\">comentario</a>', '/posts/".$cat."/".$pid.".".$cid."/".mysql_clean(url($title)).".html#".$cid."', 'sprite-point', '".time()."', '".$currentuser['id']."', '0')");
} elseif($votes == -20) {
	mysql_query("INSERT INTO `points` (user_to, pnum, time) VALUES ('".$id."', '-1', '".time()."')");
	mysql_query("INSERT INTO `notifications` (user, `text`, link, img, time, who, displayuser) VALUES ('".$id."', 'Perdiste un punto por un <a href=\"".URL."/posts/".$cat."/".$pid.".".$cid."/".mysql_clean(url($title)).".html#c".$cid."\" title=\"".htmlspecialchars($title)."\">comentario</a>', '/posts/".$cat."/".$pid.".".$cid."/".mysql_clean(url($title)).".html#c".$cid."', 'sprite-point', '".time()."', '".$currentuser['id']."', '0')");
}*/
die('1');
?>