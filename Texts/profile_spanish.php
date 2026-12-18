<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(isLogged()){
	// BLOQUEADOS!
	$currentuser['blocked_array'] = (empty($currentuser['blocked']) ? array() : explode(',', $currentuser['blocked']));
}
if(!$_GET['id'] && !$_GET['nick']) { $id = $currentuser['id']; }
if($_GET['id'] && !mysql_num_rows(mysql_query("SELECT * FROM `users` WHERE id = '".mysql_clean($_GET['id'])."'"))) { $id = '0'; } else { $id = mysql_clean($_GET['id']); }
if($_GET['nick'] && !mysql_num_rows(mysql_query("SELECT * FROM `users` WHERE nick = '".mysql_clean($_GET['nick'])."'"))) { $nick = '0'; } else { $nick = mysql_clean($_GET['nick']); }
if($id == '0' || $nick == '0') {
	if(isLogged()) {
		$user = $currentuser;
	} else {
		$user = mysql_fetch_array(mysql_query("SELECT * FROM `users` ORDER BY RAND() LIMIT 1"));
	}
} else {
	$user = mysql_fetch_array(mysql_query("SELECT * FROM `users` WHERE ".($id ? 'id' : 'nick')." = '".($id ? $id : $nick)."'"));
	//mysql_query("UPDATE `notifications` SET readed = '1' WHERE what = '2' && `where` = '".$user['id']."' && readed = '0' && user = '".$currentuser['id']."'");
}
$url = URL.'/'.($id ? $user['id'].'/id/' : $user['nick'].'/');

$tab = 'activity';
$currenttab = '1';
/* few */
$querygp = mysql_query("SELECT t.id, t.title, g.cat, g.name AS gname, g.urlname FROM group_posts AS t LEFT JOIN groups AS g ON t.group = g.id WHERE t.author = '{$user['id']}' && t.active = '1'".(isAllowedTo('mods_group') ? '' : " && g.mods = '0'")." ORDER BY t.time DESC") or die(mysql_error());
switch($_GET['tab']) {
	case 'informacion': $tab = 'info'; $currenttab = '2'; break;
    case 'posts':
        $query = mysql_query("SELECT id, cat, title FROM `posts` WHERE author = '".$user['id']."' && deleted = '0' && revision = '0' ORDER BY id DESC LIMIT 20");
        if(mysql_num_rows($query)) {
			$tab = 'posts';
			$currenttab = '3';
        }
    break;
    case 'temas':
		$query = $querygp;
		if(mysql_num_rows($query)){
			$tab = 'group_posts';
			$currenttab = '4';
		}
    break;
	case 'comunidades':
		$query = mysql_query("SELECT g.name, g.urlname, g.cat, g.avatar FROM groups AS g, group_members AS m WHERE m.user = '".$user['id']."' && g.id = m.group ORDER BY m.time DESC");
		if(mysql_num_rows($query)) {
			$tab = 'groups';
			$currenttab = '5';
		}
	break;
	case 'seguidores':
		$tab = 'followers';
		$query = mysql_query("SELECT u.id, u.nick, u.avatar, u.personal_text, u.country FROM follows AS f, users AS u WHERE f.what = '2' && f.who = '".$user['id']."' && u.id = f.user ORDER BY f.time DESC");
		if(mysql_num_rows($query)) {
			$tab = 'followers';
			$currenttab = '6';
		}
	break;
	case 'siguiendo':
		$tab = 'following';
		$query = mysql_query("SELECT u.id, u.nick, u.avatar, u.personal_text, u.country FROM follows AS f, users AS u WHERE f.what = '2' && f.user = '".$user['id']."' && u.id = f.who ORDER BY f.time DESC");
		if(mysql_num_rows($query)) {
			$tab = 'following';
			$currenttab = '7';
		}
	break;
	case 'medallas':
		$tab = 'medals';
		$query = mysql_query("SELECT d.*, m.link, m.link_title, m.time FROM medals AS m, medals_data AS d WHERE m.user = '".$user['id']."' && d.id = m.medal ORDER BY time DESC");
		if(mysql_num_rows($query)) {
			$tab = 'medals';
			$currenttab = '8';
		}
	break;
	case 'fotos':
		$tab = 'photos';
		$query = mysql_query("SELECT url, `desc` FROM `photos` WHERE user = '".$user['id']."' ORDER BY time DESC") or die(mysql_error());
		if(mysql_num_rows($query)) {
			$tab = 'photos';
			$currenttab = '9';
		}
	break;
}

if($tab === 'activity' && isset($_GET['wall']) && ctype_digit($_GET['wall']) && mysql_num_rows($wpub = mysql_query("SELECT w.*, u.nick, u.avatar FROM wall_messages AS w LEFT JOIN users AS u ON w.author = u.id WHERE w.id = '".(int) $_GET['wall']."'"))){
	$tab = 'message';
	$wpub = mysql_fetch_assoc($wpub);
}

$s[0] = mysql_num_rows(mysql_query("SELECT id FROM `posts` WHERE author = '".$user['id']."' && deleted = '0' && revision = '0'"));
// $s[1] = mysql_num_rows(mysql_query("SELECT id FROM `group_posts` WHERE author = '".$user['id']."' && active = '1'"));
$s[1] = mysql_num_rows($querygp); /* few? */
$s[2] = mysql_num_rows(mysql_query("SELECT id FROM `comments` WHERE author = '".$user['id']."'"));
$s[3] = mysql_num_rows(mysql_query("SELECT id FROM `follows` WHERE what = '2' && who = '".$user['id']."'"));
$s[4] = mysql_num_rows(mysql_query("SELECT id FROM `follows` WHERE what = '2' && user = '".$user['id']."'"));
$s[5] = mysql_num_rows(mysql_query("SELECT id FROM `group_members` WHERE user = '".$user['id']."'"));
$s[6] = mysql_num_rows($querym = mysql_query("SELECT medal FROM `medals` WHERE user = '".$user['id']."'"));
$s[7] = mysql_num_rows(mysql_query("SELECT url FROM `photos` WHERE user = '{$user['id']}'"));

$txt['page_title'] = $user['nick'].' en '.$config['script_name'];
?>