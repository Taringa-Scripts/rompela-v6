<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
// 360 303 303
if($groupdie){
	die(error('OOPS!', 'La comunidad no existe', 'Ir al &iacute;ndice de comunidades', '/comunidades/'));
}

if($group['mods'] == '1' && !isAllowedTo('mods_group')){
	die(error('Error', 'Esta comunidad es s&oacute;lo visible por moderadores globales', 'Ir al &iacute;ndice de comunidades', '/comunidades/'));
}

$gb = groupBan($group['id']);
if($gb){
  die(error('Error', 'No puedes entrar a esta comunidad porque has sido baneado de la misma.<br /><br /><b>Raz&oacute;n:</b><br />'.htmlspecialchars($gb[2]).'<br /><b>Fin:</b><br />'.($gb[0] == '0' ? 'Permanente' : date('d/m/Y H:i:s', $gb[0])), 'Ir al &iacute;ndice de comunidades', '/comunidades/'));
}
if(!isAllowedTo('delete_post_groups') && !groupAllowedTo('see_unactive_posts', $group['id'])) { $aatq = " && active = '1'"; }
?>
<style type="text/css">
#comm-thread-list {
    border: 1px solid #CCCCCC;
}
</style>
<div id="main-col">
	<ul class="breadcrump clearfix">
		<li class="first"><a href="<?=URL?>/comunidades" title="Comunidades">Comunidades</a></li>
		<li><a href="<?=URL?>/comunidades/cat/<?=$cat['urlname']?>" title="<?=$cat['name']?>"><?=$cat['name']?></a></li>
		<li><?=htmlspecialchars($group['name']);?></li>
		<li class="last"></li>
	</ul>
	<div id="full-col">
		<?php
		include('Pages/groups-top.php'); // muestra y crea $stats
		$_q = "SELECT * FROM `group_posts` WHERE `group` = '".$group['id']."'".$aatq." && sticky != 0 ORDER BY `time` DESC";
		$sq = mysql_query($_q) or die(mysql_error());
		$sp = mysql_num_rows($sq);
		// paginado
		$pag = ($_GET['pag'] && ctype_digit($_GET['pag']) && $_GET['pag'] > 0 ? mysql_clean($_GET['pag']) : 1);
		// $pag = (ctype_digit($_GET['pag']) && $_GET['pag'] > 0 ? $_GET['pag'] - 1 : 0);
		$ppp = 22 - $sp;
		if($ppp < 5){ $ppp = 5; }
		$totalpages = ceil(mysql_num_rows(mysql_query("SELECT id FROM `group_posts` WHERE `group` = '".$group['id']."'"))/$ppp);
		if($pag > $totalpages) { $pag = $totalpages; }
		if($pag < 1) { $pag = 1; }
		$_f = ($pag-1)*15;
		//
		if($pag == 1 && $sp){
		?>
		<div id="comm-thread-list">
			<?php
			while($f = mysql_fetch_assoc($sq)){
				list($nick, $avatar) = mysql_fetch_row(mysql_query("SELECT nick, avatar FROM `users` WHERE id = '".$f['author']."'"));
				?>
				<div class="thread clearfix">
					<a class="author-avatar" href="<?=URL?>/<?=$nick?>"><img src="<?=AVATAR?>/32/<?=$avatar?>" width="32" height="32" /></a>
					<div class="info">
						<i class="icon sticky"></i>
						<a href="<?=URL?>/comunidades/<?=$group['urlname']?>/<?=$f['id']?>/<?=url($f['title'])?>.html"><?=htmlspecialchars($f['title'])?></a>
						<span style="font-size:11px">Por <a class="nick" href="<?=URL?>/<?=$nick?>"><?=$nick?></a> <?=timefrom($f['time'])?></span>
					</div>
					<div class="stadistics">
						<div class="button-action-s">
							<i class="icon s-comment"></i>
							<div class="action-number">
								<span style="font-weight:normal"><?=mysql_num_rows(mysql_query("SELECT id FROM group_comments WHERE post = '".$f['id']."'"))?></span>
							</div>
						</div>
						<div class="button-action-s">
							<i class="icon s-like"></i>
							<div class="action-number">
								<span style="font-weight:normal"><?=$f['points']?></span>
							</div>
						</div>
					</div>
				</div>
			<? } ?>
		</div>
		<? }/*elseif($currentuser['nick'] == 'Shout') echo $_q;*/ ?>
		<div id="comm-thread-list" style="margin-top:10px">
			<?php
			if($currentuser['isMember'] && groupAllowedTo('create_posts', $group['id'])){ ?>
			<!-- agregar tema -->
			<div class="list-header clearfix">
				<h3>Temas</h3>
				<a class="btn v floatR" href="<?=URL?>/comunidades/<?=$group['urlname']?>/agregar/">Nuevo Tema</a>
			</div>
			<?}
			$tq = "SELECT * FROM `group_posts` WHERE `group` = '".$group['id']."'".$aatq." ORDER BY id DESC LIMIT $_f,15";
			$tq = mysql_query($tq) or die(mysql_error());
			if(mysql_num_rows($tq)){
				while($f = mysql_fetch_assoc($tq)){
					list($nick, $avatar) = mysql_fetch_row(mysql_query("SELECT nick, avatar FROM `users` WHERE id = '".$f['author']."'"));
					?>
					<div class="thread clearfix">
						<a class="author-avatar" href="<?=URL?>/<?=$nick?>"><img src="<?=AVATAR?>/<?=$avatar?>" width="32" height="32" /></a>
						<div class="info">
							<a href="<?=URL?>/comunidades/<?=$group['urlname']?>/<?=$f['id']?>/<?=url($f['title'])?>.html"><?=htmlspecialchars($f['title'])?></a>
							<span style="font-size:11px">Por <a class="nick" href="<?=URL?>/<?=$nick?>"><?=$nick?></a> <?=timefrom($f['time'])?></span>
						</div>
						<div class="stadistics">
							<div class="button-action-s">
								<i class="icon s-comment"></i>
								<div class="action-number">
									<span style="font-weight:normal"><?=mysql_num_rows(mysql_query("SELECT id FROM group_comments WHERE post = '".$f['id']."'"))?></span>
								</div>
							</div>
							<div class="button-action-s">
								<i class="icon s-like"></i>
								<div class="action-number">
									<span style="font-weight:normal"><?=$f['points']?></span>
								</div>
							</div>
						</div>
					</div>
					<?
				}
			}else{
				echo '<div class="emptyData">Nada por aqu&iacute;</div>';
			}
			?>
			<div class="pages clearfix">
				<? if($pag != 1){ ?><a class="btnPagi floatL" href="<?=URL?>/comunidades/<?=$group['urlname'].($pag != 2 ? '.'.($pag - 1) : '');?>/">&laquo; Anterior</a><? } ?>
				<? if($pag < $totalpages){ ?><a class="btnPagi floatR" href="<?=URL?>/comunidades/<?=$group['urlname'];?>.<?=($pag + 1);?>/">Siguiente &raquo;</a><? } ?>
			</div>
		</div>
	</div>
</div>
<div id="sidebar">
	<div class="box">
		<div class="title clearfix">
			<h2>Buscar en la Comunidad</h2>
		</div>
		<form name="search-com" type="get" action="<?=URL?>/buscar/temas/">
			<input type="hidden" name="comunidad" value="webdesign">
			<input name="q" style="width:160px;display:block;margin:4px" type="text" class="ui-corner-all form-input-text box-shadow-soft floatL">
			<a class="btn v" onclick="return $('form[name=search-com]').submit()">
				<div class="btn-text">Buscar</div>
			</a>
		</form>
	</div>
	<div class="box">
	<div class="title clearfix">
		<h2>Staff de la Comunidad</h2>
	</div>
	<div class="list groupStaff">
		<ul class="avatar-list avatar-list-48 clearfix">
			<?php
			$q = mysql_query("SELECT u.id, u.nick, u.avatar, IF(r.permissions REGEXP '(^|,)delete_group(,|$)', 1, 0) FROM users AS u LEFT JOIN group_members AS m ON u.id = m.user LEFT JOIN group_ranks AS r ON r.id = m.rank WHERE m.group = '{$group['id']}' && r.permissions REGEXP '(^|,)stick_posts(,|$)'") or die(mysql_error());
			while($f = mysql_fetch_row($q)){
				echo '<li class="hovercard',($f[3] == '1' ? ' admin' : ''),'" data-uid="',$f[0],'" style="position:relative"><a href="',URL,'/',$f[1],'"><img src="',AVATAR,'/',$f[2],'" alt="Avatar de usuario" width="48" height="48" /></a><span class="dot-online-offline',(isOnline($f[0]) ? ' online' : ''),'"></span></li>';
			}
			?>
		</ul>
	</div>
</div>
	<div class="box comustat">
		<div class="title clearfix">
			<h2>Estad&iacute;sticas</h2>
		</div>
		<ul class="clearfix action-data">
			<li class="members-count"><span><?=$stats['members']?></span> Miembros</li>
			<li class="temas-count"><span><?=$stats['posts']?></span> Temas</li>
			<li class="followers-count" style="border-right:0 none; padding-right:0!important;"><span class="data-followers-count"><?=$stats['followers']?></span> Seguidores</li>
		</ul>
	</div>
	<div class="box" id="lastCommentsBox">
		<div class="title clearfix">
			<h2>&Uacute;ltimas respuestas</h2>
			<span class="action"><a onclick="update_last_comments('', <?=$group['id']?>)"><i class="icon refresh"></i></a></span>
		</div>
		<div class="list small-list new-list" id="lastCommentsBox-data">
			<? include('ajax/group-lastcomments.php'); ?>
		</div>
	</div>
	<div class="box">
	<div class="title clearfix">
		<h2>&Uacute;ltimos Miembros</h2>
	</div>
	<div class="list">
		<ul class="avatar-list clearfix">
		<?
		$q = mysql_query("SELECT u.id, u.nick, u.avatar FROM users AS u LEFT JOIN group_members AS m ON u.id = m.user WHERE m.group = '{$group['id']}' ORDER BY id DESC LIMIT 28") or die(mysql_error());
		while($f = mysql_fetch_row($q)){
			echo '<li class="hovercard" data-uid="',$f[0],'"><a href="',URL,'/',$f[1],'"><img src="',AVATAR,'/',$f[2],'" width="32" height="32" title="',$f[1],'" onerror="error_avatar(this)" /></a></li>';
		}
		?>
		</ul>
		<div class="read-more clearfix">
			<span class="show-more"><a href="<?=URL?>/comunidades/<?=$group['urlname']?>/miembros/">Ver m&aacute;s &raquo;</a></span>
		</div>
	</div>
</div>
	<?php
	$topt = 4; $gid = $group['id'];
	include('Pages/tops.php');
	$canEdit = isAllowedTo('edit_groups') || groupAllowedTo('edit_group', $group['id']);
	$canDel = isAllowedTo('delete_groups') || groupAllowedTo('delete_group', $group['id']);
	if($canEdit || $canDel){?>
	<div class="box">
		<div class="title clearfix"><h2>Administraci&oacute;n</h2></div>
		<div style="margin-top:7px">
			<?if($canEdit){?>
			<a class="btn g" href="<?=URL?>/comunidades/<?=$group['urlname']?>/editar">Editar</a>
			<?}if($canDel){?>
			<a class="btn r" onclick="groups.delete(<?=$group['id']?>)">Eliminar</a>
			<?}?>
		</div>
	</div>
	<?}?>
	<div class="denunciar">
		<a href="javascript:com.denuncia_publica()" title="Denunciar">Denunciar</a> - <a href="<?=URL?>/comunidades/<?=$group['urlname']?>/mod-history">Historial</a>
	</div>
</div>
