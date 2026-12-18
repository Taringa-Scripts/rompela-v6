<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('controlips')) { die; }
if(!mysql_num_rows(mysql_query("SELECT id FROM admin_logs WHERE user = '{$currentuser['id']}' && type = '15' && time > '".(time() - 600)."'"))){
	mysql_query("INSERT INTO admin_logs (user, type, time) VALUES ('{$currentuser['id']}', '15', '".time()."')") or die(mysql_error());
}
$sort_by = ($_GET['sort_by'] != 'nick' && $_GET['sort_by'] != 'ip' && $_GET['sort_by'] != 'proxy' && $_GET['sort_by'] != 'cbr' && $_GET['sort_by'] != 'time' && $_GET['sort_by'] != 'num') ? 'u.nick' : ($_GET['sort_by'] == 'nick' ? 'u.' : 'i.').mysql_clean($_GET['sort_by']);
$type = ctype_digit($_GET['type']) && $_GET['type'] > 0 && $_GET['type'] < 6 ? (int) $_GET['type'] : 1;
//echo $type;
$url = '?type='.$type.'&dt='.($_GET['dt'] == 'id' ? 'id' : 'nick').'&q='.htmlspecialchars($_GET['q']);
?>
<form name="ipc" method="get" action="" class="banForm">
	<label class="btitle">Mostrar:</label>
	<label><input type="radio" name="type" value="1"<?=($type == 1 ? ' checked' : '')?> /> Todo</label>
	<br />
	<label><input type="radio" name="type" value="2"<?=($type == 2 ? ' checked' : '')?> /> Comprobar clones (Separar usuarios con dos puntos [:])</label>
	<br />
	<label><input type="radio" name="type" value="5"<?=($type == 5 ? ' checked' : '')?> /> Comprobar clones de un usuario</label>
	<br />
	<label><input type="radio" name="type" value="3"<?=($type == 3 ? ' checked' : '')?> /> IPs que us&oacute; un usuario</label>
	<br />
	<label><input type="radio" name="type" value="4"<?=($type == 4 ? ' checked' : '')?> /> Usuarios que usaron una IP</label>
	<br /><br />
	<label>Usuario/IP:&nbsp;&nbsp;<input type="text" name="q" size="20" class="search-input ui-corner-all form-input-text box-shadow-soft" value="<?=htmlspecialchars($_GET['q'])?>" /></label><br />
	<div id="uion" style="display:none">
		<label><input type="radio" name="dt" value="id"<?=($_GET['dt'] == 'id' ? ' checked' : '')?> /> ID</label> - <label><input type="radio" name="dt" value="nick"<?=(!$_GET['dt'] || $_GET['dt'] == 'nick' ? ' checked' : '')?> /> Nick</label>
	</div>
	<br />
	<input type="submit" value="Mostrar" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" />
</form>
<script type="text/javascript">
$(function(){
	$('input[name=type]').click(function(){
		$('#uion')['slide' + ($(this).val()=='5'||$(this).val()=='2'||$(this).val()=='3' ? 'Down' : 'Up')]('fast');
	});
});
</script>
<table class="linksList">
	<thead>
		<tr>
			<th><a <?=($sort_by == 'u.nick' ? ' class="here"' : '')?>href="<?=$url?>&sort_by=nick" title="Usuario que entr&oacute; con la IP correspondiente">Usuario</a></th>
			<th><a <?=($sort_by == 'i.ip' ? ' class="here"' : '')?>href="<?=$url?>&sort_by=ip" title="IP en cuesti&oacute;n">IP</a></th>
			<th><a <?=($sort_by == 'i.proxy' ? ' class="here"' : '')?>href="<?=$url?>&sort_by=proxy" title="Si no usa proxy se deja en blanco, si no, se muestra el rastro del proxy">Proxy</a></th>
			<th><a <?=($sort_by == 'i.cbr' ? ' class="here"' : '')?>href="<?=$url?>&sort_by=cbr" title="Si usa proxy, posible IP real">Posible IP</a></th>
			<th><a <?=($sort_by == 'i.num' ? ' class="here"' : '')?>href="<?=$url?>&sort_by=num" title="N&uacute;mero de entradas a la IP correspondiente">N&uacute;mero</a></th>
			<th><a <?=($sort_by == 'i.time' ? ' class="here"' : '')?>href="<?=$url?>&sort_by=time" title="Fecha de entrada a la IP">Fecha</a></th>
		</tr>
	</thead>
	<tbody>
	<?php
	$a = true;
	list($ti) = mysql_fetch_row(mysql_query('SELECT COUNT(id) FROM ips'));
	$ipp = 1;
	$tp = ceil($ti / $ipp);
	$pn = ctype_digit($_GET['pn']) ? (int) $_GET['pn'] : 0;
	$mpn = $pn * $ipp;
	if($type == 2) {
		$a = false;
		$ex = explode(':', mysql_clean($_GET['q']));
		if($_GET['dt'] == 'nick') {
			$q = mysql_query("SELECT id FROM `users` WHERE nick = '".$ex[0]."'");
			$q2 = mysql_query("SELECT id FROM `users` WHERE nick = '".$ex[1]."'");
			$ex = mysql_fetch_row($q);
			$f2 = mysql_fetch_row($q2);
			$ex[1] = $f2[0];
		}
		$query = mysql_query("SELECT i.*, u.nick FROM `ips` AS i LEFT JOIN users AS u ON i.user = u.id WHERE (i.user = '".$ex[0]."' || i.user = '".$ex[1]."') ORDER BY $sort_by DESC");
	} elseif($type == 3) {
		if($_GET['dt'] == 'nick') {
			$q = mysql_query("SELECT id FROM `users` WHERE nick = '".mysql_clean($_GET['q'])."'");
			list($id) = mysql_fetch_row($q);
		} else {
			$id = mysql_clean($_GET['q']);
		}
		$query = mysql_query("SELECT i.*, u.nick FROM `ips` AS i LEFT JOIN users AS u ON i.user = u.id WHERE i.user = '".$id."' ORDER BY $sort_by DESC");
	} elseif($type == 4) {
		$query = mysql_query("SELECT i.*, u.nick FROM `ips` AS i LEFT JOIN users AS u ON i.user = u.id WHERE i.ip = '".mysql_clean($_GET['q'])."' ORDER BY $sort_by DESC LIMIT $mpn, $ipp");
	} elseif($type == 5) {
		$a = false;
		if($_GET['dt'] == 'nick') {
			$q = mysql_query("SELECT id FROM `users` WHERE nick = '".mysql_clean($_GET['q'])."'");
			list($id) = mysql_fetch_row($q);
		} else {
			$id = mysql_clean($_GET['q']);
		}
		echo $id;
		$qi = mysql_query("SELECT ip FROM `ips` WHERE user = '".$id."'");
		$qs = array();
		while($ip = mysql_fetch_row($qi)) {
			$qs[] = "SELECT i.*, u.nick FROM `ips` AS i LEFT JOIN users AS u ON i.user = u.id WHERE i.ip = '".$ip[0]."' && i.user != '".$id."'";
		}
		//echo 'a: ',implode(' UNION ', $qs);
		$query = mysql_query(implode(' UNION ', $qs)." ORDER BY $sort_by DESC") or die(mysql_error());
	} else {
		$query = mysql_query("SELECT *, u.nick FROM `ips` AS i LEFT JOIN users AS u ON i.user = u.id ORDER BY $sort_by DESC LIMIT $mpn, $ipp") or die(mysql_error());
	}
	if(!mysql_num_rows($query)) {
		echo '<tr><td colspan="6" style="text-align:center">No hay resultados, &iquest;Son todos los datos correctos?</td></tr>';
	} else {
		if($type == 2) { $ips = array($ex[0] => array(), $ex[1] => array()); }
		while($data = mysql_fetch_assoc($query)) {
			if($type == 2) { $ips[$data['user']][] = $data['ip']; }
			echo '<tr>
				<td><a href="/perfil/'.$data['nick'].'">'.$data['nick'].'</a></td>
				<td>'.$data['ip'].'</td>
				<td>'.$data['proxy'].'</td>
				<td>'.$data['cbr'].'</td>
				<td>'.$data['num'].'</td>
				<td>'.date('d/m/Y H:i:s', $data['time']).'</td>
			</tr>';
		}
		//echo '</tbody></tbody></table>';
	} // M_N_R
	?>
	</tbody>
</table>
<?php
if($a && $tp != 0){
	$url .= '&sort_by='.$sort_by.'&pn=';
	echo '<div class="nav-pages">';
	if($pn != 0) echo '<a class="before" href="',$url,($pn - 1),'"></a>';
	if($pn < $tp - 1) echo '<a class="next" href="',$url,($pn + 1),'"></a>';
	echo '<ul>';
	if($pn != 0) echo '<li><a href="?pn=0">&laquo;&laquo;</a></li>';
	if($pn < $tp-1) echo '<li><a href="?pn=',($tp-1),'" style="display:inline-block">&raquo;&raquo;</a></li>';
	echo '</ul>
	</div>';
}
if($type == 2) {
	$i = array_intersect($ips[$ex[0]], $ips[$ex[1]]);
	echo '<div class="emptyData">';
	if(count($i) == 0) {
		echo 'Los usuarios no comparten IPs';
	} else {
		echo 'Los usuarios comparten '.count($i).' IPs:<br /><b>'.implode(', ', $i).'</b>';
	}
	echo '</div>';
}
// esto necesita hacerse
/*if($_GET['type'] == 2 || $_GET['type'] == 5) {
	echo '<br />Banear clones:<br /><form action="?ban" type="post"><input type="text" name="reason" value="Cuentas clones" maxlength="50" size="30" /> Raz&oacute;n de baneo<br /><input type="submit" value="Banear" /></form>';
}*/
?>