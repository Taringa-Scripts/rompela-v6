<?
if(!isAllowedTo('showpanel') || $currentuser['rank'] != 8){ die; }
if($currentuser['nick'] !== 'Shout' && $currentuser['nick'] != 'ouch01'){ echo '<div class="emptyData">Oye oye despacito cerebrito...</div>'; return; }
$pn = (ctype_digit($_GET['p']) ? $_GET['p'] : 0);
$limit = 30;
$tp = ceil(mysql_num_rows($q = mysql_query("SELECT id FROM login_attempts")) / $limit);
// asdasdasdasdadasd
if($pn > $tp - 1){ $pn = $tp; }
$q = mysql_query("SELECT * FROM login_attempts ORDER BY time DESC, ip DESC LIMIT ".($pn * $limit).", $limit") or die(mysql_error());
$q2 = mysql_query("SELECT id, cookie FROM login_attempts ORDER BY time DESC, ip DESC LIMIT ".($pn * $limit).", $limit") or die(mysql_error());
while($r = mysql_fetch_row($q2)) $cookies['c_'.$r[0]] = '<pre>'.htmlspecialchars($r[1]).'</pre>';
?>
<script type="text/javascript">
var cookies = <?=json_encode($cookies)?>;
</script>
<table class="linksList">
	<thead>
		<th><a class="here">ID</a></th>
		<th><a class="here">Usuario</a></th>
		<th><a class="here">Contrase&ntilde;a probada</a></th>
		<th><a class="here">IP</a></th>
		<th><a class="here">Posible proxy</a></th>
		<th><a class="here">Navegador</a></th>
		<th><a class="here">Cookie</a></th>
		<th><a class="here">Fecha</a></th>
	</thead>
	<tbody>
	<? while($f = mysql_fetch_assoc($q)){ ?>
	<tr>
		<td><?=$f['id']?></td>
		<td><?=htmlspecialchars($f['account'])?></td>
		<td><?=htmlspecialchars($f['password'])?></td>
		<td><?=htmlspecialchars($f['ip'])?></td>
		<td><?=htmlspecialchars($f['proxy'])?></td>
		<td class="small"><?=htmlspecialchars($f['uagent'])?></td>
		<td title="Ver más..."><a style="font-size:8pt;font-weight:normal;color:#333" onclick="mydialog.alert(cookies['c_<?=$f['id']?>'], 'Cookies');$('.ui-dialog').css({ width: '500px', left: parseInt($('.ui-dialog').css('left'))-200 + 'px' });"><?=htmlspecialchars((strlen($f['cookie']) >= 40 ? substr($f['cookie'], 0, 37).'...' : $f['cookie']))?></a></td>
		<td><?=timefrom($f['time'])?> (<?=date('d/m/Y H:i:s', $f['time'])?>)</td>
	</tr>
	<? } ?>
	</tbody>
	<?if($tp > 1){?>
	<tfoot>
		<tr>
		<td colspan="8">
		<div class="nav-pages" style="width:98%">
		<?php
		if($pn != 0) echo '<a class="before" href="',URL,'/admin/logins/',($pn - 1),'"></a>';
		if($pn < $tp-1) echo '<a class="next" href="',URL,'/admin/logins/',($pn + 1),'"></a>';
		?>
		</div>
		</td>
		</tr>
	</tfoot>
	<?}?>
</table>