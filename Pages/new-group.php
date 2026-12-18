<?php
if(!defined($config['define'])) { die; }
if(!isLogged()) { die(error('OOPS!', 'Necesitas estar logeado para entrar aqu&iacute;', 'Comunidades', '/comunidades/')); }

// solo moderadores
$mods = isAllowedTo('mods_group');

if($currentuser['rank'] == 0) { die(error('OOPS!', 'Los novatos no pueden crear comunidades', 'Ser NFU!', '/agregar/')); }
//if($_GET['group'] && mysql_num_rows($q = mysql_query("SELECT g.id FROM group_members AS m, groups AS g WHERE g.urlname = '".mysql_clean($_GET['group'])."' && m.user = '".$currentuser['id']."' && m.rank = '4' && m.group = g.id"))) {
if($_GET['group'] && mysql_num_rows($q = mysql_query("SELECT * FROM `groups` WHERE urlname = '".mysql_clean($_GET['group'])."'"))) {
	$gedit = mysql_fetch_row($q);
	$gedit = mysql_fetch_assoc(mysql_query("SELECT * FROM `groups` WHERE id = '".$gedit[0]."'"));
} elseif($_GET['group']) { die(error('OOPS!', 'No existe esta comunidad o no tienes permisos para editarla', 'Crear tu comunidad', '/comunidades/crear/')); }

if(!$gedit && $currentuser['rank_array']['groups'] != 0 && mysql_num_rows(mysql_query("SELECT id FROM `groups` WHERE creator = '".$currentuser['id']."'")) >= $currentuser['rank_array']['groups']) { die(error('OOPS!', 'No puedes crear m&aacute;s comunidades', 'Ir a la p&aacute;gina principal', '/')); }
if($gedit && !isAllowedTo('edit_groups') && !groupAllowedTo('edit_group', $gedit['id'])) { die(error('OOPS!', 'No tienes permisos para editar esta comunidad', 'Ir al &iacute;dice de comunidades', '/comunidades/')); }

$url = URL.($gedit ? '/comunidades/'.$gedit['urlname'].'/editar/' : '/comunidades/crear/');

if(isAllowedTo('official_group')) { $official = true; }

if($_POST) {
	//print_r($_POST);
    // if(!$_POST['uid'] || $_POST['uid'] != $currentuser['id']) { die; }
    $name = trim($_POST['nombre']);
    $shortname = strtolower(trim($_POST['shortname']));
	if(!$_POST['privada']) { $_POST['privada'] = '0'; }
    if(!$gedit && !$_POST['rango_default']) { $_POST['rango_default'] = '0'; }
	if(!$name || empty($name)) { die(error('OOPS!', 'No has puesto un nombre', 'Reintentar', $url)); }
	if((!$shortname || empty($shortname)) && !$gedit) { die(error('OOPS!', 'No has puesto un nombre corto', 'Reintentar', $url)); }
	if(!@getimagesize($_POST['imagen'])) { die(error('OOPS!', 'No has puesto una imagen', 'Reintentar', $url)); } 
	if(empty($_POST['descripcion']) || !$_POST['descripcion']) { die(error('OOPS!', 'No has escrito una descripci&oacute;n', 'Reintentar', $url)); }
	//if(empty($_POST['tags']) || !$_POST['tags']) { die(error('OOPS!', 'No has puesto tus tags', 'Reintentar', $url)); }
	if(!$_POST['rango_default']) { die(error('OOPS!', 'No has seleccionado un rango por defecto', 'Reintentar', $url)); }
	if(!$_POST['categoria']) { die(error('OOPS!', 'No has seleccionado una categor&iacute;a', 'Reintentar', $url)); }
	if(!$_POST['subcategoria']) { die(error('OOPS!', 'No has seleccionado una subcategor&iacute;a', 'Reintentar', $url)); }
	
	if(strlen($name) < 1 || strlen($name) > 32) { die(error('OOPS!', 'El nombre debe tener entre 1 y 32 caracteres', 'Reintentar', $url)); }
    if($shortname == 'buscador'){ die(error('OOPS!', 'El nombre corto "buscador" no es v&aacute;lido', 'Reintentar', $url)); }
	if((strlen($shortname) < 5 || strlen($shortname) > 32) && !$gedit) { die(error('OOPS!', 'El nombre corto debe tener entre 5 y 32 caracteres', 'Reintentar', $url)); }
	if(!$gedit && !ctype_alnum($shortname)) { die(error('OOPS!', 'El nombre corto solo puede tener letras y n&uacute;meros', 'Reintentar', $url)); }
	if($_POST['pais'] < 0 || ($_POST['pais'] > 262 && $_POST['pais'] != 999)) { die(error('OOPS!', 'El pa&iacute;s no es v&aacute;lido', 'Reintentar', $url)); }
	if($shortname == 'crear' && !$gedit) { die(error('OOPS!', 'Ese nombre corto no es v&aacute;lido', 'Reintentar', $url)); }
	/*$tags = explode(',', str_replace(',,', ',', $_POST['tags']));
	if(count($tags) < 4) { die(error('OOPS!', 'Debes ingresar al menos 4 tags', 'Reintentar', $url)); }
	foreach($tags as $tag) { if(!preg_match('/^[a-z0-9 ]+$/i', $tag)) { die(error('OOPS!', 'Los tags solo admiten letras y n&uacute;meros (sin tildes o &ntilde;)', 'Reintentar', $url)); break; } }
    */
    if(!mysql_num_rows(mysql_query("SELECT id FROM `group_categories` WHERE id = '".mysql_clean($_POST['categoria'])."' && sub = '0'"))) { die(error('OOPS!', 'No existe la categor&iacute;a', 'Reintentar', $url)); }
	if(!mysql_num_rows(mysql_query("SELECT id FROM `group_categories` WHERE id = '".mysql_clean($_POST['subcategoria'])."' && sub = '".mysql_clean($_POST['categoria'])."'"))) { die(error('OOPS!', 'La subcategor&iacute;a no es v&aacute;lida', 'Reintentar', $url)); }
	if($_POST['privada'] != '1' && $_POST['privada'] != '0') { die(error('OOPS!', 'Debes seleccionar quien podr&aacute; entrar a tu comunidad', 'Reintentar', $url)); }
	//if($_POST['rango_default'] != '0' && $_POST['rango_default'] != '1' && $_POST['rango_default'] != '2') { die(error('OOPS!', 'Debes seleccionar un rango por defecto', 'Reintentar', $url)); }
	if(!$gedit) {
		if(mysql_num_rows(mysql_query("SELECT id FROM groups WHERE urlname = '".mysql_clean($shortname)."'"))){ die(error('OOPS!', 'El nombre corto ya se encuentra registrado', 'Reintentar', $url)); }
		if($_POST['rango_default'] != '0' && $_POST['rango_default'] != '1' && $_POST['rango_default'] != '2') { die(error('OOPS!', 'Debes seleccionar un rango por defecto', 'Reintentar', $url)); }
	    mysql_query("INSERT INTO `groups` (name, urlname, cat, subcat, avatar, description, country, private, official, creator, time, mods) VALUES ('".mysql_clean($name)."','".mysql_clean($shortname)."','".mysql_clean($_POST['categoria'])."','".mysql_clean($_POST['subcategoria'])."','".mysql_clean($_POST['imagen'])."','".mysql_clean($_POST['descripcion'])."','".($_POST['pais'] ? mysql_clean($_POST['pais']) : '999')."','".mysql_clean($_POST['privada'])."','".($official && $_POST['oficial'] == '1' ? '1' : '0')."','".$currentuser['id']."', '".time()."', ".($_POST['mods'] && $mods ? '1' : '0').")") or die('Contacta a un administrador indicandole que hay un fallo aqu&iacute;, indica tambien que datos has puesto');
        $groupid = mysql_insert_id();
        mysql_query("INSERT INTO `group_ranks` (name, `group`, permissions, time) VALUES ('Administrador', '".$groupid."', 'create_posts,delete_posts,edit_posts,stick_posts,edit_group,delete_group,memberlist,comment,delete_comment,edit_members,changerank,ban,delete_posts_def,reactive_posts,see_unactive_posts,ranks', '".time()."')");
        $ranka = mysql_insert_id();
        mysql_query("INSERT INTO `group_ranks` (name, `group`, permissions, time) VALUES ('Moderador', '".$groupid."', 'create_posts,delete_posts,edit_posts,stick_posts,memberlist,comment,delete_comment,edit_members,ban,reactive_posts,see_unactive_posts', '".time()."')");
        mysql_query("INSERT INTO `group_ranks` (name, `group`, permissions, time) VALUES ('Posteador', '".$groupid."', 'create_posts,comment', '".time()."')");
        if($_POST['rango_default'] == '2') { $rankd = mysql_insert_id(); }
        mysql_query("INSERT INTO `group_ranks` (name, `group`, permissions, time) VALUES ('Comentador', '".$groupid."', 'comment'), '".time()."'");
        if($_POST['rango_default'] == '1') { $rankd = mysql_insert_id(); }
        mysql_query("INSERT INTO `group_ranks` (name, `group`, permissions, time) VALUES ('Visitante', '".$groupid."', '', '".time()."')");
        if($_POST['rango_default'] == '0') { $rankd = mysql_insert_id(); }
        mysql_query("UPDATE `groups` SET default_rank = '".$rankd."' WHERE id = '".$groupid."'");
        mysql_query("INSERT INTO `group_members` (user, `group`, time, rank) VALUES ('".$currentuser['id']."', '".$groupid."', '".time()."', '".$ranka."')");
        mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '7', '".mysql_clean($name)."', '/comunidades/".mysql_clean($shortname)."/', '".$groupid."', '".time()."')") or die(mysql_error());
    } else {
	    if(!mysql_num_rows(mysql_query("SELECT id FROM `group_ranks` WHERE id = '".mysql_clean($_POST['rango_default'])."' && `group` = '".$gedit['id']."'"))) { die(error('OOPS!', 'No existe el rango por defecto que has seleccionado', 'Reintentar', $url)); }
        mysql_query("UPDATE `groups` SET name = '".mysql_clean($name)."', cat = '".mysql_clean($_POST['categoria'])."', subcat = '".mysql_clean($_POST['subcategoria'])."', avatar = '".mysql_clean($_POST['imagen'])."', description = '".mysql_clean($_POST['descripcion'])."', country = '".($_POST['pais'] ? mysql_clean($_POST['pais']) : '999')."', private = '".mysql_clean($_POST['privada'])."', default_rank = '".mysql_clean($_POST['rango_default'])."', official = '".($official && $_POST['oficial'] == '1' ? '1' : '0')."', mods = '".(($_POST['mods'] && $mods) || $group['mods'] == '1' ? '1' : '0')."' WHERE id = '".$gedit['id']."'");
        if(!mysql_num_rows(mysql_query("SELECT id FROM `groups_history` WHERE `group` = '".$gedit['id']."' && type = '9' && time > '".(time()-86400)."'"))) {
            mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, link, title) VALUES('".$gedit['id']."', '9', '".$gedit['id']."', '".$currentuser['id']."', '".time()."', '/comunidades/".$gedit['urlname']."/', '".mysql_clean($gedit['name'])."')");
        }
    }
	die(error('YEAH!', ($gedit ? 'La comunidad se ha editado' : 'La comunidad se ha creado correctamente'), 'Ir a tu comunidad', '/comunidades/'.($gedit ? $gedit['urlname'] : $shortname).'/'));
}
?>
<div id="main-col">
	<div id="full-col">
		<div class="form-add-post comunidad">	
			<form id="ng" name="ng" method="post">
				<h2><?=($gedit ? 'Editar' : 'Nueva')?> comunidad</h2>
				<div class="item-form-add clearfix">
					<label for="uname">Nombre</label>
					<input class="c_input ui-corner-all form-input-text box-shadow-soft" type="text" value="<?=htmlspecialchars($gedit['name'])?>" name="nombre" tabindex="1" datatype="text" dataname="Nombre" />
				</div>
				
				<div class="item-form-add clearfix">
					<span class="gif_cargando floatR" id="shortname" style="top:0px"></span>
					<label for="uname">Nombre corto</label>
					<input class="c_input ui-corner-all form-input-text box-shadow-soft" type="text" value="<?=htmlspecialchars($gedit['urlname'])?>" name="shortname" tabindex="2" onkeyup="groups.new.checkSn($(this).val())" datatype="text"<?=($gedit ? ' disabled="disabled"' : '')?> dataname="Nombre corto" />
				</div>
				
				<div class="item-form-add clearfix">
					<label for="fname">Categor&iacute;a</label>
					<select class="agregar_categoria" name="categoria" tabindex="5" datatype="select" default="-1" dataname="Categoria" onchange="groups.new.getSubCats($(this).val())">
						<option value="-1" selected="true">Elegir una categor&iacute;a</option>
						<?php
						$query = mysql_query("SELECT id, name, urlname FROM `group_categories` WHERE sub = '0' ORDER BY name ASC");
						while($cat = mysql_fetch_assoc($query)) {
							echo '<option class="'.$cat['urlname'].'" value="'.$cat['id'].'"'.($gedit['cat'] == $cat['id'] ? ' selected' : '').'>'.$cat['name'].'</option>';
						}
						?>
					</select>
				</div>
				<div class="item-form-add clearfix">
					<span class="gif_cargando floatR" id="subcategoria" style="top:0px"></span>
					<label for="fname">Sub-Categor&iacute;a</label>
					<select class="agregar_subcategoria" name="subcategoria" tabindex="6" datatype="select" default="-1" dataname="Subcategoria"<?=($gedit ? '' : ' disabled="disabled"')?>>
						<option value="-1" selected="true">Elegir una subcategor&iacute;a</option>
						<?php
						if($gedit){
							$query = mysql_query("SELECT id, name, urlname FROM `group_categories` WHERE sub = '".$gedit['cat']."' ORDER BY name ASC");
							while($cat = mysql_fetch_assoc($query)){
								echo '<option class="'.$cat['urlname'].'" value="'.$cat['id'].'"'.($gedit['subcat'] == $cat['id'] ? ' selected' : '').'>'.$cat['name'].'</option>';
							}
						}
							?>
					</select>
				</div>
				<div class="item-form-add country clearfix">	
					<label for="fname">Pa&iacute;s</label>
					<select id="pais" name="pais" tabindex="4" datatype="select" default="-1" dataname="Pais">
						<option value="-1" selected="">Seleccionar pa&iacute;s</option>
						<option value="-2">---</option>
						<option value="999">Internacional</option>
						<option value="-2">---</option>
						<?
						$q = mysql_query("SELECT id, name FROM countries ORDER BY name ASC") or die(mysql_error());
						while($f = mysql_fetch_row($q)){
							echo '<option value="'.$f[0].'"'.($gedit['country'] == $f[0] ? ' selected' : '').'>'.$f[1].'</option>';
						}
						?>
					</select>
				</div>
				<div class="item-form-add clearfix">
					<label for="uname">Descripci&oacute;n</label>
					<textarea class="c_input_desc ui-corner-all form-input-text box-shadow-soft" style="resize: none;" name="descripcion" tabindex="7" datatype="text" dataname="Descripcion"><?=htmlspecialchars($gedit['description'])?></textarea>
				</div>
				<div class="data" style="display: none">
					<label for="uname">Tags</label>
					<input class="c_input" name="tags" id="tags" type="text" value="<?=htmlspecialchars($gedit['tags'])?>" tabindex="8" datatype="tags" dataname="Tags" />
					<div class="desform">Ej: gol, ingleses, Mundial 86, futbol, Maradona, Argentina</div>
				</div>
				<div class="item form-add clearfix">
					<label for="uname">Imagen</label>
					<input class="c_input ui-corner-all form-input-text box-shadow-soft comus-imgfield" name="imagen" id="imagen" type="text" value="<?=htmlspecialchars($gedit['avatar'])?>" tabindex="8" datatype="imagen" dataname="Imagen" />
				</div>
				<br />
				<div class="item-form-add clearfix">
					<div class="dataRadio floatL">		
						<label for="lname">Acceso</label>
						<div class="option clearfix">
							<input name="privada" id="privada_1" type="radio" class="radio" value="0"<?=($gedit && $gedit['private'] == '0' ? ' checked' : ($gedit ? '' : ' checked'));?> tabindex="9" />
							<p class="floatL"><strong>Todos</strong> Todas las personas que visitan <?=$config['script_name']?> podr&aacute;n acceder a tu comunidad. (Recomendado)</p>
						</div>
						<div class="option mg-lt clearfix">
							<input name="privada" class="radio" id="privada_2" type="radio" value="1"<?=($gedit && $gedit['private'] == '0' ? ' checked' : ($gedit ? '' : ' checked'));?> />
							<p class="floatL"><strong>S&oacute;lo usuarios registrados</strong> El acceso a tu comunidad estar&aacute; restringida &uacute;nicamente para los usuarios que se han registrado en <?=$config['script_name']?></p>
						</div>			
					</div>
				</div>
				<div class="dataR hide">
					<label for="lname">Tipo de validaci&oacute;n</label>
					<div class="postLabel">
						<input name="tipo_val" type="radio" value="1" checked="" onclick="com.create_show_rango_def(true)" /> Autom&aacute;tica<br>
						<input name="tipo_val" type="radio" value="2" tabindex="10" onclick="com.create_show_rango_def(false)" /> Manual
					</div>
				</div>
				<div class="item-form-add clearfix">
					<div class="dataRadio floatL" id="rango_default">					
						<label for="fname">Permisos</label>									
						<?php
						if(!$gedit){
						?>
						<div class="option clearfix">
							<input class="radio" name="rango_default" id="permisos_1" type="radio" value="2" checked="" tabindex="11" />
							<p class="floatL"><strong>Posteador</strong> Los usuarios al ingresar en tu comunidad podr&aacute;n comentar y crear temas.</p>
						</div>
						<div class="option mg-lt clearfix">
							<input class="radio" name="rango_default" id="permisos_2" type="radio" value="1" />
							<p class="floatL"><strong>Comentador</strong> Los usuarios al participar en tu comunidad s&oacute;lo podr&aacute;n comentar pero no estar&aacute;n habilitados para crear nuevos temas.</p>
						</div>
						<div class="option mg-lt clearfix">
							<input class="radio" name="rango_default" id="permisos_3" type="radio" value="0" />
							<p class="floatL"><strong>Visitante</strong> Los usuarios al participar en tu comunidad no podr&aacute;n comentar ni tampoco crear temas.</p>
						</div>
					<? } else {
						$query = mysql_query("SELECT name, id, permissions FROM `group_ranks` WHERE `group` = '".$gedit['id']."' ORDER BY LENGTH(permissions) DESC");
						$i = 0;
						while($rank = mysql_fetch_row($query)){
							echo '<div class="option mg-lt clearfix"><input class="radio" type="radio" name="rango_default" value="',$rank[1],'"',($gedit['default_rank']==$rank[1] ? ' checked' : ''),' /><p class="floatL"><strong>',htmlspecialchars($rank[0]),'</strong><a onclick="groups.new.togglePermissions($(this))">Permisos del rango <img src="',URL,'/img/ngrs.gif" width="9" height="5" /></a><span class="perms" style="display:none">';
							$ex = explode(',', $rank[2]);
							$e = array();
							foreach($ex as $index => $p){
								$e[] = groupPermission($p);
							}
							echo (!empty($e) ? '<br />'.implode('<br />', $e) : 'Ninguno');
							echo '</span></p></div>';
						}
                    }
                    ?>
					</div>
					<div class="nota-form-add floatR">
						<p><strong>Nota:</strong> La opci&oacute;n seleccionada le asignará automáticamente el mismo rango a todos los usuarios que ingresan a tu comunidad, sin embargo, podr&aacute;s posteriormente modificarlo para cada uno de los participantes.</p>
					</div>
				</div>
				<div id="buttons">
					<a class="ui-btn ui-state-default ui-button ui-widget ui-corner-all ui-button-text-only" title="Crear comunidad" onclick="$(this).closest('form').submit()" role="button"><span class="ui-button-text"><?=($gedit ? 'Editar' : 'Crear')?> comunidad</span></a>
				</div>
			</form>
		</div>
	</div>
</div>
<div id="sidebar">
	<div class="box_title"><div class="box_txt"><strong>Reglas para tu comunidad</strong></div></div>
	<div class="box_cuerpo">
		Para que tu comunidad sea exitosa te recomendamos tener en cuenta los siguientes puntos:		<p><strong style="color:#419417">Una comunidad SI puede:</strong></p>
		<ul>
			<li>Compartir ideas y pensamientos.</li>
			<li>Ser interesante para otras personas.</li>
			<li>Preguntar y Consultar.</li>
			<li>Compartir gustos y experiencias personales.</li>
		</ul>
		<p><strong style="color:#822217">Una comunidad NO puede:</strong></p>
		<ul>	
			<li>Compartir enlaces de descarga.</li>
			<li>Generar odio.</li>
			<li>Generar violencia.</li>
			<li>Compartir fotos de personas menores de edad.</li>
			<li>Mostrar muertos, sangre, vómitos, etc.</li>
			<li>Tener contenido racista y/o peyorativo.</li>
			<li>Que sus miembros insulten a otros.</li>
			<li>Hacer apología al delito.</li>
			<li>Contener software spyware, malware, virus o troyanos.</li>
			<li>Hacer Spam.</li>	
		</ul>
		<br /><br />
		<strong>Por favor lea el protocolo para evitar sanciones o que tu comunidad sea eliminada haciendo <a href="<?=URL?>/protocolo/" target="_blank">click aquí</a></strong>
	</div>
	<div class="box"><div class="floatL mg-bt"></div></div>
</div>
<script type="text/javascript">$('.ui-btn').button();</script>