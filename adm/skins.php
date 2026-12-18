<?php
if(!defined('admin') || !isAllowedTo('skins')){ die; }
$id = (int) $_GET['id'];
if(!$_GET['do']){ ?>
	<h2 style="color:#004a95">&raquo; Lista de skins</h2><hr />
	<div class="paginatorBar">
		<form action="javascript:location.hash = '#skin' + $('#search').val()">
		ID: <input type="text" style="width:200px;padding:5px 8px;background:#fff" id="search" onkeyup="this.value=this.value.replace(/^[^0-9]+$/, '')" /> <input type="submit" class="mBtn btnOk" value="Buscar" />
		</form>
	</div>
	<div class="clearBoth"></div>
	<table class="linksList"><thead><tr>
		<th><a class="here">ID</a></th>
		<th><a class="here">Nombre</a></th>
		<th><a class="here">CSS</a></th>
		<th><a class="here">Creador</a></th>
		<th><a class="here">Creado</a></th>
		<th style="width:30px"></th>
	</tr></thead><tbody>
	<?
	$q = mysql_query("SELECT u.nick, t.* FROM themes AS t LEFT JOIN users AS u ON u.id = t.author ORDER BY t.time DESC") or die(mysql_error());
	while($f = mysql_fetch_assoc($q)){
		echo '<tr id="skin_',$f['id'],'"><td>',$f['id'],'</td><td>',htmlspecialchars($f['name']),'</td><td>',htmlspecialchars($f['css']),'</td><td><a href="/perfil/',$f['nick'],'">',$f['nick'],'</a></td><td>',date('d/m/Y \a \l\a\s H:i:s\h\s'),'</td><td><a href="/admin/skins?do=edit&id=',$f['id'],'"><img src="/images/editar.png" width="10" height="10" title="Administrar"></a> <a href="/admin/skins?do=delete&id=',$f['id'],'" onclick="if(!confirm(\'Estas seguro?\')){ return false; }"><img src="/images/bloquear.png" width="10" height="10" title="Borrar"></a></td></tr>';
	}
	?>
		</tbody>
		<tfoot>
			<tr><td colspan="6" align="right"><a style="color:#004a95;font-size:1.3em" href="/admin/skins?do=add">Agregar skin &raquo;</a></td></tr>
		</tfoot>
	</table>
	<script type="text/javascript">
	$(function skin_handler(){
		var hash = $('#skin_' + location.hash.split('skin')[1]);
		if(hash.length){
			// alert(location.hash.split('skin')[1]);
			hash.css({ background: '#ffc', opacity: .1 });
			$.scrollTo(hash, 100);
			hash.animate({ opacity: 1 }, 400, false, function(){
				hash.animate({ opacity: .2 }, 400, false, function(){
					hash.animate({ opacity: 1 }, 400, false, function(){
						hash.animate({ opacity: 0 }, 400, false, function(){
							hash.css({ opacity: 1, background: '' });
						});
					});
				});
			});
		}
		window.onhashchange = skin_handler;
	});
	</script>
	<hr />
	<form method="get">
		<input type="hidden" name="do" value="scheck" />
		Ver el skin que usa: <input type="search" name="u" placeholder="Nick del usuario" /><input type="submit" class="button" value="Ver" />
	</form>
	<hr />
	<form method="get">
		<input type="hidden" name="do" value="set" />
		Resetear el skin a <b>todos los usuarios</b> a:
		<select name="id">
			<option value="0">Azul cl&aacute;sico (por defecto)</option>
			<?
			$q = mysql_query("SELECT id, name FROM themes ORDER BY time DESC") or die(mysql_error());
			while($f = mysql_fetch_row($q)){ ?>
			<option value="<?=$f[0]?>"><?=htmlspecialchars($f[1])?></option>
			<? } ?>
		</select>
		<input type="submit" class="button" value="Enviar" />
	</form>
	<?
}elseif($_GET['do'] == 'edit' || $_GET['do'] == 'add'){
	$edit = ($_GET['do'] == 'edit' ? true : false);
	echo '<h2 style="color:#004a95">&raquo; ',($edit ? 'Editar' : 'Agregar'),' skin</h2><hr />';
	if($_POST){
		if(empty($_POST['name'])){
			echo 'Error: Tienes que introducir un nombre para el skin';
			return;
		}
		$css = str_replace('<', '', $_POST['css']);
		if(empty($css)){
			echo 'Error: El campo "CSS" no puede estar vac&iacute;o';
			return;
		}
		if($edit){
			$id = (int) $_POST['id'];
			if(!mysql_num_rows(mysql_query("SELECT id FROM themes WHERE id = '$id'"))){
				echo 'El skin que quieres editar no existe';
				return;
			}
			mysql_query("UPDATE themes SET name = '".mysql_clean($_POST['name'])."', css = '".mysql_clean($css)."' WHERE id = '$id'") or die(mysql_error());
			echo '<strong class="color_green">Skin editado correctamente</strong> <a href="/admin/skins#skin',$id,'">Ir al skin &raquo;</a>';
			mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '4', '2{$id}|".mysql_clean($_POST['name'])."', '".time()."')") or die(mysql_error());
		}else{
			mysql_query("INSERT INTO themes (name, css, author, time) VALUES ('".mysql_clean($_POST['name'])."', '".mysql_clean($css)."', '".$currentuser['id']."', '".time()."')") or die(mysql_error());
			$nsi = mysql_insert_id();
			echo '&iexcl;Skin agregado! <a href="/admin/skins#skin',$nsi,'">Ir al skin &raquo;</a>';
			mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '4', '1{$nsi}|".mysql_clean($_POST['name'])."', '".time()."')") or die(mysql_error());
		}
		return;
	}
	if($edit){
		$q = mysql_query("SELECT name, css FROM themes WHERE id = '$id'") or die(mysql_error());
		if(!mysql_num_rows($q)){
			echo 'El skin que quieres editar no existe';
			return;
		}
		$q = mysql_fetch_assoc($q);
	}
	?>
	<form action="" method="post">
		<input type="hidden" name="id" value="<?=$id?>" />
		<ul>
			<li><span style="width:50px;display:inline-block">Nombre:</span><input type="search" name="name" style="width:200px" maxlength="50" value="<?=htmlspecialchars($q['name'])?>" /></li>
			<li><span style="width:50px;display:inline-block">CSS:</span><textarea style="width:600px;vertical-align:top;background:#fff" name="css" cols="30" rows="10"><?=htmlspecialchars($q['css'])?></textarea></li>
			<li><input type="submit" class="button" value="Guardar" style="margin-left:50px" /></li>
		</ul>
	</form>
	<?
}elseif($_GET['do'] == 'delete'){
	if(!mysql_num_rows($fetch = mysql_query("SELECT name FROM themes WHERE id = '$id'"))){
		echo 'El skin no existe';
	}else{
		list($sname) = mysql_fetch_row($fetch);
		mysql_query("DELETE FROM themes WHERE id = '$id'") or die(mysql_error());
		mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '4', '3".mysql_clean($sname)."', '".time()."')") or die(mysql_error());
		echo '<script type="text/javascript">location.href = "/admin/skins/"</script>';
	}
}elseif($_GET['do'] == 'scheck'){
	if(empty($_GET['u']) || !mysql_num_rows($q = mysql_query("SELECT nick, theme FROM users WHERE nick = '".mysql_clean($_GET['u'])."'"))){
		echo 'El usuario no existe';
		return;
	}
	$q = mysql_fetch_row($q);
	echo 'El usuario <a href="/perfil/',$q[0],'">',$q[0],'</a> est&aacute; usando el skin ';
	if($q[1]){
		$t = mysql_fetch_row(mysql_query("SELECT id, name FROM themes WHERE id = '{$q[1]}'"));
		echo '<a href="/admin/skins#skin',$t[0],'">',htmlspecialchars($t[1]),'</a>';
	}else{
		echo 'por defecto (azul cl&aacute;sico)';
	}
}elseif($_GET['do'] == 'set'){
	if($id != 0 && !mysql_num_rows(mysql_query("SELECT id FROM themes WHERE id = '$id'"))){
		echo 'El skin no existe';
	}else{
		mysql_query("UPDATE users SET theme = '$id'") or die(mysql_error());
		echo 'Ahora todos los usuarios de ',$config['script_name'],' (',mysql_affected_rows(),') usan el mismo skin';
	}
}else{
	echo 'Acci&oacute;n incorrecta';
}
?>