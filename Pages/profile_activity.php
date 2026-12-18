<?php if(!defined('ok') && !$_GET['_']) { die; }
        if($_GET['_'] && $_GET['a']) {
          include('../config.php');
          include('../functions.php');
          if(!$_GET['user'] || !mysql_num_rows($uq = mysql_query("SELECT id, nick, avatar FROM `users` WHERE id = '".mysql_clean($_GET['user'])."'"))) { die('error'); }
          $user = mysql_fetch_assoc($uq);
          if($_GET['type'] && ctype_digit($_GET['type']) && $_GET['type'] < 11 && $_GET['type'] > 0) { $atq = "&& type = '".mysql_clean($_GET['type'])."' "; }
          if($_GET['id'] && is_numeric($_GET['id'])) { $atq2 = "&& id < '".mysql_clean($_GET['id'])."' "; }
        }
        $today = time()-date('G')*3600-date('i')*60-date('s');
        $yesterday = $today-64800;
        $week = $today-(date('j')-1)*64800;
        $times = array(time()+60, $today, $yesterday, $week, 0);
        // $tids = array(0, 'today', 'yesterday', 'week', 'month');
        // $tnames = array(0, 'Hoy', 'Ayer', 'D&iacute;as anteriores', 'Mes pasado');
        $currently = 0;
        //$querya = mysql_query("SELECT id, type, name, link, time, times FROM `activity` WHERE user = '".$user['id']."' ".$atq.$atq2."ORDER BY id DESC LIMIT 25");
        $display = '';
        $displayHead = (ctype_digit($_GET['head']) && $_GET['head'] > 0 && $_GET['head'] < 5 ? $_GET['head'] : 0);
        //$first = true;
        // hay un problema con los "times"... y si es de otro bloque?... omlol
        //if(mysql_num_rows($querya)) {
        $limit = 25;
        for($i=1;$i<5;$i++){
			$q = "SELECT id, type, name, link, time, COUNT(id), what FROM `activity` WHERE user = '".$user['id']."' ".$atq.$atq2."&& time < '".$times[($i-1)]."' && time >= '".$times[$i]."' && (type < 14 || type > 24) GROUP BY type, what ORDER BY id DESC LIMIT ".$limit;
			$querya = mysql_query($q) or die(mysql_error());
			if(mysql_num_rows($querya)){
				$limit = $limit - mysql_num_rows($querya);
				/* if($i > $displayHead){
					$display .= '<div id="last-activity-date-'.$tids[$i].'" class="date-sep">
					<h3>'.$tnames[$i].'</h3>';
				} */
				while($act = mysql_fetch_row($querya)){
					/* 14: like, 15: fav */
					// if((int) $act[1] > 13){ continue; }
					if($act[1] < 11 || $act[1] > 25 || $act[1] == 13) $display .= '<div class="activity-element activity-min clearfix">';
					$act[2] = htmlspecialchars($act[2]);
					$act[3] = URL.htmlspecialchars($act[3]);
					switch($act[1]) {
						case '1':
							$display .= '<i class="icon sprite-document-text-image"></i>
							Cre&oacute; un post: <a href="'.$act[3].'" title="'.$act[2].'">'.$act[2].'</a>';
							break;
						case '2':
							$display .= '<i class="icon recomendar-p"></i>
							Recomend&oacute; un post: <a href="'.$act[3].'" title="'.$act[2].'">'.$act[2].'</a>';
							break;
						case '3':
							$display .= '<i class="icon comentarios-n"></i>
							Coment&oacute; ';
							if($act[5] > 1) { $display .= $act[5].' veces '; }
							$display .= 'en un post: <a href="'.$act[3].'" title="'.$act[2].'">'.$act[2].'</a>';
							break;
						case '4':
							$display .= '<i class="icon comentarios-n-g"></i>
							Cre&oacute; un tema: <a href="'.$act[3].'" title="'.$act[2].'">'.$act[2].'</a>';
							break;
						case '5':
							$display .= '<i class="icon recomendar-p"></i>
							Recomend&oacute; un tema: <a href="'.$act[3].'" title="'.$act[2].'">'.$act[2].'</a>';
							break;
						case '6':
							$display .= '<i class="icon comentarios-n-g"></i>
							Respondi&oacute; ';
							if($act[5] > 1) { $display .= $act[5].' veces '; }
							$display .= 'en un tema: <a href="'.$act[3].'" title="'.$act[2].'">'.$act[2].'</a>';
							break;
						case '7':
							$display .= '<i class="icon comunidades-n"></i>
							Cre&oacute; una comunidad: <a href="'.$act[3].'" title="'.$act[2].'">'.$act[2].'</a>';
							break;
						case '8':
							$display .= '<i class="icon comunidades-n"></i>
							Se uni&oacute; a una comunidad: <a href="'.$act[3].'" title="'.$act[2].'">'.$act[2].'</a>';
							break;
						case '9':
							list($avatar) = mysql_fetch_row(mysql_query("SELECT avatar FROM users WHERE nick = '{$act[2]}'"));
							$display .= '<img src="'.AVATAR.'/16/'.$user['avatar'].'" width="16" height="16" alt="'.$user['nick'].'" title="'.$user['nick'].'" onerror="error_avatar(this);" /> est&aacute; siguiendo a <img src="'.AVATAR.'/16/'.$avatar.'" width="16" height="16" alt="'.$act[2].'" title="'.$act[2].'" onerror="error_avatar(this);" /> <a title="'.$act[2].'" href="'.URL.'/'.$act[2].'/">'.$act[2].'</a>';
							break;
						case '10':
							$display .= '<i class="icon recomendar-p"></i>
							Recomend&oacute; una comunidad: <a href="'.$act[3].'" title="'.$act[2].'">'.$act[2].'</a>';
							break;
						case '11': // shouteó
						case '12': // reshouteó
							$sid = $act[6];
							$shout = mysql_fetch_assoc(mysql_query("SELECT * FROM mi WHERE id = '{$act[6]}'"));
							if($act[1] == '12') $reshout = mysql_fetch_assoc(mysql_query("SELECT m.id AS sid, m.body, m.attachment, m.attachment_type, u.id, u.nick, u.avatar FROM mi AS m LEFT JOIN users AS u ON u.id = m.author WHERE m.id = '{$act[6]}'"));
							else $reshout = false;
							$display .= shout(
								$shout,
								array(
									'id' => $user['id'],
									'nick' => $user['nick'],
									'avatar' => $user['avatar']
								),
								$reshout
							);
							/*
							$url = $act[3];
							$display .= '<a href="'.URL.'/'.$user['nick'].'" class="avatar"><img src="'.URL.'/avatares/48/'.$user['avatar'].'" class="avatar-48" /></a>
							<div class="s-main">
								<div class="s-head">
								@<a href="'.URL.'/'.$user['nick'].'">'.$user['nick'].'</a> ';
								if($act[1] == '12'){
									$display .= 'comparti&oacute; v&iacute;a @<a href="'.URL.'/'.$reshout['nick'].'" class="hovercard" data-uid="'.$reshout['uid'].'">'.$reshout['nick'].'</a>
									<a href="'.$url.'" class="s-time">'.timefrom($shout['time']).'</a>';
								}else{
									$display .= 'dijo';
								}
								$display .= '
								</div>
								<div class="s-cont clearfix">
									<p>'.bbcode(($reshout ? $reshout['body'] : $shout['body']), false, true, true, true, true).'</p>
									'.shout_attachment(($reshout ? $reshout : $shout), array('nick' => ($reshout ? $reshout['nick'] : $user['nick']))).'
								</div>
								<div class="s-foot">
									<a href="'.$url.'"><i class="icon s-comment"></i>'.mysql_num_rows(mysql_query("SELECT id FROM mi_comments WHERE shout = '{$sid}'")).'</a>
									<a href="'.$url.'"><i class="icon favorite"></i>'.mysql_num_rows(mysql_query("SELECT id FROM mi_favs WHERE shout = '{$sid}'")).'</a>
									<a href="'.$url.'"><i class="icon s-like"></i>'.mysql_num_rows(mysql_query("SELECT id FROM mi_likes WHERE shout = '{$sid}'")).'</a>
									<a href="'.$url.'"><i class="icon respam"></i>'.mysql_num_rows(mysql_query("SELECT id FROM mi WHERE reshout = '{$shout['id']}'")).'</a>
								</div>
							</div>';
							*/
							break;
						case '13': // respondió un shout
							list($uid, $nick) = mysql_fetch_row(mysql_query("SELECT m.author, u.nick FROM mi AS m LEFT JOIN users AS u ON u.id = m.author WHERE m.id = '{$act[6]}' && m.reshout = '0'"));
							$display .= '<i class="icon s-comment"></i> Respondi&oacute; '.($user['id'] == $uid ? 'en su' : 'un').' <a href="'.$act[3].'">shout</a>'.($user['id'] != $uid ? ' de @<a href="'.URL.'/'.$nick.'" class="hovercard" data-uid="'.$uid.'">'.$nick.'</a>' : '');
							break;

						// mensajes perfil - hecho por @ouch01, basado en el coso del pana @Alan
						case '25': // mensaje
							$w = mysql_fetch_assoc(mysql_query("SELECT w.author, w.body, w.type, w.attachment, u.nick, u.avatar FROM wall_messages AS w LEFT JOIN users AS u ON w.author = u.id WHERE w.id = '{$act[6]}'"));
							$at = ($w['type'] == 0 ? 'shout' : ($w['type'] == 1 ? 'image' : ($w['type'] == 2 ? 'video' : 'link')));
							$w['liked'] = isLogged() && mysql_num_rows(mysql_query("SELECT id FROM wall_likes WHERE pub = '{$act[6]}' && user = '{$currentuser['id']}'"));
							ob_start();
							?>
							<div data-unfollow="user;<?=$w['author']?>" data-wall="<?=$user['id']?>" data-objid="<?=$act[6]?>" id="wPost<?=$act[6]?>" class="activity-element clearfix <?=$at?> wallpost">
						        <a class="avatar" href="<?=URL?>/<?=$w['nick']?>"><img src="<?=AVATAR?>/48/<?=$w['avatar']?>"></a>
						        <div class="activity-content">
						            <span class="dialog"></span>
						            <div class="activity-header clearfix">
						                @<a data-uid="<?=$w['author']?>" href="<?=URL?>/<?=$w['nick']?>" class="hovercard"><?=$w['nick']?></a> dijo
						            </div>
						            <p><?=bbcode($w['body'], false, true, true, true, true)?></p>
									<?=shout_attachment(array('attachment_type' => $w['type'], 'attachment' => $w['attachment'], 'id' => $act[6]), false)?>
						        </div>
						        <div class="clearfix shout-footer">
						            <div class="date-icon">
						                <i class="shout icon"></i> <a class="date" ts="<?=$act[4]?>" title="<?=timefrom($act[4])?>" href="<?=$act[3]?>"><?=timefrom($act[4])?></a>
						            </div>
						            <div data-wall="<?=$user['id']?>" data-id="<?=$act[6]?>" class="w-action-list">
						                <a class="button-action-s button-action-comentar button-action-s" href="<?=$act[3]?>">Comentar</a>
										<a href="<?=$act[3]?>" title="Comentarios" class="button-action-s pointer hastipsy">
											<i class="icon s-comment"></i>
							                <div class="action-number"><span><?=mysql_num_rows(mysql_query("SELECT id FROM wall_comments WHERE pub = '{$act[6]}'"))?></span></div>
										</a>
						                <div title="Me gusta" class="require-login button-action-s wall-action-vote hastipsy pointer<?=($w['liked'] ? ' done ui-state-disabled' : '')?>">
						                    <i class="icon s-like<?=($w['liked'] ? ' s-like-color' : '')?>"></i>
						                    <div class="action-number"><span><?=mysql_num_rows(mysql_query("SELECT id FROM wall_likes WHERE pub = '{$act[6]}'"))?></span></div>
						                </div>
						            </div>
						        </div>
						    </div>
							<?php
							$display .= ob_get_clean();
							break;
						case '26': // comentó un mensaje
							list($uid, $nick) = mysql_fetch_row(mysql_query("SELECT w.wall, u.nick FROM wall_messages AS w LEFT JOIN users AS u ON w.wall = u.id WHERE w.id = '{$act[6]}'"));
							$display .= '<i class="icon s-comment"></i> Coment&oacute; una <a href="'.$act[3].'">publicaci&oacute;n</a> en '.($user['id'] != $uid ? ' el perfil de @<a href="'.URL.'/'.$nick.'" class="hovercard" data-uid="'.$uid.'">'.$nick.'</a>' : 'su perfil');
							break;
						case '27': // dejó un mensaje
							$w = mysql_fetch_row(mysql_query("SELECT w.wall, w.type, u.nick FROM wall_messages AS w LEFT JOIN users AS u ON w.wall = u.id WHERE w.id = '{$act[6]}'"));
							$display .= '<i class="icon wallpost"></i> Comparti&oacute; <a href="'.$act[3].'">'.($w[1] == '1' ? 'una imagen' : ($w[1] == '2' ? 'un video' : ($w[1] == '3' ? 'un enlace' : 'un mensaje'))).'</a> en el perfil de @<a class="hovercard" data-uid="'.$w[0].'" href="'.URL.'/'.$w[2].'">'.$w[2].'</a>';
							break;
					}
					if($act[1] < 11 || $act[1] > 25 || $act[1] == 13){
						$display .= ' <span class="time">'.timeFrom($act[4]).'</span>';
					}
					if($currentuser['id'] == $user['id'] && ($act[1] < 11 || $act[1] > 25 || $act[1] == 13)){
						$display .= '<i class="icon remove"><a href="#" onclick="profile_delete_act('.$act[0].', this);return false;"></a></i>';
					}
					if($act[1] < 11 || $act[1] > 25 || $act[1] == 13) $display .= '</div>';
					//echo "->$lastact<->$act[0]<-";
					$lastact = $act[0];
				} //while
				// if($i > $displayHead) { $display .= '</div>'; }
				if($limit == 0) { break; }
            }
        }//for
            if(!$lastact) { $display .= '<div class="emptyData">No hay actividad...</div>'; }
            //$display .= '</div>'; //Compensation :P
            // rev de shit de abajo
            if(mysql_num_rows(mysql_query("SELECT id FROM `activity` WHERE user = '".$user['id']."' ".$atq."&& id < '".$lastact."'"))) {
                $display .= '<h3><a id="last-activity-view-more" href="" onclick="profile_filter(profile_act_sec, true);return false;" style="display:none">Ver m&aacute;s actividad</a></h3>';
            }
            $display .= '<script type="text/javascript">var profile_last_act = \''.$lastact.'\';var profile_act_sec = \''.($_GET['type'] ? htmlspecialchars($_GET['type']) : '0').'\';var profile_act_date = '.$i.';</script>';
        /*} else {
          $display .= '<div class="emptyData">No hay actividad...</div>';
        } */
        if($_GET['_'] && $_GET['a']) { exit($display); }
?>
<div class="box">
	<div class="title clearfix">
		<h2>&Uacute;ltima actividad de <?=$user['nick'];?></h2>
		<div class="action">
			<select id="last-activity-filter" onchange="profile_filter(this.value);">
				<option value="0">Todas</option>
				<option value="1">Post nuevo</option>
				<option value="2">Post recomendado</option>
				<option value="3">Comentario en un post</option>
				<option value="4">Tema nuevo</option>
				<option value="5">Tema recomendado</option>
				<option value="6">Respuesta en un tema</option>
				<option value="7">Cre&oacute; una comunidad</option>
				<option value="8">Se uni&oacute; a una comunidad</option>
				<option value="10">Recomend&oacute; una comunidad</option>
				<option value="9">Sigui&oacute; a un usuario</option>
			</select>
		</div>
	</div>
	<div id="last-activity-container" class="last-activity"><?=$display;?></div>
</div>
<script type="text/javascript">
var loadScrollTimes = 0;
$(function(){
	$('.activity-element, .shout-element').hover(function(){
		$(this).children('i.remove').show();
	}, function(){
		$(this).children('i.remove').hide();
	});
	$(window).scroll(function(){
		if($(window).scrollTop() + 100 >= $(document).height() - $(window).height() && loadScrollTimes < 4){
			$('#last-activity-view-more').click();
		}
	});
});
</script>