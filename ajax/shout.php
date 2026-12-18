<?
include('../config.php');
include('../functions.php');
// error_reporting(0);
isLogged() or jerror('Ten&eacute;s que estar logueado para realizar esta operaci&oacute;n');
include('../class/curl.php');
switch($_GET['sa']){
	case 'attach':
	case 'submit':
		set_time_limit(0);
		if($_GET['sa'] == 'submit'){
			$_POST['url'] = ($_POST['attachment'] ? $_POST['attachment'] : '');
			$_POST['isVideo'] = ($_POST['attachment_type'] == '2');
			$_POST['isImage'] = ($_POST['attachment_type'] == '1');
		}
		if($_POST['url']){
			$curl = new cURL();
			
			// BR 2025: UPDATED.
			if($_POST['isVideo']){
				// Usar cURL para validar video usando oEmbed
				$video_id = $_POST['url'];
				$oembed_url = "https://www.youtube.com/oembed?url=https://www.youtube.com/watch?v=" . $video_id . "&format=json";
				$response = $curl->url_get_contents($oembed_url);
				
				// Intentar decodificar el JSON
				$video_data = json_decode($response, true);
				if(!$video_data || !isset($video_data['type']) || $video_data['type'] !== 'video'){
					jerror('El video no existe');
				}
			}else{
				$curl->url_get_contents($_POST['url']) or jerror('El link no es v&aacute;lido');
			}
			if($_POST['isVideo']){
				$d = array(
					'type' => 'video', 
					'url' => htmlspecialchars($_POST['url']),
					'html' => '<iframe width="425" height="350" src="https://www.youtube.com/embed/'.htmlspecialchars($_POST['url']).'" frameborder="0" allowfullscreen></iframe>'
				);
			}elseif($_POST['isImage']){
				$d = array('type' => 'image', 'url' => htmlspecialchars($_POST['url']));
			}else{
				$info = get_meta_tags($_POST['url']);
				$url = parse_url($_POST['url']);
				$d = array(
					'type' => 'link',
					'url' => htmlspecialchars($_POST['url']),
					'title' => strip_tags(htmlspecialchars_decode($curl->url_get_title($_POST['url'], '', false))),
					'domain' => $url['host'],
					'description' => strip_tags(htmlspecialchars_decode($curl->url_get_desc($_POST['url'])))
				);
			}
			if($_GET['sa'] == 'attach'){ die(json_encode(array('status' => 1, 'data' => $d))); }
		}
		if((!$_POST['body'] && $_POST['attachment_type'] == '0') || !isset($_POST['privacy'])){ jerror('Faltan datos'); }
		$privacy = ($_POST['privacy'] === '0' || $_POST['privacy'] === '1' || $_POST['privacy'] === '2' ? (int) $_POST['privacy'] : 0);
		$body = mysql_clean($_POST['body']);
		$attachment = mysql_clean($_POST['attachment']);
		$attachment_type = (in_array($_POST['attachment_type'], array('0', '1', '2', '3')) ? $_POST['attachment_type'] : 0);
		if(mysql_num_rows(mysql_query("SELECT id FROM mi WHERE author = '{$currentuser['id']}' && time > '".(time() - 15)."'"))){ jerror('ANTIFLOOD! Tienes que esperar al menos 15 segundos antes de publicar otro shout!'); }
		mysql_query("INSERT INTO mi (body, privacy, author, attachment_type, attachment, reshout, time) VALUES ('$body', '$privacy', '{$currentuser['id']}', '$attachment_type', '$attachment', '0', '".time()."')") or jerror(mysql_error());
		$sid = mysql_insert_id();
		/* actividad */
		mysql_query("INSERT INTO activity (user, what, type, name, link, `time`) VALUES ('{$currentuser['id']}', '$sid', '11', '', '".URL."/".$currentuser['nick']."/mi/$sid', '".time()."')") or jerror(mysql_error());
		/* para los shouts */
		$mf = array(); /* my followers */
		$fo = mysql_query("SELECT who FROM follows WHERE what = '2' && user = '{$currentuser['id']}'") or jerror(mysql_error());
		while($fe = mysql_fetch_row($fo)){
			$mf[] = $fe[0];
		}
	    
	    // BR FIX 2025: SI NO TIENE SEGUIDORES SE BUGEABA
	    if(count($mf) > 0) {
		    mysql_query("UPDATE users SET shouts = shouts + 1 WHERE id IN(".implode(',', $mf).")") or jerror(mysql_error());
	    }
		unset($mf, $fo, $fe);
		if($attachment_type == 3 && !mysql_num_rows(mysql_query("SELECT id FROM url WHERE url = '$attachment'"))){
			mysql_query("INSERT INTO `url` (`url`, `title`, `desc`, `who`, `time`) VALUES ('$attachment', '".mysql_clean($d['title'])."', '".mysql_clean($d['description'] ? $d['description'] : $d['title'])."', '$sid', '".time()."')") or jerror(mysql_error());
		}
		preg_match_all('/#([a-z0-9\_]+)/si', $_POST['body'], $matches);
		$nit = array(); /* no include tags */
		foreach($matches[1] as $index => $tag){
			if(in_array($tag, $nit)){ continue; }
			$nit[] = $tag;
			if(mysql_num_rows($t = mysql_query("SELECT id FROM hashtags WHERE tag = '".mysql_clean($tag)."'"))){
				$t = mysql_fetch_row($t);
				mysql_query("UPDATE hashtags SET num = num + 1, `time` = '".time()."' WHERE id = '{$t[0]}'") or jerror(mysql_error());
			}else{
				mysql_query("INSERT INTO hashtags (tag, `num`, `time`) VALUES ('".mysql_clean($tag)."', '1', '".time()."')") or jerror(mysql_error());
			}
		}
		$at = ($attachment_type == 0 ? 'shout' : ($attachment_type == 1 ? 'image' : ($attachment_type == 2 ? 'video' : 'link')));
		echo shout(array('attachment_type' => $attachment_type, 'attachment' => $_POST['attachment'], 'body' => $_POST['body'], 'id' => $sid, 'time' => time()), $currentuser, false);
		break;
	case 'fav':
	case 'like':
		$id = (int) $_POST['id'];
		if(!mysql_num_rows($q = mysql_query("SELECT author, deleted FROM mi WHERE id = '$id' && reshout = '0'"))){ jerror('El shout no existe'); }
		$q = mysql_fetch_row($q);
		$t = ($_GET['sa'] == 'fav' ? 'favs' : 'likes');
		if($q[0] == $currentuser['id']){ jerror(($t == 'favs' ? 'No puedes agregar tus shouts a favoritos' : 'No puedes dar like a tus shouts')); }
		if($q[1] == '1'){ jerror('El shout se encuentra borrado'); }
		if(mysql_num_rows(mysql_query("SELECT id FROM mi_".$t." WHERE shout = '$id' && user = '{$currentuser['id']}'"))){
			mysql_query("DELETE FROM mi_".$t." WHERE user = '{$currentuser['id']}' && shout = '$id'") or jerror(mysql_error());
			mysql_query("DELETE FROM notifications WHERE user = '{$q[0]}' && readed = '0' && `type` = '".($t == 'likes' ? '16' : '17')."' && what = '$id'") or jerror(mysql_error());
			mysql_query("DELETE FROM activity WHERE user = '{$currentuser['id']}' && type = '1".($t == 'likes' ? '4' : '5')."' && what = '$id'") or jerror(mysql_error());
		}else{
			mysql_query("INSERT INTO mi_".$t." (`user`, `shout`, `time`) VALUES ('{$currentuser['id']}', '$id', '".time()."')") or jerror(mysql_error());
			mysql_query("INSERT INTO activity (user, what, type, `time`) VALUES ('{$currentuser['id']}', '$id', '1".($t == 'likes' ? '4' : '5')."', '".time()."')") or jerror(mysql_error());
			list($n) = mysql_fetch_row(mysql_query("SELECT u.nick FROM users AS u LEFT JOIN mi AS m ON u.id = m.author WHERE m.id = '{$id}'"));
			if($t == 'likes'){
				if(!mysql_num_rows($f = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '16' && user = '".$q[0]."' && what = '$id'"))) {
					mysql_query("INSERT INTO `notifications` (user, time, who, what, link, title, type) VALUES ('".$q[0]."', '".time()."', '".$currentuser['id']."', '$id', '/{$n}/mi/{$id}', '$n', '16')") or jerror(mysql_error());
				} else {
					$f = mysql_fetch_assoc($f);
					mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
				}
			}else{
				mysql_query("INSERT INTO notifications (user, time, who, what, link, title, type) VALUES ('{$q[0]}', '".time()."', '{$currentuser['id']}', '{$id}', '/{$n}/mi/{$id}', '{$n}', '17')") or jerror(mysql_error());
			}
		}
		jerror('', 1);
		break;
	case 'respam':
		$id = (int) $_POST['id'];
		if(!mysql_num_rows($q = mysql_query("SELECT author, reshout, deleted FROM mi WHERE id = '$id' && reshout = '0'"))){ jerror('El shout no existe'); }
		$q = mysql_fetch_row($q);
		if($q[0] == $currentuser['id']){ jerror('No puedes reshoutear tus shouts'); }
		if($q[1] != '0'){ jerror('No puedes reshoutear un reshout'); }
		if($q[2] == '1'){ jerror('El shout se encuentra borrado'); }
		if(!mysql_num_rows(mysql_query("SELECT id FROM mi WHERE reshout = '$id' && author = '{$currentuser['id']}'"))){
			mysql_query("INSERT INTO mi (author, reshout, time) VALUES ('{$currentuser['id']}', '$id', '".time()."')") or jerror(mysql_error());
			list($nick) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '{$q[0]}'"));
			mysql_query("INSERT INTO activity (user, what, type, name, link, `time`) VALUES ('{$currentuser['id']}', '$id', '12', '', '".URL."/".$nick."/mi/$id', '".time()."')") or jerror(mysql_error());
		}else{
			mysql_query("DELETE FROM mi WHERE author = '{$currentuser['id']}' && reshout = '$id'") or jerror(mysql_error());
			mysql_query("DELETE FROM activity WHERE user = '{$currentuser['id']}' && what = '$id' && type = '12'") or jerror(mysql_error());
		}
		jerror('', 1);
		break;
	case 'comment':
		$id = (int) $_POST['id'];
		if(!$_POST['body']){ die('0El comentario no puede estar vac&iacute;o'); }
		if(!mysql_num_rows($q = mysql_query("SELECT id, author, privacy, deleted FROM mi WHERE id = '$id' && reshout = '0'"))){ die('0El shout no existe'); }
		$shout = mysql_fetch_assoc($q);
		if($shout['deleted'] == '1'){ die('0El shout se encuentra borrado'); }
		if(mysql_num_rows(mysql_query("SELECT id FROM mi_comments WHERE author = '{$currentuser['id']}' && time > '".(time() - 30)."'"))){ die('0ANTIFLOOD! Tienes que esperar al menos 30 segundos antes de publicar otro comentario!'); }
		if($shout['privacy'] == '2' || ($shout['privacy'] == '1' && $shout['author'] != $currentuser['id'] && !mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '2' && who = '{$currentuser['id']}' && user = '{$shout['author']}'")))){ die('0No puedes comentar porque las opciones de privacidad no lo permiten'); }
		if($currentuser['rank'] == 0){
			if(!$_POST['recaptcha_response_field']){
				die('3'.$config['recaptcha_publickey']);
			}
			include('../recaptcha.php');
			$resp = recaptcha_check_answer($config['recaptcha_privatekey'], $_SERVER['REMOTE_ADDR'], $_POST['recaptcha_challenge_field'], $_POST['recaptcha_response_field']);
			if(!$resp->is_valid){ die('El c&oacute;digo de la imagen no es correcto'); }
		}
		mysql_query("INSERT INTO mi_comments (`shout`, `message`, `author`, `time`) VALUES ('$id', '".mysql_clean($_POST['body'])."', '{$currentuser['id']}', '".time()."')") or die('0'.mysql_error());
		$sid = mysql_insert_id();
		$asd = mysql_query("SELECT user FROM `follows` WHERE what = '5' && who = '".$shout['id']."' && user != '".$currentuser['id']."'");
		/* nick del autor */
		list($n) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '{$shout['author']}'"));
		/* actividad */
		mysql_query("INSERT INTO activity (user, what, type, name, link, `time`) VALUES ('{$currentuser['id']}', '$id', '13', '', '".URL."/$n/mi/{$shout['id']}', '".time()."')") or jerror(mysql_error());
		if($currentuser['id'] != $shout['author']) {
			if(!mysql_num_rows($q = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '14' && user = '".$shout['author']."' && what = '".$shout['id']."'"))) {
				mysql_query("INSERT INTO `notifications` (user, time, who, what, link, title, type) VALUES ('".$shout['author']."', '".time()."', '".$currentuser['id']."', '".$shout['id']."', '/{$n}/mi/{$shout['id']}', '$n', '14')") or die('0'.mysql_error());
			} else {
				$f = mysql_fetch_assoc($q);
				mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
			}
		}
		while(list($id) = mysql_fetch_row($asd)) {
			if(!mysql_num_rows($q = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '15' && user = '".$id."' && what = '".$shout['id']."'"))) {
				mysql_query("INSERT INTO `notifications` (user, time, who, what, link, title, type) VALUES ('".$id."', '".time()."', '".$currentuser['id']."', '".$shout['id']."', '/{$n}/mi/{$shout['id']}', '{$n}', '15')") or die('0'.mysql_error());
			} else {
				$f = mysql_fetch_assoc($q);
				mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
			}
		}
		?>1
		<div data-cid="<?=$sid?>" id="div_shout_reply_<?=$sid?>" class="new-comment own">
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
						<div class="comm-body"><?=bbcode($_POST['body'], false, true, true, true, true)?></div>
					</div>
					<div class="comm-actions clearfix">
						<a data-action="quote" class="action floatL"><span class="aicon quote"></span> Citar</a>
						<?php if($currentuser['id'] == $shout['author'] || isAllowedTo('delete_shout_replies')){?>
						<a data-action="delete" class="action floatL"><span class="aicon delete"></span> Eliminar</a>
						<?}?>
					</div>
				</div>
			</div>
			<span style="display:none" class="quote-comment"><?=htmlspecialchars($_POST['body'])?></span>
		</div>
		<?
		break;
	case 'delete-reply': /* borrar comentarios de shouts */
		$id = (int) $_POST['id'];
		if(!isAllowedTo('delete_shout_replies')){ jerror('No tienes permisos para eliminar este comentario'); }
		if(!mysql_num_rows(mysql_query("SELECT id FROM mi_comments WHERE id = '$id'"))){ jerror('El comentario no existe'); }
		mysql_query("DELETE FROM mi_comments WHERE id = '$id'") or jerror(mysql_error());
		mysql_query("DELETE FROM mi_comment_votes WHERE reply = '$id'") or jerror(mysql_error());
		jerror('', 1);
		break;
	case 'mod': /* moderacion */
		$id = (int) $_POST['id'];
		if(!mysql_num_rows($a = mysql_query("SELECT author FROM mi WHERE id = '$id' && reshout = '0'"))){ jerror('El shout no existe'); }
		$a = mysql_fetch_row($a);
		switch($_POST['act']){
			case 'reactivate': /* reactivar */
			case 'delete': /* borrar */
				$perm = isAllowedTo('delete_shouts');
				if(($a[0] != $currentuser['id'] && !$perm) || ($_POST['act'] == 'reactivate' && !$perm)){ jerror('No tienes permisos para esta acci&oacute;n'); }
				mysql_query("UPDATE mi SET deleted = '".($_POST['act'] == 'delete' ? '1' : '0')."' WHERE id = '$id' || reshout = '$id'") or jerror(mysql_error());
				break;
			case 'delete-def': /* borrar definitivamente */
				if(!isAllowedTo('delete_shouts_def')){ jerror('No tienes permisos para esta acci&oacute;n'); }
				$q = mysql_query("SELECT id FROM mi_comments WHERE shout = '$id'") or jerror(mysql_error());
				$d = array('0');
				while($f = mysql_fetch_row($q)){
					$d[] = $f[0];
				}
				mysql_query("DELETE FROM mi_comment_votes WHERE reply IN (".implode(',', $d).")") or jerror(mysql_error());
				mysql_query("DELETE FROM mi_comments WHERE shout = '$id'") or jerror(mysql_error());
				mysql_query("DELETE FROM mi_likes WHERE shout = '$id'") or jerror(mysql_error());
				mysql_query("DELETE FROM mi_favs WHERE shout = '$id'") or jerror(mysql_error());
				mysql_query("DELETE FROM mi WHERE reshout = '$id' || id = '$id'") or jerror(mysql_error());
				break;
			case 'privacy':
				$p = (int) $_POST['privacy'];
				if($p != 0 && $p != 1 && $p != 2){ jerror('Opci&oacute;n incorrecta'); }
				mysql_query("UPDATE mi SET privacy = '$p' WHERE id = '$id'") or jerror(mysql_error());
				break;
			default:
				jerror('Acci&oacute;n incorrecta');
				break;
		}
		if($_POST['act'] == 'delete' || $_POST['act'] == 'delete-def' || $_POST['act'] == 'reactivate'){
			mysql_query("DELETE FROM activity WHERE user = '{$a[0]}' && what = '$id' && (type = '11' || type = '12')") or jerror(mysql_error());
			$f = mysql_query("SELECT user FROM follows WHERE what = '2' && who = '{$a[0]}'") or jerror(mysql_error());
			$arr = array('0');
			while(list($uid) = mysql_fetch_row($f)){
				$arr[] = $uid;
			}
			mysql_query("UPDATE users SET shouts = shouts ".($_POST['act'] == 'reactivate' ? '+' : '-')." 1 WHERE ".($_POST['act'] != 'reactivate' ? 'shouts > 0 && ' : '')."id IN(".implode(',', $arr).")") or jerror(mysql_error());
		}
		jerror('', 1);
		break;
	case 'hide':
		$id = (int) $_POST['id'];
		if(!mysql_num_rows($q = mysql_query("SELECT author FROM mi WHERE id = '{$id}'"))){ jerror('El shout no existe'); }
		$q = mysql_fetch_row($q);
		$ex = explode(',', $currentuser['hidden_shouts']);
		// si ya escondi¨® el shout, tiramos error
		if(in_array($id, $ex)){ jerror('Ya has ocultado este shout'); }
		$ex[] = $id;
		mysql_query("UPDATE users SET hidden_shouts = '".implode(',', $ex)."' WHERE id = '{$currentuser['id']}'") or jerror(mysql_error());
		// hay dejar de seguir al que reshoute¨®, no al autor del shout
		if($_POST['unfollow']){ mysql_query("DELETE FROM follows WHERE what = '2' && user = '{$currentuser['id']}' && who = '{$q[0]}'") or jerror(); }
		jerror('', 1);
		break;
	case 'activity':
		$id = (int) $_POST['id'];
		if(!mysql_num_rows(mysql_query("SELECT id FROM mi WHERE id = '{$id}' && reshout = '0'"))){ jerror('El shout no existe'); }
		$page = (ctype_digit($_POST['page']) && $_POST['page'] > 0 ? $_POST['page'] - 1 : 0) * 50;
		$q = mysql_query('SELECT u.nick, u.avatar, a.user, a.type, a.time FROM activity AS a LEFT JOIN users AS u ON u.id = a.user WHERE a.what = \''.$id.'\' && a.type > 11 && a.type < 16 ORDER BY a.id ASC LIMIT '.$page.', 50') or jerror(mysql_error());
		$data = array();
		$icon = array(
			12 => 'respam',
			13 => 's-comment',
			14 => 's-like',
			15 => 'favorite'
		);
		$text = array(
			12 => 'hizo reshout',
			13 => 'coment&oacute;',
			14 => 'le gust&oacute;',
			15 => 'lo agreg&oacute; a favoritos'
		);
		while($f = mysql_fetch_row($q)){
			$data[] = array(
				'avatar' => AVATAR.'/16/'.$f[1],
				'date' => timefrom($f[4]),
				'icon' => $icon[$f[3]],
				'text' => ($f[3] == '14' ? 'A ' : '').'@<a class="hovercard" data-uid="'.$f[2].'" href="'.URL.'/'.$f[0].'">'.$f[0].'</a> '.$text[$f[3]]
			);
		}
		jerror($data, 1);
		break;
	default:
		header('HTTP/1.1 404 Not found');
		break;
}
?>