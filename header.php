<?php
if($_GET['page'] == 'post' || ($_GET['page'] == 'search' && $_GET['si'] == 'posts') || $_GET['page'] == 'new-post' || $_GET['page'] == 'default' || $_GET['page'] == 'featured'){
	$tcat = 'posts';
} elseif($_GET['page'] == 'groups' || $_GET['page'] == 'new-group' || ($_GET['page'] == 'search' && $_GET['si'] == 'groups') || $_GET['page'] == 'group-tops' || $_GET['page'] == 'group' || $_GET['page'] == 'group-new-post' || $_GET['page'] == 'group-post' || $_GET['page'] == 'group-members' || $_GET['page'] == 'my-groups' || $_GET['page'] == 'dir' || $_GET['page'] == 'groups-history' || $_GET['page'] == 'group-history') {
	$tcat = 'groups';
} elseif($_GET['page'] == 'register') {
	$tcat = 'register';
} elseif($_GET['page'] == 'admin') {
	$tcat = 'admin';
} elseif($_GET['page'] == 'wideas') {
	$tcat = 'ideas';
} elseif($_GET['page'] == 'tops') {
	$tcat = 'tops';
}elseif($_GET['page'] == 'profile'){
	$tcat = 'profile';
}elseif($_GET['page'] == 'chat'){
	$tcat = 'chat';
}elseif($_GET['page'] == 'mi' || $_GET['page'] == 'shout'){
	$tcat = 'mi';
}elseif($_GET['page'] == 'favorites'){
	$tcat = 'favs';
}elseif($_GET['page'] == 'search'){
	$tcat = 'search';
}/* else{
	$tcat = 'posts';
} */
/* fix :E */
if($_GET['page'] == 'mi' && isLogged() && $currentuser['shouts'] != 0){
	$currentuser['shouts'] = 0;
	mysql_query("UPDATE users SET shouts = '0' WHERE id = '{$currentuser['id']}'") or die(mysql_error());
}
?>
<div id="header">
	<div class="wrapper">
		<a id="logo" href="<?=URL?>/index.php" title="<?=$config['script_name']?>"></a>
		<div id="search" class="floatR">
			<form method="GET" action="<?=URL?>/buscar/">
				<input type="text" placeholder="Buscar..." name="q" class="searchq fast-search ui-autocomplete-input" autocomplete="off"<?=($_GET['page'] == 'search' && !empty($_GET['q']) ? ' value="'.htmlspecialchars($_GET['q']).'"' : '')?> />
				<a class="btn_search" onclick="$(this).parent().submit()"></a>
			</form>
		</div>
		<?php if(isLogged()){ ?>
		<div class="navbar rounded real-shadow clearfix">
			<div id="notifications-navitem" class="navitem nohide" onclick="notis.show()">
				<i class="icon notifications" href="<?=URL?>/monitor"></i>
				<?php $news = mysql_num_rows(mysql_query("SELECT id FROM `notifications` WHERE user = '".$currentuser['id']."' && readed = '0'")); ?>
				<div class="bubble alerts" style="bottom:15px;display:<?=($news ? 'block' : 'none')?>">
					<a><span><?=($news > 99 ? '+99' : $news)?></span></a>
				</div>
				<? if($news || $currentuser['shouts']){ ?>
				<script type="text/javascript">
				document.title = '(<?=($news + ( (int) $currentuser['shouts'] ))?>) ' + document.title;
				</script>
				<? } ?>
				<div class="bubble alerts" style="bottom: 15px; display: none;">
					<a><span>0</span></a>
				</div>
			</div>
			<div id="notifications-box" class="nohide navpanel modal-dialog real-shadow rounded hide" style="display: none;">
				<div class="tail up"></div>
				<div class="modal-wrapper rounded">
					<h3>Notificaciones</h3>
					<div class="list" id="notifications-list"><div class="list"></div></div>
					<div class="view-more-list"><a style="margin-left:5px;padding:2px;" href="<?=URL?>/monitor">Ver más</a></div>
				</div>
			</div>
			<div id="mensajes-navitem" class="navitem nohide" onclick="pm.last()">
				<i class="icon messages"></i>
				<?php
				$rows = mysql_num_rows(mysql_query("SELECT * FROM `pms` WHERE user_to = '".$currentuser['id']."' && readed_to = '0' && deleted_to = '0'"));
				?>
				<div class="bubble" <?=($rows ? '' : ' style="display:none"')?>>
					<a><span><?=$rows?></span></a>
				</div>
			</div>
			<div id="mensajes-box" class="nohide navpanel modal-dialog real-shadow rounded hide" style="display: none; ">
				<div class="tail up"></div>
				<div class="modal-wrapper rounded">
					<div class="title clearfix" style="position:relative">
						<h3>Mensajes</h3>
						<a style="font-size: 11px;font-weight: normal; float: right; color: #999;position: absolute; top: 8px;right: 10px;" href="<?=URL?>/mensajes/redactar/">Escribir nuevo</a>
					</div>
					<div class="list" id="mensajes-list"></div>
					<div class="pointer view-more-list">
						<a style="margin-left:5px;padding:2px;" href="<?=URL?>/mensajes/">Ver m&aacute;s</a>
					</div>
				</div>
			</div>
			<div id="favorites-navitem" class="navitem nohide" onclick="favs.open()">
				<i class="icon favorites"></i>
			</div>
			<div id="favorites-box" class="nohide navpanel modal-dialog real-shadow rounded hide" style="display: none;">
				<div class="tail up"></div>
				<div class="modal-wrapper rounded">
					<h3>Favoritos</h3>
					<div class="list" id="favorites-list"><div class="list"></div></div>
					<div class="view-more-list"><a style="margin-left:5px;padding:2px;" href="<?=URL?>/favoritos/">Ver m&aacute;s</a></div>
				</div>
			</div>
			<div class="navitem useritem">
				<div class="clearfix">
					<a href="<?=URL?>/<?=$currentuser['nick']?>" style="margin:0">
						<img src="<?=AVATAR?>/22/<?=$currentuser['avatar']?>" class="avatar">
						<span class="nick floatL" style="margin-top:2px;display:block;"><?=$currentuser['nick']?></span>
						<img src="<?=URL?>/img/arrowd.png">
					</a>
				</div>
				<ul class="clearfix" style="position: relative; z-index: 1000; display: none; ">
					<li><a href="<?=URL?>/cuenta">Cuenta</a></li>
					<li><a href="<?=URL?>/mis-borradores">Borradores</a></li>
					<li><a href="<?=URL?>/logout.php">Salir</a></li>
				</ul>
			</div>
			<div id="compose-navitem" class="navitem nohide" onclick="shout.toggleCompose('<?=URL?>/js/mi.js')">
				<i class="icon compose hastipsy" title="Comparte un mensaje"></i>
			</div>
			<div id="compose-box" class="nohide navpanel modal-dialog real-shadow rounded hide" style="display: none; ">
				<div class="tail up"></div>
				<div class="modal-wrapper rounded">
					<div class="shout-box clearfix" data-in="menu">
						<!--<span id="uploadImagemenu9328" class="uploadfy"></span>-->
						<div class="my-shout-textarea-menu clearfix" style="position:relative;">
							<span class="dialog"></span>
							<span class="ui-mention-highlighter"></span>
							<textarea id="my-shout-body-menu" class="body ui-corner-all form-input-text box-shadow-soft sizeLimit" tabindex="600" placeholder="Comparte algo..." autocomplete="off"></textarea>
						</div>
						<div class="my-shout-content-menu">
							<span class="char-count" data-sizelimit="my-shout-body-menu"></span>
							<ul class="mentionsuggest" style="display: none;"></ul>
							<div class="my-shout-attach clearfix"></div>
							<div class="my-shout-footer clearfix">
							<button class="my-shout-add ui-btn ui-button-blue floatR ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" data-sizelimit="my-shout-body-menu" tabindex="603" role="button" aria-disabled="false"><span class="ui-button-text">Compartir</span></button>
							<div class="privacy-shout floatR hastipsy" title="Opciones de privacidad" data-privacy="0"><i class="icon privacy" title="Opciones de Privacidad"></i></div>
								<ul class="select-list">
									<li class="selected"><a data-value="0">Todos pueden comentar</a></li>
									<li><a data-value="1">Solo quien sigo puede comentar</a></li>
									<li><a data-value="2">Nadie puede comentar</a></li>
								</ul>
								<ul class="my-shout-attach-options">
									<li class="image">
										<a data-type="image" style="height:18px" class="ui-button ui-state-default hastipsy ui-widget ui-corner-all ui-button-text-only" title="Compartir una imagen" style="margin-right:10px;" role="button">
											<span class="ui-button-text"><i class="icon s-pic"></i></span>
										</a>
									</li>
									<li>
										<a data-type="video" style="height:18px" class="ui-button ui-state-default hastipsy ui-widget ui-corner-all ui-button-text-only" title="Compartir un video" style="margin-right:10px;" role="button">
											<span class="ui-button-text"><i class="icon s-vid"></i></span>
										</a>
									</li>
									<li>
										<a data-type="link" style="height:18px" class="ui-button ui-state-default hastipsy ui-widget ui-corner-all ui-button-text-only" title="Compartir un enlace" style="margin-right:10px;" role="button">
											<span class="ui-button-text"><i class="icon s-link"></i></span>
										</a>
									</li>
								</ul>
								<ul class="my-shout-attach-image select-list">
									<div class="tail up"></div>
									<!--<li><a data-method="upload">Subir desde mi computadora</a></li>-->
									<li><a data-method="url">Importar desde una URL</a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="shout-box-submit"><p><a href="<?=URL?>/mi">El shout fue enviado</a></p></div>
				</div>
			</div>
		</div>
	<?php }else{ ?>
		<div class="anon-box">
			<div class="register-now"><a style="color:#fff;" href="<?=URL?>/registro" title="Registrate!"><b>Registrate!</b></a></div>
			<div class="login-now"><a style="color:#fff;" href="<?=URL?>/login?redirect=<?=urlencode($_SERVER['REQUEST_URI'])?>" title="Identificarme">Identificarme</a></div>
			<div id="action-dialogs" style="display:none;">
				<div class="flagPost-dialog" title="Flag Post"></div>
				<div class="sharePost-dialog-error" title="Error">
				<p></p>
				</div>
			</div>
		</div>
	<?php } ?>
	</div>
</div>
<!-- fin header -->
<!-- NAV -->
<div id="nav">
	<div class="wrapper clearfix">
		<ul class="floatL">
			<li id="menu-section-mi"<?=($tcat == 'mi' ? ' class="active"' : '')?>>
				<a href="<?=URL?>/mi"><i class="icon home"></i></a>
				<span></span>
				<div class="bubble alerts"<?=($currentuser['shouts'] ? '' : ' style="display:none"')?>>
				<a href="<?=URL?>/mi"><span><?=($currentuser['shouts'] > 99 ? '+99' : $currentuser['shouts'])?></span></a>
				</div>
			</li>
			<li<? if($tcat == 'posts'){ echo ' class="active"'; } ?>><a href="<?=URL?>/index.php">Posts</a></li>
			<li<? if($tcat == 'groups'){ echo ' class="active"'; } ?>><a href="<?=URL?>/comunidades/">Comunidades</a></li>
			<li<? if($tcat == 'tops'){ echo ' class="active"'; } ?>><a href="<?=URL?>/top/">TOPs</a></li>
			<li<?=($tcat == 'chat' ? ' class="active"' : '')?>><a<?=($tcat != 'chat' ? '  style="background:#0098e8"' : '')?> href="<?=URL?>/chat/">Chat</a></li>
			<? if(isAllowedTo('showpanel')){ ?> <li<?php if($tcat == 'admin'){ echo ' class="active"'; } ?>><a href="<?=URL?>/admin/">ADM</a></li><? } ?>
			<?
			if(isLogged() && isAllowedTo('showpanel')){
				echo '<style type="text/css">.admNum{ font-size:11px;background:#C20000;border-radius:20px;padding:1px 7px;text-decoration:none;margin-left:7px;display:inline-block }</style>';
				$asdasd = mysql_query("SELECT DISTINCT post FROM `complaints` GROUP BY post ORDER BY COUNT(*) DESC") or die(mysql_error());
				$rows = mysql_num_rows($asdasd);
				$asdasd = mysql_query("SELECT id FROM `admin_notes` WHERE `read` REGEXP '(^|,)".$currentuser['id']."($|,)' || `edit` REGEXP '(^|,)".$currentuser['id']."($|,)'") or die(mysql_error());
				$rows2 = mysql_num_rows($asdasd);
				if($rows && isAllowedTo('complaints')){
					echo '<li id="menu-section-complaints"><a href="',URL,'/admin/denuncias/">Denuncias<span class="admNum">',$rows,'</span></a></li>';
				}
				if($rows2 && isAllowedTo('notes')){
					echo '<li id="menu-section-notes"><a href="',URL,'/admin/notas/">Notas<span class="admNum">',$rows2,'</span></a></li>';
				}
			}
			?>
		</ul>
		<ul class="floatR">
			<?php
			// $mc = strtolower(substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 3, 2));
			if(!isLogged()){
				//$_t = file_get_contents('http://api.hostip.info/get_json.php?ip='.$_SERVER['REMOTE_ADDR']);
			
				$mce = json_decode($_t, true);
				$mc = $mce['country_code'];
				/*$ex = explode('"country_code":"', $_t);
				$ex1 = explode('"', $ex[1]);
				$mc = strtolower($ex1[0]);*/
				$mce = !!mysql_num_rows(mysql_query("SELECT id FROM countries WHERE code = '".mysql_clean($mc)."'"));
			}else{
				$mc = strtolower(numtoabbr($currentuser['country']));
				$mce = !!$currentuser['country'];
			}
			$lcc = strtolower($_COOKIE['country']);
			if(isset($_COOKIE['country']) && mysql_num_rows($c = mysql_query('SELECT `id`, `name`, code FROM `countries` WHERE `code` = \''.mysql_clean($_COOKIE['country']).'\''))){
				$c = mysql_fetch_row($c);
			}else{
				unset($c);
			}
			$k = isset($c);
			$c[2] = strtolower($c[2]);
			$cm = (($k ? $c[2] : 'global') == $mc);
			?>
			<li<?=($mc != $lcc ? ' class="active"' : ''),(!$mce ? ' style="margin-right:7px"' : '')?>><a class="show-paises-lista" onclick="$('#paises-lista').toggle();return false;" href="#"><img src="<?=URL?>/img/flags/<?=($mc == $lcc ? 'global' : ($k ? $c[2] : 'global'))?>.png" /> <?=($mc == $lcc ? 'Global' : ($k ? $c[1] : 'Global'))?></a></li>
			<li style="<?=($mce ? '' : 'display:none;')?>margin-right:7px"<?=($cm ? ' class="active"' : '')?>><a onclick="createCookie('country', '<?=($mce ? $mc : 'cl')?>', 365);location.reload()" class="notext" data-country="<?=($mce ? $mc : 'cl')?>"><img src="<?=URL?>/img/flags/<?=($mce ? $mc : 'global')?>.png" width="16" height="11" /></a></li>
		</ul>
	</div>
</div>
<div class="country">
	<div class="wrapper">
		<ul id="paises-lista" class="real-shadow clearfix clearBeta clearboth" style="display:none">
			<li><a data-country="global"><img src="<?=URL?>/img/flags/global.png" /> Global</a></li>
			<li><a data-country="ar"><img src="<?=URL?>/img/flags/ar.png" /> Argentina</a></li>
			<li><a data-country="cl"><img src="<?=URL?>/img/flags/cl.png" /> Chile</a></li>
			<li><a data-country="co"><img src="<?=URL?>/img/flags/co.png" /> Colombia</a></li>
			<li><a data-country="es"><img src="<?=URL?>/img/flags/es.png" /> Espa&ntilde;a</a></li>
			<li><a data-country="us"><img src="<?=URL?>/img/flags/us.png" /> Estados Unidos</a></li>
			<li><a data-country="mx"><img src="<?=URL?>/img/flags/mx.png" /> M&eacute;xico</a></li>
			<li><a data-country="pe"><img src="<?=URL?>/img/flags/pe.png" /> Per&uacute;</a></li>
			<li><a data-country="uy"><img src="<?=URL?>/img/flags/uy.png" /> Uruguay</a></li>
			<li><a data-country="ve"><img src="<?=URL?>/img/flags/ve.png" /> Venezuela</a></li>
		</ul>
	</div>
</div>
<div id="main" class="clearfix <?=$txt['main_class']?>">
<?php
if($tcat == 'search'){
	if($_GET['sa'] != '' && $_GET['sa'] != 'posts' && $_GET['sa'] != 'comunidades' && $_GET['sa'] != 'temas' && $_GET['sa'] != 'temas' && $_GET['sa'] != 'mi' /*&& $_GET['sa'] != 'imagenes'*/){
		$_GET['sa'] = '';
	}
	$q = htmlspecialchars($_GET['q']);
	// #hashtag trick
	if($q{0} == '#'){
		$_GET['sa'] = 'mi';
		$q = substr($q, 1);
	}
?>
<div id="menu">
	<div class="clearfix">
		<ul class="tabs clearfix">
			<li<?=(!$_GET['sa'] ? ' class="active"' : '')?>><a href="<?=URL?>/buscar/?q=<?=$q?>">Todo</a></li>
			<li<?=($_GET['sa'] == 'posts' ? ' class="active"' : '')?>><a href="<?=URL?>/buscar/posts/?q=<?=$q?>">Posts</a></li>
			<li<?=($_GET['sa'] == 'comunidades' ? ' class="active"' : '')?>><a href="<?=URL?>/buscar/comunidades/?q=<?=$q?>">Comunidades</a></li>
			<li<?=($_GET['sa'] == 'temas' ? ' class="active"' : '')?>><a href="<?=URL?>/buscar/temas/?q=<?=$q?>">Temas</a></li>
			<li<?=($_GET['sa'] == 'mi' ? ' class="active"' : '')?>><a href="<?=URL?>/buscar/mi/?q=<?=$q?>">Shouts</a></li>
			<!--<li<?=($_GET['sa'] == 'imagenes' ? ' class="active"' : '')?>><a href="<?=URL?>/buscar/imagenes/?q=<?=$q?>">Imágenes</a></li>-->
		</ul>
	</div>
</div>
<?} elseif($tcat == 'profile'){ ?>
<div class="menu-tabs-perfil clearfix">
	<ul class="clearfix">
		<li id="tab_activity"<?=($tab == 'activity' ? ' class="selected"' : '')?>>
			<a href="<?=URL?>/<?=$user['nick']?>"><i class="icon actividad"></i> Actividad</a>
		</li>
		<li id="tab_info"<?=($tab == 'info' ? ' class="selected"' : '')?>>
			<a href="<?=URL?>/<?=$user['nick']?>/informacion"><i class="icon info-p"></i>Informaci&oacute;n</a>
		</li>
		<li id="tab_mi"<?=($tab == 'mi' ? ' class="selected"' : '');?>>
			<a href="<?=URL?>/<?=$user['nick']?>/mi"><i class="icon mi"></i>Mi</a>
		</li>
		<? if($s[0]){ ?>
		<li id="tab_posts"<?=($tab == 'posts' ? ' class="selected"' : '')?>>
			<a href="<?=URL?>/<?=$user['nick']?>/posts"><i class="icon sprite-document-text-image"></i>Posts</a>
		</li>
		<? } if($s[1]){ ?>
		<li id="tab_group_posts"<?=($tab == 'group_posts' ? ' class="selected"' : '')?>>
			<a href="<?=URL?>/<?=$user['nick']?>/temas"><i class="icon sprite-block"></i>Temas</a>
		</li>
		<? } if($s[3]){ ?>
		<li id="tab_followers"<?=($tab == 'followers' ? ' class="selected"' : '')?>>
			<a href="<?=URL?>/<?=$user['nick']?>/seguidores"><i class="icon sprite-follow"></i>Seguidores</a>
		</li>
		<? } if($s[4]){ ?>
		<li id="tab_following"<?=($tab == 'following' ? ' class="selected"' : '')?>>
			<a href="<?=URL?>/<?=$user['nick']?>/siguiendo"><i class="icon followers"></i>Siguiendo</a>
		</li>
		<? } if(isLogged() && $currentuser['id'] != $user['id']){ ?>
		<li class="bloquear" style="float:right">
			<? if(!in_array($user['id'], $currentuser['blocked_array'])){ ?>
			<a class="block-user-profile" onclick="buser(<?=$user['id']?>);$(this).slideUp()">
				<span class="ui-button-text default-button-text">Bloquear</span>
			</a>
			<? }else{ ?>
			<a class="block-user-profile" onclick="buser(<?=$user['id']?>, true);$(this).slideUp()">
				<span class="ui-button-text default-button-text">Desbloquear</span>
			</a>
			<? } ?>
		</li>
		<? } ?>
	</ul>
</div>
<?php }elseif($tcat == 'tops'){ ?>
<div id="menu">
	<div class="clearfix">
		<ul class="tabs clearfix">
			<li<?php if($_GET['sa'] == 'posts'){ echo ' class="active"'; } ?>><a href="<?=URL?>/top/posts/">Posts</a></li>
			<li<?php if($_GET['sa'] == 'comunidades'){ echo ' class="active"'; } ?>><a href="<?=URL?>/top/comunidades/">Comunidades</a></li>
			<li<?php if($_GET['sa'] == 'temas'){ echo ' class="active"'; } ?>><a href="<?=URL?>/top/temas/">Temas</a></li>
			<li<?php if($_GET['sa'] == 'usuarios'){ echo ' class="active"'; } ?>><a href="<?=URL?>/top/usuarios/">Usuarios</a></li>
		</ul>
	</div>
</div>
<? }elseif($tcat == 'groups'){ ?>
<div id="menu">
	<div class="clearfix">
		<ul class="tabs clearfix">
			<li<?=($_GET['page'] == 'groups' ? ' class="active"' : '')?>><a href="<?=URL?>/comunidades">Inicio</a></li>
			<? if(isLogged()){ ?><li<?=($_GET['page'] == 'my-groups' ? ' class="active"' : '')?>><a href="<?=URL?>/comunidades/mis-comunidades/">Mis Comunidades</a></li><? } ?>
			<li<?=($_GET['page'] == 'dir' ? ' class="active"' : '')?>><a href="<?=URL?>/comunidades/dir/">Directorio</a></li>
			<? if(isLogged()){ ?><li<?=($_GET['page'] == 'groups-history' ? ' class="active"' : '')?>><a href="<?=URL?>/comunidades/mod-history">Historial</a></li><? } ?>
		</ul>
		<div class="player-post clearfix" style="width:90px!important">
			<!--<g:plusone size="medium"></g:plusone><script type="text/javascript">window.___gcfg={lang:'es'};(function(){var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;po.src = 'https://apis.google.com/js/plusone.js';var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);})();</script>-->
		</div>
	</div>
</div>
<?
}elseif($tcat == 'mi'){
	if((!isLogged() && $_GET['sa'] == 'reciente') || (isLogged() && $_GET['sa'] != 'reciente' && $_GET['sa'] != 'destacados' && $_GET['sa'] != 'populares' && $_GET['sa'] != 'publico' && $_GET['sa'] != 'favoritos' && $_GET['sa'] != $currentuser['nick']) && $_GET['sa'] != 'pin'){
		$_GET['sa'] = (isLogged() ? 'reciente' : 'destacados');
	}
	/* if(!isLogged()){
		if($_GET['sa'] != 'destacados' && $_GET['sa'] != 'publico' && $_GET['sa'] != 'populares'){
		}
	}else{
		if($_GET['sa'] != 'reciente' && $_GET['sa'] != 'destacados' && $_GET['sa'] != 'populares' && $_GET['sa'] != 'publico' && $_GET['sa'] != 'favoritos' && strtolower($_GET['sa']) != strtolower($currentuser['nick'])){
			$_GET['sa'] = 'reciente';
		}
	} */
?>
<div id="menu">
	<div class="clearfix">
		<ul class="tabs clearfix">
			<? if(isLogged()){ ?><li<?=((!$_GET['sa'] || $_GET['sa'] == 'global' || $_GET['sa'] == 'reciente') && $_GET['sa'] != 'destacados' && $_GET['sa'] != 'populares' && $_GET['sa'] != 'publico' ? ' class="active"' : '')?>><a href="<?=URL?>/mi/reciente/">Mi <?=$config['script_name']?></a></li><? } ?>
			<li<?=((!isLogged() && $_GET['sa'] != 'destacados' && $_GET['sa'] != 'populares' && $_GET['sa'] != 'publico') || $_GET['sa'] == 'destacados' ? ' class="active"' : '')?>><a href="<?=URL?>/mi/destacados/">Destacados</a></li>
			<li<?=($_GET['sa'] == 'populares' ? ' class="active"' : '')?>><a href="<?=URL?>/mi/populares">Populares</a></li>
			<li<?=($_GET['sa'] == 'publico' ? ' class="active"' : '')?>><a href="<?=URL?>/mi/publico/">P&uacute;blico</a></li>
		</ul>
		<div class="player-post clearfix" style="width:90px!important">
			<!--<g:plusone size="medium"></g:plusone><script type="text/javascript">window.___gcfg={lang:'es'};(function(){var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;po.src = 'https://apis.google.com/js/plusone.js';var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);})();</script>-->
		</div>
	</div>
</div>
<? }elseif($tcat == 'favs'){ ?>
<div id="menu">
	<div class="clearfix">
		<ul class="tabs clearfix">
			<li<?=($type == 'posts' ? ' class="active"' : '')?>><a href="<?=URL?>/favoritos">Posts <span>(<span id="post-counter"><?=mysql_num_rows(mysql_query($fav['posts']))?></span>)</span></a></li>
			<li<?=($type == 'topics' ? ' class="active"' : '')?>><a href="<?=URL?>/favoritos/tema">Temas <span>(<span id="tema-counter"><?=mysql_num_rows(mysql_query($fav['topics']))?></span>)</span></a></li>
		</ul>
	</div>
</div>
<?
}elseif($tcat == 'admin'){
	$asa = array(
		'general' => array('notes', 'config', 'logs', 'login_attempts', 'words', 'comment-votes', 'group-post-votes'),
		'posts' => array('massive', 'complaints'),
		'users' => array('user-list', 'ban-list', 'ban', 'auser', 'banip', 'rank'),
		'ips' => array('pms', 'ipcontrol'),
		'ranks' => array('newrank', 'rank-list')
	);
	$acat = 'general';
	foreach($asa as $name => $arr){
		if(in_array($_GET['sa'], $arr)){
			$acat = $name;
			//break;
		}
	}
?>
<script type="text/javascript">
$(function(){
	admin.tab('<?=$acat?>');
});
</script>
<div id="menu">
	<div class="clearfix">
		<ul class="tabs clearfix">
			<div class="admin-menu-general<?=($acat != 'general' ? ' hide' : '')?>">
				<? if(isAllowedTo('notes')){ ?><li<?=($_GET['sa'] == 'notes' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/notas/">Notas</a></li><? } ?>
				<? if(isAllowedTo('editsettings')){ ?><li<?=($_GET['sa'] == 'config' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/configuracion/">Configuraci&oacute;n</a></li><? } ?>
				<? if(isAllowedTo('adminlogs')){ ?><li<?=($_GET['sa'] == 'logs' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/access-logs/">Logs de acceso</a></li><? } ?>
				<? if(isAllowedTo('words')){ ?><li<?=($_GET['sa'] == 'words' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/words/">Palabras censuradas</a></li><? } ?>
				<? if($currentuser['rank'] == 8){ ?><li<?=($_GET['sa'] == 'login_attempts' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/logins/">Logins fallados</a></li><? } ?>
				<? if(isAllowedTo('showcommvotes')){ ?>
					<li<?=($_GET['sa'] == 'coment-votes' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/votos-comentarios/">Votos de comentarios</a></li>
					<li<?=($_GET['sa'] == 'group-post-votes' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/votos-temas/">Votos de temas</a></li>
				<? } ?>
			</div>
			<div class="admin-menu-posts<?=($acat != 'posts' ? ' hide' : '')?>">
				<? if(isAllowedTo('complaints')){ ?><li<?=($_GET['sa'] == 'complaints' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/denuncias/">Denuncias<?=($rows ? '('.$rows.')' : '')?></a></li><? } ?>
				<? if(isAllowedTo('massive')){ ?><li<?=($_GET['sa'] == 'massive' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/borrador-masivo/">Borrador masivo</a></li><? } ?>
			</div>
			<div class="admin-menu-users<?=($acat != 'users' ? ' hide' : '')?>">
				<? if(isAllowedTo('userlist')){ ?><li<?=($_GET['sa'] == 'user-list' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/lista-usuarios/">Lista de usuarios</a></li><? }
				if(isAllowedTo('banlist')){ ?><li<?=($_GET['sa'] == 'ban-list' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/lista-bans/">Lista de baneados</a></li><? }
				if(isAllowedTo('ban')){ ?>
					<li<?=($_GET['sa'] == 'banip' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/ban-ip/">Banear IP</a></li>
					<li<?=($_GET['sa'] == 'ban' && $_GET['ac'] != '2' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/banear/">Banear usuario</a></li>
					<li<?=($_GET['sa'] == 'ban' && $_GET['ac'] == '2' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/desbanear/">Desbanear usuario</a></li>
				<? }
				if(isAllowedTo('changerank')){?><li<?=($_GET['sa'] == 'rank' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/dar-rango/">Dar rango</a></li><?}
				if(isAllowedTo('adminuser')){?><li<?=($_GET['sa'] == 'auser' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/auser/">Administrar usuario</a></li><?}?>
			</div>
			<div class="admin-menu-ips<?=($acat != 'ips' ? ' hide' : '')?>">
				<? if(isAllowedTo('controlips')){ ?><li<?=($_GET['sa'] == 'ipcontrol' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/controlips/">Control de IPs</a></li><? } ?>
				<? if(isAllowedTo('pmcontrol')){ ?><li<?=($_GET['sa'] == 'pms' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/mps">Control de MPs</a></li><? } ?>
			</div>
			<div class="admin-menu-ranks<?=($acat != 'ranks' ? ' hide' : '')?>">
				<? if(isAllowedTo('ranks')){ ?>
					<li<?=($_GET['sa'] == 'rank-list' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/lista-rangos/">Lista de rangos</a></li>
					<li<?=($_GET['sa'] == 'newrank' ? ' class="active"' : '')?>><a href="<?=URL?>/admin/crear-rango/">Crear rango</a></li>
				<? } ?>
			</div>
		</ul>
	</div>
</div>
<? }else{ ?>
<div id="menu">
	<div class="clearfix">
		<ul class="tabs clearfix">
			<li<?php if(($_GET['page'] == 'default' && $_GET['cat'] != 'novatos') || ($_GET['page'] == 'post' && $author['rank'] != '1')){ echo ' class="active"'; } ?>><a href="<?=URL?>/index.php">Inicio</a></li>
			<li<?php if($_GET['cat'] == 'novatos' || ($_GET['page'] == 'post' && $author['rank'] == '1')){ echo ' class="active"'; } ?>><a href="<?=URL?>/posts/novatos/">Novatos</a></li>
			<li<?php if($_GET['page'] == 'featured'){ echo ' class="active"'; } ?>><a href="<?=URL?>/destacados/">Destacados</a></li>
			<?php if(isLogged()){ ?>
				<li<?php if($_GET['page'] == 'new-post'){ echo ' class="active"'; } ?>><a href="<?=URL?>/agregar/"><img src="<?=URL?>/img/add.png"> Crear post</a></li>
				<li<?php if($_GET['page'] == 'mod-history'){ echo ' class="active"'; } ?>><a href="<?=URL?>/mod-history/">Historial</a></li>
			<?php } ?>
		</ul>
		<div class="player-post clearfix">
		<?php if($_GET['page'] == 'post'){ ?>
			<a href="<?=URL?>/anterior/<?=$post['id']?>" class="before hastipsy" title="Post anterior (m&aacute;s viejo)"></a>
			<a href="<?=URL?>/post-al-azar/" class="shuffle hastipsy" title="Post aleatorio"></a>
			<a href="<?=URL?>/siguiente/<?=$post['id']?>" class="next hastipsy" title="Post siguiente (m&aacute;s nuevo)"></a>
		<?php }else{ ?>
			<!--<g:plusone size="medium"></g:plusone><script type="text/javascript">window.___gcfg={lang:'es'};(function(){var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;po.src = 'https://apis.google.com/js/plusone.js';var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);})();</script>-->
		<? } ?>
		</div>
	</div>
</div>
<?php } ?>