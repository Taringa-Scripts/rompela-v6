<?php
$def = defined(@$config['define']);
#print_r($_GET);
$isLive = false;
if(!$def){
	include('../config.php');
	include('../functions.php');
	if(isset($_POST['from_id']) && ctype_digit($_POST['from_id'])){
		$qfi = " && m.id > '".(int) $_POST['from_id']."' && m.author != '{$currentuser['id']}'";
		$isLive = true;
	}else{
		$lastId = (int) $_POST['lastId'];
		$qfi = " && m.id < '$lastId'";
	}
}else{
	$qfi = '';
}
$dsq = (isAllowedTo('delete_shouts') ? '' : " && m.deleted = '0'");
$ob = ''; /* order by */
/* if(!isLogged() && $_GET['sa'] != 'destacados' && $_GET['sa'] != 'populares' && $_GET['sa'] != 'publico'){
	$_GET['sa'] = 'destacados';
} */
if(substr($_GET['sa'], 0, 10) == 'destacados'){
	$mcat = 'destacados';
	switch($_GET['t']){
		default:
		case '15m':
			$time = (time() - (60 * 15));
			$subcat = '15m';
			$_GET['t'] = '15m';
			break;
		case '1h':
			$time = (time() - 3600);
			$subcat = '1h';
			break;
		case '3h':
			$time = (time() - (3600 * 3));
			$subcat = '3h';
			break;
		case '6h':
			$time = (time() - (3600 * 6));
			$subcat = '6h';
			break;
	}
	// tuve que rehacer esta query ._. shout tenía el cerebelo remojado en vinagre cuando la hizo -yao gr33tz al pana -2rober (?
	$q = "SELECT m.* FROM mi AS m LEFT JOIN mi_comments AS c ON m.id = c.shout && c.time > '$time' LEFT JOIN mi_likes AS l ON m.id = l.shout && l.time > '$time' LEFT JOIN mi_favs AS f ON m.id = f.shout && f.time > '$time' WHERE ((c.time > '$time' && f.time > '$time' && l.time > '$time') || m.time > '$time')".$dsq.$qfi;
	//die($q);
}elseif($_GET['sa'] == 'populares'){
	$mcat = 'populares';
	$time = time() - (86400 * 7);
	$q = "SELECT m.* FROM mi AS m LEFT OUTER JOIN mi_comments AS c ON m.id = c.shout LEFT OUTER JOIN mi_likes AS l ON m.id = l.shout LEFT OUTER JOIN mi_favs AS f ON f.shout = m.id RIGHT JOIN mi AS m2 ON m.id = m2.reshout WHERE (c.time > '$time' || f.time > '$time' || l.time > '$time' || m.time > '$time') $dsq $qfi GROUP BY m.id";
	// reshouts, likes, comments
	$ob = 'COUNT(DISTINCT m2.id) DESC, COUNT(DISTINCT l.id) DESC, COUNT(DISTINCT c.id) DESC, COUNT(DISTINCT f.id) DESC, ';
}elseif($_GET['sa'] == 'publico'){
	$mcat = 'publico';
	$q = "SELECT m.* FROM mi AS m WHERE 1 = 1 ".$dsq.$qfi;
}elseif($_GET['sa'] == 'pin' && !empty($_GET['pin'])){
	$mcat = 'pin';
	$q = "SELECT m.* FROM mi AS m WHERE m.reshout = '0' && m.body LIKE '%".mysql_clean($_GET['pin'])."%'".$dsq.$qfi;
}else{ // mi CP! global
	$mcat = 'reciente';
	switch($_GET['sa']){
		default:
		case 'reciente':
			/*if(!isLogged()){
				if($def) die(error('Error', 'No puedes ver el Mi '.$config['script_name'].' si no est&aacute;s logueado'));
				else jerror('No puedes ver el Mi '.$config['script_name'].' si no est&aacute;s logueado');
			}*/
			if($_GET['sa'] != 'reciente'){
				$q = "SELECT m.* FROM mi AS m WHERE m.author = '{$currentuser['id']}'";
				$subcat = 'me';
			}else{
				$q = "SELECT DISTINCT m.* FROM mi AS m LEFT JOIN follows AS f ON f.what = '2' WHERE f.user = '{$currentuser['id']}' && (m.author = f.who || m.author = '{$currentuser['id']}')";
				$subcat = 'reciente';
			}
			$q .= $dsq.$qfi;
			break;
		case 'favoritos':
			if(!isLogged()){
				if($def) die(error('Error', 'No puedes ver tus favoritos si no est&aacute;s logueado'));
				else jerror('No puedes ver tus favoritos si no est&aacute;s logueado');
			}
			$subcat = 'favoritos';
			$q = "SELECT m.* FROM mi AS m LEFT JOIN mi_favs AS f ON m.id = f.shout WHERE f.user = '{$currentuser['id']}'".$dsq.$qfi;
			break;
	}
}
$q .= " ORDER BY $ob m.time DESC LIMIT 25";
$query = mysql_query($q) or die('<b>'.$q.'</b> ---> '.mysql_error());
if(isLogged()){
	$currentuser['hidden_shouts_array'] = explode(',', $currentuser['hidden_shouts']);
	$currentuser['bgurl'] = file_exists('upload/backgrounds/bg_'.$currentuser['id'].'.jpg') ? URL.'/upload/backgrounds/bg_'.$currentuser['id'].'.jpg?'.filesize('upload/backgrounds/bg_'.$currentuser['id'].'.jpg') : false;
}
$last = 0;
if($def){
//////
if(isLogged()){?>
<style type="text/css">
body{ <?if($currentuser['bgcolor']){?>background-color: #<?=$currentuser['bgcolor']?>; <?}?>background-repeat: <?=($currentuser['bgrepeat'] ? 'repeat' : 'no-repeat')?>;<?if($currentuser['bgurl']){?> background-image: url('<?=$currentuser['bgurl']?>');<?}?> }
</style>
<?}?>
<script type="text/javascript" src="<?=URL?>/js/mi.js"></script>
<script type="text/javascript">
$(function(){
	setInterval(function(){ liveWeb.mi.getUpdated(); }, liveWeb.interval);
})
</script>
<div id="main-col">
	<? if(isLogged()){ ?>
	<div class="shout-box clearfix" data-in="mi">
		<a href="<?=URL?>/<?=$currentuser['nick']?>" class="avatar" style="z-index:100"><img src="<?=AVATAR?>/48/<?=$currentuser['avatar']?>" /></a>
		<div class="my-shout-textarea-mi clearfix" style="position:relative;">
			<span class="dialog"></span>
			<span class="ui-mention-highlighter"></span>
			<textarea id="my-shout-body-mi" class="body ui-corner-all form-input-text box-shadow-soft sizeLimit autogrow" tabindex="700" placeholder="Comparte algo..." autocomplete="off"><?
			if($_GET['welcome'] && mysql_num_rows($u = mysql_query("SELECT nick FROM users WHERE nick = '".mysql_clean($_GET['welcome'])."'"))){
				$u = mysql_fetch_row($u);
				echo 'Bienvenido @'.$u[0].' a '.$config['script_sl'];
			}
			?></textarea>
		</div>
		<div class="my-shout-content-mi">
			<span class="char-count" data-sizelimit="my-shout-body-mi"></span>
			<ul class="mentionsuggest" style="display: none;"></ul>
			<div class="my-shout-attach clearfix"></div>
			<div class="my-shout-footer clearfix">
				<button class="my-shout-add btn a floatR" data-sizelimit="my-shout-body-mi" tabindex="703">Compartir</button>
				<div class="privacy-shout floatR hastipsy" title="Opciones de privacidad" data-privacy="0"><i class="icon privacy" title="Opciones de Privacidad"></i></div>
				<ul class="select-list" style="display: none;">
					<li class="selected"><a data-value="0">Todos pueden comentar</a></li>
					<li><a data-value="1">Solo quien sigo puede comentar</a></li>
					<li><a data-value="2">Nadie puede comentar</a></li>
				</ul>
				<ul class="my-shout-attach-options">
					<li class="image"><a data-type="image" class="btn g hastipsy" title="Compartir una imagen"><div class="btn-text"><i class="s-pic"></i></div></a></li>
					<li><a data-type="video" class="btn g hastipsy" title="Compartir un video"><div class="btn-text"><i class="s-vid"></i></div></a></li>
					<li><a data-type="link" class="btn g hastipsy" title="Compartir un enlace"><div class="btn-text"><i class="s-link"></i></div></a></li>
				</ul>
				<ul class="dropdown-menu my-shout-attach-image select-list" style="display: none; ">
					<div class="tail up"></div>
					<li><a data-method="upload">Subir desde mi computadora</a></li>
					<li><a data-method="url">Importar desde una URL</a></li>
				</ul>
			</div>
		</div>
	</div>
	<? }else{ ?>
	<div class="b-reg-an clearfix">
		<div class="main clearfix">
			<div class="clearfix floatL">
				<h2>Compart&iacute; lo que m&aacute;s te gusta</h2>
				<p style="width:495px">
					La nueva versi&oacute;n de <?=$config['script_name']?> te ofrece un mundo de posibilidades.
					<br />
					Reg&iacute;strate ahora para descubrir y compartir el mejor contenido con tus amigos y seguidores.
				</p>
				<a class="ui-btn ui-button-blue floatL ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" href="<?=URL?>/registro" role="button"><span class="ui-button-text">Registrate ahora!</span></a>
				<p class="bt"><a href="<?=URL?>/login?redirect=<?=urlencode($_SERVER['REQUEST_URI'])?>">...o ingresa con tu cuenta!</a></p>
			</div>
			<img class="floatL thumb" src="<?=URL?>/img/pangea.png">
		</div>
	</div>
	<? } ?>
	<div id="full-col" class="activity">
		<? if(!isset($_COOKIE['iB-friendfind'])){ ?>
		<div class="tip-box clearfix pointer">
			<a class="tip-box-button" href="<?=URL?>/buscar/amigos/"></a>
			<img class="floatL" src="<?=URL?>/img/pangea.png">
			<div class="floatL">
				<h3>Encuentra a tus amigos en <?=$config['script_name']?></h3>
				<p>Con esta nueva opci&oacute;n ahora podr&aacute;s seguir a tus amigos en <?=$config['script_name']?></p>
					<a href="<?=URL?>/buscar/amigos/">Encuentra a tus amigos ahora!</a>
			</div>
			<a class="close" onclick="createCookie('iB-friendfind', 1, 60);$(this).closest('.tip-box').slideUp()"></a>
		</div>
		<? } if($mcat == 'reciente'){ ?>
		<div class="cont-filterH recent">
			<ul>
				<li><a href="<?=URL?>/mi/reciente/"<?=($subcat == 'reciente' ? ' class="active"' : '')?> id="muchomu">Shouts</a></li>
				<? if(isLogged()){ ?>
				<li><a href="<?=URL?>/mi/favoritos/"<?=($subcat == 'favoritos' ? ' class="active"' : '')?>>Favoritos</a></li>
				<li><a href="<?=URL?>/mi/<?=$currentuser['nick']?>"<?=($subcat == 'me' ? ' class="active"' : '')?>>@<?=$currentuser['nick']?></a></li>
				<? } ?>
			</ul>
		</div>
		<? } ?>
		<!-- filtro tiempo destacados -->
		<div class="cont-filterH trend"<?=($_GET['sa'] != 'destacados' ? ' style="display:none"' : '')?>>
			<ul>
				<li><a href="<?=URL?>/mi/destacados-15m/"<?=($_GET['t'] == '15m' ? ' class="active"' : '')?>>15 minutos</a></li>
				<li><a href="<?=URL?>/mi/destacados-1h/"<?=($_GET['t'] == '1h' ? ' class="active"' : '')?>>1 hora</a></li>
				<li><a href="<?=URL?>/mi/destacados-3h/"<?=($_GET['t'] == '3h' ? ' class="active"' : '')?>>3 horas</a></li>
				<li><a href="<?=URL?>/mi/destacados-6h/"<?=($_GET['t'] == '6h' ? ' class="active"' : '')?>>6 horas</a></li>
			</ul>
		</div>
		<!--<div class="cont-filterH popular<?=($_GET['sa'] != 'populares' ? ' style="display:none"' : '')?>">
			<ul>
				<li><a href="<?=URL?>/mi/populares/todo/comentarios/hoy" class="">Comentarios</a></li>
				<li><a href="<?=URL?>/mi/populares/todo/megusta/hoy" class="active">Me gusta</a></li>
				<li><a href="<?=URL?>/mi/populares/todo/compartido/hoy" class="">Compartido</a></li>
				<li><a href="<?=URL?>/mi/populares/todo/favoritos/hoy" class="">Favoritos</a></li>
			</ul>
			<div class="floatR clearfix">
				<ul>
					<li class="floatL">
						<a class="select-toggle tiempo" id="tops-content-type">	<strong style="font-weight:normal" class="label">Todo</strong><i class="caret"></i>
						</a>
						<ul data-for="tops-content-type" class="dropdown-menu select-list" style="display: none;">
							<div class="tail up"></div>
							<li><a href="<?=URL?>/mi/populares/todo/megusta/hoy" data-popular-set="attachment:-1" class="active">Todo</a></li>
							<li><a href="<?=URL?>/mi/populares/texto/megusta/hoy" data-popular-set="attachment:0" class="">Texto</a></li>
							<li><a href="<?=URL?>/mi/populares/imagen/megusta/hoy" data-popular-set="attachment:1" class="">Imagen</a></li>
							<li><a href="<?=URL?>/mi/populares/video/megusta/hoy" data-popular-set="attachment:2" class="">Video</a></li>
							<li><a href="<?=URL?>/mi/populares/link/megusta/hoy" data-popular-set="attachment:3" class="">Link</a></li>
						</ul>
					</li>
					<li class="floatL">
						<a class="select-toggle tiempo" id="tops-date-interval">	<strong style="font-weight:normal" class="label">Hoy</strong><i class="caret"></i>
						</a>
						<ul data-for="tops-date-interval" class="dropdown-menu select-list" style="display: none;">
							<div class="tail up"></div>
							<li><a href="<?=URL?>/mi/populares/todo/megusta/historico" data-popular-set="interval:all" class="">Histórico</a></li>
							<li><a href="<?=URL?>/mi/populares/todo/megusta/hoy" data-popular-set="interval:today" class="active">Hoy</a></li>
							<li><a href="<?=URL?>/mi/populares/todo/megusta/ayer" data-popular-set="interval:yesterday" class="">Ayer</a></li>
							<li><a href="<?=URL?>/mi/populares/todo/megusta/semana" data-popular-set="interval:last-7days" class="">Últimos 7 días</a></li>
							<li><a href="<?=URL?>/mi/populares/todo/megusta/ultimo-mes" data-popular-set="interval:last-30days" class="">Del mes</a></li>
							<li><a href="<?=URL?>/mi/populares/todo/megusta/mes-anterior" data-popular-set="interval:last-month" class="">Mes anterior</a></li>
							<li><a href="<?=URL?>/mi/populares/todo/megusta/anual" data-popular-set="interval:year" class="">Del año</a></li>
						</ul>
					</li>
				</ul>
			</div>
		</div>-->
		<div class="alert info" id="Feed-reload" style="margin: 10px 10px 10px 85px;text-align:center;display:none" onclick="liveWeb.mi.showLast(true)">¡Hay nueva actividad!</div>
		<div id="newsfeed">
			<?php
} // if def para ajax
			$at = array('shout', 'image', 'video', 'link');
			$rows = mysql_num_rows($query);
			$p = array(isAllowedTo('delete_shout'), isAllowedTo('delete_shout_def'));
			$first = false;
			while($f = mysql_fetch_assoc($query)){
				if(isLogged() && in_array($f['id'], $currentuser['hidden_shouts_array'])){ continue; }
				if(!$first) $first = (int) $f['id'];
				$user = mysql_fetch_assoc(mysql_query("SELECT id, nick, avatar FROM users WHERE id = '{$f['author']}'"));
				if($f['reshout'] != '0'){
					$reshout = mysql_fetch_assoc(mysql_query("SELECT u.id, u.nick, u.avatar, m.id AS sid, m.body, m.attachment, m.attachment_type FROM users AS u LEFT JOIN mi AS m ON u.id = m.author WHERE m.id = '{$f['reshout']}'"));
				}else{
					$reshout = false;
				}
				echo shout($f, $user, $reshout, false, $isLive);
				$last = $f['id'];
			}
			if($def && !$rows){ echo '<div class="emptyData" style="margin-top:10px">Nada por aqu&iacute;</div>'; }
			elseif($isLive && $rows) echo '<script type="text/javascript">liveWeb.mi.last_id = '.$first.';</script>'; // fk this
			if($rows && !$isLive) echo '<script type="text/javascript">shout.lastId = ',$last,';',(!$rows ? 'shout.last = true;' : ''),'</script>';
			if(!$def){ die; }
			?>
			<script type="text/javascript">
			shout.current = '<?=$mcat?>';
			shout.subcat = '<?=$subcat?>';
			liveWeb.mi.last_id = <?=(int) $first?>;
			$(document).ready(function(){
				$(window).scroll(function(){
					if ($(window).scrollTop() + shout.fetchOffset >= $(document).height() - $(window).height()){
						shout.fetchMore();
					}
				});
			});
			</script>
		</div>
		<div class="box">
			<div id="loading-feed" class="hide"><span></span></div>
		</div>
	</div>
</div>
<div id="sidebar">
	<?
	if(isLogged() && mysql_num_rows($q = mysql_query("SELECT u.id, u.nick, u.avatar, u.birth_day, u.birth_month, u.birth_year FROM users AS u LEFT JOIN follows AS f ON u.id = f.who WHERE f.user = '{$currentuser['id']}' && u.birth_day = '".date('d')."' && u.birth_month = '".date('n')."' ORDER BY RAND() DESC LIMIT 10"))){
	?>
	<div class="box">
		<div class="title clearfix">
			<h2>Cumplea&ntilde;os</h2>
			<div class="action text"><i class="icon party"></i></div>
		</div>
		<div class="list recomendados"><?
		while($f = mysql_fetch_assoc($q)){
		?><div class="list-element user-highlight">
				<a class="avatar" href="<?=URL?>/<?=$f['nick']?>">
					<img src="<?=AVATAR?>/32/<?=$f['avatar']?>" />
				</a>
				<div class="highlight-data">
					<a data-uid="<?=$f['id']?>" class="hovercard" href="<?=URL?>/<?=$f['nick']?>"><?=$f['nick']?></a>
					<span style="bottom:5px;color:#666;font-size:11px;left:38px;position:absolute" class="floatL"><?
					/* snippet by ouch01 */
					$years = date('Y') - $f['birth_year'] - 1;
					if((date('n') == $f['birth_month'] && date('j') >= $f['birth_day']) || date('n') > $f['birth_month']){ $years++; }
					echo $years;
					?> a&ntilde;os</span>
					<span class="value"></span>
					<a style="position:absolute;right:0;bottom:5px;font-size:10px;text-decoration:none" href="<?=URL?>/mensajes/a/<?=$f['nick']?>">Enviar un mensaje</a>
				</div>
			</div>
		<? } ?>
		</div><!-- /div -->
	</div>
	<? } ?>
	<div id="tags-trendsBox" class="box">
		<div class="title clearfix">
			<h2>#Hashtags del momento</h2>
		</div>
		<div id="tagcloud" class="textrank-tags hashlist clearfix">
			<ul><?
			$q = mysql_query("SELECT * FROM hashtags ORDER BY num DESC, `time` DESC, RAND() DESC LIMIT 6") or die(mysql_error());
			while($f = mysql_fetch_assoc($q)){ ?>
				<li class="clearfix">
					<a class="first" href="<?=URL?>/mi/pin/<?=$f['tag']?>">#<?=$f['tag']?></a>
					<? if(isLogged()){ ?>
					<a class="hidden-action shout-write floatR" onclick="$('#my-shout-body-mi').val('#<?=$f['tag']?> ').focus()"><img src="<?=URL?>/img/add.png" /></a>
					<a class="floatR hidden-action" style="margin:2px 5px 0 0;width:16px" onclick="Pin.add(this, 2, '#<?=$f['tag']?>')"><i class="icon pins"></i></a>
					<? } ?>
				</li>
			<? } ?></ul>
		</div>
	</div>
	<div class="box">
		<div class="title clearfix">
			<h2>Buscar en Shouts</h2>
		</div>
		<form name="search-mi" type="get" action="<?=URL?>/buscar/mi/">
			<input type="text" name="q" style="width:165px;display:block;margin:4px 0px" class="ui-corner-all form-input-text box-shadow-soft floatL" />
			<a onclick="return $('form[name=search-mi]').submit()" class="btn v floatR"><div class="btn-text">Buscar</div></a>
		</form>
	</div>
	<? if(isLogged()){ ?>
	<!-- usuarios recomendados -->
	<div class="box">
		<div class="title clearfix">
			<h2>Usuarios recomendados</h2>
		</div>
		<div class="list recomendados">
			<?
			$q = mysql_query("SELECT id, nick, avatar, name, name_show FROM users ORDER BY RAND() DESC LIMIT 4") or die(mysql_error());
			while($f = mysql_fetch_row($q)){ ?>
			<div class="list-element user-highlight">
				<a class="avatar" href="<?=URL?>/<?=$f[1]?>">
					<img src="<?=AVATAR?>/32/<?=$f[2]?>" alt="">
				</a>
				<div class="highlight-data">
					<div class="follow-buttons suggested floatR"><? $ifh = iFollow('2', $f[0]); ?>
						<a obj="user" objid="<?=$f[0]?>" class="btn g<?=($ifh ? '' : ' not-following')?>"<?=($ifh ? ' style="display:none"' : '')?>>
							<div class="btn-text follow-text"><i class="follow"></i>Seguir</div>
						</a>
						<a class="btn v<?=($ifh ? ' following' : '')?>"<?=(!$ifh ? ' style="display:none"' : '')?>>
							<div class="btn-text following-text"><i class="follow"></i>Siguiendo</div>
						</a>
						<a obj="user" objid="<?=$f[0]?>" class="btn r unfollowing" style="display:none">
							<div class="btn-text unfollow-text">Dejar de seguir</div>
						</a>
					</div>
					<a data-uid="<?=$f[0]?>" class="hovercard floatL" href="<?=URL?>/<?=$f[1]?>"><?=$f[1]?></a>
					<span style="bottom:5px;color:#666;font-size:11px;left:8px;position absolute" class="floatL"><?=(showLevel($f[0]) >= $f[4] ? htmlspecialchars($f[3]) : $f[1])?></span>
					<span class="value"></span>
				</div>
			</div>
			<? } ?>
		</div>
	</div>
	<? } ?>
</div>