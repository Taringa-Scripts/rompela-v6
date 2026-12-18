<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('changerank')) { die; }
if($_GET['rank'] && mysql_num_rows($r = mysql_query("SELECT * FROM `ranks` WHERE id = '".mysql_clean($_GET['rank'])."'"))) {
	$rank = mysql_fetch_array($r);
	$permissions = explode(',', $rank['permissions']);
} else { $permissions = array(); }
$ranks = array(
	'patrocinadores' => 'Publicar en patrocinadores',
	'maintenance' => 'Ver mantenimiento',
	'deletecomments' => 'Borrar comentarios',
	'stick' => 'Fijar posts',
	'superstick' => 'Superstickear',
	'editposts' => 'Editar post de otros',
	'deleteposts' => 'Borrar post de otros',
	'showrevposts' => 'Ver post en revisi&oacute;n',
	'showpanel' => 'Ver panel Admin',
	'notes' => 'Ver notas',
	'editnotes' => 'Editar notas',
	'complaints' => 'Ver denuncias',
	'ban' => 'Banear',
	'banadmins' => 'Banear administradores',
	'ban_all' => 'Baneo total',
	'ban_lock' => 'Banear y bloquear',
	'banlist' => 'Ver lista de baneados',
	'userlist' => 'Ver lista de usuarios',
	'adminuser' => 'Administrar usuario',
	'adminuser2' => 'Administrar usuario (avanzado)',
	'changerank' => 'Dar rango',
	'ranks' => 'Ver rangos',
	'controlips' => 'Administrar IPs',
	'editsettings' => 'Cambiar la configuraci&oacute;n',
	'official_group' => 'Comunidades oficiales',
	'groups_memberlist' => 'Ver lista de miembros completa',
	'edit_groups' => 'Editar comunidades',
	'edit_members' => 'Editar miembros',
	'groups_changerank' => 'Cambiar rangos en comunidades',
	'delete_groups' => 'Borrar comunidades',
	'stick_post_groups' => 'Fijar temas',
	'edit_post_groups' => 'Editar temas',
	'delete_post_groups' => 'Borrar temas',
	'groups_delete_comments' => 'Borrar respuestas',
	'comment_complaints' => 'Denuncias de comentarios',
	'words' => 'Censurar palabras',
	'mods_group' => 'Ver y crear comunidades para moderadores',
	'banip' => 'Banear IPs',
	'showcommvotes' => 'Ver votos de temas y comentarios',
	'massive_delete' => 'Borrar posts masivamente',
	'skins' => 'Crear y editar skins',
	'pmcontrol' => 'Controlar MPs',
	'delete_shouts' => 'Borrar shouts',
	'delete_shouts_def' => 'Borrar shouts definitivamente',
	'delete_shout_replies' => 'Borrar comentarios de shouts',
	'adminlogs' => 'Ver los logs de acceso al panel de administraci&oacute;n'
);
$desc = array(
	'patrocinadores' => 'Si se activa, los usuarios podr&aacute;n postear en la categor&iacute;a de patrocinadores.',
	'maintenance' => 'Si se activa, los usuarios podr&aacute;n acceder a la web cuando esta est&eacute; en mantenimiento.',
	'deletecomments' => 'Si se activa, los usuarios podr&aacute;n borrar cualquier comentario.',
	'stick' => 'Si se activa, los usuarios podr&aacute;n fijar y desfijar posts.',
	'superstick' => 'Si se activa, los usuarios podr&aacute;n hacer "superstickies", que son los amarillos importantes.',
	'editposts' => 'Si se activa, los usuarios podr&aacute;n editar cualquier post, sea o no el autor.',
	'deleteposts' => 'Si se activa, los usuarios podr&aacute;n borrar cualquier post, sea o no el autor.',
	'showrevposts' => 'Si se activa, los usuarios podr&aacute;n ver post que hayan sido bloqueados por la cantidad de denuncias.',
	'showpanel' => 'Si se activa, los usuarios podr&aacute;n ver el panel admin, aunque no puedan acceder a algunas de sus opciones. Atenci&oacute;n, aunque tenga otros permisos, sin este, no acceder&aacute; a ninguna opci&oacute;n.',
	'notes' => 'Si se activa, los usuarios podr&aacute;n ver y crear notas.',
	'editnotes' => 'Si se activa, los usuarios podr&aacute;n editar notas de otros.',
	'complaints' => 'Si se activa, los usuarios podr&aacute;n ver y aceptar o rechazar denuncias.',
	'ban' => 'Si se activa, los usuarios podr&aacute;n banear y desbanear.',
	'banadmins' => 'Si se activa, los usuarios podr&aacute;n banear a los administradores del sitio (Rango ID: 8).',
	'ban_all' => 'Si se activa, los usuarios podr&aacute;n usar el baneo total, borrando post, temas, comentarios y respuestas del usuario',
	'ban_lock' => 'Si se activa, los usuarios podr&aacute;n bloquear a los baneados para que no puedan entrar a ninguna parte de la web',
	'banlist' => 'Si se activa, los usuarios podr&aacute;n ver la lista de baneados.',
	'userlist' => 'Si se activa, los usuarios podr&aacute;n ver la lista de usuarios.',
	'adminuser' => 'Si se activa, los usuarios podr&aacute;n administrar usuarios: cambiarles el avatar, mensaje y ciudad.',
	'adminuser2' => 'Si se activa, los usuarios podr&aacute;n administrar usuarios sin l&iacute;limite.',
	'changeuser' => 'Si se activa, los usuarios podr&aacute;n cambiar cualquier cosa de los usuarios.',
	'changerank' => 'Si se activa, los usuarios podr&aacute;n cambiar el rango de los usuarios.',
	'ranks' => 'Si se activa, los usuarios podr&aacute;n ver la lista de rangos',
	'controlips' => 'Si se activa, los usuarios podr&aacute;n ver la lista de IPs.',
	'editsettings' => 'Si se activa, los usuarios podr&aacute;n cambiar la configuraci&oacute;n de la web',
	'official_group' => 'Si se activa, los usuarios podr&aacute;n crear comunidades oficiales.',
	'groups_memberlist' => 'Si se activa, los usuarios podr&aacute;n ver todas las opciones de la lista de miembros de las comunidades.',
	'edit_groups' => 'Si se activa, los usuarios podr&aacute;n editar comunidades ajenas.',
	'edit_members' => 'Si se activa, los usuarios podr&aacute;n banear y desbanear usuarios en las comunidades.',
	'groups_changerank' => 'Si se activa, los usuarios podr&aacute;n cambiar el rango a los usuarios de cualquier comunidad.',
	'delete_groups' => 'Si se activa, los usuarios podr&aacute;n borrar comunidades ajenas.',
	'stick_post_groups' => 'Si se activa, los usuarios podr&aacute;n fijar temas de comunidades ajenas.',
	'edit_post_groups' => 'Si se activa, los usuarios podr&aacute;n editar temas de comunidades ajenas.',
	'delete_post_groups' => 'Si se activa, los usuarios podr&aacute;n borrar temas de comunidades ajenas.',
	'groups_delete_comments' => 'Si se activa, los usuarios podr&aacute;n borrar respuestas en temas ajenos de las comunidades.',
	'comment_complaints' => 'Si se activa, los usuarios podr&aacute;n ver denuncias de comentarios en cualquier post.',
	'words' => 'Si se activa, los usuarios podr&aacute;n administrar las palabras censuradas',
	'mods_group' => 'Si se activa, los usuarios podr&aacute;n ver y crear comunidades para moderadores',
	'banip' => 'Si se activa, los usuarios podr&aacute;n banear IPs definitivamente',
	'showcommvotes' => 'Si se activa, los usuarios podr&aacute;n ver qui&eacute;n voto los temas y comentarios y lo que vot&oacute;',
	'massive_delete' => 'Si se activa, los usuarios podr&aacute;n borrar y reactivar posts masivamente',
	'skins' => 'Si se activa, los usuarios podr&aacute;n crear y editar los skins de la web',
	'pmcontrol' => 'Si se activa, los usuaraios podr&aacute;n controlar los MPs',
	'delete_shouts' => 'Si se activa, los usuarios podr&aacute;n borrar los shouts',
	'delete_shouts_def' => 'Si se activa, los usuarios podr&aacute;n borrar los shouts de manera que no se puedan reactivar',
	'delete_shout_replies' => 'Si se activa, los usuarios podr&aacute;n borrar los comentarios de los shouts',
	'adminlogs' => 'Si se activa, los usuarios podr&aacute;n ver los logs de acceso al panel de administraci&oacute;n'
);

if($_POST) {
	$error = false;
	if(empty($_POST['name'])) $error = 'Introduce un nombre';
	elseif(empty($_POST['points'])) $error = 'Introduce una cantidad de puntos por d&iacute;a';
	elseif(!ctype_digit($_POST['points'])) $error = 'Los puntos deben ser numericos';
	elseif(!ctype_digit($_POST['groups'])) $error = 'El n&uacute;mero de comunidades debe ser un numero :/';
	if($error){ echo '<div class="warningData" style="margin:10px">',$error,'<br /><br /><input type="button" onclick="history.back()" value="Volver" class="ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" /></div>'; return; }
	foreach($_POST as $name => $p) {
		if(substr($name, 0, 2) != 'p_') { continue; }
		$rp .= ','.$p;
	}
	$rp = substr($rp, 1);
	if(!$rank) {
		mysql_query("INSERT INTO `ranks` (name, points, groups, permissions) VALUES ('".mysql_clean($_POST['name'])."', '".mysql_clean($_POST['points'])."', '".mysql_clean($_POST['groups'])."', '".mysql_clean($rp)."')");
	} else {
		mysql_query("UPDATE `ranks` SET name = '".mysql_clean($_POST['name'])."', points = '".mysql_clean($_POST['points'])."', groups = '".mysql_clean($_POST['groups'])."', permissions = '".mysql_clean($rp)."' WHERE id = '".$rank['id']."'");
	}
	$ok = true;
	echo '<div class="emptyData" style="margin:10px;font-weight:bold">El rango se ha '.($rank ? 'editado' : 'creado').' con &eacute;xito.<br /><br /><input type="button" onclick="document.location.href = global_data.url + \'/admin/lista-rangos\'" value="Lista de rangos" class="ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" /></div>';
	return;
}
?>
<form name="form" method="post" action="<?=$url;?>" class="banForm">
	<h2><?=($rank ? 'Editar el rango "'.$rank['name'] : 'Crear nuevo rango')?></h2>
	<label class="btitle">Nombre:</label>
	<input type="text" name="name" class="ui-corner-all form-input-text box-shadow-soft" value="<?=$rank['name'];?>" size="50" />
	<br />
	<label class="btitle">Puntos por d&iacute;a:</label>
	<input type="text" name="points" class="ui-corner-all form-input-text box-shadow-soft" value="<?=$rank['points'];?>" size="15" />
	<br />
	<label class="btitle">N&uacute;mero de comunidades que puede crear (0, sin limite):</label>
	<input type="text" name="groups" class="ui-corner-all form-input-text box-shadow-soft" value="<?=$rank['groups'];?>" size="15" />
	<br />
	<label class="btitle">Permisos:</label>
	<style type="text/css">
	#rd { width: 650px; align: center; margin: 10px; border: 1px solid #999; vertical-align: baseline; }
	#rd .hide{ border-top: solid 1px #eee; padding-top: 3px; margin-top: 3px; }
	</style>
	<div id="rd" class="list">
	<?php
	foreach($ranks as $code => $name) {?>
		<div class="list-element clearfix">
		<div class="right"><input type="checkbox" name="p_<?=$code?>" value="<?=$code?>"<?=(in_array($code, $permissions) ? ' checked' : '')?> /></div>
		<strong><?=$name?></strong>&nbsp;&nbsp;&nbsp;C&oacute;digo: <?=$code?>&nbsp;&nbsp;&nbsp;<a href="#" onclick="if($('#h<?=$code?>').css('display') == 'block'){$('#h<?=$code?>').css('display','none');$(this).html('Mostrar descripci&oacute;n');$(this).parent().css('height', '20px');return false;}else{$('#h<?=$code?>').css('display','block');$(this).html('Ocultar descripci&oacute;n');$(this).parent().css('height', '40px');return false;}">Mostrar descripci&oacute;n</a>
		<div class="hide" id="h<?=$code?>"><?=$desc[$code]?></div>
		</div>
	<?}?>
	</div>
	<div style="text-align:center">
		<input type="submit" value="<?=($rank ? 'Editar rango' : 'Crear rango')?>" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" />
	</div>
</form>