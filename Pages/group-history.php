<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!isLogged()) {
  	include('./Pages/register.php');
    return;
}

if(groupBan($group['id'])) {
  $gb = groupBan($group['id']);
  die(error('OOPS!', 'No puedes entrar a esta comunidad porque has sido baneado de la misma.<br /><br /><b>Raz&oacute;n:</b><br />'.htmlspecialchars($gb[2]).'<br /><b>Fin:</b><br />'.($gb[0] == '0' ? 'Permanente' : date('d/m/Y H:i:s', $gb[0])), 'Ir al &iacute;ndice de comunidades', '/comunidades/'));
}
?>
<div class="breadcrump clearfix">
	<ul>
	<li class="first"><a href="<?=URL?>/comunidades/" title="Comunidades">Comunidades</a></li><li><a href="<?=URL?>/comunidades/home/<?=$cat[0];?>/" title="<?=$cat[1];?>"><?=$cat[1];?></a></li><li><a href="<?=URL?>/comunidades/<?=$group['urlname'];?>/" title="<?=htmlspecialchars($group['name']);?>"><?=htmlspecialchars($group['name']);?></a></li><li>Historial de moderaci&oacute;n</li><li class="last"></li>
	</ul>
</div>
<table class="linksList" style="margin-top:15px">
	<thead>
        <tr>
            <th>Tema</th>
            <th>Acci&oacute;n</th>
            <th>Moderador</th>
            <th>Causa</th>
        </tr>
    </thead>
    <?php
    $query = mysql_query("SELECT * FROM `groups_history` WHERE type > '3' && `group` = '".$group['id']."' ORDER BY id DESC LIMIT 20");
    if(!mysql_num_rows($query)) {
      echo '<tr><td colspan="4" class="emptyData">No hay acciones</td></tr>';
    } else {
      while($h = mysql_fetch_assoc($query)){
      	$m = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$h['mod']."'"));
      	?>
		<tr>
			<td><a href="<?=htmlspecialchars($h['link'])?>" title="<?=htmlspecialchars($h['title'])?>"><?=htmlspecialchars($h['title'])?></a></td>
			<td>
			<?php
			switch($h['type']) {
				case '5':
					echo '<span class="color_blue">Reactivado</span>';
					break;
				case '7':
					echo '<span class="color_green">Editado</span>';
					break;
				default:
					echo '<span class="color_red">'.($h['type']==4 ? 'Borrado' : 'Borrado def.').'</span>';
					break;
	        }
			?>
			</td>
			<td><a href="<?=URL, '/', $m[0]?>"><?=$m[0]?></a></td>
			<td><?=(empty($h['reason']) ? '-' : htmlspecialchars($h['reason']))?></td>
		</tr>
      <?}
    }
	?>
</table>