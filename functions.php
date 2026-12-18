<?php
if(basename($_SERVER['SCRIPT_NAME']) == basename(__FILE__)){ die('Cargando...'); }
/* if($_GET['a']){
	setcookie('wsc', 'asd', time()-1);
	echo '<pre>',print_r($_REQUEST, true),'</pre>';
	die;
} */
if($_COOKIE['ul'] && ($_COOKIE['ul'] == md5('ko') || strlen($_COOKIE['ul']) != 32)) {
	header('HTTP/1.1 403 Forbidden');
	die;
}

mysql_query("UPDATE `bans` SET active = '0' WHERE end < '".time()."' && end != '0'");
mysql_query("DELETE FROM banip WHERE end <= '".time()."' && end != '0'");
if(mysql_num_rows(mysql_query("SELECT id FROM banip WHERE ip = '".mysql_clean($_SERVER['REMOTE_ADDR'])."'"))){
    header('HTTP/1.1 403 Forbidden');
    die;
}
$currentuser = false;
$explode = explode('-', $_COOKIE[$config['cookie_name']]);
if($_COOKIE[$config['cookie_name']] && mysql_num_rows($uq = mysql_query("SELECT * FROM `users` WHERE id = '".mysql_clean($explode[0])."' && password = '".mysql_clean($explode[1])."' && active = '1'"))) {
	$currentuser = mysql_fetch_array($uq);
	$arr = array('fef', 'fwe', 'fewf2345', 'few', '  sdvsdv', '12++`¨¨:`', '^·*$pÑS');
	$ex = explode('-', $currentuser['points']);
	$currentuser['rank_array'] = mysql_fetch_array(mysql_query("SELECT * FROM `ranks` WHERE id = '".$currentuser['rank']."'"));
	$currentuser['rank_array']['permissions_array'] = explode(',', $currentuser['rank_array']['permissions']);
		if($ex[1] == date('d/m/Y')) {
			$currentuser['currentpoints'] = $ex[0];
		} else {
			$currentuser['currentpoints'] = $currentuser['rank_array']['points'];
			mysql_query("UPDATE `users` SET points = '".$currentuser['currentpoints']."-".date('d/m/Y')."' WHERE id = '".$currentuser['id']."'");
		}
	if(mysql_num_rows($q = mysql_query("SELECT `lock`, end FROM `bans` WHERE (user = '".$currentuser['id']."' || ip = '".mysql_clean($_SERVER['REMOTE_ADDR'])."') && active = '1'"))) {
		$b = mysql_fetch_array($q);
		if($b['lock'] == '1') {
			setcookie('ul', md5('ko'), ($b['end'] == '0' ? time()*100 : $b['end']), '/');
			header('HTTP/1.1 403 Forbidden');
			die;
		}
		$currentuser = false;
	}
} else {
	unset($currentuser, $_COOKIE[$config['cookie_name']]);
}

function isLogged() {
	global $currentuser;
	if(count($currentuser) > 1) {
		return true;
	} else {
		return false;
	}
}

function isAllowedTo($permission, $user = 0) {
    if(!isLogged()) { return false; }
	global $currentuser;
	if($user == 0) {
		$permissions = $currentuser['rank_array']['permissions_array'];
	} else {
		if(!mysql_num_rows($q = mysql_query("SELECT rank FROM `users` WHERE id = '".mysql_clean($user)."'"))) { return false; }
		$u = mysql_fetch_array($q);
		$r = mysql_fetch_array(mysql_query("SELECT permissions FROM `ranks` WHERE id = '".$user['rank']."'"));
		$permissions = explode(',', $r['permissions']);
	}
	return in_array($permission, $permissions);
}

function groupAllowedTo($permission, $group, $user = 0) {
  if(!isLogged()) { return false; }
  global $currentuser;
  if(!mysql_num_rows($q = mysql_query("SELECT rank FROM `group_members` WHERE user = '".$currentuser['id']."' && `group` = '".mysql_clean($group)."'"))) { return false; }
  $r = mysql_fetch_row($q);
  $p = mysql_fetch_row(mysql_query("SELECT permissions FROM `group_ranks` WHERE id = '".$r[0]."'"));
  $p = explode(',', $p[0]);
  return in_array($permission, $p);
}

function groupPermission($p = null, $c = false) {
    $array = array(
        'create_posts' => 'Crear temas',
        'delete_posts' => 'Borrar temas',
        'edit_posts' => 'Editar temas',
        'stick_posts' => 'Fijar temas',
        'edit_group' => 'Editar comunidad',
        'delete_group' => 'Borrar comunidad',
        'memberlist' => 'Ver lista de miembros completa (baneados, buscador e historial)',
        'comment' => 'Responder temas',
        'delete_comment' => 'Borrar respuestas',
        'edit_members' => 'Administrar miembros',
        'changerank' => 'Cambiar rango',
        'ban' => 'Banear y desbanear',
        'ranks' => 'Administrar rangos',
        'delete_posts_def' => 'Borrar temas definitivamente',
        'reactive_posts' => 'Reactivar temas',
        'see_unactive_posts' => 'Ver temas desactivados'
    );
    return ($c ? array_key_exists($p, $array) : ($p == null ? $array : $array[$p]));
}

function rankName($rank) {
	$f = mysql_fetch_array(mysql_query("SELECT name FROM `ranks` WHERE id = '".mysql_clean($rank)."'"));
	return $f['name'];
}

function rankUrl($rank) {
	return str_replace(' ', '-', strtolower($rank));
}

function groupRankName($num){
	$n = mysql_fetch_row(mysql_query("SELECT name FROM `group_ranks` WHERE id = '".mysql_clean($num)."'"));
	return $n[0];
}

function isNew($id) {
	global $currentuser;
	$user = mysql_fetch_array(mysql_query("SELECT rank FROM `users` WHERE id = '".$id."'"));
	if($user['rank'] != 0) { return false; }
	$qu = mysql_query("SELECT id FROM `posts` WHERE author = '".$id."'");
	while($fetch = mysql_fetch_array($qu)) {
		$query = mysql_query("SELECT SUM(pnum) AS tp FROM `points` WHERE user_to = '".$id."' && post = '".$fetch['id']."'");
		if(!mysql_num_rows($query)) { continue; }
		$f = mysql_fetch_array($query);
		if($f['tp'] >= 50) {
			list($points) = mysql_fetch_row(mysql_query("SELECT points FROM `ranks` WHERE id = '1'"));
			mysql_query("UPDATE `users` SET rank = '1', points = '".$points."-".date('d/m/Y')."' WHERE id = '".$id."'");
			return true;
		}
	}
	return false;
}
// BBCode -> Muestra el BBCode
function bbcode($text, $json = false, $comment = false, $links = false, $censor = true, $hashtags = false) {
	global $currentuser;

	$text = ($json ? htmlspecialchars($text, ENT_QUOTES) : htmlspecialchars($text));
	$text = preg_replace('#\[\/?(b|i|u|code)\]\[\/?\1\]#i', '', $text);

    // transformar todos los http:// en https://
    // by br
    $text = preg_replace('/http:\/\//', 'https://', $text);

	/* code highlight */
	// $text = str_ireplace('[code][/code]', '', $text);
	preg_match_all('/\[code\](.*)\[\/code\]/Usi', $text, $matches);
	$text = preg_replace('/\[code\](.*)\[\/code\]/i', '[code][/code]', $text);
	/* end - code highlight */

    $text = nl2br($text);

	// GEGEGEGGEEG :D
	$text = preg_replace('/\[a=([a-z0-9]+)\]/Usi', '<a id="uctag_\\1" name="uctag_\\1">&nbsp;</a>', $text);
    $text = preg_replace('/\[url=\#([a-z0-9]+)\](.*)\[\/url\]/Usi', '<a href="#uctag_\\1" onclick="$.scrollTo(\'#uctag_\\1\');return false;">\\2</a>', $text);
   //
	if($links) {
		$text = preg_replace('/\[url\](.*)\[\/url\]/Usi', '\\1', $text);
		$text = preg_replace('/\[url=(.*)\](.*)\[\/url\]/Usi', '\\2', $text);
    } else {
		$text = preg_replace('/\[url\](.*)\[\/url\]/Usi', '<a href="\\1" rel="nofollow" target="_blank">\\1</a>', $text);
    }
    $text = preg_replace('/\[img=(.*)\]/Usi', '<img src="\\1" style="max-width:750px;" />', $text, ($comment ? 5 : -1));
	$text = preg_replace('/\[img\](.*)\[\/img\]/Usi', '<img src="\\1" style="max-width:750px;" />', $text, ($comment ? 5 : -1));


	// BBCode basicos
	$text = preg_replace('/\[b\](.*)\[\/b\]/Usi', '<b>\\1</b>', $text);
	$text = preg_replace('/\[i\](.*)\[\/i\]/Usi', '<i>\\1</i>', $text);
	$text = preg_replace('/\[u\](.*)\[\/u\]/Usi', '<u>\\1</u>', $text);
	$text = preg_replace('/\[color=([a-z]+)\](.*)\[\/color\]/Usi', '<span style="color:\\1">\\2</span>', $text);
	$text = preg_replace('/\[size=([0-9]+)\](.*)\[\/size\]/Usi', '<span style="font-size:\\1pt;">\\2</span>', $text);
	$text = preg_replace('/\[font="(.*)"\](.*)\[\/font]/Usi', '[font=\\1]\\2[/font]', $text); // k pereza!
	$text = preg_replace('/\[font=(.*)\](.*)\[\/font]/Usi', '<span style="font-family:\\1;">\\2</span>', $text);
	$text = preg_replace('/\[align=center\](.*)\[\/align]/Usi', '<center>\\1</center>', $text);
	$text = preg_replace('/\[align=left\](.*)\[\/align]/Usi', '<span class="floatL">\\1</span><div class="clearBoth"></div>', $text);
	$text = preg_replace('/\[align=right\](.*)\[\/align]/Usi', '<span class="floatR">\\1</span><div class="clearBoth"></div>', $text);
	
	// $text = str_replace('[tu]', (isLogged() ? $currentuser['nick'] : 'visitante'), $text);
	$text = preg_replace('/\@([a-z0-9_\-]+)/sie', 'hovercard(\'\\1\')', $text);
	$text = preg_replace('/\[swf=(.*)\]/Usi', '<center><embed src="\\1" quality="high" type="application/x-shockwave-flash" AllowNetworking="internal" AllowScriptAccess="never" wmode="transparent" allowfullscreen="false" width="425" height="350"></embed></center>', $text, ($comment ? 1 : -1));
	$text = preg_replace('/\[spoiler=([^\|]+)\|([^\]]+)\](.*)\[\/spoiler\]/Usi', '<div style="text-align: center;"><a onclick="$(this).parent().children(\'div\').toggle();$(this).children().toggle()" class="ui-btn ui-state-default"><span class="ui-button-text">\\1</span><span class="ui-button-text" style="display:none">\\2</span></a><div style="display:none;text-align:left;border:1px solid #000;margin:7px;margin-top:10px">\\3</div></div>', $text);
	$text = preg_replace('/\[spoiler\](.*)\[\/spoiler\]/Usi', '<div style="text-align: center;"><a onclick="$(this).parent().children(\'div\').toggle();$(this).children().toggle();" class="ui-btn ui-state-default"><span class="ui-button-text">Mostrar</span><span class="ui-button-text" style="display:none">Ocultar</span></a><div style="display:none;text-align:left;border:1px solid #000;margin:7px;margin-top:10px">\\1</div></div>', $text);
	
	$text = parseQuotes($text);
	$text = parseAuthorQuotes($text);
	
	$emoticonos = array(':)' => 'sonrisa', ';)' => 'guino', ':roll:' => 'duda', ':P' => 'lengua', ':D' => 'alegre', ':(' => 'triste', 'X(' => 'odio', ':cry:' => 'llorando', ':twisted:' => 'endiablado', ':|' => 'serio', ':?' => 'duda2', ':cool:' => 'picaro', '^^' => 'sonrizota', ':oops:' => 'timido', '8|' => 'increible', ':F' => 'babas');
	foreach($emoticonos as $code => $name) {
		$text = str_replace($code, '<img src="'.URL.'/img/space.gif" align="absmiddle" class="emote '.$name.'" />', $text);
	}
	
	$emoticonos = glob(str_repeat('../', substr_count($_SERVER['SCRIPT_NAME'], '/')-1).'v5/img/smiles/*.gif');
	foreach($emoticonos as $name) {
		$ex = explode('/', $name);
		$ex = $ex[count($ex)-1];
		$ex = explode('.', $ex);
		$ex = $ex[0];
		$text = str_replace(':'.$ex.':', '<img src="/img/smiles/'.$ex.'.gif" align="absmiddle" class="emoticon" />', $text);
	}
	
	if($hashtags){ $text = hashtags($text); }

	if(substr($text, -25) == '</blockquote><br /><br />') { $text = substr($text, 0, (strlen($text)-12)); }
    if($json !== false) { $text = str_replace("\n", '\n', str_replace("\r", '\r', $text)); }

	$i = 0;
	$text = preg_replace('/\[code\]\[\/code\]/Usie', 'highlight_string(htmlspecialchars_decode($matches[1][$i++]), true);', $text);
	if($censor){ $text = censor($text); }
	return $text;
}

function hovercard($u, $avatar = false){
	static $cache = array();
	$su = strtolower($u);
	if(!isset($cache[$su])){
		$q = mysql_query("SELECT id, nick, avatar FROM users WHERE nick = '".mysql_clean($u)."'");
		if(!mysql_num_rows($q)){ return '@'.$u; }
		$cache[$su] = mysql_fetch_assoc($q);
	}
	return ($avatar ? '<a href="'.URL.'/'.$cache[$su]['nick'].'"><img src="'.AVATAR.'/16/'.$cache[$su]['avatar'].'" onerror="error_avatar(this)" alt="Avatar de '.$cache[$su]['nick'].'" width="16" height="16" /></a> ' : '@').'<a class="hovercard" data-uid="'.$cache[$su]['id'].'" href="'.URL.'/'.$cache[$su]['nick'].'">'.$cache[$su]['nick'].'</a>';
}

function censor($text){
	$text = str_replace(utf8_encode('­'), '', $text);
	$bw = array(1 => array(), 2 => array());
	$qCed = mysql_query('SELECT word, type FROM `words`');
	while($fCed = mysql_fetch_row($qCed)) {
	  $bw[$fCed[1]][] = $fCed[0];
	}
	$text = preg_replace($bw[1], '*****', $text);
	$text = str_ireplace($bw[2], '*****', $text);
	return $text;
}

function hashtags($text){
	return preg_replace('/#([a-z0-9\_]+)/si', '<a href="'.URL.'/buscar/mi/?q=%23\\1">#\\1</a>', $text);
}

function parseAuthorQuotes($input){
	$regex = '#\[quote\=([a-z0-9\-_]+)]((?:[^[]|\[(?!/?quote.*])|(?R))+)\[/quote]#i';
	// $regex = '#\[quote\=[^\[]+]((?:[^[]|\[(?!/?indent.*])|(?R))+)\[/quote]#Ui';

    if(is_array($input)){
		$explode = preg_split('/\[quote\=([^\[]+)\]/i', $input[0], -1, PREG_SPLIT_DELIM_CAPTURE);
		$author = explode(']', $explode[1]);
		if(mysql_num_rows(mysql_query("SELECT id FROM users WHERE nick = '".mysql_clean($author[0])."'"))){
			$author[0] = hovercard($author[0], true);
		}
        //$input = '<blockquote><div class="cita">'.$author[0].' dijo:</div><div class="citacuerpo"><p>'.$input[2].'</p></div></blockquote><br /><br />';
		$input = '<p class="new-comment own"><div class="top-detail"></div><div class="main clearfix"><div class="cont floatL"><div class="comm-cont" style="width:100%"><div class="comm-title">'.$author[0].' <span class="time">dijo:</span></div><div class="comm-body">'.$input[2].'</div></div></div></div></p>';
    }

    return preg_replace_callback($regex, 'parseAuthorQuotes', $input);
}

function parseQuotes($input) {
    $regex = '#\[quote]((?:[^[]|\[(?!/?quote])|(?R))+)\[/quote]#i';
    // $regex = '#\[quote]((?:[^[]|\[(?!/?indent])|(?R))+)\[/quote]#i';

    if(is_array($input)) {
        //$input = '<blockquote><div class="cita">dijo:</div><div class="citacuerpo"><p>'.$input[1].'</p></div></blockquote><br /><br />';
		$input = '<p class="new-comment own"><div class="top-detail"></div><div class="main clearfix"><div class="cont floatL"><div class="comm-cont" style="width:100%"><div class="comm-title"><span class="time">Dijo:</span></div><div class="comm-body">'.$input[1].'</div></div></div></div></p>';
    }

    return preg_replace_callback($regex, 'parseQuotes', $input);
}

function error($title = 'Error', $message = 'Hubo un error al intentar procesar lo solicitado', $button_message = 'Ir a la p&aacute;gina principal', $url_error = '/'){
	echo '<div id="alertmsg">
		<h1>'.$title.'</h1>
		<p>',$message,'</p>';
	if(!is_array($button_message)) {
		echo '<input type="button" class="ui-btn ui-state-default" value="'.$button_message.'" title="'.$button_message.'" onclick="document.location.href = \''.$url_error.'\'">';
	} else {
		$c = count($button_message);
		for($i=0;$i<$c;$i++) {
			echo '<input type="button" class="ui-btn ui-state-default" value="'.$button_message[$i].'" title="'.$button_message[$i].'" onclick="document.location.href = \''.$url_error[$i].'\'">';
			if($i != ($c-1)) { echo '&nbsp;&nbsp;'; }
		}
	}
	echo '</div><br /><br /><br /><br /><div style="clear:both"></div>';
	if($mainc === true || $inserBefore === true) { echo '</div>'; }
	global $config;
	include('footer.php');
}

function mysql_clean($string){
	if(get_magic_quotes_gpc()){
		$string = stripslashes($string);
	}
	return mysql_real_escape_string($string);
}

function url($string) {
	$string = str_replace(' ', '-', $string);
	$string = strtr($string, '[]', '()');
	$string = preg_replace('/([^\(\)\-a-z0-9]+)/i', '', $string);
	$string = str_replace('--', '-', $string);
    $string = trim($string);
    if(empty($string)){ $string = '-'; }
	return $string;
}

function numtoabbr($num) {
	$f = mysql_fetch_row(mysql_query("SELECT code FROM `countries` WHERE id = '".mysql_clean($num)."'"));
    return strtolower($f[0]);
}

function numtocname($num) {
	$f = mysql_fetch_row(mysql_query("SELECT name FROM `countries` WHERE id = '".mysql_clean($num)."'"));
    return $f[0];
}

function groupBan($group) {
  global $currentuser;
  $query = mysql_query("SELECT id FROM `group_members` WHERE user = '".$currentuser['id']."' && `group` = '".$group."' && ban != '0'") or die(mysql_error());
  if(!mysql_num_rows($query)) {
    return false;
  }
  $query2 = mysql_query("SELECT end, id, reason FROM `group_bans` WHERE user = '".$currentuser['id']."' && `group` = '".$group."' && active = '1'");
  $end = mysql_fetch_row($query2);
  if($end[0] != '0' && $end[0] <= time()) {
    mysql_query("DELETE FROM `group_bans` WHERE id = '".$end[1]."'");
    $fetch = mysql_fetch_row($query);
    mysql_query("UPDATE `group_members` SET ban = '0' WHERE id = '".$fetch[0]."'");
    return false;
  } else {   
    return $end;
  }
}

function advert($width, $height){
	return '';
	//return '<center><script language="javascript" type="text/javascript">iwsrcplus="https://codenew.impresionesweb.com/r/banner_iw.php?idrotador=92246&tamano='.$width.'x'.$height.'&lgid="+((new Date()).getTime()%2147483648)+Math.random();document.write("<scr"+"ipt language=javascript type=text/javascript src="+iwsrcplus+"></scr"+"ipt>");</script><noscript><iframe src="https://alt.impresionesweb.com/noscript.php?tam='.$width.'x'.$height.'&idp=92246&ref=92246&cod=194482" width="'.$width.'" height="'.$height.'" frameborder="0" marginheight="0" marginwidth="0" scrolling="no"></iframe></noscript></center>';
}

function timefrom($time) {
	$ctime = time();
	$dif = $ctime-$time;
	if($dif < 60) { return 'Hace menos de un minuto'; }
	if($dif < 3600) { $t = ceil($dif/60); return 'Hace '.$t.' minuto'.($t == 1 ? '' : 's'); }
	if($dif < 86400) { $t = ceil($dif/3600); return 'Hace '.$t.' hora'.($t == 1 ? '' : 's'); }
	if($dif < 604800) { $t = ceil($dif/86400); return ($t == 1 ? 'Ayer' : 'Hace '.$t.' d&iacute;as'); }
	if($dif < 2419200) { $t = ceil($dif/604800); return ($t == 1 ? 'La semana pasada' : 'Hace '.$t.' semanas'); }
	if($dif < 31104000) { $t = ceil($dif/2592000); return ($t == 1 ? 'El mes pasado' : 'Hace '.$t.' meses'); }
	$t = ceil($dif/31104000);
	return ($t == 1 ? 'El a&ntilde;o pasado' : 'Hace '.$t.' a&ntilde;os');
}

function udate($format, $time = null) {
	global $currentuser;
	if($time == null) { $time = time(); }
	if(!$_COOKIE['difh']) {
		$dif = 0;
	} else {
		$dif = (int) $_COOKIE['difh'];
	}
	return date($format, $time+($dif*3600));
}

function showLevel($uid){
	global $currentuser;
	$uid = (int) $uid;
	return (isLogged() ? ($uid == $currentuser['id'] ? 0 : (mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '2' && who = '{$currentuser['id']}' && user = '{$uid}'")) ? 1 : 2)) : 3);
}

function isOnline($id){
	static $cache = array();
	$id = (int) $id;
	if(!isset($cache[$id])){
		$cache[$id] = !!mysql_num_rows(mysql_query("SELECT id FROM connected WHERE user = '{$id}' && display = '1'"));
	}
	return $cache[$id];
}

function iFollow($what, $who, $user = 0){
	if($user == 0){
		if(!isLogged()){ return false; }
		global $currentuser;
		$user = $currentuser['id'];
	}
	if($what == '2' && $who == $user){ return false; }
	return !!mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '".((int) $what)."' && who = '".((int) $who)."' && user = '{$user}'"));
}

function jerror($msg, $status = 0){
	die(json_encode(array('status' => $status, 'data' => $msg)));
}

function shout($shout, $user, $reshout = false, $noActionsForce = false, $hidden = false){
	/*
	 * $shout:
	 * - mi[attachment_type] -> noActionsForce == false
	 * - mi[attachment] -> noActionsForce == false
	 * - mi[body]
	 * - mi[id]
	 * - mi[time]
	 * $user:
	 * - users[id]
	 * - users[nick]
	 * - users[avatar]
	 * $reshout:
	 * - mi[id]
	 * - mi[body]
	 * - mi[attachment]
	 * - mi[attachment_type]
	 * - users[nick]
	 * - users[avatar]
	 * - users[id]
	 */
	ob_start();
	if(!$noActionsForce){
		$sat = ($reshout ? $reshout['attachment_type'] : $shout['attachment_type']);
		$at = ($sat == 0 ? 'shout' : ($sat == 1 ? 'image' : ($sat == 2 ? 'video' : 'link')));
		$sid = ($reshout ? $reshout['sid'] : $shout['id']);
		if(isLogged()){
			global $currentuser;
			$il = mysql_num_rows(mysql_query("SELECT id FROM mi_likes WHERE shout = '{$sid}' && user = '{$currentuser['id']}'"));
			$if = mysql_num_rows(mysql_query("SELECT id FROM mi_favs WHERE shout = '{$sid}' && user = '{$currentuser['id']}'"));
			$is = mysql_num_rows(mysql_query("SELECT id FROM mi WHERE reshout = '{$sid}' && author = '{$currentuser['id']}'"));
		}else{
			$il = $if = $is = false;
		}
	}else{
		$at = 'shout';
	}
	?>
	<div class="activity-element clearfix <?=$at?> <?=($noActionsForce ? 'fake' : 'real')?>-shout" id="div_shout_<?=$shout['id']?>" data-id="<?=$shout['id']?>"<?=($hidden ? ' style="display:none"' : '')?>>
		<? if($reshout){ ?>
		<a href="<?=URL?>/<?=$reshout['nick']?>" class="avatar">
			<img src="<?=AVATAR?>/48/<?=$reshout['avatar']?>" />
		</a>
		<a href="<?=URL?>/<?=$user['nick']?>" class="alter">
			<img src="<?=AVATAR?>/32/<?=$user['avatar']?>" />
		</a>
		<? }else{ ?>
		<a href="<?=URL?>/<?=$user['nick']?>" class="avatar">
			<img src="<?=AVATAR?>/48/<?=$user['avatar']?>" />
		</a>
		<? } ?>
		<div class="activity-content<?=($shout['deleted'] == '1' ? ' s-deleted' : ''),($reshout['deleted'] == '1' ? ' rs-deleted' : '')?>">
			<span class="dialog"></span>
			<div class="activity-header clearfix">
				@<a class="hovercard" href="<?=URL?>/<?=$user['nick']?>" data-uid="<?=$user['id']?>"><?=$user['nick']?></a>
				<?
				echo ($noActionsForce ? 'dijo:' : 'comparti&oacute;');
				if($reshout && !$noActionsForce){
					echo ' v&iacute;a @<a href="',URL,'/',$reshout['nick'],'" class="hovercard" data-uid="',$reshout['id'],'">',$reshout['nick'],'</a>';
				}
				?>
				<ul class="floatR s-action-list" data-shout="<?=$shout['id']?>">
					<li class="s-delete">
						<i class="icon remove-s select-list"></i>
						<? if(!$noActionsForce){ ?>
						<ul class="hide select-list" style="display:none">
							<li><a class="feed-hide">Esconder</a></li>
							<li><a class="feed-hide feed-unfollow">Esconder y dejar de seguir</a></li>
						</ul>
						<? } ?>
					</li>
				</ul>
			</div>
			<div class="<?=$at?>-shout-content clearfix">
			<?php
			$url = URL.'/'.($reshout ? $reshout['nick'] : $user['nick']).'/mi/'.$sid;
			echo '<p>',bbcode(($reshout ? $reshout['body'] : $shout['body']), false, true, true, true, true),'</p>';
			if(!$noActionsForce){
				$_s = ($reshout ? $reshout : $shout);
				$_s['link'] = $url;
				echo shout_attachment($_s, $user);
				unset($_s);
			}
			?>
			</div>
		</div>
		<div class="clearfix shout-footer<?=($shout['deleted'] == '1' ? ' s-deleted' : ''),($reshout['deleted'] == '1' ? ' rs-deleted' : '')?>">
			<div class="date-icon">
				<i class="shout icon"></i>
				<<?=($noActionsForce ? 'span' : 'a href="'.$url.'"')?> class="date">
				<?=timefrom($shout['time'])?>
				</<?=($noActionsForce ? 'span' : 'a')?>>
			</div>
			<? if(!$noActionsForce){ ?>
			<div class="s-action-list" data-id="<?=$sid?>" data-owner="<?=($reshout ? $reshout['id'] : $user['id'])?>">
				<?
				if(isAllowedTo('delete_shouts')){
					if($shout['deleted'] == '1'){ ?>
					<a href="#" onclick="shout.mod('reactivate', $(this));return false;" class="button-action-s action-activity shout-act reactivate-shout hastipsy" title="Reactivar"><i class="icon respam-color"></i></a>
					<? }else{ ?>
						<a href="#" onclick="shout.mod('delete', $(this));return false;" class="button-action-s action-activity shout-act hastipsy" title="Borrar"><i class="icon remove-s"></i></a>
					<? }
				}
				if(isAllowedTo('delete_shouts_def')){ ?>
					<a href="#" onclick="shout.mod('delete-def',$(this));return false;" class="button-action-s action-activity shout-act delete-shout-def hastipsy" title="Borrar definitivamente"><i class="icon remove-s"></i></a>
				<? } ?>
				<!-- activity -->
				<a class="button-action-s action-activity hastipsy" title="Ver actividad"><i class="icon joined" style="margin:3px 0 0 4px!important;opacity:0.5"></i></a>
				<!-- comentar texto -->
				<a href="<?=$url?>" class="button-action-s button-action-comentar button-action-s">Comentar</a>
				<!-- comentar icono -->
				<a class="button-action-s pointer hastipsy" title="Comentarios" href="<?=$url?>">
					<i class="icon s-comment"></i>
					<div class="action-number">
						<span><?=mysql_num_rows(mysql_query("SELECT id FROM mi_comments WHERE shout = '{$sid}'"))?></span>
					</div>
				</a>
				<div class="require-login button-action-s action-favorite hastipsy pointer<?=($if ? ' ui-state-disabled sum' : '')?>" title="Favoritos">
					<i class="icon favorite<?=($if ? ' favorite-color' : '')?>"></i>
					<div class="action-number">
						<span><?=mysql_num_rows(mysql_query("SELECT id FROM mi_favs WHERE shout = '{$sid}'"))?></span>
					</div>
				</div>
				<div class="require-login button-action-s action-vote hastipsy pointer<?=($il ? ' ui-state-disabled sum' : '')?>" title="Me gusta">
					<i class="icon s-like<?=($il ? ' s-like-color' : '')?>"></i>
					<div class="action-number">
						<span><?=mysql_num_rows(mysql_query("SELECT id FROM mi_likes WHERE shout = '{$sid}'"))?></span>
					</div>
				</div>
				<div class="require-login button-action-s action-reshout hastipsy pointer<?=($is ? ' ui-state-disabled sum' : '')?>" title="Compartir">
					<i class="icon respam<?=($is ? ' respam-color' : '')?>"></i>
					<div class="action-number">
						<span><?=mysql_num_rows(mysql_query("SELECT id FROM mi WHERE reshout = '{$sid}'"))?></span>
					</div>
				</div>
			</div>
			<? } ?>
		</div>
		<!-- shout activity -->
		<div class="list small-list activity-log hide">
			<a class="activity-see-more hide" page="1" style="margin: 0 auto;text-align:center;position:absolute;bottom:5px;width:100%;display:block">Ver m&aacute;s actividad</a>
			<div class="activity-spinner" style="background-image: url(<?=URL?>/img/spinner2.gif); background-attachment: scroll; background-origin: initial; background-clip: initial; background-color: transparent; position: absolute; height: 16px; width: 100%; bottom: 5px; display: none; background-position: 50% 50%; background-repeat: no-repeat no-repeat; "></div>
			<div class="emptyData hide">Nada por aqu&iacute;</div>
		</div>
		<!-- end - shout activity -->
	</div>
	<?
	return ob_get_clean();
}
function shout_attachment($shout, $user, $link = true){
	ob_start();
	switch($shout['attachment_type']){
		case '1': // imagen
			if($link) echo '<a href="',$shout['link'],'">';
			echo '<img src="',htmlspecialchars($shout['attachment']),'" class="expandOnClick" />';
			if($link) echo '</a>';
			break;
		case '2': // video
			echo '<center><iframe width="570" height="390" frameborder="0" src="https://www.youtube.com/embed/',htmlspecialchars($shout['attachment']),'?wmode=transparent" allowfullscreen=""></iframe></center>';
			break;
		case '3': // link
			/* title y desc se meten con htmlspecialchars, así que no hace falta filtrarlos */
			$url = mysql_fetch_assoc(mysql_query("SELECT * FROM url WHERE who = '{$shout['id']}' || `id` = '".mysql_clean($shout['attachment'])."'"));
			// fix por UF
			if(ctype_digit($shout['attachment'])) $shout['attachment'] = htmlspecialchars_decode($url['url']);
			if(!$url['title']) $url['title'] = $url['url'];
			//
			$domain = parse_url($url['url']);
			echo '<div class="link-data" style="width:auto;"><h2 class="floatL"><a class="textlimit" style="display:block; max-width:570px; overflow:hidden;" data-width="570" href="',htmlspecialchars($shout['attachment']),'" target="_blank" rel="nofollow">',($url['title']),'</a></h2><p class="link-desc floatL">',($url['desc']),'</p><p class="link-desc floatL"><img class="floatL" src="https://www.google.com/s2/favicons?domain=',$domain['host'],'" style="width:16px; height:16px; margin-right:2px; vertical-align:middle"><a class="floatL textlimit" data-width="552" style="color:#006595; display:block; max-width:552px; overflow:hidden;" href="',htmlspecialchars($shout['attachment']),'" rel="nofollow" target="_blank">',htmlspecialchars(mb_strlen($shout['attachment']) > 94 ? mb_substr($shout['attachment'], 0, 94).'...' : $shout['attachment']),'</a></p></div>';
			break;
	}
	return ob_get_clean();
}

if(!function_exists('mb_substr')){
	function mb_substr($str, $start, $length, $enc = false){ return substr($str, $start, $length); }
	function mb_strlen($str){ return strlen($str); }
}
?>