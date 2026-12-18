<?php
if(!$_POST['id'] || !$_POST['message']) { die('ERROR PROVOCADO POR EL USUARIO'); }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('Logeate'); }
if(!$_POST['uid'] || $_POST['uid'] != $currentuser['id']) { die; }
//$message = urldecode($message);
$message = trim($_POST['message']);
if($message == 'Escribir un comentario') { die('0&iexcl;Qu&eacute; gracioso!'); }
if(strlen($message) > 2000) { die('0Tu comentario excede en '.(strlen($message)-2000).' caracteres el maximo permitido'); }
$query = mysql_query("SELECT id, author, comments, cat, title FROM `posts` WHERE id = '".mysql_clean($_POST['id'])."'");
if(!mysql_num_rows($query)) { die('0error'); }
$post = mysql_fetch_array($query);
$author = mysql_fetch_array(mysql_query("SELECT rank, blocked FROM `users` WHERE id = '".$post['author']."'"));
if($post['comments'] == '0') { die('0Los comentarios estan desactivados'); }
if($currentuser['rank'] == 0 && $author['rank'] > 0) { die('0No puedes comentar porque eres novato'); }
$author['blocked_array'] = (empty($author['blocked']) ? array() : explode(',', $author['blocked']));
if(in_array($currentuser['id'], $author['blocked_array'])) { die('0No puedes comentar porque has sido bloqueado por el autor del tema'); }
if(mysql_num_rows(mysql_query("SELECT id FROM `comments` WHERE author = '".$currentuser['id']."' && ((post != '".$post['id']."' && time > '".(time()-15)."') || (post = '".$post['id']."' && time > '".(time()-30)."'))"))) { die('0Debes esperar antes de publicar otro comentario!'); }
/*$code = 'DEFCODE';
while(eregi($code, $message) || $code == 'DEFCODE') {
	$array = array_merge(range('a', 'z'), range('A', 'Z'), range(0, 9));
	$count = count($array)-1;
	$code = '';
	for($i=1;$i<=5;$i++) {
		$code .= $array[mt_rand(0, $count)];
	}
} */
//mysql_query("INSERT INTO `comments` (post, author, message, separator_str, time) VALUES ('".$post['id']."','".$currentuser['id']."','".mysql_clean($message)."','".$code."','".time()."')");
mysql_query("INSERT INTO `comments` (post, author, message, time) VALUES ('".$post['id']."','".$currentuser['id']."','".mysql_clean($message)."','".time()."')");
$commentid = mysql_insert_id();
list($cat) = mysql_fetch_row(mysql_query("SELECT urlname FROM `categories` WHERE id = '".$post['cat']."'"));
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////medal
/*
$comments = mysql_num_rows(mysql_query("SELECT id FROM `comments` WHERE post = '".$post['id']."'"));
$c = mysql_num_rows($q = mysql_query("SELECT post FROM `comments` WHERE post != '".$post['id']."' ORDER BY COUNT(*) DESC LIMIT 1"));
list($tpost) = mysql_fetch_row($q);
*/
#if($c < $comments && !mysql_num_rows(mysql_query("SELECT id FROM `medals` WHERE link REGEXP '/posts/.*/".$post['id']."/.*\.html' && medal = '10'"))) {
/*
	$tpost = mysql_fetch_assoc(mysql_query("SELECT id, title, cat, author FROM `posts` WHERE id = '".$tpost."'"));
	$tcat = mysql_fetch_row(mysql_query("SELECT urlname FROM `categories` WHERE id = '".$tpost['cat']."'"));
	mysql_query("UPDATE `medals` SET medal = '16', time = '".time()."' WHERE medal = '10'");
	mysql_query("INSERT INTO `notifications` (user, `text`, link, img, time, displayuser) VALUES ('".$tpost['author']."', '&iexcl;Perdiste un <a href=\"/posts/".$tcat."/".$tpost['id']."/".mysql_clean(url($tpost['title'])).".html\" title=\"".mysql_clean(htmlspecialchars($tpost['title']))."\">post</a> historico!', '/posts/".$tcat."/".$tpost['id']."/".mysql_clean(url($tpost['title']))."/', 'medalla-platino', '".time()."', 0)");
	*/
	#if(mysql_num_rows($q = mysql_query("SELECT id FROM `medals` WHERE link REGEXP '/posts/.*/".$post['id']."/.*\.html' && medal = '16'"))) {
	/*
		$m = mysql_fetch_assoc($q);
		mysql_query("UPDATE `medals` SET medal = '10', time = '".time()."' WHERE id = '".$m['id']."'");
		mysql_query("INSERT INTO `notifications` (user, `text`, link, img, time, displayuser) VALUES ('".$post['author']."', '&iexcl;Tienes un <a href=\"/posts/".$cat."/".$post['id']."/".mysql_clean(url($post['title'])).".html\" title=\"".mysql_clean(htmlspecialchars($post['title']))."\">post</a> historico!', '/posts/".$cat."/".$post['id']."/".mysql_clean(url($post['title']))."/', 'medalla-diamante', '".time()."', 0)");
	} else {
		list($nick) = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$post['author']."'"));
		mysql_query("INSERT INTO `medals` (user, medal, link, link_title, time) VALUES ('".$post['author']."', '10', '/posts/".$cat."/".$post['id']."/".mysql_clean(url($post['title'])).".html', '".mysql_clean(htmlspecialchars($post['title']))."', '".time()."')") or die(mysql_error());
		$medal = mysql_fetch_assoc(mysql_query("SELECT name, type FROM `medals_data` WHERE id = '11'"));
		mysql_query("INSERT INTO `notifications` (user, `text`, link, img, time, displayuser) VALUES ('".$post['author']."', 'Recibiste una nueva <a href=\"/perfil/".$nick."/medallas/\" title=\"".$medal['name']."\">medalla</a> por un <a href=\"/posts/".$cat."/".$post['id']."/".mysql_clean(url($post['title'])).".html\" title=\"".mysql_clean(htmlspecialchars($post['title']))."\">post</a>', '/posts/".$cat."/".$post['id']."/".mysql_clean(url($post['title'])).".html', '".$medal['type']."', '".time()."', 0)");
	}
}
*/
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////medal
mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '3', '".mysql_clean($post['title'])."', '/posts/".$cat."/".$post['id']."/".url($post['title']).".html', '".$post['id']."', '".time()."')") or die(mysql_error());
$query = mysql_query("SELECT user FROM `follows` WHERE what = '1' && who = '".$post['id']."' && user != '".$currentuser['id']."'");
if($currentuser['id'] != $post['author']) {
	if(!mysql_num_rows($q = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '8' && user = '".$post['author']."' && what = '".$post['id']."'"))) {
		mysql_query("INSERT INTO `notifications` (user, time, who, what, link, title, type) VALUES ('".$post['author']."', '".time()."', '".$currentuser['id']."', '".$post['id']."', '/posts/".$post['cat']."/".$post['id'].".".$commentid."/".url($post['title']).".html#c".$commentid."', '".mysql_clean($post['title'])."', '8')") or die(mysql_error());
	} else {
		$f = mysql_fetch_assoc($q);
		mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
	}
}
while(list($id) = mysql_fetch_row($query)) {
    if(!mysql_num_rows($q = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '6' && user = '".$id."' && what = '".$post['id']."'"))) {
	   	mysql_query("INSERT INTO `notifications` (user, time, who, what, link, title, type) VALUES ('".$id."', '".time()."', '".$currentuser['id']."', '".$post['id']."', '/posts/".$post['cat']."/".$post['id'].".".$commentid."/".url($post['title']).".html#c".$commentid."', '".mysql_clean($post['title'])."', '6')") or die(mysql_error());
	} else {
		$f = mysql_fetch_assoc($q);
		mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
	}
}?>1<div data-cid="<?=$commentid?>" id="div_cmnt_<?=$commentid?>" class="new-comment own">
	<div class="top-detail"></div>
	<div class="main clearfix">
		<div class="user floatL">
			<a href="<?=URL, '/', $currentuser['nick']?>"><img alt="Avatar de <?=$currentuser['nick']?>" src="<?=AVATAR, '/48/', $currentuser['avatar']?>" class="avatar-48 lazy"></a>
			<div class="user-actions">
				<a class="btn a" href="<?=URL, '/mensajes/a/', $currentuser['nick']?>">Mensaje</a>
			</div>
		</div>
		<div class="cont floatL">
			<div class="comm-cont">
				<div class="comm-title">
					<a data-uid="<?=$currentuser['id']?>" class="nick hovercard" href="<?=URL, '/', $currentuser['nick']?>">@<?=$currentuser['nick']?></a>
					<span ts="<?=time()?>" title="<?=date('d.m.Y \a \l\a\s H.i \h\s')?>" class="time">Hace menos de un minuto</span>
					<span title="+0 / -0" data-negative-votes="0" data-positive-votes="0" data-total-votes="0" class="votes hide floatR pos">+0</span>
				</div>
				<div class="comm-body"><?=bbcode($_POST['message'])?></div>
			</div>
			<div class="comm-actions clearfix">
				<a data-action="quote" class="action floatL"><span class="aicon quote"></span> Citar</a>
				<?php if($currentuser['id'] == $post['author'] || isAllowedTo('deletecomments')){?>
				<a data-action="delete" class="action floatL"><span class="aicon delete"></span> Eliminar</a>
				<?}?>
			</div>
		</div>
	</div>
	<span style="display:none" class="quote-comment"><?=htmlspecialchars($_POST['message'])?></span>
</div>