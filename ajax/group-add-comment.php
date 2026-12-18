<?php
if(!$_POST['id'] || !$_POST['message']) { die('0ERROR PROVOCADO POR EL USUARIO'); }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('Logeate'); }
if(!$_POST['uid'] || $_POST['uid'] != $currentuser['id']) { die; }
//$message = urldecode($message);
$message = trim($_POST['message']);
if($message == 'Escribir una respuesta') { die('0&iexcl;Qu&eacute; gracioso!'); }
if(strlen($message) > 2000) { die('0Tu comentario excede en '.(strlen($message)-2000).' caracteres el maximo permitido'); }
$query = mysql_query("SELECT id, author, comments, title, `group`, active FROM `group_posts` WHERE id = '".mysql_clean($_POST['id'])."' && `group` = '".mysql_clean($_POST['group'])."'") or die('0'.mysql_error());
if(!mysql_num_rows($query)) { die('0error'); }
$post = mysql_fetch_assoc($query);
if($post['active'] == '0') { die('0El tema no existe'); }
list($gid, $group) = mysql_fetch_row(mysql_query("SELECT id, urlname FROM `groups` WHERE id = '".$post['group']."'"));
if(!mysql_num_rows($qm=mysql_query("SELECT id FROM `group_members` WHERE `group` = '".$gid."' && user = '".$currentuser['id']."' && rank > '0'"))) { die('0No perteneces a la comunidad'); }
if(!groupAllowedTo('comment', $gid)) { die('0No tienes permisos para comentar'); }
if($post['comments'] == '0') { die('0Los comentarios estan desactivados'); }
$author = mysql_fetch_assoc(mysql_query("SELECT blocked FROM `users` WHERE id = '".$post['author']."'"));
$author['blocked_array'] = (empty($author['blocked']) ? array() : explode(',', $author['blocked']));
if(in_array($currentuser['id'], $author['blocked_array'])) { die('0No puedes comentar porque has sido bloqueado por el autor del tema'); }
// if(mysql_num_rows(mysql_query("SELECT id FROM `group_comments` WHERE author = '".$currentuser['id']."' && ((post != '".$post['id']."' && time > '".(time()-15)."') || (post = '".$post['id']."' && time > '".(time()-30)."'))"))) { die('0Debes esperar antes de publicar otro comentario!'); }
if(groupBan($gid)) { die('0Has sido baneado de esta comunidad'); }
$actp = (mysql_num_rows(mysql_query("SELECT id FROM `group_comments` WHERE post = '".$post['id']."' && author = '".$currentuser['id']."'")) ? '2' : '4');
mysql_query("INSERT INTO `group_comments` (post, `group`, author, message, time) VALUES ('".mysql_clean($_POST['id'])."','".mysql_clean($_POST['group'])."','".$currentuser['id']."','".mysql_clean($message)."','".time()."')") or die('0'.mysql_error());
$commentid = mysql_insert_id();
$fm = mysql_fetch_row($qm);
mysql_query("UPDATE `group_members` SET activity = activity+".$actp." WHERE id = '".$fm[0]."'");
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////medal
mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '6', '".mysql_clean($post['title'])."', '/comunidades/".$group."/".$post['id']."/".url($post['title']).".html', '".$post['id']."', '".time()."')") or die(mysql_error());
$query = mysql_query("SELECT user FROM `follows` WHERE what = '4' && who = '".$post['id']."' && user != '".$currentuser['id']."'");
if($currentuser['id'] != $post['author']) {
	if(!mysql_num_rows($q = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '9' && user = '".$post['author']."' && what = '".$post['id']."'"))) {
		mysql_query("INSERT INTO `notifications` (user, time, who, what, link, title, type) VALUES ('".$post['author']."', '".time()."', '".$currentuser['id']."', '".$post['id']."', '/comunidades/".$group."/".$post['id'].".".$commentid."/".url($post['title']).".html#c".$commentid."', '".mysql_clean($post['title'])."', '9')");
	} else {
		$f = mysql_fetch_assoc($q);
		mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
	}
}
while(list($id) = mysql_fetch_row($query)) {
	if(!mysql_num_rows($q = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '7' && user = '".$id."' && what = '".$post['id']."'"))) {
		mysql_query("INSERT INTO `notifications` (user, time, who, what, link, title, type) VALUES ('".$id."', '".time()."', '".$currentuser['id']."', '".$post['id']."', '/comunidades/".$group."/".$post['id'].".".$commentid."/".url($post['title']).".html#c".$commentid."', '".mysql_clean($post['title'])."', '7')") or die(mysql_error());
	} else {
		$f = mysql_fetch_assoc($q);
		mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
	}
}
?>1<div id="div_cmnt_<?=$commentid?>" class="comment answer clearfix comment-highlight-own<?=($currentuser['id'] == $post['author'] ? ' comment-highlight-postauthor' : '')?>" style="display:none">
	<span class="quote-comment" style="display:none;"><?=htmlspecialchars($_POST['message'])?></span>
	<div class="comment-data">
		<a href="<?=URL?>/<?=$currentuser['nick']?>" class="min-avatar"><img class="avatar-48" src="<?=AVATAR?>/<?=$currentuser['avatar']?>" width="48" height="48" /></a>
	</div>
	<div class="comment-text">
		<div class="comment-author clearfix">
			#<?=((int) $_POST['i'])?> - @<a href="<?=URL?>/<?=$currentuser['nick']?>" class="hovercard" data-uid="<?=$currentuser['id']?>"><?=$currentuser['nick']?></a>
			<span class="subtext">
				<span title="<?=date('d.m.Y \a \l\a\s H.i \h\s')?>">hace instantes</span>
			</span>
		</div>
		<div class="comment-content"><?=bbcode($_POST['message'], false, true, true)?></div>
	</div>
	<div class="comment-actions rounded shadow">
		<ul data-comment="<?=$commentid?>">
			<li><a title="Citar" class="require-login hastipsy quote"><i class="icon quote"></i></a></li>
			<? if($currentuser['id'] == $post['author'] || isAllowedTo('groups_delete_comments') || groupAllowedTo('delete_comment', $group['id'])){ ?>
			<li><a title="Borrar" class="require-login hastipsy delete"><i class="icon delete"></i></a></li>
			<? } ?>
		</ul>
	</div>
</div>