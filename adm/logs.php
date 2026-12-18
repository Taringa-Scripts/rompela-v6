<?
if(!defined('admin') || !isAllowedTo('adminlogs')){ die; }
/*
	ACCIONES:
	0: indice
	1: notas [agregar|editar|borrar nota]
	2: denuncias [aceptada|validada|rechazada]
	3: configuración [editada]
	4: skins [skin creado|editado|borrado]
	5: lista de usuarios
	6: dar rango [formato: "%s pasó a ser %s a %s por @%s"]
	7: "vió los votos del tema #id"
	8: "vió los votos del comentario #id"
	9: lista de baneados
	10: lista de ips baneadas [baneó una ip]
	11: baneó a %s
	12: desbaneó a %s
	13: usó el borrador masivo para borrar los posts de %s
	14: modificó a %s
	15: vió la lista de ips
	16: controló los mps
	17: vió la lista de rangos
	18: editó el rango %s
	19: creó un rango (%s)
*/
$query = "SELECT l.*, u.nick FROM admin_logs AS l LEFT JOIN users AS u ON u.id = l.user WHERE 1";
if($_GET['who']){
	if(mysql_num_rows($f = mysql_query("SELECT id FROM users WHERE `nick` = '".mysql_clean($_GET['who'])."'"))){
		$f = mysql_fetch_row($f);
		$query .= " && l.user = '{$f[0]}'";
	}
}
if(isset($_GET['action'])){ $query .= " && l.type = '".mysql_clean($_GET['action'])."'"; }
$tp = ceil(mysql_num_rows(mysql_query($query)) / 50);
$pn = ctype_digit($_GET['pn']) ? (int) $_GET['pn'] - 1 : 0;
if($pn >= $tp){ $pn = $tp - 1; }
if($pn < 0){ $pn = 0; }
$q = mysql_query($query.' ORDER BY l.time DESC LIMIT '.($pn * 50).', 50') or die(mysql_error());
?>
<form method="get" class="filterBy">
	<label style="display:inline-block">Mostrar acciones de: <input type="text" class="search-input ui-corner-all form-input-text box-shadow-soft" name="who" value="<?=htmlspecialchars($_GET['who'])?>" /></label>
	<input type="submit" value="Filtrar" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" />
</form>
<table class="linksList">
	<thead>
		<th><a class="here">ID</a></th>
		<th><a class="here">Moderador</a></th>
		<th><a class="here">Acci&oacute;n</a></th>
		<th><a class="here">Comentario</a></th>
		<th><a class="here">Fecha</a></th>
	</thead>
	<tbody>
		<?
		if(mysql_num_rows($q)){
		while($f = mysql_fetch_assoc($q)){ ?>
			<tr>
				<td><?=$f['id']?></td>
				<td><?=$f['nick']?></td>
				<?
				$msg = 'Acc&oacute;n desconocida';
				$desc = '';
				switch($f['type']){
					case '0':
						$msg = 'Accedi&oacute; al panel de administraci&oacute;n';
						break;
					case '1':
						$msg = ($f['sa'][0] == 1 ? 'Agreg&oacute;' : ($f['sa'][0] == 2 ? 'Edit&oacute;' : 'Borr&oacute;')).' una nota';
						break;
					// DE MOMENTO NADA! -yao
					/* case '2':
						$sa = $f['sa'][0];
						$msg = ($sa == '1' ? 'Acept&oacute;' : ($sa == '2' ? 'Valid&oacute;' : 'Rechaz&oacute;')).' una denuncia';
						list($nick) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '".((int) substr($f['sa'], 1))."'"));
						$desc = 'Denunciante: <a href="/perfil/'.$nick.'" target="_blank">'.$nick.'</a>';
						break; */
					case '2':
						$msg = 'Administr&oacute; una denuncia';
						break;
					case '3':
						$msg = 'Edit&oacute; la configuraci&oacute;n de la web';
						break;
					case '4':
						$sa = $f['sa'][0];
						$msg = ($sa == 1 ? 'Agreg&oacute;' : ($sa == 2 ? 'Edit&oacute;' : 'Borr&oacute;')).' un skin';
						$sub = substr($f['sa'], 1);
						if($sa == 1 || $sa == 2){
							$skin = explode('|', $sub);
							$desc = '<a href="/admin/skins#skin'.$skin[0].'">'.htmlspecialchars($skin[1]).'</a>';
						}else{
							$desc = '<b class="color_red">'.htmlspecialchars($sub).'</b>';
						}
						break;
					case '5':
						$msg = 'Vi&oacute; la lista de usuarios';
						break;
					case '6':
						list($u, $o, $n) = explode('<-->', $f['sa']);
						list($nick) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '".((int) $u)."'"));
						$msg = 'Cambi&oacute; el rango de <a href="/perfil/'.$nick.'" target="_blank">'.$nick.'</a>';
						$desc = 'De <strong>'.htmlspecialchars($o).'</strong> a <strong>'.htmlspecialchars($n).'</strong>';
						break;
					case '7':
					case '8':
						$type = ($f['type'] == '7' ? 'tema' : 'comentario');
						$msg = 'Vi&oacute; los votos de un '.$type;
						$desc = '<a href="/admin/votos-'.$type.'s/'.((int) $f['sa']).'" target="_blank">Votos del '.$type.' #'.((int) $f['sa']).'</a>';
						break;
					case '9':
						$msg = 'Vi&oacute; la lista de baneados';
						break;
					case '10':
						$sa = $f['sa'][0];
						$msg = ($sa == 1 ? 'Bane&oacute; una IP' : 'Desbane&oacute; una IP');
						$desc = 'IP: <b>'.substr($f['sa'], 1).'</b>';
						break;
					case '11':
					case '12':
						$msg = ($f['type'] == '11' ? 'B' : 'Desb').'ane&oacute; a un usuario';
						list($nick) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '".((int) $f['sa'])."'"));
						$desc = '<a href="/perfil/'.$nick.'">'.$nick.'</a>';
						break;
					case '13':
						$msg = 'Us&oacute; el borrador masivo';
						list($nick) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '".((int) substr($f['sa'], 1))."'"));
						$desc = 'Borr&oacute; los posts'.($f['sa'][0] == '1' ? ' y toda la actividad' : '').' de '.$nick;
						break;
					case '14':
						$msg = 'Modific&oacute; a un usuario';
						list($nick) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '".((int) $f['sa'])."'"));
						$desc = '<a href="/perfil/'.$nick.'" target="_blank">'.$nick.'</a>';
						break;
					case '15':
						$msg = 'Vi&oacute; la lista de IPs';
						break;
					case '16':
						$msg = ($f['sa'] == 2 ? 'Borr&oacute; un MP' : 'Vi&oacute; la lista de MPs');
						break;
					case '17':
						$msg = 'Vi&oacute; la lista de rangos';
						break;
					case '18':
						$msg = 'Edit&oacute; un rango';
						$r = (int) $f['sa'];
						$desc = '<a href="/admin/editar-rango/'.$r.'">'.$r.'</a>';
						break;
					case '19':
						$msg = 'Cre&oacute; un rango';
						$desc = '<b>'.htmlspecialchars($f['sa']).'</b>';
						break;
				}
				echo '<td>',$msg,'</td><td>',$desc,'</td>';
				?>
				<td><?=date('d/m/Y \a \l\a\s H:i:s', $f['time'])?></td>
			</tr>
		<? }
		}else{
			echo '<tr><td colspan="5"><div class="emptyData">No hay logs</div></td></tr>';
		}
		?>
	</tbody>
	<tfoot>
		<tr>
			<td colspan="5">
				<div class="nav-pages" style="width:98%">
					<?if($pn != 0){?>
					<a class="before" href="<?=URL?>/admin/access-logs?pn=<?=$pn-1?>"></a>
					<?}if($pn < $tp-1){?>
					<a class="next" href="<?=URL?>/admin/access-logs?pn=<?=$pn+1?>"></a>
					<?}?>
					<ul class="clearfix">
						<?if($pn > 1){?>
						<li><a href="/admin/access-logs?pn=1">&laquo;&laquo;</a></li>
						<?}
						if($tp < 10){
							for($i=0;$i<$tp;$i++){
								echo '<li',($i == $pn ? ' class="active"' : ''),'><a href="',URL,'/admin/access-logs?pn=',($i + 1),'">',($i + 1),'</a></li>';
							}
						}else{
							$pnm = $pn - 4;
							if($pnm < 1){ $pnm = 1; }
							$pnp = $pn + 5;
							if($pnp > $tp){ $pnp = $tp; }
							echo '<li',($pn ? '' : ' class="active"'),'><a href="',URL,'/admin/access-logs">1</a></li>';
							if($pnm > 1){ echo '<li>...</li>'; }
							for($i=$pnm;$i<$pnp;$i++){
								echo '<li',($i == $pn ? ' class="active"' : ''),'><a href="',URL,'/admin/access-logs?pn=',($i + 1),'">',($i + 1),'</a></li>';
							}
							if($pnp + 1 < $tp){ echo '<li>...</li>'; }
							if($pnp < $tp){ echo '<li',($pn == $tp ? ' class="active"' : ''),'><a href="/admin/access-logs?pn=',$tp,'">',$tp,'</a></li>'; }
						}
						if($pn + 2 < $tp){?>
						<li><a href="<?=URL?>/admin/access-logs?pn=<?=$tp?>">&raquo;&raquo;</a></li>
						<?}?>
					</ul>
				</div>
			</td>
		</tr>
	</tfoot>
</table>