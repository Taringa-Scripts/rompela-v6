<?php
include '../config.php';
include '../functions.php';
if(!isLogged()) jerror('Ten&eacute;s que estar logueado para realizar esta operaci&oacute;n');
include '../class/curl.php';
switch($_GET['sa']){
	case 'add-post':
		$wall = (int) $_POST['wall'];
		if(!mysql_num_rows($u = mysql_query("SELECT nick FROM users WHERE id = '$wall'"))) jerror('El muro no existe.');
		list($nick) = mysql_fetch_row($u);
		if((!$_POST['body'] && $_POST['attachment_type'] == '0') || !isset($_POST['privacy'])){ jerror('Faltan datos'); }
		$body = mysql_clean($_POST['body']);
		$attachment = mysql_clean($_POST['attachment']);
		$attachment_type = (in_array($_POST['attachment_type'], array('0', '1', '2', '3')) ? $_POST['attachment_type'] : 0);
		if(mysql_num_rows(mysql_query("SELECT id FROM wall_messages WHERE author = '{$currentuser['id']}' && time > '".(time() - 15)."'"))){ jerror('ANTIFLOOD! Tienes que esperar al menos 15 segundos antes de publicar otro mensaje!'); }
		mysql_query("INSERT INTO wall_messages (wall, body, author, type, attachment, time) VALUES ('$wall', '$body', '{$currentuser['id']}', '$attachment_type', '$attachment', '".time()."')") or jerror(mysql_error());
		$sid = mysql_insert_id();
		/* actividad */
		mysql_query("INSERT INTO activity (user, what, type, name, link, `time`) VALUES ('$wall', '$sid', '25', '', '/$nick/$sid', '".time()."')") or jerror(mysql_error());
		mysql_query("INSERT INTO activity (user, what, type, name, link, `time`) VALUES ('{$currentuser['id']}', '$sid', '27', '', '/$nick/$sid', '".time()."')") or jerror(mysql_error());
		mysql_query("INSERT INTO `notifications` (user, time, who, what, link, type) VALUES ('$wall', '".time()."', '".$currentuser['id']."', '".$sid."', '/{$nick}/{$sid}', '19')") or jerror(mysql_error());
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
		$url = URL.'/'.$nick.'/'.$sid;
		//echo shout(array('attachment_type' => $attachment_type, 'attachment' => $_POST['attachment'], 'body' => $_POST['body'], 'id' => $sid, 'time' => time()), $currentuser, false);
		?>
	    <div data-unfollow="user;<?=$currentuser['id']?>" data-wall="<?=$id?>" data-objid="<?=$sid?>" id="wPost<?=$sid?>" class="activity-element clearfix <?=$at?> wallpost">
	        <a class="avatar" href="<?=URL?>/<?=$currentuser['nick']?>"><img src="<?=AVATAR?>/48/<?=$currentuser['avatar']?>"></a>
	        <div class="activity-content">
	            <span class="dialog"></span>
	            <div class="activity-header clearfix">
	                @<a data-uid="<?=$currentuser['id']?>" href="<?=URL?>/<?=$currentuser['nick']?>" class="hovercard"><?=$currentuser['nick']?></a> dijo
	            </div>
	            <p><?=bbcode($_POST['body'], false, true, true, true, true)?></p>
				<?=shout_attachment(array('attachment_type' => $attachment_type, 'attachment' => $_POST['attachment'], 'id' => $sid), $currentuser)?>
	        </div>
	        <div class="clearfix shout-footer">
	            <div class="date-icon">
	                <i class="shout icon"></i> <a class="date" ts="<?=time()?>" title="Hace menos de un minuto" href="<?=$url?>">Hace menos de un minuto</a>
	            </div>
	            <div data-wall="<?=$id?>" data-id="<?=$sid?>" class="w-action-list">
	                <a class="button-action-s button-action-comentar button-action-s" href="<?=$url?>">Comentar</a>
					<a href="<?=$url?>" title="Comentarios" class="button-action-s pointer hastipsy">
						<i class="icon s-comment"></i>
		                <div class="action-number">
		                    <span>0</span>
		                </div>
					</a>
	                <div title="Me gusta " class="require-login button-action-s wall-action-vote hastipsy pointer">
	                    <i class="icon s-like"></i>
	                    <div class="action-number"><span>0</span></div>
	                </div>
	            </div>
	        </div>
	    </div>
		<?php
		break;
	case 'vote-post':
		$id = (int) $_POST['id'];
		if(!mysql_num_rows($q = mysql_query("SELECT author FROM wall_messages WHERE id = '$id'"))){ jerror('El mensaje no existe'); }
		$q = mysql_fetch_row($q);
		if($q[0] == $currentuser['id']){ jerror('No puedes dar like a tus mensajes'); }
		/*if(mysql_num_rows(mysql_query("SELECT id FROM wall_likes WHERE pub = '$id' && user = '{$currentuser['id']}'"))){
			mysql_query("DELETE FROM wall_likes WHERE user = '{$currentuser['id']}' && pub = '$id'") or jerror(mysql_error());
			//mysql_query("DELETE FROM notifications WHERE user = '{$q[0]}' && readed = '0' && `type` = '".($t == 'likes' ? '16' : '17')."' && what = '$id'") or jerror(mysql_error());
			//mysql_query("DELETE FROM activity WHERE user = '{$currentuser['id']}' && type = '1".($t == 'likes' ? '4' : '5')."' && what = '$id'") or jerror(mysql_error());
		}else{*/
			mysql_query("INSERT INTO wall_likes (`user`, `pub`, `time`) VALUES ('{$currentuser['id']}', '$id', '".time()."')") or jerror(mysql_error());
			//mysql_query("INSERT INTO activity (user, what, type, `time`) VALUES ('{$currentuser['id']}', '$id', '1".($t == 'likes' ? '4' : '5')."', '".time()."')") or jerror(mysql_error());
			/*list($n) = mysql_fetch_row(mysql_query("SELECT u.nick FROM users AS u LEFT JOIN mi AS m ON u.id = m.author WHERE m.id = '{$id}'"));
			if(!mysql_num_rows($f = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '16' && user = '".$q[0]."' && what = '$id'"))) {
				mysql_query("INSERT INTO `notifications` (user, time, who, what, link, title, type) VALUES ('".$q[0]."', '".time()."', '".$currentuser['id']."', '$id', '/{$n}/mi/{$id}', '$n', '16')") or jerror(mysql_error());
			} else {
				$f = mysql_fetch_assoc($f);
				mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
			}*/
		//}
		jerror('', 1);
		break;
	case 'add-reply':
		$id = (int) $_POST['id'];
		if(!$_POST['body']){ die('El comentario no puede estar vac&iacute;o'); }
		if(!mysql_num_rows($q = mysql_query("SELECT id, author, wall FROM wall_messages WHERE id = '$id'"))){ die('El mensaje no existe'); }
		$w = mysql_fetch_assoc($q);
		if($w['deleted'] == '1'){ die('0El shout se encuentra borrado'); }
		if(mysql_num_rows(mysql_query("SELECT id FROM wall_comments WHERE user = '{$currentuser['id']}' && time > '".(time() - 30)."'"))){ die('0ANTIFLOOD! Tienes que esperar al menos 30 segundos antes de publicar otro comentario!'); }
		if($w['privacy'] == '2' || ($w['privacy'] == '1' && $w['author'] != $currentuser['id'] && !iFollow('2', $currentuser['id'], $w['author']))){ die('0No puedes comentar porque las opciones de privacidad no lo permiten'); }
		/*if($currentuser['rank'] == 0){
			if(!$_POST['recaptcha_response_field']){
				die('3'.$config['recaptcha_publickey']);
			}
			include('../recaptcha.php');
			$resp = recaptcha_check_answer($config['recaptcha_privatekey'], $_SERVER['REMOTE_ADDR'], $_POST['recaptcha_challenge_field'], $_POST['recaptcha_response_field']);
			if(!$resp->is_valid){ die('El c&oacute;digo de la imagen no es correcto'); }
		}*/
		mysql_query("INSERT INTO wall_comments (`pub`, `body`, `user`, `time`) VALUES ('$id', '".mysql_clean($_POST['body'])."', '{$currentuser['id']}', '".time()."')") or die('0'.mysql_error());
		$wid = mysql_insert_id();
		/* nick del autor */
		list($n) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '{$w['author']}'"));
		/* actividad */
		mysql_query("INSERT INTO activity (user, what, type, name, link, `time`) VALUES ('{$currentuser['id']}', '$id', '26', '', '/$n/{$w['id']}', '".time()."')") or jerror(mysql_error());
		if($currentuser['id'] != $w['author']) {
			if(!mysql_num_rows($q = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '20' && user = '".$w['author']."' && what = '".$w['id']."'"))) {
				mysql_query("INSERT INTO `notifications` (user, time, who, what, link, type) VALUES ('".$w['author']."', '".time()."', '".$currentuser['id']."', '".$w['id']."', '/{$n}/{$w['id']}', '20')") or die('0'.mysql_error());
			} else {
				$f = mysql_fetch_assoc($q);
				mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
			}
		}
		if($currentuser['id'] != $w['wall']){
			if(!mysql_num_rows($q = mysql_query("SELECT id, who, whot FROM `notifications` WHERE readed = '0' && type = '20' && user = '".$w['author']."' && what = '".$w['id']."'"))) {
				mysql_query("INSERT INTO `notifications` (user, time, who, what, link, type) VALUES ('".$w['wall']."', '".time()."', '".$currentuser['id']."', '".$w['id']."', '/{$n}/{$w['id']}', '20')") or die('0'.mysql_error());
			} else {
				$f = mysql_fetch_assoc($q);
				mysql_query("UPDATE `notifications` SET time = '".time()."', who = '".($f['whot'] == '0' ? 2 : ($f['who']+1))."', whot = '1' WHERE id = '".$f['id']."'");
			}
		}
		?>1<div class="comment-replies-container hide">
			<div id="div_cmnt_<?=$wid?>" class="comment clearfix div_cmnt_<?=$wid?>" data-owner="<?=$currentuser['id']?>" data-signature="<?=$wid?>">
				<span style="display: none;" class="quote-comment"><?=htmlspecialchars($f['body'])?></span>
				<div class="comment-data">
					<a href="<?=URL, '/', $currentuser['nick']?>" class="min-avatar">
						<img style="display: none;" src="<?=AVATAR, '/48/', $currentuser['avatar']?>" class="lazy avatar-48" orig="<?=AVATAR, '/48/', $currentuser['avatar']?>">
					</a>
				</div>
				<div class="comment-text">
					<div class="comment-author clearfix">
						<span style="display:block; float:left;">
							@<a href="<?=URL, '/', $currentuser['nick']?>" class="hovercard" data-uid="<?=$currentuser['id']?>"><?=$currentuser['nick']?></a>
							<span class="subtext"><span title="<?=date('d.m.Y H:i \h\s.')?>" ts="<?=time()?>">Hace menos de un minuto</span></span>
						</span>
					</div>
					<div class="comment-content"><?=bbcode($_POST['body'], false, true, true, true, true)?></div>
				</div>
				<div class="comment-actions rounded shadow">
					<ul>
						<li class="answerCitar">
							<a onclick="comment.quote(<?=$wid?>);" class="hastipsy" original-title="Citar"><i class="icon quote"></i></a>
						</li>
						<?if($currentuser['id'] == $w['author'] || isAllowedTo('delete_shout_replies')){?>
						<li class="iconDelete">
							<a title="Borrar comentario" class="hastipsy" onclick="wall.delReply(<?=$wid?>);"><i class="icon delete"></i></a>
						</li>
						<?}?>
					</ul>
				</div>
			</div>
			<div class="comment-replies"></div>
			<div class="replyBox"></div>
		</div>
		<?
		break;
	case 'delete-reply':
		$id = (int) $_POST['id'];
		if(!isAllowedTo('delete_shout_replies')){ jerror('No tienes permisos para eliminar este comentario'); }
		if(!mysql_num_rows(mysql_query("SELECT id FROM wall_comments WHERE id = '$id'"))){ jerror('El comentario no existe'); }
		mysql_query("DELETE FROM wall_comments WHERE id = '$id'") or jerror(mysql_error());
		//mysql_query("DELETE FROM wall_comment_votes WHERE reply = '$id'") or jerror(mysql_error());
		jerror('', 1);
		break;
	case 'post-delete': /* eliminar */
		$id = (int) $_POST['id'];
		if(!mysql_num_rows($w = mysql_query("SELECT author, wall FROM wall_messages WHERE id = '$id'"))){ jerror('El mensaje no existe'); }
		$w = mysql_fetch_row($w);
		$perm = isAllowedTo('delete_shouts');
		if(($w[0] != $currentuser['id'] || $w[1] != $currentuser['id']) && !$perm){ jerror('No tienes permisos para esta acci&oacute;n'); }
		mysql_query("DELETE FROM wall_messages WHERE id = '$id'") or jerror(mysql_error());
		mysql_query("DELETE FROM wall_comments WHERE pub = '$id'") or jerror(mysql_error());
		mysql_query("DELETE FROM wall_likes WHERE pub = '$id'") or jerror(mysql_error());
		mysql_query("DELETE FROM activity WHERE what = '$id' && type IN(25,26,27)") or jerror(mysql_error());
		jerror('', 1);
		break;
	case 'activity':
		jerror('no.');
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