<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
// 360 303 303
if(!isLogged()) {
	include('./Pages/register.php');
    include('./footer.php');
    die;
}

$groups = array();
$ordern = array();
$orderr = array();
$orderm = array();
$orderp = array();
$ordera = array();
$query = mysql_query("SELECT `group`, rank, activity FROM `group_members` WHERE user = '".$currentuser['id']."' ORDER BY time DESC");
$i = 0;
while($g = mysql_fetch_row($query)) {
  $rank = mysql_fetch_row(mysql_query("SELECT permissions FROM `group_ranks` WHERE id = '".$g[1]."'"));
  $q = mysql_query("SELECT * FROM `groups` WHERE id = '".$g[0]."'");
  if(!mysql_num_rows($q)) { die('e->'.$g[0]); }
  $group = mysql_fetch_assoc($q);
  $cat = mysql_fetch_row(mysql_query("SELECT name FROM `group_categories` WHERE id = '".$group['cat']."'"));
  $ordern[$i] = $group['name'];
  $orderr[$i] = substr_count($rank[0], ',');
  $orderm[$i] = $group['members'];
  $orderp[$i] = $group['posts'];
  $ordera[$i] = $g[2];
  $groups[$i] = '{"url":"'.$group['urlname'].'","name":"'.htmlspecialchars($group['name']).'","avatar":"'.htmlspecialchars($group['avatar']).'","cat":"'.$cat[0].'","fdesc":"'.str_replace(array("\n","\r"), "", htmlspecialchars($group['description'])).'","desc":"'.str_replace(array("\n","\r"), "", htmlspecialchars((strlen($group['description']) > 60 ? substr($group['description'], 0, 100).'...' : $group['description']))).'","members":"'.$group['members'].'","posts":"'.$group['posts'].'","rank":"'.groupRankName($g[1]).'"}';
  ++$i;
}
asort($ordern);
arsort($orderr);
arsort($orderm);
arsort($orderp);
arsort($ordera);
?>
<script type="text/javascript">
$(document).ready(function() {
  $.getScript(global_data.url + '/js/my-groups_beta.js', function() {
    mygroups.groups = [<?=implode(',', $groups);?>];
    mygroups.tp = <?=ceil(count($groups)/10);?>;
    mygroups.order[0] = [<?php
    $array = array();
    foreach($ordern as $i => $v) {
      $array[] = $i;
    }
    echo implode(',', $array);
    ?>];
    mygroups.order[1] = [<?php
    $array = array();
    foreach($orderr as $i => $v) {
      $array[] = $i;
    }
    echo implode(',', $array);
    ?>];
    mygroups.order[2] = [<?php
    $array = array();
    foreach($orderm as $i => $v) {
      $array[] = $i;
    }
    echo implode(',', $array);
    ?>];
    mygroups.order[3] = [<?php
    $array = array();
    foreach($orderp as $i => $v) {
      $array[] = $i;
    }
    echo implode(',', $array);
    ?>];
    mygroups.order[4] = [<?php
    $array = array();
    foreach($ordera as $i => $v) {
      $array[] = $i;
    }
    echo implode(',', $array);
    ?>];
    mygroups.current_groups = mygroups.groups;
    mygroups.show();
})});
</script>
<div id="main-col">
 	<div id="full-col">
		 <?php
		 if(!count($groups)) {
			echo '<div class="emptyData">No eres miembro de ninguna comunidad</div></div></div>';
			return;
		}
		?>
		<!--<div style="width:200px;float:right;">
		<div class="box_title"></div>
		<div class="box_cuerpo ads">
		<center><?=advert('160x600');?></center>
		</div>
		</div>-->

		<div class="filterBy clearfix">
			<div class="floatL xResults">
				Mostrando <strong id="dstde">1 - <?=min(10, count($groups));?></strong> resultados de <strong id="tgr"><?=count($groups);?></strong>
			</div>
			<ul class="floatR">
				<li class="orderTxt">Ordenar por:</li>
				<li><a href="#" onclick="mygroups.show('0');return false;">Nombre</a></li>
				<li class="here"><a href="#" onclick="mygroups.show('1');return false;">Rango</a></li>
				<li><a href="#" onclick="mygroups.show('2');return false;">Miembros</a></li>
				<li><a href="#" onclick="mygroups.show('3');return false;">Temas</a></li>
				<li><a href="#" onclick="mygroups.show('4');return false;">Actividad</a></li>
			</ul>
		      <span id="mygroups_loading" class="gif_loading floatR"></span>
			<div class="clearBoth"></div>
		</div> <!-- FILTER BY -->

		<div id="showResult" class="resultFull mis-comunidades"></div>
		<!-- Paginado -->
		<!-- FIN - Paginado -->
	</div>
</div>
<div id="sidebar">
	<div class="box">
		<div class="title clearfix"><h2>&Uacute;ltima actividad</h2></div>
		<div class="list">
		<?php
		$q = mysql_query('SELECT name, link FROM activity WHERE (type = \'4\' || type = \'7\' || type = \'8\') && user = \''.$currentuser['id'].'\' ORDER BY id DESC LIMIT 15') or die(mysql_error());
		while($f = mysql_fetch_assoc($q)){
			list(,,$url) = explode('/', $f['link']);
			$group = mysql_fetch_assoc(mysql_query('SELECT name, avatar FROM groups WHERE urlname = \''.$url.'\''));
			?>
			<div class="list-element clearfix">
				<a href="<?=URL?>/comunidades/<?=$url?>/" class="link"><img width="16" height="16" src="<?=$group['avatar']?>" alt="<?=htmlspecialchars($group['avatar'])?>"></a>
				<a href="<?=URL.$f['link']?>" class="link<?=($f['type'] == '4' ? ' hastipsy' : '')?>" title="<?=htmlspecialchars($f['name'])?>"><?=htmlspecialchars($f['name'])?></a>
			</div>
		<?}?>
		</div>
	</div>
</div>