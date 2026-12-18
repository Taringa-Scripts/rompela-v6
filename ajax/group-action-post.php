<?php
if(!$_GET['_']) { die; }
if(!$_GET['id']) { die('No has seleccionado un post para borrar'); }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No est&aacute;s logeado'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
if(!mysql_num_rows($query = mysql_query("SELECT * FROM `group_posts` WHERE id = '".mysql_clean($_GET['id'])."'"))) { die('No existe el post<br />A lo mejor ya lo han borrado...'); }
$post = mysql_fetch_assoc($query);
list($gid, $gurl) = mysql_fetch_row(mysql_query("SELECT id, urlname FROM `groups` WHERE id = '".$post['group']."'"));

if(groupBan($gid)) { die('Has sido baneado de esta comunidad'); }
// if($_GET['sa'] == 'delete' && $post['author'] == $currentuser['id']) { $_GET['sa'] = 'd'; }
if($_GET['sa'] == 'd' && $currentuser['rank'] != 8){ $_GET['sa'] = 'delete'; }
if($_GET['sa'] == 'delete') {
	if($post['author'] != $currentuser['id'] && !groupAllowedTo('delete_posts', $gid) && !isAllowedTo('delete_post_groups')) {
		die('No tienes permisos para borrar este tema (#119)');
	}
	if($post['author'] != $currentuser['id'] && !$_GET['r']) {
		die('Introduce una raz&oacute;n para borrar el tema');
	}
	/*if(!@mysql_query("DELETE FROM `group_posts` WHERE id = '".$post['id']."'")) {
		die('No se pudo borrar el tema<br />&iquest;Se te habr&aacute;n adelantado?');
	} */
    mysql_query("UPDATE `group_posts` SET active = '0' WHERE id = '".$post['id']."'");
	mysql_query("UPDATE `groups` SET posts = posts-1 WHERE id = '".$post['group']."'");
	/* tags raros... kitar el * / junto para comentar BIBA! * /
	$tags = explode(',', mysql_clean($post['tags']));
	foreach($tags as $tag) {
		mysql_query("UPDATE `groups_tags` SET num = num-1 WHERE tag = '".$tag."'");
	}
	mysql_query("DELETE FROM `groups_tags` WHERE num = '0'");
	/*
	if(mysql_num_rows($q=mysql_query("SELECT id FROM `polls` WHERE post = '".$post['id']."'"))) {
		list($poll) = mysql_fetch_row($q);
		mysql_query("DELETE FROM `polls` WHERE post = '".$poll."'");
		mysql_query("DELETE FROM `poll_votes` WHERE poll = '".$poll."'");
	}*/
    /*////////////////////////////////////////////////////////////////////
    EEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEEY
    Esto lo quito pero deberia kitarse al borrar DEFINITIVAMENTE...
    /*
	mysql_query("DELETE FROM `group_comments` WHERE post = '".$post['id']."'");
	mysql_query("DELETE FROM `group_points` WHERE post = '".$post['id']."'");
	mysql_query("DELETE FROM `group_visits` WHERE post = '".$post['id']."'");
	mysql_query("DELETE FROM `follows` WHERE what = '4' && who = '".$post['id']."'");
	mysql_query("DELETE FROM `notifications` WHERE what = '".$post['id']."' && (type = '4' || type = '5' || type = '9' || type = '7' || type = '12')");
    */
    /*if($currentuser['id'] != $post['author']) {
		mysql_query("INSERT INTO `mod-history` (`post_title`, `post_author`, `mod`, `action_type`, `action_reason`, `time`) VALUES ('".$post['title']."','".$post['author']."','".$currentuser['id']."','3','".mysql_clean($_GET['r'])."','".time()."')") or die(mysql_error());
		mysql_query("INSERT INTO `pms` (user_to, user_from, title, message, time) VALUES ('".$post['author']."', '".$currentuser['id']."', 'Post borrado', 'Lamentamos comunicarte que tu post \"[b]".mysql_clean($post['title'])."[/b]\" ha sido borrado por:\n\n".utf8_encode(mysql_clean($_GET['r']))."\n\nPara ver el protocolo, visita [url=/protocolo/]este enlace[/url]\n\nGracias por entender!', '".time()."')") or die(mysql_error());
	}*/

	if($currentuser['id'] != $post['author']){
		mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, reason, link, title) VALUES('".$gid."', '4', '".$post['id']."', '".$currentuser['id']."', '".time()."', '".mysql_clean($_GET['r'])."', '/comunidades/".$gurl."/".$post['id']."/".url($post['title']).".html', '".mysql_clean($post['title'])."')");
	}

    die('1');
} elseif($_GET['sa'] == 'd') {
  if(!isAllowedTo('delete_post_groups') && !groupAllowedTo('delete_posts_def', $gid) && $post['author'] != $currentuser['id']) {
    die('No tienes permisos para borrar este tema');
  }
  if($post['active'] == '1') {
    mysql_query("UPDATE `groups` SET posts = posts-1 WHERE id = '".$post['group']."'");
  }
  mysql_query("DELETE FROM `group_posts` WHERE id = '".$post['id']."'");
  mysql_query("DELETE FROM `group_comments` WHERE post = '".$post['id']."'");
  mysql_query("DELETE FROM `group_points` WHERE post = '".$post['id']."'");
  mysql_query("DELETE FROM `group_visits` WHERE post = '".$post['id']."'");
  mysql_query("DELETE FROM `follows` WHERE what = '4' && who = '".$post['id']."'");
  //mysql_query("DELETE FROM `notifications` WHERE what = '".$post['id']."' && (type = '4' || type = '5' || type = '9' || type = '7' || type = '12')");
  mysql_query("INSERT INTO `drafts` (user, type, section, title, cat, content, tags, stick, comments, notify, reason, time) VALUES ('".$post['author']."', '2', '1', '".mysql_clean($post['title'])."', '".$post['cat']."', '".mysql_clean($post['message'])."', '".$post['group']."', '".($post['sticky'] != '0' && (groupAllowedTo('stick_posts', mysql_clean($_POST['group'])) || isAllowedTo('stick_post_groups')) ? '1' : '0')."', '".$post['comments']."', '".$post['follow']."', '".($currentuser['id']==$post['author'] ? 'Eliminado por el autor' : mysql_clean($_GET['r']))."', '".time()."')");

  if($currentuser['id'] != $post['author']) {
    mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, reason, link, title) VALUES('".$gid."', '6', '".$post['id']."', '".$currentuser['id']."', '".time()."', '".mysql_clean($_GET['r'])."', '/comunidades/".$gurl."/".$post['id']."/".url($post['title']).".html', '".mysql_clean($post['title'])."')");
  }
  die('1');

} elseif($_GET['sa'] == 'r') {
    if(!isAllowedTo('delete_post_groups') && !groupAllowedTo('reactive_posts', $gid)) { die('No tienes los permisos necesarios'); }
    if($post['active'] == '1') { die('&iexcl;El post no est&aacute; desactivado!'); }
    if(!isAllowedTo('delete_post_groups')) {
        $qh = mysql_fetch_row(mysql_query("SELECT `mod` FROM `groups_history` WHERE type = '4' && what = '".$post['id']."' ORDER BY id DESC LIMIT 1"));
        if(isAllowedTo('delete_post_groups', $qh[0])) { die('No puedes reactivar posts eliminados por moderadores del sitio'); }
    }

    mysql_query("UPDATE `group_posts` SET active = '1' WHERE id = '".$post['id']."'");
    mysql_query("UPDATE `groups` SET posts = posts+1 WHERE id = '".$post['group']."'");
	mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, reason, link, title) VALUES('".$gid."', '5', '".$post['id']."', '".$currentuser['id']."', '".time()."', '".mysql_clean($_GET['r'])."', '/comunidades/".$gurl."/".$post['id']."/".url($post['title']).".html', '".mysql_clean($post['title'])."')");
    die('1');

} elseif($_GET['sa'] == 'stick') {
	if(!$_GET['ft'] || ($_GET['ft'] != '1' && $_GET['ft'] != '2')) {
		die('&iquest;Quieres fijar o desfijar?');
	}
	if(($_GET['ft'] == '1' && $post['sticky'] == '1') || ($_GET['ft'] == '2' && $post['sticky'] == '0')) {
		die('El tema '.($_GET['ft'] == '1' ? 'ya' : 'no').' est&aacute; fijado');
	}
	$fod = ($_GET['ft'] == '1' ? 'fijar' : 'desfijar');
	if(!isAllowedTo('stick_post_groups') && !groupAllowedTo('stick_posts', $gid)) {
		die('No tienes permisos para '.$fod.' este post');
	}
	if(!@mysql_query("UPDATE `group_posts` SET sticky = '".($_GET['ft'] == '1' ? time() : '0')."' WHERE id = '".$post['id']."'")) {
		die('No se pudo '.$fod.' el post');
	}
	// HISTORIAL COMUS
	die('1');
} else { die(':/'); }
?>