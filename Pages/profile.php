<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
define('ok', true);
// $sl = (!isLogged() ? 3 : ($user['id'] == $currentuser['id'] ? 1 : 2));
// if($currentuser['id'] == $user['id']) { $sl = 0; }
// faltaria para los amigos...
// edit: ya no, funciona lo de los amigos :D
$sl = showLevel($user['id']);

// if(isLogged() && mysql_num_rows(mysql_query("SELECT id FROM `follows` WHERE what = '2' && user = '".$user['id']."' && who = '".$currentuser['id']."'"))) { $isFm = ' title="Est&aacute; siguiendote"'; }
$queryt = mysql_query("SELECT time FROM `connected` WHERE user = '".$user['id']."' && display = '1'");
if(mysql_num_rows($queryt)){
	$user['state'] = 'Online';
}else{
	$user['state'] = 'Offline';
}
$user['bgurl'] = file_exists('upload/backgrounds/bg_'.$user['id'].'.jpg') ? URL.'/upload/backgrounds/bg_'.$user['id'].'.jpg?'.filesize('upload/backgrounds/bg_'.$user['id'].'.jpg') : false;
$user['blocked_array'] = !$user['blocked'] ? array() : explode(',', $user['blocked']);
if(isAllowedTo('ban') && mysql_num_rows(mysql_query("SELECT id FROM bans WHERE user = '{$user['id']}' && active = '1'"))){ ?>
<div class="warningData">El usuario est&aacute; suspendido</div>
<? } ?>
<script type="text/javascript">
var profile_current_tab = <?=$currenttab;?>, profile_current_user = '<?=$user['id'];?>';
$(document).ready(function(){
	$('span.icon-medallas').tipsy({'gravity':'s'});
	$('ul.ultimos > li').hover(function(){
		if($(this).children('span').length > 1){
			$(this).children('span:eq(0)').hide();
			$(this).children('span:eq(1)').sho();
		}
	}, function(){
		if($(this).children('span').length > 1){
			$(this).children('span:eq(1)').hide();
			$(this).children('span:eq(0)').show();
		}
	});
	<? if($isFm){ ?>
	$('#follow_user, #unfollow_user').tipsy({ gravity: 's' });
	<?}?>
	// $('.ui-btn').button();
});
</script>
<style type="text/css">
body{ <?if($user['bgcolor']){?>background-color: #<?=$user['bgcolor']?>; <?}?>background-repeat: <?=($user['bgrepeat'] ? 'repeat' : 'no-repeat')?>;<?if($user['bgurl']){?> background-image: url('<?=$user['bgurl']?>');<?}?> }
</style>
<div class="<?=rankUrl(rankName($user['rank']))?>">
	<div id="main-col">
		<div class="vcard">
			<div class="perfil-user clearfix">
				<div class="perfil-box clearfix">
					<div class="perfil-data clearfix">
						<div class="perfil-avatar">
							<a href="<?=URL?>/<?=$user['nick']?>"><img class="photo" src="<?=AVATAR?>/120/<?=$user['avatar']?>" alt="Avatar de <?=$user['nick']?> en <?=$config['script_name']?>" onerror="error_avatar(this)"></a>
						</div>
						<!-- avatar -->
						<div class="perfil-info">
							<h1 class="nick">
								<span class="name">
									<span class="fn"><?=($user['name_show'] >= $sl && ($user['name'] || $user['surname']) ? htmlspecialchars($user['name'].' '.$user['surname']) : $user['nick'])?></span>
								</span>
							</h1>
							<span class="nickname">@<?=$user['nick']?></span> - <span class="adr"><span class="country-name"><?=numtocname($user['country'])?></span></span>
							<span class="bio clearfix">
								<div>
									<span class="bio"><i class="icon gender"></i>Es <?=($user['gender'] == '1' ? 'un <strong>hombre</strong>' : 'una <strong>mujer</strong>')?></span>
									<? if($user['birth_show'] >= $sl){ ?><span class="bio"><i class="icon age"></i>Tiene <strong><?=(date('Y') - $user['birth_year'])?></strong> a&ntilde;os</span><? } ?>
									<? if($user['live_show'] >= $sl){ ?><span class="bio"><i class="icon lives"></i>Vive en <strong><?=numtocname($user['country'])?></strong></span><? } ?>
									<? if($user['work'] && $user['work_show'] >= $sl){ ?><span class="bio"><i class="icon work"></i>Trabaja en <strong><?=htmlspecialchars($user['work'])?></strong></span><? } ?>
									<span class="bio"><i class="icon joined"></i>Se uni&oacute; a <strong><?=$config['script_name']?></strong> <?=timefrom($user['reg_time'])?></span>
								</div>
							</span>
							<? if($currentuser['id'] == $user['id']){ ?>
							<a class="btn g" href="<?=URL?>/cuenta">
								<div class="btn-text">Editar perfil</div>
							</a>
							<? }elseif(isLogged()){ ?>
							<a href="<?=URL?>/mensajes/a/<?=$user['nick']?>" class="btn g">
								<div class="btn-text"><i class="icon private-message"></i> Enviar mensaje</div>
							</a>
							<? $ifh = mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '2' && who = '{$user['id']}' && user = '{$currentuser['id']}'")); ?>
							<div class="follow-buttons">
								<a obj="user" objid="<?=$user['id']?>" class="btn g not-following "<?=($ifh ? ' style="display:none"' : '')?>>
									<div class="btn-text follow-text"><i class="follow"></i>Seguir</div>
								</a>
								<a class="btn v following" style="display:<?=($ifh ? 'inline-block' : 'none')?>;">
									<div class="btn-text following-text"><i class="follow"></i>Siguiendo</div>
								</a>
								<a obj="user" objid="<?=$user['id']?>" class="btn r unfollowing" style="display: none; ">
									<div class="btn-text unfollow-text">Dejar de seguir</div>
								</a>
							</div>
							<? if(iFollow('2', $currentuser['id'], $user['id'])){ ?>
							<div style="color:#999;font-size:14px;font-family:Georgia;position:absolute;font-style:italic;top:10px;right:60px">
								<span style="font-family:Georgia">Est&aacute; sigui&eacute;ndote</span>
							</div>
							<?}
							if(isAllowedTo('ban')) echo '<a class="btn g" href="',URL,'/admin/banear/?nick=',$user['nick'],'"><div class="btn-text">Banear</div></a>';
							}?>
						</div>
						<div class="clearfix floatR">
							<i class="icon hastipsy <?=($user['gender'] == '1' ? 'male' : 'femme')?>" title="<?=($user['gender'] == '1' ? 'Hombre' : 'Mujer')?>"></i>
							<? if($user['country']){ ?>
							<i class="icon flag" style="margin-top:-3px"><img hspace="3" height="11" align="absmiddle" width="16" alt="España" src="<?=URL?>/img/flags/<?=numtoabbr($user['country'])?>.png" class="hastipsy country-name" title="<?=numtocname($user['country'])?>" /></i>
							<? } ?>
						</div>
						<!-- fin header -->
					</div>
				</div>
				<div id="user-metadata-profile" class="user-level">
					<ul class="clearfix">
						<li style="position:relative; width:134px">
							<span class="role"><strong><?=rankName($user['rank'])?></strong></span>
							<span>Rango</span>
							<span style="position:absolute;top:11px;right:6px">
								<span class="dot-online-offline <?=$user['state']?>" title="<?=$user['state']?>"></span>
							</span>
						</li>
						<li>
							<strong><? list($tp) = mysql_fetch_row(mysql_query("SELECT SUM(pnum) FROM points WHERE user_to = '{$user['id']}'")); echo $tp ? $tp : 0; ?></strong>
							<span>Puntos</span>
						</li>
						<li>
							<strong>
								<a href="<?=URL?>/<?=$user['nick']?>/posts"><?=$s[0]?></a>
							</strong>
							<span>Posts</span>
						</li>
						<li>
							<strong><?=$s[2]?></strong>
							<span>Comentarios</span>
						</li>
						<li>
							<strong>
								<a href="<?=URL?>/<?=$user['nick']?>/temas"><?=$s[1]?></a>
							</strong>
							<span>Temas</span>
						</li>
						<li class="followers-count">
							<strong>
								<a data-val="<?=$s[3]?>" class="data-followers-count" href="<?=URL?>/<?=$user['nick']?>/seguidores"><?=$s[3]?></a>
							</strong>
							<span>Seguidores</span>
						</li>
						<li style="border-right:0 none;">
							<strong>
								<a href="<?=URL?>/<?=$user['nick']?>/siguiendo"><?=$s[4]?></a>
							</strong>
							<span>Siguiendo</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<?php
		if(isLogged() && $tab === 'activity' && !in_array($currentuser['id'], $user['blocked_array']) && ($user['id'] == $currentuser['id'] || ($user['wall_privacy'] == '1' && iFollow('2', $currentuser['id'], $user['id'])) || !$user['wall_privacy'])){
			if($user['id'] == $currentuser['id']){
				$wall = '';
				$w = array('nick' => $currentuser['nick'], 'avatar' => $currentuser['avatar']);
				$type = 'mi';
			}else{
				$wall = $user['id'];
				$w = array('nick' => $user['nick'], 'avatar' => $user['avatar']);
				$type = 'wall';
			}
		?>
		<script type="text/javascript" src="<?=URL?>/js/mi.js"></script>
	    <div data-wall="<?=$wall?>" data-in="<?=$type?>" class="shout-box clearfix">
	        <a style="z-index:100" class="avatar" href="<?=URL?>/<?=$w['nick']?>"><img src="<?=AVATAR, '/48/', $w['avatar']?>"></a>
	        <div style="position:relative" class="my-shout-textarea-wall clearfix">
	            <span class="dialog"></span>
				<span class="ui-mention-highlighter"></span>
	            <textarea style="background: none repeat scroll 0% 0% rgb(255, 255, 255); resize: none; overflow: hidden; height: 15px;" autocomplete="off" placeholder="Comparte algo..." tabindex="700" class="suggest suggest-mention suggest-hashtag body ui-corner-all form-input-text box-shadow-soft shoutbox-texarea ubertext" id="my-shout-body-<?=$type?>"></textarea>
	            <ul class="suggest-list" style="display:none"></ul>
	            <div style="bottom:-6px!important;right:-4px!important;display:none;color:rgb(153, 153, 153)" class="ubertext-counter-shout-footer" id="counter-my-shout-body-<?=$type?>">255</div>
	        </div>
	        <div class="my-shout-content-<?=$type?>">
	            <!-- Text -->
	            <span data-sizelimit="my-shout-body-<?=$type?>" class="char-count"></span>
	            <ul style="display: none;" class="mentionsuggest"></ul><!-- Attach input/preview -->
	            <div class="my-shout-attach <?=$type?> clearfix"></div><!-- Footer -->
	            <div class="my-shout-footer <?=$type?> clearfix">
	                <button tabindex="703" data-sizelimit="my-shout-body-<?=$type?>" class="my-shout-add btn a floatR <?=$type?>">Compartir</button>
					<?if($type === 'mi'){?>
	                <div data-privacy="0" title="Opciones de privacidad" class="privacy-shout floatR hastipsy">
	                    <i title="Opciones de Privacidad" class="icon privacy"></i>
	                </div>
	                <ul class="select-list" style="display: none;">
	                    <li class="selected"><a data-value="0">Todos pueden comentar</a></li>
	                    <li><a data-value="1">Solo quien sigo puede comentar</a></li>
	                    <li><a data-value="2">Nadie puede comentar</a></li>
	                </ul><!-- FIN - Privacy -->
					<?}?>
	                <ul class="my-shout-attach-options">
	                    <li class="image">
	                        <a title="Compartir una imagen" class="btn g hastipsy" data-type="image">
		                        <div class="btn-text">
		                            <i class="s-pic"></i>
		                        </div>
							</a>
	                    </li>
	                    <li>
	                        <a title="Compartir un video" class="btn g hastipsy" data-type="video">
		                        <div class="btn-text">
		                            <i class="s-vid"></i>
		                        </div>
							</a>
	                    </li>
	                    <li>
	                        <a title="Compartir un enlace" class="btn g hastipsy" data-type="link">
		                        <div class="btn-text">
		                            <i class="s-link"></i>
		                        </div>
							</a>
	                    </li>
	                </ul>
	                <ul class="dropdown-menu my-shout-attach-image select-list" style="display: none;">
	                    <li style="list-style: none; display: inline"><div class="tail up"></div></li>
	                    <!--<li><a data-method="upload">Subir desde mi computadora</a></li>-->
	                    <li><a data-method="url">Importar desde una URL</a></li>
	                </ul>
	            </div>
	        </div>
	    </div>
		<?php
		unset($w); // lol
		}?>
		<!--<div id="fb_comment">
			<div class="fb-comments" data-href="http://<?=URL?>/<?=$user['nick']?>" data-num-posts="2" data-width="730"></div>
		</div>-->
		<div id="full-col" class="perfil-content general">
			<? include('Pages/profile_'.$tab.'.php'); ?>
		</div>
	</div>
		<div id="sidebar">
		<?php
		if($tab === 'message' && isLogged() && ($wpub['wall'] == $currentuser['id'] || $wpub['author'] == $currentuser['id'] || isAllowedTo('delete_shouts'))){
		?>
		<div class="box clearfix">
			<div class="title clearfix">
				<h2>Opciones</h2>
			</div>
			<div style="padding:6px" class="floatL">
				<a onclick="wall.deleteObject('post', <?=$wpub['id']?>, <?=$wpub['wall']?>, <?=$wpub['author']?>, true)" title="Borrar" class="ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" role="button">
					<span class="ui-button-text"><img alt="Borrar" src="http://o1.t26.net/images/borrar.png"> Borrar</span>
				</a>
			</div>
		</div>
		<?}
		if($s[6]){?>
		<div class="box w-medallas">
			<div class="title clearfix">
				<h2>Medallas</h2>
				<span class="action value">
					<a href="<?=URL?>/<?=$user['nick']?>/medallas"><?=$s[6]?></a>
				</span>
			</div>
			<ul class="clearfix">
			<?php
			$medals = array(array(), array(), array(), array(), array(), array(), array());
			while(list($mid) = mysql_fetch_row($querym)){
				$medal = mysql_fetch_assoc(mysql_query("SELECT name, type FROM `medals_data` WHERE id = '".$mid."'"));
				switch(substr($medal['type'], 8)) {
					case 'bronce':
						$medals[0][] = $medal['name'];
					break;
					case 'plata':
						$medals[1][] = $medal['name'];
					break;
					case 'oro':
						$medals[2][] = $medal['name'];
					break;
					case 'platino':
						$medals[3][] = $medal['name'];
					break;
					case 'diamante':
						$medals[4][] = $medal['name'];
					break;
					case 'great-user':
						$medals[5][] = $medal['name'];
					break;
					case 'moderador':
						$medals[6][] = $medal['name'];
					break;
				}
			}
			krsort($medals);
			foreach($medals as $key => $mt) {
				$asd = explode(' ', $key);
				switch($asd[0]){
					case '0':
						$type = 'bronce';
					break;
					case '1':
						$type = 'plata';
					break;
					case '2':
						$type = 'oro';
					break;
					case '3':
						$type = 'platino';
					break;
					case '4':
						$type = 'diamante';
					break;
					case '5':
						$type = 'great-user';
					break;
					case '6':
						$type = 'moderador';
					break;
				}
				foreach($mt as $medal) {
					echo '<li><span title="'.$medal.'" class="icon-medallas medalla-'.$type.' '.$type.' '.strtolower(url($medal)).'"></span></li>';
				}
			}
				?>
			</ul>
			<? if($s[6]){ ?>
			<div class="read-more clearfix">
				<span class="show-more"><a href="<?=URL?>/<?=$user['nick']?>/medallas">Ver más »</a></span>
			</div>
			<? } ?>
		</div>
		<?}?>
		<div id="followers-profile-box" class="box w-seguidores">
			<div class="title clearfix followers-count">
				<h2>Seguidores</h2>
				<span class="action value">
					<a data-val="<?=$s[3]?>" class="data-followers-count" href="<?=URL?>/<?=$user['nick']?>/seguidores"><?=$s[3]?></a>
				</span>
			</div>
			<?php
			if(!$s[3]){
				echo '<div class="emptyData">No sigue'.($user['id'] == $currentuser['id'] ? 's' : '').' usuarios</div>';
			}else{
				echo '<ul class="clearfix avatar-list">';
				$queryf = mysql_query("SELECT user FROM `follows` WHERE what = '2' && who = '".$user['id']."' ORDER BY time DESC LIMIT 21");
				while($f = mysql_fetch_row($queryf)){
					list($id, $nick, $avatar) = mysql_fetch_row(mysql_query("SELECT id, nick, avatar FROM users WHERE id = '{$f[0]}'"));
					echo '<li class="hovercard" data-uid="',$id,'"><a href="',URL,'/',$nick,'"><img src="',AVATAR,'/32/',$avatar,'" width="32" height="32" alt="',$nick,'" title="',$nick,'" /></a></li>';
				}
				echo '</ul>';
				if($s[3] > 21){
					echo '<div class="read-more clearfix"><span class="show-more"><a href="',URL,'/',$user['nick'],'/seguidores">Ver m&aacute;s &raquo;</a></span></div>';
				}
			}
			?>
		</div>
		<div id="following-profile-box" class="box w-siguiendo">
			<div class="title clearfix following-count">
				<h2>Siguiendo</h2>
				<span class="action value">
					<a data-val="<?=$s[4]?>" class="data-following-count" href="<?=URL?>/<?=$user['nick']?>/siguiendo"><?=$s[4]?></a>
				</span>
			</div>
			<? if(!$s[4]){ echo '<div class="emptyData">No sigue',($currentuser['id'] == $user['id'] ? 's' : ''),' usuarios</div>'; }else{ ?>
			<ul class="clearfix avatar-list">
				<?
				$queryf = mysql_query("SELECT who FROM `follows` WHERE what = '2' && user = '".$user['id']."' ORDER BY time DESC LIMIT 21");
				while($f = mysql_fetch_row($queryf)){
					list($id, $nick, $avatar) = mysql_fetch_row(mysql_query("SELECT id, nick, avatar FROM users WHERE id = '{$f[0]}'"));
					echo '<li class="hovercard" data-uid="',$id,'"><a href="',URL,'/',$nick,'"><img src="',AVATAR,'/32/',$avatar,'" width="32" height="32" alt="',$nick,'" title="',$nick,'" /></a></li>';
				}
				?>
			</ul>
			<? if($s[4] > 21){ ?><div class="read-more clearfix"><span class="show-more"><a href="<?=URL?>/<?=$user['nick']?>/siguiendo">Ver m&aacute;s &raquo;</a></span></div><? } ?>
			<? } ?>
		</div>
		<div class="box w-comunidades">
			<div class="title clearfix">
				<h2>Comunidades</h2>
				<span class="action value">
					<a href="<?=URL?>/<?=$user['nick']?>/comunidades"><?=$s[5]?></a>
				</span>
			</div>
			<div class="comunidades-list">
			<?php
			if($s[5]){
				// no quiero complicarme la vida, así que lo hago a las malas
				$queryg = mysql_query("SELECT g.id, g.name, g.urlname, g.avatar FROM groups AS g LEFT JOIN group_members AS m ON g.id = m.group WHERE m.user = '{$currentuser['id']}'") or die(mysql_error());
				while($f = mysql_fetch_row($queryg)){
					list($members) = mysql_fetch_row(mysql_query("SELECT COUNT(id) FROM group_members WHERE `group` = '{$f[0]}'"));
					echo '<div class="list-single clearfix"><img width="32" height="32" onerror="error_avatar(this)" src="',htmlspecialchars($f[3]),'" /><div class="list-data"><a href="',URL,'/comunidades/',$f[2],'/">',htmlspecialchars($f[1]),'</a><span>',$members,' miembros</span></div></div>';
				}
			}else echo '<div class="emptyData">No participa',($currentuser['id'] == $user['id'] ? 's' : ''),' en ninguna comunidad</div>';
			?>
			</div>
			<? if($s[5] > 5){ ?><div class="read-more clearfix"><span class="show-more"><a href="<?=URL?>/<?=$user['nick']?>/comunidades">Ver m&aacute;s &raquo;</a></span></div><? } ?>
		</div>
		<?php if($s[7]){?>
		<div class="widget box clearfix">
		  <div class="title clearfix">
			  <h2>Mis im&aacute;genes</h2>
			  <span class="action value"><a id="phn" href="<?=URL?>/<?=$user['nick']?>/fotos"><?=$s[7]?></a></span>
			</div>
			<div class="clearfix">
			<?php
			$qphotos = mysql_query("SELECT id, url, `desc` FROM `photos` WHERE user = '{$user['id']}' ORDER BY id DESC LIMIT 6") or die(mysql_error());
			while($f = mysql_fetch_assoc($qphotos)){?>
				<div class="photo_small" id="user_photo_<?=$f['id']?>">
					<a href="<?=htmlspecialchars($f['url'])?>" title="<?=htmlspecialchars($f['desc'])?>" target="_blank">
						<img border="0" onerror="$(this).remove();$('#phn').html(parseInt($('#phn').html())-1);" title="<?=htmlspecialchars($f['desc'])?>" class="lazy" src="<?=htmlspecialchars($f['url'])?>" style="display: block;">
					</a>
				</div>
			<?}?>
			</div>
		</div>
		<?}?>
	</div>
</div>