<?php if(!defined('ok')) { die; } ?>
<div class="perfil-content box">
	<div class="title clearfix">
		<h2>Usuarios que <?=($user['id'] == $currentuser['id'] ? 'te siguen' : 'siguen a '.$user['nick']);?></h2>
	</div>
	<div class="list follow-list">
	<?php
	while($userf = mysql_fetch_assoc($query)){ ?>
		<div class="clearfix list-element">
			<div class="listado-content clearfix">
				<a style="margin-right:10px;display:block;width:32px;height:32px;float:left" href="<?=URL?>/<?=$userf['nick']?>">
					<img src="<?=AVATAR?>/32/<?=$userf['avatar']?>" alt="<?=$userf['nick']?>" />
				</a>
				<div class="txt">
					<a href="<?=URL?>/<?=$userf['nick']?>"><?=$userf['nick']?></a>
					<br />
					<div class="clearfix">
						<img src="<?=URL?>/img/flags/<?=numtoabbr($userf['country'])?>.png" title="<?=numtocname($user['country'])?>" class="floatL" />
						<span class="grey floatL"><?=htmlspecialchars($userf['personal_text'])?></span>
					</div>
				</div>
			</div>
			<div class="accion-seguir">
				<div class="follow-buttons"><? $ifh = iFollow('2', $userf['id']); ?>
					<a obj="user" objid="<?=$userf['id']?>" class="btn g<?=(!$ifh ? ' not-following' : '')?>"<?=($ifh ? ' style="display:none"' : '')?>>
						<div class="btn-text follow-text"><i class="follow"></i>Seguir</div>
					</a>
					<a class="btn v<?=($ifh ? ' following' : '')?>"<?=(!$ifh ? ' style="display:none"' : '')?>>
						<div class="btn-text following-text"><i class="follow"></i>Siguiendo</div>
					</a>
					<a obj="user" objid="<?=$userf['id']?>" class="btn r unfollowing" style="display:none">
						<div class="btn-text unfollow-text">Dejar de seguir</div>
					</a>
				</div>
			</div>
	</div>
	<? } ?>
	</div>
</div>