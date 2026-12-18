<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
// 360 303 303
if(!$_GET['group'] || !mysql_num_rows($qgroup = mysql_query("SELECT * FROM `groups` WHERE urlname = '".mysql_clean($_GET['group'])."'"))) {
	include('groups.php');
	return;
}
$group = mysql_fetch_array($qgroup);
if($group['private'] == '1' && !isLogged()) { die(error('OOPS!', 'Debes estar logeado para ver esta comunidad', 'P&aacute;gina principal de comunidades', '/comunidades/')); }

$mods = (isAllowedTo('mods_group') or strtolower($currentuser['nick']) == 'shout' ? true : false);
if($group['mods'] == '1' && !$mods){
	die(error('OOPS!', 'Esta comunidad es s&oacute;lo visible por moderadores globales', 'Ir al &iacute;ndice de comunidades', '/comunidades/'));
}

$cat = mysql_fetch_array(mysql_query("SELECT urlname, name FROM `group_categories` WHERE id = '".$group['cat']."'"));
$subcat = mysql_fetch_array(mysql_query("SELECT urlname, name FROM `group_categories` WHERE id = '".$group['subcat']."'"));
$creator = mysql_fetch_array(mysql_query("SELECT nick FROM `users` WHERE id = '".$group['creator']."'"));
if(mysql_num_rows($q = mysql_query("SELECT * FROM `group_members` WHERE `group` = '".$group['id']."' AND user = '".$currentuser['id']."'"))) {
	$currentuser['group'] = mysql_fetch_array($q);
	$currentuser['isMember'] = true;
}

if(groupBan($group['id'])) {
  $gb = groupBan($group['id']);
  die(error('OOPS!', 'No puedes entrar a esta comunidad porque has sido baneado de la misma.<br /><br /><b>Raz&oacute;n:</b><br />'.htmlspecialchars($gb[2]).'<br /><b>Fin:</b><br />'.($gb[0] == '0' ? 'Permanente' : date('d/m/Y H:i:s', $gb[0])), 'Ir al &iacute;ndice de comunidades', '/comunidades/'));
}
?>
<div class="adminuser-dialog" style="display:none"></div>
<div id="main-col">
	<div class="breadcrump clearfix">
		<ul>
		<li class="first"><a href="<?=URL?>/comunidades/" title="Comunidades">Comunidades</a></li><li><a href="<?=URL?>/comunidades/cat/<?=$cat['urlname'];?>/" title="<?=$cat['name'];?>"><?=$cat['name'];?></a></li><li><a href="<?=URL?>/comunidades/<?=$group['urlname'];?>/"><?=htmlspecialchars($group['name']);?></a></li><li>Miembros</li><li class="last"></li>
		</ul>
	</div>
	<div id="full-col" class="mis-comunidades">
		<?php
		if(groupAllowedTo('memberlist', $group['id']) || isAllowedTo('groups_memberlist')) {
		?>
		<div class="filterBy clearfix">
			<div class="floatL">
				<input type="text" value="" style="margin-right:10px" class="search-input ui-corner-all form-input-text box-shadow-soft floatL" id="member_search">
				<a class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" onclick="groups.members.list($('#member_search').val(), <?=$group['id'];?>);return false;" role="button"><span class="ui-button-text">Buscar</span></a>
			</div>
			<ul class="floatR">
				<li id="gml1" class="here"><a href="#" onclick="groups.members.list(1, <?=$group['id'];?>);return false;">Miembros</a></li>
				<li id="gml2"><a href="#" onclick="groups.members.list(2, <?=$group['id'];?>);return false;">Suspendidos</a></li>
				<li id="gml3"><a href="#" onclick="groups.members.list(3, <?=$group['id'];?>);return false;">Historial</a></li>
			</ul>
			<span class="gif_loading floatR" id="gmli"></span>
		</div>
		<? } ?>
		<div id="showResult" class="list">
		 <? include('./ajax/groups-members-list.php'); ?>
		</div>
	</div>
</div>
<div id="sidebar">
	<div class="box">
		<div class="title clearfix"><h2>&Uacute;ltimos Miembros</h2></div>
		<?php include('./ajax/group-lastmembers.php'); ?>
	</div>
</div>