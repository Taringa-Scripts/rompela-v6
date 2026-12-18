<?php
if($_GET['_']) {
	include('../config.php');
	include('../functions.php');
}
if(!$group && !$_GET['group']) { die; }
if(!$_GET['s']) { $_GET['s'] = '1'; }
if(!$group) {
	if(!mysql_num_rows(mysql_query("SELECT id FROM `groups` WHERE id = '".mysql_clean($_GET['group'])."'"))) {
		die(error('OOPS!', 'La comunidad no existe', 'Ir a la p&aacute;gina principal', '/'));
	}
	$group['id'] = mysql_clean($_GET['group']);
}
if(!isLogged() && mysql_num_rows(mysql_query("SELECT id FROM `groups` WHERE id = '".mysql_clean($_GET['group'])."' && private = '1'"))) { die('Debes logearte para ver esta comunidad'); }
if(groupBan($group['id'])) { die('Has sido baneado de esta comunidad'); }
$q = mysql_query("SELECT rank FROM `group_members` WHERE `group` = '".$group['id']."' && user = '".$currentuser['id']."'");
$myrank = mysql_fetch_array($q);
if($_GET['s'] != '1' && !groupAllowedTo('memberlist', $group['id']) && !isAllowedTo('groups_memberlist')) {
		$_GET['s'] = '1';
}
if($_GET['s'] == '1' || $_GET['s'] == '2') {
	$q = "SELECT u.id AS id, u.nick AS nick, u.avatar AS avatar, u.gender AS gen, g.rank AS rank FROM group_members AS g, users AS u WHERE g.group = '".$group['id']."' && u.id = g.user && g.ban ".($_GET['s'] == '1' ? '=' : '!=')." '0' ORDER BY u.nick ASC";
} elseif($_GET['s'] == '3') {
	$q = "SELECT * FROM `groups_history` WHERE `group` = '".$group['id']."' && type < 4 ORDER BY time DESC";
} else {
	$q = "SELECT u.id AS id, u.nick AS nick, u.avatar AS avatar, u.gender AS gen, g.rank AS rank FROM group_members AS g, users AS u WHERE g.group = '".$group['id']."' && u.id = g.user && u.nick = '".mysql_clean($_GET['s'])."' ORDER BY u.nick ASC";
}
$canAdmin = groupAllowedTo('edit_members', $group['id']) || isAllowedTo('edit_members');
$pp = ($_GET['s'] == '3' ? 50 : 10);
$totalPages = ceil(mysql_num_rows(mysql_query($q))/$pp);
$pag = (!$_GET['p'] || $_GET['p'] < 1 || $_GET['p'] > $totalPages || !ctype_digit($_GET['p']) ? 1 : mysql_clean($_GET['p']));
$qMin = (($pag-1)*$pp);
$qMax = $qMin+$pp;
$query = mysql_query($q." LIMIT ".$qMin.",".$pp) or die(mysql_error());
if(!mysql_num_rows($query)) {
	//echo '<br />';
	if($_GET['s'] == '2') {
		echo '<div class="emptyData">No hay usuarios suspendidos</div>';
	} elseif($_GET['s'] == '3') {
		echo '<div class="emptyData">No hay acciones</div>';
	} else {
		echo '<div class="emptyData">El usuario no pertenece a la comunidad</div>';
	}
} else {
	if($_GET['s'] != '3') {
		while($fetch = mysql_fetch_assoc($query)) {?>
		<div id="userid_<?=$fetch['id']?>">
			<div class="resultBox clearfix">
				<div class="floatL avatarBox">
					<a title="Perfil de <?=$fetch['nick']?>" href="<?=URL?>/<?=$fetch['nick']?>/">
						<img width="75px" height="75px" onerror="error_avatar(this)" src="<?=AVATAR?>/75/<?=$fetch['avatar']?>">
					</a>
				</div>
				<div class="floatL infoBox">
					<h4><a title="Perfil de <?=$fetch['nick']?>" href="<?=URL?>/<?=$fetch['nick']?>"><?=$fetch['nick']?></a></h4>
					<ul>
						<li>Rango: <strong><?=groupRankName($fetch['rank'])?></strong></li>
						<li><a title="Enviar mensaje" href="<?=URL?>/mensajes/para/<?=$fetch['nick']?>">Enviar mensaje</a></li>
						<?if($canAdmin && $fetch['id'] != $currentuser['id']){?>
						<li><a title="Administrar al usuario" href="javascript:groups.members.admin_open(<?=$fetch['id']?>, <?=$group['id']?>)">Administrar</a></li>
						<?}?>
					</ul>
				</div>
			</div>
		</div>
		<?}
	} else { // GET s
		$rows = mysql_num_rows($query);
		$i = 0;
		while($history = mysql_fetch_array($query)) {
			list($user) = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$history['what']."'"));
			list($mod) = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$history['mod']."'"));
            switch($history['type']) {
				case '1':
					echo 'Usuario: <a href="/perfil/'.$user.'/"><strong>'.$user.'</strong></a> suspendido por <a href="/perfil/'.$mod.'/"><strong>'.$mod.'</strong></a> el d&iacute;a <strong>'.date('j/n/Y H:i:s', $history['time']).'</strong><br />Raz&oacute;n: <strong style="color:red;">'.htmlspecialchars($history['reason']).'</strong><br />Duraci&oacute;n: <strong>'.($history['duration'] == '0' ? 'Permanente' : $history['duration'].' '.($history['duration'] == '1' ? 'd&iacute;a' : 'd&iacute;as').'</strong> hasta el <strong>'.date('j/n/Y', ($history['time']+($history['duration']*86400)))).'</strong>';
				break;
				case '3':
					echo 'Usuario: <a href="/perfil/'.$user.'/"><strong>'.$user.'</strong></a> rehabilitado por <a href="/perfil/'.$mod.'/"><strong>'.$mod.'</strong></a> el d&iacute;a <strong>'.date('j/n/Y H:i:s', $history['time']).'</strong><br />Raz&oacute;n: <strong style="color:green;">'.htmlspecialchars($history['reason']).'</strong>';
				break;
				case '2':
					echo 'Usuario: <a href="/perfil/'.$user.'/"><strong>'.$user.'</strong></a> cambiado de rango a <strong style="color:blue;">'.groupRankName($history['reason']).'</strong> por <a href="/perfil/'.$mod.'/"><strong>'.$mod.'</strong></a> el d&iacute;a <strong>'.date('j/n/Y H:i:s', $history['time']).'</strong>';
				break;
			}
			echo '<br />';
		}
	} // GET s
	?>
	<div class="nav-pages">
		<?if($pag > 1){?>
		<a class="before" onclick="groups.members.list(false, <?=$group['id']?>, <?=($pag-1)?>)"></a>
		<?}if($pag != $totalPages){?>
		<a class="next" onclick="groups.members.list(false, <?=$group['id']?>, <?=($pag+1)?>)"></a>
		<?}?>
		<ul class="clearfix">
			<?php
			for($i=1;$i<=$totalPages;$i++){?>
			<li<?=($pag == $i ? ' class="active"' : '')?>><a onclick="groups.members.list(false, <?=$group['id']?>, <?=$i?>)"><?=$i?></a></li>
			<?}?>
		</ul>
	</div>
	<script type="text/javascript">groups.members.section = '<?=$_GET['s']?>';</script>
<?php
} // rows
?>