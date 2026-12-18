<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!isLogged()) {
  	die(error('Error', 'Tienes que estar logueado para ver el historial de moderaci&oacute;n', 'Ir a la p&aacute;gina principal', URL.'/'));
}
// 360 303 303
?>
<div id="cuerpocontainer">
<div id="resultados" style="width:100%">
	<table class="linksList">
		<thead>
			<tr>
				<th style="width:350px;overflow:hidden;">Post</th>
				<th>Acci&oacute;n</th>
				<th>Moderador</th>
				<th>Causa</th>
			</tr>
		</thead>
	<tbody>
		<tbody>
<?php
$query = mysql_query("SELECT * FROM `mod-history`".(!isAllowedTo('showrevposts') && !isAllowedTo('deleteposts') ? " WHERE action_type != '5' && action_type != '6'" : '')." ORDER BY time DESC LIMIT 20") or die(mysql_error());
if(mysql_num_rows($query)) {
while($mh = mysql_fetch_array($query)) {
	$author = mysql_fetch_array(mysql_query("SELECT id, nick FROM `users` WHERE id = '".$mh['post_author']."'")); 
	if(!empty($mh['mod'])){$mod = mysql_fetch_array(mysql_query("SELECT nick FROM `users` WHERE id = '".$mh['mod']."'"));}
	if(mysql_num_rows($p = mysql_query("SELECT p.id, p.title, c.urlname FROM posts AS p LEFT JOIN categories AS c ON p.cat = c.id WHERE p.id = '".((int) $mh['post_id'])."' && p.deleted = '0' && p.revision = '0'"))){
		$p = mysql_fetch_row($p);
		$po = true;
	}else{
		$p = false;
		$po = false;
	}
	echo '<tr>
		<td style="text-align:left;width:350px;overflow:hidden;">';
			if($po) echo '<a href="',URL,'/posts/',$p[2],'/',$p[0],'/',url($p[1]),'.html">',htmlspecialchars(censor($p[1])),'</a>';
			else echo htmlspecialchars(censor($mh['post_title']));
			echo '<br />Por <a href="',URL,'/'.$author['nick'].'/">'.$author['nick'].'</a></td><td>';
	switch($mh['action_type']) {
		case '1': echo '<span class="color_green">Fijado</span>'; break;
		case '2': echo '<span class="color_green">Editado</span>'; break;
		case '3': echo '<span class="color_red">Eliminado</span>'; break;
		case '4': echo '<span class="color_red">Desfijado</span>'; break;
		case '5': echo '<span class="color_green">Reactivado</span>'; break;
	}
		echo '</td>
		<td>
		'.(empty($mh['mod']) ? '-' : '<a href="'.URL.'/'.$mod['nick'].'">'.$mod['nick'].'</a>').'
		</td>
		<td>'.(empty($mh['action_reason']) ? '-' : htmlspecialchars($mh['action_reason'])).'</td>
	</tr>';
}
?>
</tbody>
		</tbody>
	</table>
<?php
} else {
echo '<tr><td colspan="4">No hay acciones de moderadores</td></tr></tbody></tbody></table>';
}
?>
</div><div style="clear:both"></div>
</div>