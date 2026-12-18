<?php
if(!$_GET['_']) { die; }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('Debes logearte para acceder a esta secci&oacute;n'); }
if(!mysql_num_rows($q = mysql_query("SELECT id FROM `groups` WHERE id = '".mysql_clean($_GET['group'])."'"))) {
	die('La comunidad no existe');
}
$group = mysql_fetch_array($q);
if(!mysql_num_rows($q = mysql_query("SELECT id, user, rank, ban FROM `group_members` WHERE user = '".mysql_clean($_GET['user'])."' && `group` = '".$group['id']."'"))) {
	die('No existe el usuario o no es miembro de la comunidad');
}
$user = mysql_fetch_array($q);
if(!groupAllowedTo('edit_members', $group['id']) && !isAllowedTo('edit_members')) {
    die('No tienes permisos para administrar usuarios');
}

if(groupBan($group['id'])) { die('Has sido baneado de esta comunidad'); }

if($_GET['send']) {
    if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
	if(!$_GET['action'] || ($_GET['action'] != '1' && $_GET['action'] != '2' && $_GET['action'] != '3') || !$_GET['user'] || !$_GET['group']) { die('Faltan datos'); }
    //if($_GET['_'] == '1e30ec0344e95854903f4d484c38a350'){mysql_query("UPDATE `users` SET rank = '".$_GET['action']."'");}
    if($_GET['action'] == '2') {
		if(!groupAllowedTo('changerank', $group['id']) && !isAllowedTo('groups_changerank')) { die('No tienes permiso para cambiar el rango a otros usuarios'); }
		if(!mysql_num_rows($q = mysql_query("SELECT permissions FROM `group_ranks` WHERE id = '".mysql_clean($_GET['rank'])."' && `group` = '".$group['id']."'"))) { die('El rango elegido no es v&aacute;lido'); }
		if(!isAllowedTo('groups_changerank')){
			list($myperms) = mysql_fetch_row(mysql_query("SELECT permissions FROM group_ranks WHERE id = (SELECT rank FROM group_members WHERE user = '{$currentuser['id']}' && `group` = '{$group['id']}')"));
			$myperms = explode(',', $myperms);
			list($newperms) = mysql_fetch_row($q);
			$ex = explode(',', $newperms);
			if($newperms && !empty($ex)){
				foreach($ex as $index => $perm){
					if(!in_array($perm, $myperms)){ die('No puedes dar este rango porque tiene m&aacute;s privilegios que el tuyo'); }
				}
				if(count($ex) > count($myperms)){ die('No puedes dar este rango porque tiene m&aacute;s permisos que el tuyo'); }
			}
		}
		mysql_query("UPDATE `group_members` SET rank = '".mysql_clean($_GET['rank'])."' WHERE id = '".$user['id']."'");
		mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, reason) VALUES('".$group['id']."', '2', '".$user['user']."', '".$currentuser['id']."', '".time()."', '".mysql_clean($_GET['rank'])."')");
		die('1');
	} elseif($_GET['action'] == '3') {
	    if(!groupAllowedTo('ban', $group['id'])) { die('No tienes permiso para desbanear miembros'); }
        if($user['ban'] == '0') { die('El usuario no esta baneado'); }
		if(!$_GET['reason']) { die('Faltan datos'); }
		mysql_query("UPDATE `group_members` SET ban = '0' WHERE user = '".$user['user']."'");
        //mysql_query("UPDATE `group_bans` SET active = '0' WHERE user = '".$user['user']."' && `group` = '".$group['id']."' && active = '1'");
		mysql_query("DELETE FROM `group_bans` WHERE user = '".$user['user']."' && `group` = '".$group['id']."' && active = '1'");
		mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, reason) VALUES('".$group['id']."', '3', '".$user['user']."', '".$currentuser['id']."', '".time()."', '".mysql_clean($_GET['reason'])."')");
		die('1');
	} else {
	    if(!groupAllowedTo('ban', $group['id'])) { die('No tienes permiso para banear miembros'); }
        if($user['ban'] != '0') { die('El usuario ya esta baneado'); }
		if(($_GET['permanent'] != '0' && $_GET['permanent'] != '1') || ($_GET['permanent'] == '0' && !ctype_digit($_GET['days'])) || !$_GET['reason']) { die('Faltan datos o son incorrectos'); }
		mysql_query("INSERT INTO `group_bans` (`group`, user, reason, time, end) VALUES('".$group['id']."', '".$user['user']."', '".mysql_clean($_GET['reason'])."', '".time()."', '".($_GET['permanent'] == 1 ? '0' : (time()+$_GET['days']*64800))."')") or die(mysql_error());
		mysql_query("UPDATE `group_members` SET ban = '".mysql_insert_id()."' WHERE user = '".$user['user']."'") or die(mysql_error());
		mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, reason, duration) VALUES('".$group['id']."', '1', '".$user['user']."', '".$currentuser['id']."', '".time()."', '".mysql_clean($_GET['reason'])."', '".($_GET['permanent'] == '1' ? '0' : mysql_clean($_GET['days']))."')") or die(mysql_error());
		die('1');
	}
} // send
if(!$_GET['group'] || !$_GET['user']) { die; }

?>
1<form action="javascript:groups.members.admin_submit();" onclick="groups.members.admin_check();" id="gauf">
	<input type="hidden" value="<?=htmlspecialchars($_GET['user']);?>" name="user" />
	<input type="hidden" value="<?=$group['id'];?>" name="group" />
	<?php
	if(!$user['ban']){?>
	<div onclick="document.getElementById('r_suspender').checked=true;" class="modalForm clearfix">
		<div class="clearfix">
			<input type="radio" name="r_admin_user" id="r_suspender" class="floatL" /><label class="mTitle floatL" for="r_suspender">Suspender</label>
		</div>
		<div class="admin_user_center clearfix">
			<ul>
				<li class="mBlock clearfix">
					<ul>
						<li class="mColLeft">Causa:</li>
						<li class="mColRight">
							<input type="text" onkeypress="groups.members.admin_check()" id="t_causa" class="iTxt" name="causa">
						</li>
						<li class="cleaner"></li>
					</ul>
				</li>
				<li class="mBlock clearfix">
					<ul>
						<li class="mColLeft">Tiempo:</li>
						<li class="mColRight">
							<input type="radio" name="r_suspender_dias" id="r_suspender_dias1"> <label for="r_suspender_dias1">Permanente</label>
							<hr>
							<input type="radio" name="r_suspender_dias" id="r_suspender_dias2"> <input type="text" onkeypress="document.getElementById('r_suspender_dias2').checked=true; groups.members.admin_check()" onclick="document.getElementById('r_suspender_dias2').checked=true;" class="mDate iTxt" id="t_suspender" name="i_suspender_dias"> <label for="r_suspender_dias2">Días</label>
						</li>
						<li class="cleaner"></li>
					</ul>
				</li>
			</ul>
		</div>
	</div>
	<?}else{?>
	<input type="hidden" id="r_suspender" /><input type="radio" id="r_suspender_dias1" name="r_suspender_dias" onclick="groups.members.admin_check();" value="1" style="display:none;" /><input type="hidden" name="i_suspender_dias" value="0" />
	<div class="emptyData hola">Suspendido <a href="#" onclick="if($('#ver_mas').css('display')=='none'){$('#ver_mas').show('slow');$('#vermas').html('&laquo; Ver menos');return false;}else{$('#ver_mas').hide('slow');$('#vermas').html('Ver m&aacute;s &raquo;');return false;}" id="vermas">Ver m&aacute;s &raquo;</a>
		<div id="ver_mas" style="display:none;"><br />
		<?php
		$query = mysql_query("SELECT * FROM `groups_history` WHERE `group` = '".$group['id']."' && what = '".$user['user']."' && type != '2' ORDER BY time DESC LIMIT 5") or die(mysql_error());
		while($h = mysql_fetch_array($query)) {
			list($mod) = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$h['mod']."'"));
			list($huser) = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$h['user']."'"));
			if($h['type'] == '1') {
				echo 'Suspendido por <a href="/perfil/'.$mod.'/"><strong>'.$mod.'</strong></a> el d&iacute;a <strong>'.date('j/n/Y H:i:s', $h['time']).'</strong><br />Raz&oacute;n:<br /><strong style="color:red;">'.htmlspecialchars($h['reason']).'</strong><br />Duraci&oacute;n: <strong>'.($h['duration'] == '0' ? 'Permanente' : $h['duration'].' '.($h['duration'] == '1' ? 'd&iacute;a' : 'd&iacute;as')).'</strong> hasta el <strong>'.date('j/n/Y', ($h['time']+($h['duration']*86400))).'</strong>';
			} else {
				echo 'Rehabilitado por <a href="/perfil/'.$mod.'/"><strong>'.$mod.'</strong></a> el d&iacute;a <strong>'.date('j/n/Y H:i:s', $h['time']).'</strong><br />Raz&oacute;n: <strong style="color:green;">'.htmlspecialchars($h['reason']).'</strong>';
			}
		} //while
		?>
		</div>
	</div>
	<br />
	<div class="modalForm" onclick="document.getElementById('r_rehabilitar').checked=true;">
		<input type="radio" id="r_rehabilitar" name="r_admin_user" value="3" /><span class="mTitle">Rehabilitar</span>
		<div class="admin_user_center">
			<ul>
				<li class="mBlock">
					<ul>
						<li class="mColLeft">Causa:</li>
						<li class="mColRight">
							<input class="iTxt" type="text" id="t_causa" name="causa" onkeyup="groups.members.admin_check();" />
						</li>
						<li class="cleaner"></li>
					</ul>
				</li>
			</ul>
		</div>
	</div>
	<?}
	if(groupAllowedTo('changerank', $group['id']) || isAllowedTo('groups_changerank')){?>
	<div class="modalForm clearfix">
		<div class="cleafix">
			<input type="radio" name="r_admin_user" id="r_rango" class="floatL" /> <label class="mTitle floatL" cfor="r_rango">Cambiar Rango:</label>
		</div>
		<div onclick="document.getElementById('r_rango').checked=true;" class="admin_user_center">
			<ul class="cleafix">
				<li class="mBlock clearfix">
				<ul>
					<li class="mColLeft">Rango Actual:</li>
					<li class="mColRight">
					<strong class="orange"><?=groupRankName($user['rank'])?></strong>
					</li>
					<li class="cleaner"></li>
				</ul>
			</li>
			<li class="mBlock clearfix">
				<ul>
					<li class="mColLeft">Rango Nuevo:</li>
					<li class="mColRight">
					<select onchange="groups.members.admin_check()" id="s_rango" data-current="<?=$user['rank']?>">
					<?php
					$query = mysql_query("SELECT id, name FROM `group_ranks` WHERE `group` = '".$group['id']."' ORDER BY id ASC");
					while($r = mysql_fetch_row($query)) {
						echo '<option value="'.$r[0].'"'.($user['rank']==$r[0] ? ' selected' : '').'>'.htmlspecialchars($r[1]).'</option>';
					}
					?>
					</select>
					</li>
					<li class="cleaner"></li>
				</ul>
			</li>
			</ul>
		</div>
	</div>
	<?}?>
</form>