<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('banip')) { die; }
$pn = ctype_digit($_GET['pn']) ? (int) $_GET['pn'] : 0;
$limit = 20;
$tp = ceil(mysql_num_rows(mysql_query('SELECT id FROM banip')) / $limit);
if($pn > $tp){ $pn = $tp; }
$q = mysql_query('SELECT b.*, u.nick FROM banip AS b LEFT JOIN users AS u ON u.id = b.mod ORDER BY b.time DESC LIMIT '.($pn * $limit).', '.$limit) or die(mysql_error());
if($tp > 1){
	$paginator = '<div class="nav-pages" style="width:98%">';
	if($pn != 0){
		$paginator .= '<a href="'.URL.'/admin/ban-ip/'.($pn - 1).'" class="before"></a>';
	}
	if($pn < $tp - 1){
		$paginator .= '<a href="'.URL.'/admin/ban-ip/'.($pn + 1).'" class="next"></a>';
	}
	$paginator .= '</div>';
}
?>
<div class="filterBy">
	<input type="button" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" onclick="admin.banip.ban()" value="Agregar IP" />
</div>
<table class="linksList">
	<thead>
		<tr>
			<th><a>ID</a></th>
			<th><a>IP</a></th>
			<th><a>Moderador</a></th>
			<th><a>Causa</a></th>
			<th><a>Fecha</a></th>
			<th><a>Duraci&oacute;n</a></th>
			<th><a>Acciones</a></th>
		</tr>
	</thead>
	<tbody>
		<?php
		while($f = mysql_fetch_assoc($q)){
			echo '<tr>
				<td>',$f['id'],'</td>
				<td>',htmlspecialchars($f['ip']),'</td>
				<td><a href="/perfil/',$f['nick'],'">',$f['nick'],'</a></td>
				<td>',htmlspecialchars($f['reason']),'</td>
				<td>',date('d/m/Y H:i:s', $f['time']),'</td>
				<td>',($f['end'] == '0' ? '<b class="color_red">Permanente</b>' : 'Hasta el '.date('d/m/Y H:i:s', $f['end'])),'</td>
				<td><a onclick="if(confirm(\'Estas seguro?\')) admin.banip.desban(',$f['id'],', this)"><img src="',URL,'/images/borrar.png" class="hastipsy" title="Desbanear IP" /></a></td>
			</tr>';
		}
		?>
	</tbody>
	<tfoot>
		<tr>
			<td colspan="7"><?=$paginator?></td>
		</tr>
	</tfoot>
</table>