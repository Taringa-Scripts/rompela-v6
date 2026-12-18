<?php if(!$group || groupBan($group['id'])) { die; } ?>
<script type="text/javascript">
var g_defaultRank = '<?=groupRankName($group['default_rank'])?>';
$(function(){
	$('.join-community').on('click', function(){
		groups.join($(this).children().attr('comid'), $(this).children().hasClass('leave'));
	});
});
</script>
<div class="box" id="com-short-desc" style="position:relative;display:none;">
	<i class="icon expand"><a onclick="$('#com-short-desc, #com-long-desc').toggle();"></a></i>
	<div id="comunity-data-stats" class="big-group-info clearfix">
		<div class="floatL profile" style="margin-right:10px">
			<a href="<?=URL?>/comunidades/<?=$group['urlname']?>/">
				<img class="avatar-32" src="<?=$group['avatar']?>" title="Ir a la comunidad" onerror="error_avatar(this)">
			</a>
		</div>
		<div class="big-group-data" style="margin-top:5px">
			<h1><a href="<?=URL?>/comunidades/<?=$group['urlname']?>/"><?=htmlspecialchars($group['name'])?></a></h1>
		</div>
	</div>
</div>
<div class="box" id="com-long-desc" style="display: block;">
	<i class="icon less"><a onclick="$('#com-short-desc, #com-long-desc').toggle();"></a></i>
	<div id="comunity-data-stats" class="big-group-info clearfix">
		<div class="floatL profile">
			<a href="<?=URL?>/comunidades/<?=$group['urlname']?>/">
				<img class="big-avatar avatar-120" src="<?=$group['avatar']?>" alt="Ir a la comunidad" title="Ir a la comunidad" onerror="error_avatar(this)">
			</a>
		</div>
		<div class="big-group-data">
			<div class="clearfix">
				<h1><a href="<?=URL?>/comunidades/<?=$group['urlname']?>/"><?=htmlspecialchars($group['name'])?></a></h1>
			</div>
			<div class="info-basic">
				<p><?=nl2br(htmlspecialchars($group['description']))?></p>
				<a href="#" onclick="$('.view-more-info').show();$(this).remove()" title="Ver m&aacute;s">Ver m&aacute;s</a>
			</div>
			<div class="view-more-info" style="display:none">
				<ul>
					<li>
						<strong>Categor&iacute;a:</strong>
						<a href="<?=URL?>/comunidades/cat/<?=$cat['urlname']?>" title="<?=$cat['name']?>"><?=$cat['name']?></a> &gt; <?=$subcat['name']?></li>
					<li>
						<strong>Creado:</strong>
						por <a title="Ver el perfil de <?=$creator['nick']?>" href="<?=URL?>/<?=$creator['nick']?>"><strong><?=$creator['nick']?></strong></a>
						<?=timefrom($group['time'])?>
					</li>
					<li>
						<strong>Tipo:</strong>
						<?=($group['private'] == '1' ? 'S&oacute;lo los registrados pueden ver la comunidad' : 'Todos pueden ver la comunidad');?>
					</li>
					<li>
						<strong>Tipo de validaci&oacute;n:</strong>
						Los nuevos miembros son aceptados automaticamente<br />
						Con el rango <b><?=groupRankName($group['default_rank']);?></b>
					</li>
				</ul>
			</div>
			<div class="floatL">
			<?
			if(isLogged()){
				if($currentuser['isMember']){
					echo '<div class="join-community"><a comid="',$group['id'],'" class="btn g leave"><div class="btn-text">Abandonar</div></a></div>';
				}else{
					echo '<div class="join-community"><a comid="',$group['id'],'" class="btn g join"><div class="btn-text">Unirse</div></a></div>';
				}
				$rows = mysql_num_rows(mysql_query("SELECT id FROM `follows` WHERE what = '3' && who = '".$group['id']."' && user = '".$currentuser['id']."'"));
				echo '<div class="follow-buttons "><a obj="group" objid="',$group['id'],'" class="btn g not-following " style="display:',($rows ? 'none' : 'block'),'"><div class="btn-text follow-text"><i class="follow"></i>Seguir</div></a><a class="btn v following" style="display:',($rows ? 'block' : 'none'),'"><div class="btn-text following-text"><i class="follow"></i>Siguiendo</div></a><a obj="group" objid="',$group['id'],'" class="btn r unfollowing" style="display:none"><div class="btn-text unfollow-text">Dejar de seguir</div></a></div>';
			}
			?>
			</div>
			<ul class="clearfix action-data">
			<?php
			$stats = array();
			$stats['members'] = number_format(mysql_num_rows(mysql_query("SELECT id FROM `group_members` WHERE `group` = '".$group['id']."'")));
			$stats['posts'] = number_format(mysql_num_rows(mysql_query("SELECT id FROM `group_posts` WHERE `group` = '".$group['id']."'")));
			$stats['followers'] = number_format(mysql_num_rows(mysql_query("SELECT id FROM `follows` WHERE what = '3' && who = '".$group['id']."'")));
			?>
				<li class="members-count"><span><?=$stats['members']?></span> Miembros</li>
				<li class="temas-count"><span><?=$stats['posts']?></span> Temas</li>
				<li class="followers-count" style="border-right:0 none; padding-right:0!important;"><span class="data-followers-count"><?=$stats['followers']?></span> Seguidores</li>
			</ul>
		</div>
	</div>
</div>